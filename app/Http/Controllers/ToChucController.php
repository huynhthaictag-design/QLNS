<?php

namespace App\Http\Controllers;

use App\Models\ChucVu;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ToChucController extends Controller
{
    public function index()
    {
        $tenant = app(TenantContext::class)->tenant();
        $phongBans = PhongBan::orderBy('id')->get()->map(function ($pb) {
            $pb->so_nhan_vien = NhanVien::where('phongban_id', $pb->id)->where('trang_thai', '!=', 2)->count();
            return $pb;
        });

        $chucVus = ChucVu::orderByDesc('he_so_luong')->get()->map(function ($cv) {
            $cv->so_nhan_vien = NhanVien::where('chucvu_id', $cv->id)->where('trang_thai', '!=', 2)->count();
            return $cv;
        });

        $usedSlots = $tenant ? $tenant->currentEmployeeCount() : 0;

        return view('tochuc.index', compact('tenant', 'phongBans', 'chucVus', 'usedSlots'));
    }

    public function updateCompany(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return back()->with('error', 'Chỉ Quản trị viên (Admin công ty) mới có quyền cập nhật hồ sơ doanh nghiệp.');
        }

        $tenant = app(TenantContext::class)->tenant();
        if (!$tenant) {
            abort(404);
        }

        $data = $request->validate([
            'ten_dn' => 'required|string|max:150',
            'mst' => 'nullable|string|max:30',
            'email_lien_he' => 'nullable|email|max:100',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi' => 'nullable|string|max:255',
        ]);

        $tenant->update($data);

        return back()->with('status', 'Đã cập nhật thông tin doanh nghiệp thành công.');
    }

    public function storePhongBan(Request $request)
    {
        $tenantId = app(TenantContext::class)->id();

        $data = $request->validate([
            'ma_phongban' => [
                'required',
                'string',
                'max:20',
                Rule::unique('phongban', 'ma_phongban')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'ten_phongban' => 'required|string|max:100',
        ], [
            'ma_phongban.unique' => 'Mã phòng ban đã tồn tại trong doanh nghiệp của bạn.',
        ]);

        PhongBan::create([
            'ma_phongban' => strtoupper(trim($data['ma_phongban'])),
            'ten_phongban' => trim($data['ten_phongban']),
        ]);

        return back()->with('status', 'Đã thêm phòng ban mới.');
    }

    public function updatePhongBan(Request $request, $id)
    {
        $pb = PhongBan::findOrFail($id);
        $tenantId = app(TenantContext::class)->id();

        $data = $request->validate([
            'ma_phongban' => [
                'required',
                'string',
                'max:20',
                Rule::unique('phongban', 'ma_phongban')
                    ->where(function ($q) use ($tenantId) {
                        return $q->where('doanhnghiep_id', $tenantId);
                    })
                    ->ignore($pb->id),
            ],
            'ten_phongban' => 'required|string|max:100',
        ]);

        $pb->update([
            'ma_phongban' => strtoupper(trim($data['ma_phongban'])),
            'ten_phongban' => trim($data['ten_phongban']),
        ]);

        return back()->with('status', 'Đã cập nhật phòng ban.');
    }

    public function destroyPhongBan($id)
    {
        $pb = PhongBan::findOrFail($id);
        $pb->delete();

        return back()->with('status', 'Đã xóa phòng ban.');
    }

    public function storeChucVu(Request $request)
    {
        $data = $request->validate([
            'ten_chucvu' => 'required|string|max:100',
            'he_so_luong' => 'required|numeric|min:0.5|max:20',
        ]);

        ChucVu::create([
            'ten_chucvu' => trim($data['ten_chucvu']),
            'he_so_luong' => (float) $data['he_so_luong'],
        ]);

        return back()->with('status', 'Đã thêm chức vụ mới.');
    }

    public function updateChucVu(Request $request, $id)
    {
        $cv = ChucVu::findOrFail($id);

        $data = $request->validate([
            'ten_chucvu' => 'required|string|max:100',
            'he_so_luong' => 'required|numeric|min:0.5|max:20',
        ]);

        $cv->update([
            'ten_chucvu' => trim($data['ten_chucvu']),
            'he_so_luong' => (float) $data['he_so_luong'],
        ]);

        return back()->with('status', 'Đã cập nhật chức vụ.');
    }

    public function destroyChucVu($id)
    {
        $cv = ChucVu::findOrFail($id);
        $cv->delete();

        return back()->with('status', 'Đã xóa chức vụ.');
    }
}
