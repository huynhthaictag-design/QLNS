<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhongBanRequest;
use App\Http\Requests\UpdatePhongBanRequest;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Notifications\SystemActivityNotification;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class PhongBanController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', PhongBan::class);

        $tenantId = app(TenantContext::class)->id();
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');

        $query = PhongBan::with([
            'truongPhong',
            'nhanViens' => function ($sub) {
                $sub->where('trang_thai', '!=', 2)->orderBy('ho_ten');
            },
        ])->withCount([
            'nhanViens as so_nhan_vien' => function ($sub) {
                $sub->where('trang_thai', '!=', 2);
            },
            'activeNhanViens as so_dang_lam',
        ])->search($q);

        if ($status === 'active') {
            $query->where('trang_thai', 1);
        } elseif ($status === 'inactive') {
            $query->where('trang_thai', 0);
        }

        $phongBans = $query->orderByDesc('id')->paginate(8)->withQueryString();

        // Sử dụng Laravel Cache để lưu nhanh chỉ số KPI Phòng ban (tự động xóa qua PhongBanObserver)
        $stats = Cache::remember('phongban_kpis_dn_' . $tenantId, 300, function () {
            return [
                'total' => PhongBan::count(),
                'active' => PhongBan::active()->count(),
                'assigned_nv' => NhanVien::where('trang_thai', '!=', 2)->whereNotNull('phongban_id')->count(),
                'unassigned_nv' => NhanVien::where('trang_thai', '!=', 2)->whereNull('phongban_id')->count(),
            ];
        });

        $allNhanViens = NhanVien::with('phongban')
            ->where('trang_thai', '!=', 2)
            ->orderBy('ho_ten')
            ->get();

        return view('phongban.index', compact('phongBans', 'stats', 'allNhanViens', 'q', 'status'));
    }

    public function store(StorePhongBanRequest $request)
    {
        $data = $request->validated();
        $data['trang_thai'] = isset($data['trang_thai']) ? (int) $data['trang_thai'] : 1;

        $pb = PhongBan::create($data);

        if (!empty($pb->truong_phong_id)) {
            $tp = NhanVien::find($pb->truong_phong_id);
            if ($tp) {
                $tp->phongban_id = $pb->id;
                $tp->save();
                Cache::forget('phongban_kpis_dn_' . $pb->doanhnghiep_id);

                $tp->notify(new SystemActivityNotification(
                    'Bổ nhiệm Trưởng phòng',
                    "Bạn vừa được bổ nhiệm làm Trưởng phòng {$pb->ten_phongban} ({$pb->ma_phongban}).",
                    'fa-user-tie',
                    'purple',
                    route('hoso.index')
                ));
            }
        }

        return redirect()->route('phongban.index')
            ->with('status', "Đã tạo phòng ban {$pb->ten_phongban} ({$pb->ma_phongban}) thành công!");
    }

    public function update(UpdatePhongBanRequest $request, $id)
    {
        $pb = PhongBan::findOrFail($id);
        $oldLeaderId = $pb->truong_phong_id;

        $pb->update($request->validated());

        if (!empty($pb->truong_phong_id) && (int) $pb->truong_phong_id !== (int) $oldLeaderId) {
            $tp = NhanVien::find($pb->truong_phong_id);
            if ($tp) {
                $tp->phongban_id = $pb->id;
                $tp->save();
                Cache::forget('phongban_kpis_dn_' . $pb->doanhnghiep_id);

                $tp->notify(new SystemActivityNotification(
                    'Cập nhật chức trách Trưởng phòng',
                    "Bạn được phân công phụ trách phòng {$pb->ten_phongban}.",
                    'fa-building-user',
                    'green',
                    route('hoso.index')
                ));
            }
        }

        return redirect()->route('phongban.index')
            ->with('status', "Đã cập nhật phòng ban {$pb->ten_phongban}.");
    }

    public function assignMembers(Request $request, $id)
    {
        $pb = PhongBan::findOrFail($id);
        $this->authorize('update', $pb);

        $tenantId = app(TenantContext::class)->id();

        $data = $request->validate([
            'nhanvien_ids' => ['required', 'array', 'min:1'],
            'nhanvien_ids.*' => [
                Rule::exists('nhanvien', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId)->where('trang_thai', '!=', 2);
                }),
            ],
        ], [
            'nhanvien_ids.required' => 'Vui lòng chọn ít nhất một nhân viên để thêm vào phòng ban.',
        ]);

        $added = 0;
        foreach ($data['nhanvien_ids'] as $nvId) {
            $nv = NhanVien::find($nvId);
            if ($nv && (int) $nv->phongban_id !== (int) $pb->id) {
                $nv->phongban_id = $pb->id;
                $nv->save();
                $added++;

                $nv->notify(new SystemActivityNotification(
                    'Phân bổ phòng ban mới',
                    "Bạn đã được điều chuyển vào {$pb->ten_phongban} ({$pb->ma_phongban}).",
                    'fa-sitemap',
                    'purple',
                    route('hoso.index')
                ));
            }
        }

        Cache::forget('phongban_kpis_dn_' . $tenantId);

        return back()->with('status', "Đã phân bổ {$added} nhân sự vào {$pb->ten_phongban}.");
    }

    public function removeMember($id, $nvId)
    {
        $pb = PhongBan::findOrFail($id);
        $this->authorize('update', $pb);

        $nv = NhanVien::where('phongban_id', $pb->id)->findOrFail($nvId);
        $nv->phongban_id = null;
        $nv->save();

        if ((int) $pb->truong_phong_id === (int) $nv->id) {
            $pb->truong_phong_id = null;
            $pb->save();
        }

        Cache::forget('phongban_kpis_dn_' . $pb->doanhnghiep_id);

        return back()->with('status', "Đã gỡ {$nv->ho_ten} khỏi {$pb->ten_phongban}.");
    }

    public function exportExcel()
    {
        $this->authorize('viewAny', PhongBan::class);

        $rows = PhongBan::with('truongPhong')
            ->withCount(['nhanViens as so_nhan_vien' => function ($q) {
                $q->where('trang_thai', '!=', 2);
            }])
            ->orderBy('id')
            ->get();

        $tenant = app(TenantContext::class)->tenant();
        $prefix = $tenant ? strtolower($tenant->ma_dn) . '-' : '';
        $filename = $prefix . 'danh-sach-phong-ban-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Mã Phòng Ban', 'Tên Phòng Ban', 'Trưởng Phòng', 'Số Nhân Sự', 'Mô Tả Chức Năng', 'Trạng Thái', 'Ngày Tạo']);

            foreach ($rows as $pb) {
                fputcsv($out, [
                    $pb->ma_phongban,
                    $pb->ten_phongban,
                    optional($pb->truongPhong)->ho_ten ?? 'Chưa bổ nhiệm',
                    $pb->so_nhan_vien,
                    $pb->mo_ta ?? '',
                    $pb->status_label,
                    $pb->created_at ? $pb->created_at->format('d/m/Y') : '',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy($id)
    {
        $pb = PhongBan::findOrFail($id);
        $this->authorize('delete', $pb);

        $tenPb = $pb->ten_phongban;
        $dnId = $pb->doanhnghiep_id;

        NhanVien::where('phongban_id', $pb->id)->update(['phongban_id' => null]);
        $pb->delete();
        Cache::forget('phongban_kpis_dn_' . $dnId);

        return redirect()->route('phongban.index')
            ->with('status', "Đã xóa phòng ban {$tenPb}.");
    }
}
