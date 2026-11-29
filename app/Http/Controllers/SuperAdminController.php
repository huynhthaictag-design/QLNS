<?php

namespace App\Http\Controllers;

use App\Models\CaLamViec;
use App\Models\ChamCong;
use App\Models\DoanhNghiep;
use App\Models\DonTu;
use App\Models\NhanVien;
use App\Models\PhanCa;
use App\Models\PhongBan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $allTenants = DoanhNghiep::orderByDesc('id')->get();
        $plans = DoanhNghiep::planPresets();

        $estimatedMrr = $allTenants->sum(function (DoanhNghiep $dn) {
            return $dn->monthlyPrice();
        });

        $stats = [
            'total_tenants' => $allTenants->count(),
            'active_tenants' => $allTenants->filter(function (DoanhNghiep $dn) {
                return $dn->isActive() && !$dn->isExpired();
            })->count(),
            'locked_tenants' => $allTenants->filter(function (DoanhNghiep $dn) {
                return !$dn->isActive() || $dn->isExpired();
            })->count(),
            'total_users' => NhanVien::withoutGlobalScopes()->whereNotNull('doanhnghiep_id')->count(),
            'total_shifts' => PhanCa::withoutGlobalScopes()->count(),
            'total_requests' => DonTu::withoutGlobalScopes()->count(),
            'estimated_mrr' => $estimatedMrr,
        ];

        $planBreakdown = [];
        foreach ($plans as $key => $info) {
            $count = $allTenants->where('goi_cuoc', $key)->count();
            $planBreakdown[$key] = [
                'label' => $info['label'],
                'badge' => $info['badge'],
                'price' => $info['price'],
                'count' => $count,
            ];
        }

        $recentTenants = $allTenants->take(8)->map(function (DoanhNghiep $dn) {
            $dn->so_nhan_vien = NhanVien::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->where('trang_thai', '!=', 2)
                ->count();
            $dn->so_phong_ban = PhongBan::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->count();
            $dn->admin_chinh = User::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->where('vai_tro', 'Admin')
                ->orderBy('id')
                ->first();

            return $dn;
        });

        return view('superadmin.dashboard', compact('stats', 'planBreakdown', 'recentTenants'));
    }

    public function tenants(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $status = $request->get('status', 'all');
        $plan = $request->get('plan', '');

        $query = DoanhNghiep::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('ten_dn', 'like', "%{$q}%")
                    ->orWhere('ma_dn', 'like', "%{$q}%")
                    ->orWhere('mst', 'like', "%{$q}%")
                    ->orWhere('email_lien_he', 'like', "%{$q}%");
            });
        }

        if ($status === 'active') {
            $query->where('trang_thai', 1);
        } elseif ($status === 'locked') {
            $query->where('trang_thai', 0);
        }

        if ($plan !== '') {
            $query->where('goi_cuoc', $plan);
        }

        $tenants = $query->orderByDesc('id')->get()->map(function (DoanhNghiep $dn) {
            $dn->so_nhan_vien = NhanVien::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->where('trang_thai', '!=', 2)
                ->count();
            $dn->so_cho_duyet = NhanVien::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->where('trang_thai', 2)
                ->count();
            $dn->admin_user = User::withoutGlobalScopes()
                ->where('doanhnghiep_id', $dn->id)
                ->where('vai_tro', 'Admin')
                ->orderBy('id')
                ->first();

            return $dn;
        });

        $plans = DoanhNghiep::planPresets();

        return view('superadmin.tenants', compact('tenants', 'plans', 'q', 'status', 'plan'));
    }

    public function storeTenant(Request $request)
    {
        $request->validate([
            'ten_dn' => 'required|string|max:150',
            'ma_dn' => 'required|string|max:30|regex:/^[A-Za-z0-9_-]+$/|unique:doanhnghiep,ma_dn',
            'mst' => 'nullable|string|max:30',
            'dia_chi' => 'nullable|string|max:255',
            'goi_cuoc' => 'required|in:Free,Starter,Pro,Enterprise',
            'gioi_han_nv' => 'nullable|integer|min:1|max:100000',
            'ngay_het_han' => 'nullable|date',
            'admin_ho_ten' => 'required|string|max:100',
            'admin_email' => 'required|email|max:100|unique:nhanvien,email',
            'admin_mat_khau' => 'required|string|min:6',
        ], [
            'ma_dn.unique' => 'Mã doanh nghiệp đã tồn tại.',
            'admin_email.unique' => 'Email Admin đã tồn tại trên hệ thống.',
        ]);

        $maDn = strtoupper(trim($request->ma_dn));
        $baseSlug = Str::slug($request->ten_dn) ?: strtolower($maDn);
        $slug = $baseSlug;
        $i = 1;
        while (DoanhNghiep::where('slug', $slug)->exists()) {
            $i++;
            $slug = $baseSlug . '-' . $i;
        }

        $plans = DoanhNghiep::planPresets();
        $planInfo = $plans[$request->goi_cuoc] ?? $plans['Free'];
        $limit = $request->filled('gioi_han_nv') ? (int) $request->gioi_han_nv : (int) $planInfo['limit'];

        $dn = DB::transaction(function () use ($request, $maDn, $slug, $limit) {
            $dn = DoanhNghiep::create([
                'ma_dn' => $maDn,
                'slug' => $slug,
                'ten_dn' => trim($request->ten_dn),
                'mst' => $request->mst ? trim($request->mst) : null,
                'email_lien_he' => trim($request->admin_email),
                'dia_chi' => $request->dia_chi ? trim($request->dia_chi) : null,
                'goi_cuoc' => $request->goi_cuoc,
                'gioi_han_nv' => $limit,
                'ngay_het_han' => $request->ngay_het_han ?: null,
                'trang_thai' => 1,
            ]);

            $defaults = $dn->seedDefaultCatalog();

            User::withoutGlobalScopes()->create([
                'doanhnghiep_id' => $dn->id,
                'ma_nv' => 'NV001',
                'ho_ten' => trim($request->admin_ho_ten),
                'email' => trim($request->admin_email),
                'mat_khau' => Hash::make($request->admin_mat_khau),
                'phongban_id' => $defaults['phongban']->id,
                'chucvu_id' => $defaults['chucvu']->id,
                'vai_tro' => 'Admin',
                'trang_thai' => 1,
            ]);

            return $dn;
        });

        return redirect()->route('superadmin.tenants.show', $dn->id)
            ->with('status', "Đã khởi tạo doanh nghiệp {$dn->ten_dn} ({$dn->ma_dn}) kèm tài khoản Admin thành công!");
    }

    public function showTenant($id)
    {
        $dn = DoanhNghiep::findOrFail($id);
        $plans = DoanhNghiep::planPresets();

        $tenantStats = [
            'nhanvien_active' => NhanVien::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->where('trang_thai', 1)->count(),
            'nhanvien_pending' => NhanVien::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->where('trang_thai', 2)->count(),
            'nhanvien_locked' => NhanVien::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->where('trang_thai', 0)->count(),
            'phongban_count' => PhongBan::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count(),
            'calamviec_count' => CaLamViec::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count(),
            'phanca_count' => PhanCa::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count(),
            'chamcong_count' => ChamCong::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count(),
            'dontu_count' => DonTu::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count(),
        ];

        $users = NhanVien::withoutGlobalScopes()
            ->where('doanhnghiep_id', $dn->id)
            ->orderByRaw("CASE WHEN vai_tro = 'Admin' THEN 0 WHEN vai_tro = 'Manager' THEN 1 ELSE 2 END")
            ->orderBy('id')
            ->get();

        return view('superadmin.tenant_show', compact('dn', 'plans', 'tenantStats', 'users'));
    }

    public function updateTenant(Request $request, $id)
    {
        $dn = DoanhNghiep::findOrFail($id);

        $data = $request->validate([
            'ten_dn' => 'required|string|max:150',
            'ma_dn' => 'required|string|max:30|regex:/^[A-Za-z0-9_-]+$/|unique:doanhnghiep,ma_dn,' . $dn->id,
            'mst' => 'nullable|string|max:30',
            'email_lien_he' => 'nullable|email|max:100',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi' => 'nullable|string|max:255',
            'goi_cuoc' => 'required|in:Free,Starter,Pro,Enterprise',
            'gioi_han_nv' => 'required|integer|min:1|max:100000',
            'ngay_het_han' => 'nullable|date',
            'trang_thai' => 'required|in:0,1',
        ]);

        $data['ma_dn'] = strtoupper(trim($data['ma_dn']));
        $data['ngay_het_han'] = $data['ngay_het_han'] ?: null;
        $dn->update($data);

        return redirect()->route('superadmin.tenants.show', $dn->id)
            ->with('status', 'Đã cập nhật thông tin và cấu hình thuê bao của doanh nghiệp.');
    }

    public function toggleStatus($id)
    {
        $dn = DoanhNghiep::findOrFail($id);
        $dn->trang_thai = (int) $dn->trang_thai === 1 ? 0 : 1;
        $dn->save();

        $msg = $dn->isActive()
            ? "Đã mở khóa dịch vụ cho doanh nghiệp {$dn->ten_dn}."
            : "Đã tạm khóa dịch vụ của doanh nghiệp {$dn->ten_dn}. Toàn bộ tài khoản thuộc công ty này sẽ bị chặn đăng nhập.";

        return back()->with('status', $msg);
    }

    public function resetUserPassword(Request $request, $id, $userId)
    {
        $dn = DoanhNghiep::findOrFail($id);
        $nv = NhanVien::withoutGlobalScopes()
            ->where('doanhnghiep_id', $dn->id)
            ->findOrFail($userId);

        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $nv->mat_khau = Hash::make($request->new_password);
        $nv->save();

        return back()->with('status', "Đã đặt lại mật khẩu cho tài khoản {$nv->email} thuộc {$dn->ten_dn}.");
    }

    public function previewTenant(Request $request, $id)
    {
        $dn = DoanhNghiep::findOrFail($id);
        $request->session()->put('superadmin_tenant_id', $dn->id);

        return redirect()->route('dashboard.index')
            ->with('status', "Đang truy cập không gian làm việc của {$dn->ten_dn} dưới quyền Super Admin.");
    }

    public function exitPreview(Request $request)
    {
        $request->session()->forget('superadmin_tenant_id');

        return redirect()->route('superadmin.dashboard')
            ->with('status', 'Đã thoát chế độ xem doanh nghiệp và quay về cổng Quản trị nền tảng.');
    }

    public function destroyTenant(Request $request, $id)
    {
        $dn = DoanhNghiep::findOrFail($id);
        $tenDn = $dn->ten_dn;

        if ((int) $request->session()->get('superadmin_tenant_id') === (int) $dn->id) {
            $request->session()->forget('superadmin_tenant_id');
        }

        $uploadDir = public_path('uploads/tenants/' . $dn->id);
        if (File::isDirectory($uploadDir)) {
            File::deleteDirectory($uploadDir);
        }

        // Trong SQLite cần xóa bảng con tường minh nếu PRAGMA foreign_keys chưa bật, còn MySQL có ON DELETE CASCADE
        DB::transaction(function () use ($dn) {
            DonTu::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            ChamCong::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            PhanCa::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            CaLamViec::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            NhanVien::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            PhongBan::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            \App\Models\ChucVu::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->delete();
            $dn->delete();
        });

        return redirect()->route('superadmin.tenants')
            ->with('status', "Đã xóa doanh nghiệp {$tenDn} và toàn bộ dữ liệu cô lập của doanh nghiệp này.");
    }
}
