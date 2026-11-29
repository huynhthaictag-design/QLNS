@extends('layouts.guest')
@section('title', 'Đăng ký Nhân viên - HappyTime Cloud SaaS')

@section('content')
<div class="brand">
    <span class="mark"><i class="fas fa-bolt"></i></span>
    <span>HappyTime</span>
    <span class="saas-badge">CLOUD SaaS</span>
</div>

<div class="auth-mode-switch mt-3">
    <a href="{{ route('register.company') }}">
        <i class="fas fa-building me-1"></i> Tạo Doanh nghiệp
    </a>
    <a href="{{ route('register') }}" class="active">
        <i class="fas fa-user-plus me-1"></i> Gia nhập Công ty
    </a>
</div>

<h4 class="fw-bold mb-1">Đăng ký Nhân viên</h4>
<p class="muted small mb-3">Nhập <strong>Mã doanh nghiệp</strong> do phòng Nhân sự cung cấp để gửi hồ sơ gia nhập công ty.</p>

@if ($errors->any())
    <div class="alert alert-danger border-0 small" style="border-radius:12px">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold small">Mã doanh nghiệp <span class="text-danger">*</span></label>
        <input type="text" name="ma_dn" class="form-control text-uppercase fw-bold" value="{{ old('ma_dn', $prefillMaDn ?? '') }}" placeholder="VD: HAPPYTIME hoặc TECHNOVA" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold small">Họ và tên <span class="text-danger">*</span></label>
        <input type="text" name="ho_ten" class="form-control" value="{{ old('ho_ten') }}" required>
    </div>
    <div class="row g-2 mb-3">
        <div class="col-sm-7">
            <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="col-sm-5">
            <label class="form-label fw-semibold small">Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control" value="{{ old('so_dien_thoai') }}">
        </div>
    </div>
    <div class="row g-2 mb-4">
        <div class="col-sm-6">
            <label class="form-label fw-semibold small">Mật khẩu <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>
        <div class="col-sm-6">
            <label class="form-label fw-semibold small">Nhập lại mật khẩu <span class="text-danger">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
    </div>
    <button class="btn-auth" type="submit">Gửi hồ sơ gia nhập công ty</button>
</form>

<p class="text-center mt-3 mb-0 small muted">
    Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
</p>
@endsection
