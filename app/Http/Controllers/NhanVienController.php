<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Mail\ThongBaoNhanSuMail;
use App\Models\ChucVu;
use App\Models\NhanVien;
use App\Models\PhanCa;
use App\Models\PhongBan;
use App\Models\User;
use App\Notifications\SystemActivityNotification;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NhanVienController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $q = trim((string) $request->get('q', ''));
        $role = $request->get('role', '');

        $query = NhanVien::with(['phongban', 'chucvu'])->where('trang_thai', '!=', 2);

        if ($status === 'active') {
            $query->where('trang_thai', 1);
        } elseif ($status === 'inactive') {
            $query->where('trang_thai', 0);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('ho_ten', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('ma_nv', 'like', "%{$q}%");
            });
        }

        if ($role !== '') {
            $query->where('vai_tro', $role);
        }

        $danhsachNV = $query->orderByDesc('id')->get();

        $stats = [
            'total' => NhanVien::where('trang_thai', '!=', 2)->count(),
            'active' => NhanVien::where('trang_thai', 1)->count(),
            'inactive' => NhanVien::where('trang_thai', 0)->count(),
            'pending' => NhanVien::where('trang_thai', 2)->count(),
            'admins' => NhanVien::where('trang_thai', 1)->where('vai_tro', 'Admin')->count(),
        ];

        return view('nhanvien.index', compact('danhsachNV', 'stats', 'status', 'q', 'role'));
    }

    public function exportExcel()
    {
        $rows = NhanVien::with(['phongban', 'chucvu'])
            ->where('trang_thai', '!=', 2)
            ->orderBy('id')
            ->get();

        $tenant = app(TenantContext::class)->tenant();
        $prefix = $tenant ? strtolower($tenant->ma_dn) . '-' : '';
        $filename = $prefix . 'danh-sach-nhan-vien-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Mã NV', 'Họ tên', 'Email', 'Số điện thoại', 'Phòng ban', 'Chức vụ', 'Vai trò', 'Trạng thái']);

            foreach ($rows as $nv) {
                fputcsv($out, [
                    $nv->ma_nv,
                    $nv->ho_ten,
                    $nv->email,
                    $nv->so_dien_thoai ?? '',
                    optional($nv->phongban)->ten_phongban ?? '',
                    optional($nv->chucvu)->ten_chucvu ?? '',
                    $nv->vai_tro,
                    (int) $nv->trang_thai === 1 ? 'Hoạt động' : 'Đã khóa',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadTemplate()
    {
        $firstPb = PhongBan::orderBy('id')->first();
        $firstCv = ChucVu::orderBy('id')->first();
        $tenant = app(TenantContext::class)->tenant();
        $domain = $tenant ? ($tenant->slug . '.vn') : 'congty.vn';

        $filename = 'mau-nhap-nhan-vien.csv';

        return response()->streamDownload(function () use ($firstPb, $firstCv, $domain) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['ma_nv', 'ho_ten', 'email', 'so_dien_thoai', 'phongban_id', 'chucvu_id', 'vai_tro', 'mat_khau']);
            fputcsv($out, [
                'NV010',
                'Nguyễn Văn A',
                'nva@' . $domain,
                '0901234567',
                $firstPb ? (string) $firstPb->id : '',
                $firstCv ? (string) $firstCv->id : '',
                'Employee',
                '123456',
            ]);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'file_excel.required' => 'Vui lòng chọn tập tin CSV.',
            'file_excel.mimes' => 'Vui lòng sử dụng file CSV (UTF-8) xuất từ Excel hoặc file mẫu.',
        ]);

        $tenant = app(TenantContext::class)->tenant();
        $path = $request->file('file_excel')->getRealPath();
        $handle = fopen($path, 'r');
        if (!$handle) {
            return back()->with('error', 'Không thể đọc tập tin tải lên.');
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'Tập tin trống.');
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(function ($h) {
            return strtolower(trim((string) $h));
        }, $header);

        $imported = 0;
        $skipped = 0;
        $quotaStopped = false;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 3) {
                continue;
            }

            if ($tenant && !$tenant->canAddEmployee(1)) {
                $quotaStopped = true;
                break;
            }

            $assoc = [];
            foreach ($header as $idx => $col) {
                $assoc[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
            }

            $maNv = $assoc['ma_nv'] ?? '';
            $hoTen = $assoc['ho_ten'] ?? '';
            $email = $assoc['email'] ?? '';

            if ($maNv === '' || $hoTen === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            // ma_nv kiểm tra trong nội bộ công ty; email kiểm tra toàn nền tảng
            $dupMaNv = NhanVien::where('ma_nv', $maNv)->exists();
            $dupEmail = User::withoutGlobalScopes()->where('email', $email)->exists();
            if ($dupMaNv || $dupEmail) {
                $skipped++;
                continue;
            }

            $vaiTro = in_array($assoc['vai_tro'] ?? '', ['Admin', 'Manager', 'Employee'], true)
                ? $assoc['vai_tro']
                : 'Employee';

            if ($vaiTro === 'Admin' && !Auth::user()->isAdmin()) {
                $vaiTro = 'Employee';
            }

            // PhongBan & ChucVu tự động cô lập theo doanh nghiệp nhờ Global Scope
            $pbId = !empty($assoc['phongban_id']) && PhongBan::where('id', $assoc['phongban_id'])->exists()
                ? (int) $assoc['phongban_id']
                : null;
            $cvId = !empty($assoc['chucvu_id']) && ChucVu::where('id', $assoc['chucvu_id'])->exists()
                ? (int) $assoc['chucvu_id']
                : null;

            $nv = new NhanVien();
            $nv->ma_nv = $maNv;
            $nv->ho_ten = $hoTen;
            $nv->email = $email;
            $nv->so_dien_thoai = $assoc['so_dien_thoai'] ?: null;
            $nv->phongban_id = $pbId;
            $nv->chucvu_id = $cvId;
            $nv->vai_tro = $vaiTro;
            $nv->trang_thai = 1;
            $nv->mat_khau = Hash::make(!empty($assoc['mat_khau']) ? $assoc['mat_khau'] : '123456');
            $nv->save();
            $imported++;
        }

        fclose($handle);

        $msg = "Đã nhập thành công {$imported} nhân viên";
        if ($skipped > 0) {
            $msg .= " (bỏ qua {$skipped} dòng trùng hoặc không hợp lệ)";
        }
        if ($quotaStopped && $tenant) {
            $msg .= ". Đã dừng sớm do chạm giới hạn {$tenant->gioi_han_nv} nhân sự của gói {$tenant->goi_cuoc}";
        }

        return redirect()->route('nhanvien.index')->with('status', $msg . '.');
    }

    public function pending(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $query = NhanVien::with(['phongban', 'chucvu'])->where('trang_thai', 2);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('ho_ten', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('ma_nv', 'like', "%{$q}%");
            });
        }

        $pendingUsers = $query->orderByDesc('id')->get();
        $phongbans = PhongBan::all();
        $chucvus = ChucVu::all();

        return view('nhanvien.pending', compact('pendingUsers', 'phongbans', 'chucvus', 'q'));
    }

    public function approve(Request $request, $id)
    {
        $nv = NhanVien::where('trang_thai', 2)->findOrFail($id);
        $tenantId = app(TenantContext::class)->id();
        $tenant = app(TenantContext::class)->tenant();

        if ($tenant && !$tenant->canAddEmployee(1)) {
            return redirect()->route('nhanvien.pending')
                ->with('error', "Doanh nghiệp đã đạt giới hạn tối đa {$tenant->gioi_han_nv} nhân sự chính thức của gói {$tenant->goi_cuoc}. Vui lòng nâng cấp gói SaaS để duyệt thêm.");
        }

        $request->validate([
            'phongban_id' => [
                'nullable',
                Rule::exists('phongban', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'chucvu_id' => [
                'nullable',
                Rule::exists('chucvu', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'vai_tro' => 'nullable|in:Admin,Manager,Employee',
        ]);

        if ($request->input('vai_tro') === 'Admin' && !Auth::user()->isAdmin()) {
            return redirect()->route('nhanvien.pending')
                ->with('error', 'Chỉ Admin mới có quyền cấp vai trò Admin.');
        }

        if ($request->filled('phongban_id')) {
            $nv->phongban_id = $request->phongban_id;
        }
        if ($request->filled('chucvu_id')) {
            $nv->chucvu_id = $request->chucvu_id;
        }
        if ($request->filled('vai_tro')) {
            $nv->vai_tro = $request->vai_tro;
        }

        $nv->trang_thai = 1;
        $nv->save();

        $companyName = $tenant ? $tenant->ten_dn : 'HappyTime QLNS';
        if ($nv->email) {
            try {
                Mail::to($nv->email)->send(new ThongBaoNhanSuMail(
                    "Tài khoản của bạn đã được phê duyệt - {$companyName}",
                    $nv->ho_ten,
                    "Chúc mừng! Tài khoản nhân viên của bạn tại {$companyName} đã được quản trị viên phê duyệt và kích hoạt.",
                    [
                        'Doanh nghiệp' => $companyName,
                        'Mã nhân viên' => $nv->ma_nv,
                        'Email đăng nhập' => $nv->email,
                        'Vai trò' => $nv->vai_tro,
                    ],
                    route('login'),
                    'Đăng nhập ngay'
                ));
            } catch (\Exception $e) {
                Log::warning('Không thể gửi email duyệt nhân viên: ' . $e->getMessage());
            }
        }

        return redirect()->route('nhanvien.pending')
            ->with('status', "Đã duyệt tài khoản {$nv->ho_ten} ({$nv->ma_nv}) vào danh sách nhân viên chính thức!");
    }

    public function reject($id)
    {
        $nv = NhanVien::where('trang_thai', 2)->findOrFail($id);

        $this->deleteUploadedFiles($nv);
        $nv->delete();

        return redirect()->route('nhanvien.pending')
            ->with('status', 'Đã từ chối và xóa hồ sơ đăng ký.');
    }

    public function myProfile()
    {
        $nv = NhanVien::with(['phongban', 'chucvu'])->findOrFail(Auth::id());
        $shiftCount = PhanCa::where('nhanvien_id', $nv->id)->count();
        $phongbans = PhongBan::active()->orderBy('ten_phongban')->get();
        $chucvus = ChucVu::orderByDesc('he_so_luong')->get();

        return view('nhanvien.profile', compact('nv', 'shiftCount', 'phongbans', 'chucvus'));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $nv = NhanVien::findOrFail(Auth::id());
        $tenantId = app(TenantContext::class)->id() ?: (int) $nv->doanhnghiep_id;

        if ($request->boolean('remove_avatar')) {
            if ($nv->anh_dai_dien && file_exists(public_path($nv->anh_dai_dien))) {
                @unlink(public_path($nv->anh_dai_dien));
            }
            $nv->anh_dai_dien = null;
            $nv->save();

            return redirect()->route('hoso.index')
                ->with('status', 'Đã xóa ảnh đại diện.')
                ->with('active_tab', 'edit');
        }

        if ($request->boolean('remove_cv')) {
            if ($nv->cv_file && file_exists(public_path($nv->cv_file))) {
                @unlink(public_path($nv->cv_file));
            }
            $nv->cv_file = null;
            $nv->save();

            return redirect()->route('hoso.index')
                ->with('status', 'Đã gỡ tệp CV đính kèm.')
                ->with('active_tab', 'edit');
        }

        if ($request->input('form_action') === 'password' || $request->filled('current_password') || $request->filled('new_password')) {
            $validator = Validator::make($request->all(), [
                'current_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ], [
                'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
                'new_password.required' => 'Vui lòng nhập mật khẩu mới.',
                'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
                'new_password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            ]);

            if ($validator->fails()) {
                return back()
                    ->withErrors($validator)
                    ->with('active_tab', 'password');
            }

            if (!Hash::check($request->current_password, $nv->mat_khau)) {
                return back()
                    ->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.'])
                    ->with('active_tab', 'password');
            }

            $nv->mat_khau = Hash::make($request->new_password);
            $nv->save();

            $nv->notify(new SystemActivityNotification(
                'Đổi mật khẩu thành công',
                'Mật khẩu đăng nhập tài khoản của bạn vừa được cập nhật an toàn.',
                'fa-key',
                'green',
                route('hoso.index')
            ));

            return redirect()->route('hoso.index')
                ->with('status', 'Đã đổi mật khẩu thành công!')
                ->with('active_tab', 'password');
        }

        $validated = $request->validated();

        $nv->ho_ten = trim($validated['ho_ten']);
        $nv->so_dien_thoai = $validated['so_dien_thoai'] ?? null;
        $nv->ngay_sinh = $validated['ngay_sinh'] ?? null;
        $nv->gioi_tinh = $validated['gioi_tinh'] ?? null;
        $nv->dia_chi = $validated['dia_chi'] ?? null;
        $nv->quoc_gia = !empty($validated['quoc_gia']) ? trim($validated['quoc_gia']) : 'Việt Nam';
        $nv->gioi_thieu = $validated['gioi_thieu'] ?? null;
        $nv->ky_nang = $validated['ky_nang'] ?? null;
        $nv->linkedin_url = $validated['linkedin_url'] ?? null;
        $nv->website_url = $validated['website_url'] ?? null;

        if (Auth::user()->isAdmin()) {
            if (!empty($validated['email'])) {
                $nv->email = trim($validated['email']);
            }
            if (array_key_exists('phongban_id', $validated)) {
                $nv->phongban_id = $validated['phongban_id'] ?: null;
            }
            if (array_key_exists('chucvu_id', $validated)) {
                $nv->chucvu_id = $validated['chucvu_id'] ?: null;
            }
        }

        $safeMaNv = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $nv->ma_nv) ?: ('NV' . $nv->id);
        $tenantPrefix = $tenantId ? ('uploads/tenants/' . $tenantId) : 'uploads';

        if ($request->hasFile('anh_dai_dien')) {
            $avatarRelDir = $tenantPrefix . '/avatars';
            $avatarDir = public_path($avatarRelDir);
            if (!is_dir($avatarDir)) {
                mkdir($avatarDir, 0775, true);
            }
            if ($nv->anh_dai_dien && file_exists(public_path($nv->anh_dai_dien))) {
                @unlink(public_path($nv->anh_dai_dien));
            }
            $file = $request->file('anh_dai_dien');
            $ext = $file->extension() ?: $file->getClientOriginalExtension();
            $filename = $safeMaNv . '_avatar_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($avatarDir, $filename);
            $nv->anh_dai_dien = $avatarRelDir . '/' . $filename;
        }

        if ($request->hasFile('cv_file')) {
            $cvRelDir = $tenantPrefix . '/cvs';
            $cvDir = public_path($cvRelDir);
            if (!is_dir($cvDir)) {
                mkdir($cvDir, 0775, true);
            }
            if ($nv->cv_file && file_exists(public_path($nv->cv_file))) {
                @unlink(public_path($nv->cv_file));
            }
            $file = $request->file('cv_file');
            $ext = $file->extension() ?: $file->getClientOriginalExtension();
            $filename = $safeMaNv . '_CV_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($cvDir, $filename);
            $nv->cv_file = $cvRelDir . '/' . $filename;
        }

        $nv->save();

        $nv->notify(new SystemActivityNotification(
            'Hồ sơ cá nhân đã cập nhật',
            "Bạn vừa cập nhật thông tin cá nhân thành công (Mức độ hoàn thiện: {$nv->profile_completion}%).",
            'fa-id-card',
            'purple',
            route('hoso.index')
        ));

        return redirect()->route('hoso.index')
            ->with('status', 'Đã lưu đầy đủ thông tin Hồ sơ cá nhân (Edit Profile) thành công!')
            ->with('active_tab', 'overview');
    }

    public function create()
    {
        $phongbans = PhongBan::all();
        $chucvus = ChucVu::all();

        return view('nhanvien.create', compact('phongbans', 'chucvus'));
    }

    public function store(Request $request)
    {
        $tenantId = app(TenantContext::class)->id();
        $tenant = app(TenantContext::class)->tenant();

        $trangThaiInput = $request->trang_thai !== null ? (int) $request->trang_thai : 1;
        if ($tenant && $trangThaiInput !== 2 && !$tenant->canAddEmployee(1)) {
            return back()->withInput()
                ->withErrors(['ma_nv' => "Doanh nghiệp đã đạt giới hạn tối đa {$tenant->gioi_han_nv} nhân sự của gói {$tenant->goi_cuoc}. Vui lòng nâng cấp gói dịch vụ."]);
        }

        $request->validate([
            'ma_nv' => [
                'required',
                'string',
                'max:20',
                Rule::unique('nhanvien', 'ma_nv')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'ho_ten' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:nhanvien,email',
            'so_dien_thoai' => 'nullable|string|max:15',
            'phongban_id' => [
                'nullable',
                Rule::exists('phongban', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'chucvu_id' => [
                'nullable',
                Rule::exists('chucvu', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'vai_tro' => 'nullable|in:Admin,Manager,Employee',
            'trang_thai' => 'nullable|in:0,1,2',
            'mat_khau' => 'required|min:6',
        ], [
            'ma_nv.unique' => 'Mã nhân viên đã tồn tại trong doanh nghiệp của bạn.',
            'email.unique' => 'Email này đã được sử dụng trên hệ thống.',
        ]);

        $vaiTro = $request->vai_tro ?: 'Employee';
        if ($vaiTro === 'Admin' && !Auth::user()->isAdmin()) {
            return back()->withInput()
                ->withErrors(['vai_tro' => 'Chỉ Admin mới có quyền tạo tài khoản Admin.']);
        }

        $nv = new NhanVien();
        $nv->ma_nv = trim($request->ma_nv);
        $nv->ho_ten = trim($request->ho_ten);
        $nv->email = trim($request->email);
        $nv->so_dien_thoai = $request->so_dien_thoai;
        $nv->phongban_id = $request->phongban_id ?: null;
        $nv->chucvu_id = $request->chucvu_id ?: null;
        $nv->vai_tro = $vaiTro;
        $nv->trang_thai = $trangThaiInput;
        $nv->mat_khau = Hash::make($request->mat_khau);
        $nv->save();

        return redirect()->route('nhanvien.index')->with('status', 'Đã thêm nhân viên thành công!');
    }

    public function show($id)
    {
        $nv = NhanVien::with(['phongban', 'chucvu'])->findOrFail($id);
        return view('nhanvien.show', compact('nv'));
    }

    public function edit($id)
    {
        $nv = NhanVien::findOrFail($id);

        if ($nv->vai_tro === 'Admin' && !Auth::user()->isAdmin()) {
            return redirect()->route('nhanvien.index')
                ->with('error', 'Bạn không có quyền chỉnh sửa tài khoản Admin.');
        }

        $phongbans = PhongBan::all();
        $chucvus = ChucVu::all();

        return view('nhanvien.edit', compact('nv', 'phongbans', 'chucvus'));
    }

    public function update(Request $request, $id)
    {
        $nv = NhanVien::findOrFail($id);
        $tenantId = app(TenantContext::class)->id();

        if ($nv->vai_tro === 'Admin' && !Auth::user()->isAdmin()) {
            return redirect()->route('nhanvien.index')
                ->with('error', 'Bạn không có quyền chỉnh sửa tài khoản Admin.');
        }

        $request->validate([
            'ma_nv' => [
                'required',
                'string',
                'max:20',
                Rule::unique('nhanvien', 'ma_nv')
                    ->where(function ($q) use ($tenantId) {
                        return $q->where('doanhnghiep_id', $tenantId);
                    })
                    ->ignore($nv->id),
            ],
            'ho_ten' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:nhanvien,email,' . $nv->id,
            'so_dien_thoai' => 'nullable|string|max:15',
            'phongban_id' => [
                'nullable',
                Rule::exists('phongban', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'chucvu_id' => [
                'nullable',
                Rule::exists('chucvu', 'id')->where(function ($q) use ($tenantId) {
                    return $q->where('doanhnghiep_id', $tenantId);
                }),
            ],
            'vai_tro' => 'nullable|in:Admin,Manager,Employee',
            'trang_thai' => 'nullable|in:0,1,2',
            'mat_khau' => 'nullable|min:6',
        ]);

        $vaiTro = $request->vai_tro ?: 'Employee';
        $trangThai = $request->trang_thai !== null ? (int) $request->trang_thai : (int) $nv->trang_thai;

        if ($vaiTro === 'Admin' && !Auth::user()->isAdmin()) {
            return back()->withInput()
                ->withErrors(['vai_tro' => 'Chỉ Admin mới có quyền cấp vai trò Admin.']);
        }

        if ((int) $nv->id === (int) Auth::id()) {
            if ($trangThai !== 1) {
                return back()->withInput()
                    ->withErrors(['trang_thai' => 'Không thể tự khóa hoặc chuyển trạng thái tài khoản đang đăng nhập.']);
            }
            if ($nv->vai_tro === 'Admin' && $vaiTro !== 'Admin') {
                return back()->withInput()
                    ->withErrors(['vai_tro' => 'Không thể tự hạ quyền Admin của chính mình.']);
            }
        }

        $nv->ma_nv = trim($request->ma_nv);
        $nv->ho_ten = trim($request->ho_ten);
        $nv->email = trim($request->email);
        $nv->so_dien_thoai = $request->so_dien_thoai;
        $nv->phongban_id = $request->phongban_id ?: null;
        $nv->chucvu_id = $request->chucvu_id ?: null;
        $nv->vai_tro = $vaiTro;
        $nv->trang_thai = $trangThai;

        if ($request->filled('mat_khau')) {
            $nv->mat_khau = Hash::make($request->mat_khau);
        }

        $nv->save();

        return redirect()->route('nhanvien.index')->with('status', 'Đã cập nhật nhân viên thành công!');
    }

    public function destroy($id)
    {
        $nv = NhanVien::findOrFail($id);

        if ((int) $nv->id === (int) Auth::id()) {
            return redirect()->route('nhanvien.index')
                ->with('error', 'Không thể tự xóa tài khoản đang đăng nhập.');
        }

        if ($nv->vai_tro === 'Admin' && !Auth::user()->isAdmin()) {
            return redirect()->route('nhanvien.index')
                ->with('error', 'Bạn không có quyền xóa tài khoản Admin.');
        }

        $this->deleteUploadedFiles($nv);
        $nv->delete();

        return redirect()->route('nhanvien.index')->with('status', 'Đã xóa nhân viên.');
    }

    private function deleteUploadedFiles(NhanVien $nv): void
    {
        if ($nv->anh_dai_dien && file_exists(public_path($nv->anh_dai_dien))) {
            @unlink(public_path($nv->anh_dai_dien));
        }
        if ($nv->cv_file && file_exists(public_path($nv->cv_file))) {
            @unlink(public_path($nv->cv_file));
        }
    }
}
