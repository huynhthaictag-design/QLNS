@extends('layouts.guest')
@section('title', 'Đăng nhập - HappyTime Cloud SaaS')

@section('content')
<div class="brand">
    <span class="mark"><i class="fas fa-bolt"></i></span>
    <span>HappyTime</span>
    <span class="saas-badge">CLOUD SaaS</span>
</div>
<h3 class="fw-bold mb-1">Đăng nhập hệ thống</h3>
<p class="muted small mb-4">Nền tảng Quản lý Nhân sự &amp; Phân ca đa doanh nghiệp (Multi-tenant).</p>

@if ($errors->any())
    <div class="alert alert-danger border-0 small" style="border-radius:12px">{{ $errors->first() }}</div>
@endif
@if (session('status'))
    <div class="alert alert-success border-0 small" style="border-radius:12px">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label fw-semibold small">Email tài khoản</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@company.vn" required autofocus>
    </div>
    <div class="mb-4">
        <label class="form-label fw-semibold small">Mật khẩu</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>
    <button class="btn-auth" type="submit">
        <i class="fas fa-right-to-bracket me-1"></i> Đăng nhập
    </button>
</form>

<hr class="my-4" style="border-color:#eee7f8">

<div class="d-grid gap-2">
    <a href="{{ route('register.company') }}" class="btn btn-outline-primary rounded-pill py-2 fw-bold" style="border-color:#d8b4fe;color:#6d28d9;font-size:.86rem;">
        <i class="fas fa-building-circle-check me-1"></i> Đăng ký Doanh nghiệp mới (Dùng thử SaaS)
    </a>
    <div class="text-center mt-1 small muted">
        Bạn là nhân viên ứng tuyển? <a href="{{ route('register') }}">Đăng ký theo Mã công ty</a>
    </div>
</div>
@endsection
