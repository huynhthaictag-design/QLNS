@extends('layouts.guest')
@section('title', 'Đăng ký Doanh nghiệp mới - HappyTime SaaS')
@section('card_width', '640px')

@section('content')
<div class="brand">
    <span class="mark"><i class="fas fa-bolt"></i></span>
    <span>HappyTime</span>
    <span class="saas-badge">MULTI-TENANT SaaS</span>
</div>

<div class="auth-mode-switch mt-3">
    <a href="{{ route('register.company') }}" class="active">
        <i class="fas fa-building me-1"></i> Tạo Doanh nghiệp
    </a>
    <a href="{{ route('register') }}">
        <i class="fas fa-user-plus me-1"></i> Gia nhập Công ty
    </a>
</div>

<h4 class="fw-bold mb-1">Khởi tạo Không gian Doanh nghiệp</h4>
<p class="muted small mb-3">
    Hệ thống tự động khởi tạo không gian dữ liệu độc lập, danh mục Phòng ban, Chức vụ, Ca làm việc và tài khoản Quản trị viên (Admin) cho công ty của bạn.
</p>

@if ($errors->any())
    <div class="alert alert-danger border-0 small" style="border-radius:12px">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.company.store') }}">
    @csrf
    <div class="p-3 rounded-4 mb-3" style="background:#f8f5fd;border:1px solid #ede5fa;">
        <div class="fw-bold small text-uppercase mb-2" style="color:#6d28d9;letter-spacing:.05em;">
            <i class="fas fa-building me-1"></i> 1. Thông tin Doanh nghiệp
        </div>
        <div class="row g-2">
            <div class="col-md-7">
                <label class="form-label fw-semibold small mb-1">Tên công ty / Tổ chức <span class="text-danger">*</span></label>
                <input type="text" name="ten_dn" class="form-control bg-white" value="{{ old('ten_dn') }}" placeholder="VD: Công ty TNHH Phần mềm ABC" required>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold small mb-1">Mã công ty (Workspace ID)</label>
                <input type="text" name="ma_dn" class="form-control bg-white text-uppercase" value="{{ old('ma_dn') }}" placeholder="Tự tạo nếu để trống">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Mã số thuế</label>
                <input type="text" name="mst" class="form-control bg-white" value="{{ old('mst') }}" placeholder="010xxxxxxx">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Gói dịch vụ SaaS</label>
                <select name="goi_cuoc" class="form-select bg-white">
                    @foreach($plans as $key => $p)
                        <option value="{{ $key }}" {{ old('goi_cuoc', 'Starter') === $key ? 'selected' : '' }}>
                            {{ $p['label'] }} (Tối đa {{ $p['limit'] }} NV)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small mb-1">Địa chỉ / Tỉnh thành</label>
                <input type="text" name="dia_chi" class="form-control bg-white" value="{{ old('dia_chi') }}" placeholder="TP.HCM / Hà Nội...">
            </div>
        </div>
    </div>

    <div class="p-3 rounded-4 mb-4" style="background:#fcfbff;border:1px solid #ede5fa;">
        <div class="fw-bold small text-uppercase mb-2" style="color:#6d28d9;letter-spacing:.05em;">
            <i class="fas fa-user-shield me-1"></i> 2. Tài khoản Quản trị viên Công ty (Owner)
        </div>
        <div class="row g-2">
            <div class="col-md-6">
                <label class="form-label fw-semibold small mb-1">Họ và tên người đại diện <span class="text-danger">*</span></label>
                <input type="text" name="ho_ten" class="form-control bg-white" value="{{ old('ho_ten') }}" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small mb-1">Số điện thoại liên hệ</label>
                <input type="text" name="so_dien_thoai" class="form-control bg-white" value="{{ old('so_dien_thoai') }}" placeholder="09xxxxxxxx">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold small mb-1">Email đăng nhập Admin <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control bg-white" value="{{ old('email') }}" placeholder="ceo@tencongty.vn" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small mb-1">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control bg-white" required minlength="6">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small mb-1">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control bg-white" required>
            </div>
        </div>
    </div>

    <button class="btn-auth" type="submit">
        <i class="fas fa-rocket me-1"></i> Khởi tạo Doanh nghiệp &amp; Bắt đầu sử dụng
    </button>
</form>

<p class="text-center mt-3 mb-0 small muted">
    Đã có tài khoản doanh nghiệp? <a href="{{ route('login') }}">Đăng nhập ngay</a>
</p>
@endsection
