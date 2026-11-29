<?php

namespace Tests\Feature;

use App\Models\CaLamViec;
use App\Models\DoanhNghiep;
use App\Models\DonTu;
use App\Models\NhanVien;
use App\Models\PhanCa;
use App\Models\PhongBan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenantSaasTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_onboarding_creates_isolated_workspace_and_defaults()
    {
        $response = $this->post('/dang-ky-doanh-nghiep', [
            'ten_dn' => 'Công ty Cổ phần Phần mềm Sao Việt',
            'ma_dn' => 'saoviet',
            'mst' => '0109998888',
            'dia_chi' => 'Đà Nẵng',
            'goi_cuoc' => 'Starter',
            'ho_ten' => 'Phạm Quốc Bảo',
            'email' => 'ceo@saoviet.vn',
            'so_dien_thoai' => '0905123456',
            'password' => '123456',
            'password_confirmation' => '123456',
        ]);

        $response->assertRedirect(route('dashboard.index'));
        $this->assertAuthenticated();

        $dn = DoanhNghiep::where('ma_dn', 'SAOVIET')->first();
        $this->assertNotNull($dn);
        $this->assertEquals('Starter', $dn->goi_cuoc);
        $this->assertEquals(50, $dn->gioi_han_nv);

        // Đã khởi tạo sẵn danh mục mặc định cho công ty mới
        $this->assertEquals(3, PhongBan::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count());
        $this->assertEquals(3, CaLamViec::withoutGlobalScopes()->where('doanhnghiep_id', $dn->id)->count());

        $owner = User::withoutGlobalScopes()->where('email', 'ceo@saoviet.vn')->first();
        $this->assertEquals($dn->id, $owner->doanhnghiep_id);
        $this->assertEquals('Admin', $owner->vai_tro);
        $this->assertEquals('NV001', $owner->ma_nv);
    }

    public function test_strict_data_isolation_between_two_companies()
    {
        $this->seed(DatabaseSeeder::class);

        $adminHappyTime = User::withoutGlobalScopes()->where('email', 'admin@happytime.vn')->firstOrFail();
        $adminTechNova = User::withoutGlobalScopes()->where('email', 'admin@technova.vn')->firstOrFail();
        $techNovaShift = CaLamViec::withoutGlobalScopes()
            ->where('doanhnghiep_id', $adminTechNova->doanhnghiep_id)
            ->firstOrFail();

        // 1. Admin HappyTime chỉ thấy nhân sự của HappyTime, không thấy TechNova hay SuperAdmin
        $resList = $this->actingAs($adminHappyTime)->get('/nhan-vien');
        $resList->assertStatus(200);
        $resList->assertSee('admin@happytime.vn');
        $resList->assertSee('nv@happytime.vn');
        $resList->assertDontSee('admin@technova.vn');
        $resList->assertDontSee('superadmin@happytime.vn');

        // 2. Cố tình truy cập hồ sơ nhân sự của công ty khác theo ID -> phải trả về 404
        $this->actingAs($adminHappyTime)
            ->get('/nhan-vien/' . $adminTechNova->id)
            ->assertStatus(404);

        // 3. Cố tình sửa hoặc xóa ca làm việc của công ty khác -> phải trả về 404
        $this->actingAs($adminHappyTime)
            ->delete('/ca-lam-viec/' . $techNovaShift->id)
            ->assertStatus(404);

        // 4. Hai công ty khác nhau có thể tạo trùng mã ca (VD: CATOI) và trùng mã NV mà không đụng độ
        $this->actingAs($adminHappyTime)->post('/ca-lam-viec', [
            'ma_ca' => 'CATOI',
            'ten_ca' => 'Ca Tối HappyTime',
            'gio_bat_dau' => '18:00',
            'gio_ket_thuc' => '22:00',
            'mau_nhan' => '#10B981',
        ])->assertRedirect(route('calamviec.index'));

        $this->actingAs($adminTechNova)->post('/ca-lam-viec', [
            'ma_ca' => 'CATOI',
            'ten_ca' => 'Ca Tối TechNova',
            'gio_bat_dau' => '18:30',
            'gio_ket_thuc' => '22:30',
            'mau_nhan' => '#3B82F6',
        ])->assertRedirect(route('calamviec.index'));

        $this->assertEquals(2, CaLamViec::withoutGlobalScopes()->where('ma_ca', 'CATOI')->count());
    }

    public function test_employee_registration_by_company_code_and_plan_quota()
    {
        $this->seed(DatabaseSeeder::class);

        $dnTechNova = DoanhNghiep::where('ma_dn', 'TECHNOVA')->firstOrFail();

        // Nhân viên tự đăng ký bằng mã công ty TECHNOVA
        $this->post('/dang-ky', [
            'ma_dn' => 'technova',
            'ho_ten' => 'Ứng Viên Mới TechNova',
            'email' => 'ungvien@technova.vn',
            'so_dien_thoai' => '0988777666',
            'password' => '123456',
            'password_confirmation' => '123456',
        ])->assertRedirect(route('hoso.index'));

        auth()->logout();

        // Admin HappyTime KHÔNG thấy ứng viên của TechNova
        $adminHappy = User::withoutGlobalScopes()->where('email', 'admin@happytime.vn')->firstOrFail();
        $this->actingAs($adminHappy)
            ->get('/nhan-vien/cho-duyet')
            ->assertStatus(200)
            ->assertDontSee('ungvien@technova.vn');

        // Hạ giới hạn gói của TechNova xuống bằng số nhân viên hiện có (1) -> duyệt thêm sẽ bị chặn bởi SaaS Quota
        $dnTechNova->update(['gioi_han_nv' => 1]);
        $pendingUv = NhanVien::withoutGlobalScopes()->where('email', 'ungvien@technova.vn')->firstOrFail();
        $adminTech = User::withoutGlobalScopes()->where('email', 'admin@technova.vn')->firstOrFail();

        $this->actingAs($adminTech)
            ->post('/nhan-vien/' . $pendingUv->id . '/duyet', ['vai_tro' => 'Employee'])
            ->assertRedirect(route('nhanvien.pending'))
            ->assertSessionHas('error');

        $this->assertEquals(2, (int) $pendingUv->fresh()->trang_thai);

        // Nâng giới hạn lên 5 -> duyệt thành công
        $dnTechNova->update(['gioi_han_nv' => 5]);
        $this->actingAs($adminTech)
            ->post('/nhan-vien/' . $pendingUv->id . '/duyet', ['vai_tro' => 'Employee'])
            ->assertRedirect(route('nhanvien.pending'))
            ->assertSessionHas('status');

        $this->assertEquals(1, (int) $pendingUv->fresh()->trang_thai);
    }

    public function test_super_admin_portal_access_and_tenant_suspension()
    {
        $this->seed(DatabaseSeeder::class);

        $superAdmin = User::withoutGlobalScopes()->where('email', 'superadmin@happytime.vn')->firstOrFail();
        $adminTech = User::withoutGlobalScopes()->where('email', 'admin@technova.vn')->firstOrFail();
        $dnTech = DoanhNghiep::where('ma_dn', 'TECHNOVA')->firstOrFail();

        // Admin công ty thường không được vào /super-admin
        $this->actingAs($adminTech)
            ->get('/super-admin')
            ->assertRedirect(route('dashboard.index'));

        // Super Admin vào được /super-admin và thấy cả 2 công ty
        $this->actingAs($superAdmin)
            ->get('/super-admin')
            ->assertStatus(200)
            ->assertSee('HAPPYTIME')
            ->assertSee('TECHNOVA');

        // Super Admin truy cập chế độ xem trước Workspace của TechNova và thoát ra
        $this->actingAs($superAdmin)
            ->post('/super-admin/doanh-nghiep/' . $dnTech->id . '/truy-cap')
            ->assertRedirect(route('dashboard.index'));

        $this->actingAs($superAdmin)
            ->get('/tong-quan')
            ->assertStatus(200)
            ->assertSee('TechNova');

        $this->actingAs($superAdmin)
            ->post('/super-admin/thoat-xem-truoc')
            ->assertRedirect(route('superadmin.dashboard'));

        // Super Admin khóa doanh nghiệp TechNova -> tài khoản thuộc TechNova lập tức bị chặn truy cập
        $this->actingAs($superAdmin)
            ->post('/super-admin/doanh-nghiep/' . $dnTech->id . '/trang-thai');

        $this->assertEquals(0, (int) $dnTech->fresh()->trang_thai);

        $this->actingAs($adminTech)
            ->get('/tong-quan')
            ->assertRedirect(route('login'));
    }

    public function test_department_management_table_policy_and_notifications()
    {
        $this->seed(DatabaseSeeder::class);

        $adminHappy = User::withoutGlobalScopes()->where('email', 'admin@happytime.vn')->firstOrFail();
        $empHappy = User::withoutGlobalScopes()->where('email', 'nv@happytime.vn')->firstOrFail();
        $adminTech = User::withoutGlobalScopes()->where('email', 'admin@technova.vn')->firstOrFail();

        // 1. Tạo phòng ban mới với chữ thường -> PhongBanObserver tự chuẩn hóa in hoa + gửi Notification cho Trưởng phòng
        $this->actingAs($adminHappy)
            ->post('/phong-ban', [
                'ma_phongban' => 'pb_cntt',
                'ten_phongban' => 'Phòng Công nghệ Thông tin',
                'mo_ta' => 'Phát triển nền tảng SaaS',
                'truong_phong_id' => $empHappy->id,
                'trang_thai' => 1,
            ])
            ->assertRedirect(route('phongban.index'));

        $pb = PhongBan::withoutGlobalScopes()
            ->where('doanhnghiep_id', $adminHappy->doanhnghiep_id)
            ->where('ma_phongban', 'PB_CNTT')
            ->first();
        $this->assertNotNull($pb);
        $this->assertEquals($pb->id, $empHappy->fresh()->phongban_id);
        $this->assertGreaterThan(0, $empHappy->fresh()->unreadNotifications()->count());

        // 2. Truy cập trang Bảng quản lý phòng ban thấy đầy đủ thông tin và cô lập với công ty khác
        $this->actingAs($adminHappy)
            ->get('/phong-ban')
            ->assertStatus(200)
            ->assertSee('Phòng Công nghệ Thông tin')
            ->assertDontSee('Ban Quản trị Nhân lực');

        // 3. Công ty khác không thể chỉnh sửa hoặc xóa phòng ban của HappyTime
        $this->actingAs($adminTech)
            ->delete('/phong-ban/' . $pb->id)
            ->assertStatus(404);

        // 4. Xuất CSV danh sách phòng ban thành công
        $this->actingAs($adminHappy)
            ->get('/phong-ban/xuat-excel')
            ->assertStatus(200);
    }

    public function test_complete_edit_profile_form_request_accessors_and_notifications()
    {
        $this->seed(DatabaseSeeder::class);

        $adminHappy = User::withoutGlobalScopes()->where('email', 'admin@happytime.vn')->firstOrFail();

        $this->actingAs($adminHappy)
            ->post('/ho-so-ca-nhan', [
                'ho_ten' => 'Huỳnh Duy Thái',
                'so_dien_thoai' => '0912345678',
                'ngay_sinh' => '2003-05-20',
                'gioi_tinh' => 'Nam',
                'dia_chi' => 'Long Xuyên, An Giang',
                'quoc_gia' => 'Việt Nam',
                'gioi_thieu' => 'Quản trị viên nền tảng nhân sự doanh nghiệp.',
                'ky_nang' => 'Laravel, PHP, MySQL, Quản trị dự án',
                'linkedin_url' => 'linkedin.com/in/huynhduythai',
                'website_url' => 'github.com/huynhduythai',
            ])
            ->assertRedirect(route('hoso.index'))
            ->assertSessionHas('status');

        $nv = NhanVien::withoutGlobalScopes()->findOrFail($adminHappy->id);
        $this->assertEquals('Huỳnh Duy Thái', $nv->ho_ten);
        $this->assertEquals('Nam', $nv->gioi_tinh);
        $this->assertEquals('https://linkedin.com/in/huynhduythai', $nv->linkedin_url);
        $this->assertEquals(['Laravel', 'PHP', 'MySQL', 'Quản trị dự án'], $nv->skills_list);
        $this->assertGreaterThanOrEqual(75, $nv->profile_completion);

        // Đã tạo Laravel Database Notification và đọc được tất cả thông báo
        $this->assertGreaterThan(0, $adminHappy->fresh()->unreadNotifications()->count());
        $this->actingAs($adminHappy)
            ->post('/thong-bao/doc-tat-ca')
            ->assertRedirect();
        $this->assertEquals(0, $adminHappy->fresh()->unreadNotifications()->count());
    }
}
