<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaLamViecController;
use App\Http\Controllers\ChamCongController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonTuController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PhanCaController;
use App\Http\Controllers\PhongBanController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ToChucController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();
    if ((int) $user->trang_thai === 0) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa hoặc từ chối duyệt.']);
    }

    if ($user->isSuperAdmin()) {
        return redirect()->route('superadmin.dashboard');
    }

    if ((int) $user->trang_thai === 2) {
        return redirect()->route('hoso.index');
    }

    return redirect()->route('dashboard.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->name('login.store');

    // Đăng ký Doanh nghiệp mới (SaaS Tenant Onboarding)
    Route::get('/dang-ky-doanh-nghiep', [AuthController::class, 'showRegisterCompany'])->name('register.company');
    Route::post('/dang-ky-doanh-nghiep', [AuthController::class, 'registerCompany'])->name('register.company.store');

    // Đăng ký Nhân viên gia nhập công ty theo Mã doanh nghiệp (ma_dn)
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware(['auth', 'not_locked'])->group(function () {
    Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');

    // =====================================================================
    // KHU VỰC QUẢN TRỊ NỀN TẢNG SaaS (SUPER ADMIN PORTAL)
    // =====================================================================
    Route::prefix('super-admin')->name('superadmin.')->middleware('superadmin')->group(function () {
        Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/doanh-nghiep', [SuperAdminController::class, 'tenants'])->name('tenants');
        Route::post('/doanh-nghiep', [SuperAdminController::class, 'storeTenant'])->name('tenants.store');
        Route::get('/doanh-nghiep/{id}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
        Route::put('/doanh-nghiep/{id}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
        Route::post('/doanh-nghiep/{id}/trang-thai', [SuperAdminController::class, 'toggleStatus'])->name('tenants.toggle');
        Route::post('/doanh-nghiep/{id}/dat-lai-mat-khau/{userId}', [SuperAdminController::class, 'resetUserPassword'])->name('tenants.reset_password');
        Route::post('/doanh-nghiep/{id}/truy-cap', [SuperAdminController::class, 'previewTenant'])->name('tenants.preview');
        Route::delete('/doanh-nghiep/{id}', [SuperAdminController::class, 'destroyTenant'])->name('tenants.destroy');
        Route::post('/thoat-xem-truoc', [SuperAdminController::class, 'exitPreview'])->name('exit_preview');
    });

    // =====================================================================
    // KHÔNG GIAN LÀM VIỆC CÔ LẬP TỪNG DOANH NGHIỆP (TENANT WORKSPACE)
    // =====================================================================
    Route::middleware('tenant')->group(function () {
        // Tổng quan (Dashboard & Báo cáo công ty)
        Route::get('/tong-quan', [DashboardController::class, 'index'])->name('dashboard.index');

        // Hồ sơ cá nhân (Edit Profile đầy đủ, Ảnh & CV)
        Route::get('/ho-so-ca-nhan', [NhanVienController::class, 'myProfile'])->name('hoso.index');
        Route::post('/ho-so-ca-nhan', [NhanVienController::class, 'updateProfile'])->name('hoso.update');

        // Thông báo hệ thống (Laravel Database Notifications)
        Route::post('/thong-bao/doc-tat-ca', [NotificationController::class, 'markAllAsRead'])->name('notifications.read_all');
        Route::post('/thong-bao/{id}/doc', [NotificationController::class, 'markAsRead'])->name('notifications.read');

        // Lịch phân ca
        Route::get('/phan-ca', [PhanCaController::class, 'index'])->name('phanca.index');

        // Chấm công (Check-in / Check-out)
        Route::get('/cham-cong', [ChamCongController::class, 'index'])->name('chamcong.index');
        Route::post('/cham-cong/{phanCaId}/checkin', [ChamCongController::class, 'checkIn'])->name('chamcong.checkin');
        Route::post('/cham-cong/{phanCaId}/checkout', [ChamCongController::class, 'checkOut'])->name('chamcong.checkout');

        // Đơn từ (Nghỉ phép / Đổi ca / Đi trễ về sớm)
        Route::get('/don-tu', [DonTuController::class, 'index'])->name('dontu.index');
        Route::post('/don-tu', [DonTuController::class, 'store'])->name('dontu.store');
        Route::delete('/don-tu/{id}', [DonTuController::class, 'destroy'])->name('dontu.destroy');

        Route::middleware('manage')->group(function () {
            // Tab Phòng ban - Bảng Quản lý Phòng ban chuyên sâu
            Route::get('/phong-ban', [PhongBanController::class, 'index'])->name('phongban.index');
            Route::post('/phong-ban', [PhongBanController::class, 'store'])->name('phongban.store');
            Route::get('/phong-ban/xuat-excel', [PhongBanController::class, 'exportExcel'])->name('phongban.export');
            Route::put('/phong-ban/{id}', [PhongBanController::class, 'update'])->name('phongban.update');
            Route::delete('/phong-ban/{id}', [PhongBanController::class, 'destroy'])->name('phongban.destroy');
            Route::post('/phong-ban/{id}/thanh-vien', [PhongBanController::class, 'assignMembers'])->name('phongban.members.assign');
            Route::delete('/phong-ban/{id}/thanh-vien/{nvId}', [PhongBanController::class, 'removeMember'])->name('phongban.members.remove');

            // Quản lý Hồ sơ Doanh nghiệp, Phòng ban & Chức vụ nội bộ
            Route::get('/to-chuc', [ToChucController::class, 'index'])->name('tochuc.index');
            Route::put('/to-chuc/doanh-nghiep', [ToChucController::class, 'updateCompany'])->name('tochuc.company.update');
            Route::post('/to-chuc/phong-ban', [ToChucController::class, 'storePhongBan'])->name('tochuc.phongban.store');
            Route::put('/to-chuc/phong-ban/{id}', [ToChucController::class, 'updatePhongBan'])->name('tochuc.phongban.update');
            Route::delete('/to-chuc/phong-ban/{id}', [ToChucController::class, 'destroyPhongBan'])->name('tochuc.phongban.destroy');
            Route::post('/to-chuc/chuc-vu', [ToChucController::class, 'storeChucVu'])->name('tochuc.chucvu.store');
            Route::put('/to-chuc/chuc-vu/{id}', [ToChucController::class, 'updateChucVu'])->name('tochuc.chucvu.update');
            Route::delete('/to-chuc/chuc-vu/{id}', [ToChucController::class, 'destroyChucVu'])->name('tochuc.chucvu.destroy');

            // Quản lý Phân ca
            Route::post('/phan-ca', [PhanCaController::class, 'store'])->name('phanca.store');
            Route::post('/phan-ca/sao-chep-tuan-truoc', [PhanCaController::class, 'copyPreviousWeek'])->name('phanca.copy');
            Route::get('/phan-ca/xuat-excel', [PhanCaController::class, 'exportExcel'])->name('phanca.export');
            Route::delete('/phan-ca/{id}', [PhanCaController::class, 'destroy'])->name('phanca.destroy');

            // Quản lý Danh mục Ca làm việc
            Route::get('/ca-lam-viec', [CaLamViecController::class, 'index'])->name('calamviec.index');
            Route::post('/ca-lam-viec', [CaLamViecController::class, 'store'])->name('calamviec.store');
            Route::put('/ca-lam-viec/{id}', [CaLamViecController::class, 'update'])->name('calamviec.update');
            Route::delete('/ca-lam-viec/{id}', [CaLamViecController::class, 'destroy'])->name('calamviec.destroy');

            // Quản lý Chấm công & Xuất Excel
            Route::post('/cham-cong/{phanCaId}/cap-nhat', [ChamCongController::class, 'updateManual'])->name('chamcong.manual');
            Route::get('/cham-cong/xuat-excel', [ChamCongController::class, 'exportExcel'])->name('chamcong.export');

            // Duyệt / Từ chối Đơn từ
            Route::post('/don-tu/{id}/trang-thai', [DonTuController::class, 'updateStatus'])->name('dontu.status');

            // Duyệt nhân viên (Tài khoản đợi duyệt)
            Route::get('/nhan-vien/cho-duyet', [NhanVienController::class, 'pending'])->name('nhanvien.pending');
            Route::post('/nhan-vien/{id}/duyet', [NhanVienController::class, 'approve'])->name('nhanvien.approve');
            Route::delete('/nhan-vien/{id}/tu-choi', [NhanVienController::class, 'reject'])->name('nhanvien.reject');

            // Nhập - Xuất Excel Nhân viên
            Route::get('/nhan-vien/xuat-excel', [NhanVienController::class, 'exportExcel'])->name('nhanvien.export');
            Route::get('/nhan-vien/mau-nhap', [NhanVienController::class, 'downloadTemplate'])->name('nhanvien.template');
            Route::post('/nhan-vien/nhap-excel', [NhanVienController::class, 'importExcel'])->name('nhanvien.import');

            // Quản lý nhân viên chính thức (đã duyệt)
            Route::get('/nhan-vien', [NhanVienController::class, 'index'])->name('nhanvien.index');
            Route::get('/nhan-vien/them', [NhanVienController::class, 'create'])->name('nhanvien.create');
            Route::post('/nhan-vien/them', [NhanVienController::class, 'store'])->name('nhanvien.store');
            Route::get('/nhan-vien/{id}', [NhanVienController::class, 'show'])->name('nhanvien.show');
            Route::get('/nhan-vien/{id}/sua', [NhanVienController::class, 'edit'])->name('nhanvien.edit');
            Route::put('/nhan-vien/{id}', [NhanVienController::class, 'update'])->name('nhanvien.update');
            Route::delete('/nhan-vien/{id}', [NhanVienController::class, 'destroy'])->name('nhanvien.destroy');
        });
    });
});
