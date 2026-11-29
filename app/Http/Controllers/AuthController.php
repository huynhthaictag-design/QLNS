<?php

namespace App\Http\Controllers;

use App\Models\DoanhNghiep;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::withoutGlobalScopes()->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->mat_khau)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng.']);
        }

        if ((int) $user->trang_thai === 0) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa hoặc từ chối duyệt.']);
        }

        if (!$user->isSuperAdmin()) {
            $dn = $user->doanhnghiep_id ? DoanhNghiep::find($user->doanhnghiep_id) : null;

            if (!$dn || !$dn->isActive()) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Doanh nghiệp của bạn hiện đang tạm khóa dịch vụ trên nền tảng SaaS.']);
            }

            if ($dn->isExpired()) {
                return back()->withInput($request->only('email'))
                    ->withErrors(['email' => 'Gói dịch vụ của doanh nghiệp "' . $dn->ten_dn . '" đã hết hạn. Vui lòng liên hệ Quản trị nền tảng.']);
            }
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('superadmin_tenant_id');

        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }

        if ((int) $user->trang_thai === 2) {
            return redirect()->route('hoso.index')
                ->with('status', 'Tài khoản của bạn đang chờ Admin công ty duyệt. Vui lòng cập nhật Ảnh thẻ & CV tại đây.');
        }

        return redirect()->intended(route('dashboard.index'));
    }

    /**
     * Form Đăng ký Doanh nghiệp mới (SaaS Tenant Onboarding)
     */
    public function showRegisterCompany()
    {
        $plans = DoanhNghiep::planPresets();

        return view('auth.register_company', compact('plans'));
    }

    /**
     * Xử lý tạo Doanh nghiệp mới + Khởi tạo danh mục mẫu + Tạo tài khoản Admin công ty
     */
    public function registerCompany(Request $request)
    {
        $request->validate([
            'ten_dn' => 'required|string|max:150',
            'ma_dn' => 'nullable|string|max:30|regex:/^[A-Za-z0-9_-]+$/',
            'mst' => 'nullable|string|max:30',
            'dia_chi' => 'nullable|string|max:255',
            'goi_cuoc' => 'nullable|in:Free,Starter,Pro,Enterprise',
            'ho_ten' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:nhanvien,email',
            'so_dien_thoai' => 'nullable|string|max:15',
            'password' => 'required|min:6|confirmed',
        ], [
            'ten_dn.required' => 'Vui lòng nhập tên doanh nghiệp.',
            'ma_dn.regex' => 'Mã doanh nghiệp chỉ gồm chữ cái không dấu, chữ số, dấu gạch ngang hoặc gạch dưới.',
            'email.unique' => 'Email này đã được đăng ký trên hệ thống.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        // Chuẩn hóa và kiểm tra mã doanh nghiệp duy nhất
        $rawCode = trim((string) $request->ma_dn);
        if ($rawCode !== '') {
            $maDn = strtoupper($rawCode);
            if (DoanhNghiep::where('ma_dn', $maDn)->exists()) {
                return back()->withInput()->withErrors([
                    'ma_dn' => 'Mã doanh nghiệp "' . $maDn . '" đã được sử dụng. Vui lòng chọn mã khác.',
                ]);
            }
        } else {
            $baseCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($request->ten_dn)));
            $baseCode = substr($baseCode ?: 'COMPANY', 0, 12);
            $maDn = $baseCode;
            $suffix = 1;
            while (DoanhNghiep::where('ma_dn', $maDn)->exists()) {
                $suffix++;
                $maDn = $baseCode . $suffix;
            }
        }

        $baseSlug = Str::slug($request->ten_dn) ?: strtolower($maDn);
        $slug = $baseSlug;
        $slugCounter = 1;
        while (DoanhNghiep::where('slug', $slug)->exists()) {
            $slugCounter++;
            $slug = $baseSlug . '-' . $slugCounter;
        }

        $planKey = $request->input('goi_cuoc', 'Free');
        $plans = DoanhNghiep::planPresets();
        $plan = $plans[$planKey] ?? $plans['Free'];

        [$dn, $adminUser] = DB::transaction(function () use ($request, $maDn, $slug, $planKey, $plan) {
            $dn = DoanhNghiep::create([
                'ma_dn' => $maDn,
                'slug' => $slug,
                'ten_dn' => trim($request->ten_dn),
                'mst' => $request->mst ? trim($request->mst) : null,
                'email_lien_he' => trim($request->email),
                'so_dien_thoai' => $request->so_dien_thoai ? trim($request->so_dien_thoai) : null,
                'dia_chi' => $request->dia_chi ? trim($request->dia_chi) : null,
                'goi_cuoc' => $planKey,
                'gioi_han_nv' => $plan['limit'],
                'ngay_het_han' => $planKey === 'Free' ? null : now()->addDays(30)->toDateString(),
                'trang_thai' => 1,
            ]);

            $defaults = $dn->seedDefaultCatalog();

            $adminUser = User::withoutGlobalScopes()->create([
                'doanhnghiep_id' => $dn->id,
                'ma_nv' => 'NV001',
                'ho_ten' => trim($request->ho_ten),
                'email' => trim($request->email),
                'so_dien_thoai' => $request->so_dien_thoai ? trim($request->so_dien_thoai) : null,
                'mat_khau' => Hash::make($request->password),
                'phongban_id' => $defaults['phongban']->id,
                'chucvu_id' => $defaults['chucvu']->id,
                'vai_tro' => 'Admin',
                'trang_thai' => 1,
            ]);

            return [$dn, $adminUser];
        });

        Auth::login($adminUser);
        $request->session()->regenerate();

        return redirect()->route('dashboard.index')
            ->with('status', "Chào mừng doanh nghiệp {$dn->ten_dn}! Không gian làm việc riêng đã sẵn sàng. Mã doanh nghiệp để nhân viên đăng ký là: {$dn->ma_dn}");
    }

    /**
     * Form Đăng ký Nhân viên vào một Doanh nghiệp cụ thể thông qua Mã doanh nghiệp (ma_dn)
     */
    public function showRegister(Request $request)
    {
        $prefillMaDn = strtoupper(trim((string) $request->query('ma_dn', '')));

        return view('auth.register', compact('prefillMaDn'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'ma_dn' => 'required|string|max:30',
            'ho_ten' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:nhanvien,email',
            'so_dien_thoai' => 'nullable|string|max:15',
            'password' => 'required|min:6|confirmed',
        ], [
            'ma_dn.required' => 'Vui lòng nhập Mã doanh nghiệp nơi bạn làm việc.',
            'email.unique' => 'Email này đã được đăng ký trên hệ thống.',
        ]);

        $maDn = strtoupper(trim($request->ma_dn));
        $dn = DoanhNghiep::where('ma_dn', $maDn)->first();

        if (!$dn) {
            return back()->withInput()
                ->withErrors(['ma_dn' => 'Không tìm thấy doanh nghiệp với mã "' . $maDn . '". Vui lòng hỏi quản lý hoặc đăng ký doanh nghiệp mới.']);
        }

        if (!$dn->isActive() || $dn->isExpired()) {
            return back()->withInput()
                ->withErrors(['ma_dn' => 'Doanh nghiệp "' . $dn->ten_dn . '" hiện đang tạm ngưng tiếp nhận đăng ký mới.']);
        }

        $maNv = $this->nextMaNvForTenant($dn->id);

        $user = User::withoutGlobalScopes()->create([
            'doanhnghiep_id' => $dn->id,
            'ma_nv' => $maNv,
            'ho_ten' => trim($request->ho_ten),
            'email' => trim($request->email),
            'so_dien_thoai' => $request->so_dien_thoai ? trim($request->so_dien_thoai) : null,
            'mat_khau' => Hash::make($request->password),
            'vai_tro' => 'Employee',
            'trang_thai' => 2,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('hoso.index')
            ->with('status', "Đăng ký vào {$dn->ten_dn} thành công! Tài khoản đang ở trạng thái Đợi duyệt. Hãy tải lên Ảnh đại diện và CV để Admin công ty xét duyệt.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function nextMaNvForTenant(int $tenantId): string
    {
        $codes = User::withoutGlobalScopes()
            ->where('doanhnghiep_id', $tenantId)
            ->pluck('ma_nv');

        $max = 0;
        foreach ($codes as $code) {
            if (preg_match('/^NV(\d+)$/i', (string) $code, $m)) {
                $num = (int) $m[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        do {
            $max++;
            $maNv = 'NV' . str_pad((string) $max, 3, '0', STR_PAD_LEFT);
        } while (User::withoutGlobalScopes()->where('doanhnghiep_id', $tenantId)->where('ma_nv', $maNv)->exists());

        return $maNv;
    }
}
