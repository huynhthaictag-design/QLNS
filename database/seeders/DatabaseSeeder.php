<?php

namespace Database\Seeders;

use App\Models\CaLamViec;
use App\Models\ChucVu;
use App\Models\DoanhNghiep;
use App\Models\PhanCa;
use App\Models\PhongBan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('123456');

        // 0. Tạo Super Admin toàn nền tảng SaaS
        User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'superadmin@happytime.vn'],
            [
                'doanhnghiep_id' => null,
                'ma_nv' => 'SA001',
                'ho_ten' => 'Super Admin (Quản trị Nền tảng)',
                'mat_khau' => $password,
                'vai_tro' => 'SuperAdmin',
                'trang_thai' => 1,
            ]
        );

        // 1. Tạo Doanh nghiệp #1: HappyTime
        $dn1 = DoanhNghiep::updateOrCreate(
            ['ma_dn' => 'HAPPYTIME'],
            [
                'slug' => 'happytime',
                'ten_dn' => 'Công ty Cổ phần HappyTime Việt Nam',
                'mst' => '0108889999',
                'email_lien_he' => 'contact@happytime.vn',
                'so_dien_thoai' => '0909123456',
                'dia_chi' => 'Long Xuyên, An Giang',
                'goi_cuoc' => 'Pro',
                'gioi_han_nv' => 200,
                'ngay_het_han' => now()->addYear()->toDateString(),
                'trang_thai' => 1,
            ]
        );

        $pb1Ns = PhongBan::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ma_phongban' => 'PB_NS'],
            ['ten_phongban' => 'Phòng Nhân sự']
        );
        $pb1Kt = PhongBan::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ma_phongban' => 'PB_KT'],
            ['ten_phongban' => 'Phòng Kỹ thuật']
        );

        $cv1Tp = ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ten_chucvu' => 'Trưởng phòng'],
            ['he_so_luong' => 2.0]
        );
        $cv1Nv = ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ten_chucvu' => 'Nhân viên'],
            ['he_so_luong' => 1.0]
        );

        $caSang = CaLamViec::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ma_ca' => 'CASANG'],
            ['ten_ca' => 'Ca Sáng', 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '12:00:00', 'so_gio_cong' => 4.0, 'mau_nhan' => '#F97316']
        );
        $caChieu = CaLamViec::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ma_ca' => 'CACHIEU'],
            ['ten_ca' => 'Ca Chiều', 'gio_bat_dau' => '13:00:00', 'gio_ket_thuc' => '17:00:00', 'so_gio_cong' => 4.0, 'mau_nhan' => '#A855F7']
        );
        $caExcel = CaLamViec::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn1->id, 'ma_ca' => 'CAEXCEL'],
            ['ten_ca' => 'Ca Hành Chính Linh Hoạt', 'gio_bat_dau' => '08:30:00', 'gio_ket_thuc' => '17:30:00', 'so_gio_cong' => 8.0, 'mau_nhan' => '#22C55E']
        );

        $admin1 = User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'admin@happytime.vn'],
            [
                'doanhnghiep_id' => $dn1->id,
                'ma_nv' => 'NV001',
                'ho_ten' => 'Nguyễn Huy Minh (Admin HappyTime)',
                'mat_khau' => $password,
                'phongban_id' => $pb1Ns->id,
                'chucvu_id' => $cv1Tp->id,
                'vai_tro' => 'Admin',
                'trang_thai' => 1,
            ]
        );

        $emp1 = User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'nv@happytime.vn'],
            [
                'doanhnghiep_id' => $dn1->id,
                'ma_nv' => 'NV002',
                'ho_ten' => 'Trần Minh Anh (NV HappyTime)',
                'mat_khau' => $password,
                'phongban_id' => $pb1Kt->id,
                'chucvu_id' => $cv1Nv->id,
                'vai_tro' => 'Employee',
                'trang_thai' => 1,
            ]
        );

        PhanCa::withoutGlobalScopes()->firstOrCreate([
            'doanhnghiep_id' => $dn1->id,
            'nhanvien_id' => $admin1->id,
            'calamviec_id' => $caSang->id,
            'ngay_lam_viec' => date('Y-m-d'),
        ]);
        PhanCa::withoutGlobalScopes()->firstOrCreate([
            'doanhnghiep_id' => $dn1->id,
            'nhanvien_id' => $emp1->id,
            'calamviec_id' => $caExcel->id,
            'ngay_lam_viec' => date('Y-m-d'),
        ]);

        // 2. Tạo Doanh nghiệp #2: TechNova (kiểm chứng cô lập dữ liệu)
        $dn2 = DoanhNghiep::updateOrCreate(
            ['ma_dn' => 'TECHNOVA'],
            [
                'slug' => 'technova',
                'ten_dn' => 'Công ty TNHH Công nghệ TechNova',
                'mst' => '0316668888',
                'email_lien_he' => 'hr@technova.vn',
                'so_dien_thoai' => '0918888999',
                'dia_chi' => 'Quận 1, TP. Hồ Chí Minh',
                'goi_cuoc' => 'Starter',
                'gioi_han_nv' => 50,
                'ngay_het_han' => now()->addMonths(6)->toDateString(),
                'trang_thai' => 1,
            ]
        );

        $pb2Hr = PhongBan::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn2->id, 'ma_phongban' => 'PB_NS'],
            ['ten_phongban' => 'Ban Quản trị Nhân lực']
        );
        $cv2Gdc = ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $dn2->id, 'ten_chucvu' => 'Giám đốc Công nghệ'],
            ['he_so_luong' => 3.0]
        );
        $caFull2 = CaLamViec::withoutGlobalScopes()->updateOrCreate(
            ['doanhnghiep_id' => $dn2->id, 'ma_ca' => 'CAFULL'],
            ['ten_ca' => 'Ca Full-time Agile', 'gio_bat_dau' => '09:00:00', 'gio_ket_thuc' => '18:00:00', 'so_gio_cong' => 8.0, 'mau_nhan' => '#6366F1']
        );

        $admin2 = User::withoutGlobalScopes()->updateOrCreate(
            ['email' => 'admin@technova.vn'],
            [
                'doanhnghiep_id' => $dn2->id,
                'ma_nv' => 'NV001',
                'ho_ten' => 'Lê Hoàng Nam (Admin TechNova)',
                'mat_khau' => $password,
                'phongban_id' => $pb2Hr->id,
                'chucvu_id' => $cv2Gdc->id,
                'vai_tro' => 'Admin',
                'trang_thai' => 1,
            ]
        );

        PhanCa::withoutGlobalScopes()->firstOrCreate([
            'doanhnghiep_id' => $dn2->id,
            'nhanvien_id' => $admin2->id,
            'calamviec_id' => $caFull2->id,
            'ngay_lam_viec' => date('Y-m-d'),
        ]);
    }
}
