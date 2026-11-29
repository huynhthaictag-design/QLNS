@extends('layouts.app')
@section('title', 'Thông tin cá nhân - Profile')

@section('styles')
<style>
    .profile-hero {
        background: radial-gradient(circle at 20% 25%, #3b1d70 0%, #1b1233 55%, #140d26 100%);
        border-radius: 22px;
        color: #fff;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(27, 18, 51, .16);
        margin-bottom: 24px;
    }
    .profile-hero-top {
        padding: 28px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .profile-hero-left {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }
    .hero-avatar-wrap {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        padding: 4px;
        background: linear-gradient(135deg, #a855f7, #6366f1);
        box-shadow: 0 0 24px rgba(168, 85, 247, .45);
        flex-shrink: 0;
    }
    .hero-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        background: #2d1f55;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        font-weight: 800;
        color: #fff;
        border: 3px solid #1b1233;
    }
    .hero-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .hero-name {
        font-size: 1.5rem;
        font-weight: 800;
        margin: 0 0 4px;
        color: #fff;
    }
    .hero-role {
        font-size: .92rem;
        color: #d8b4fe;
        margin-bottom: 10px;
        font-weight: 500;
    }
    .hero-role span { color: #9f94b8; }
    .hero-meta {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
        font-size: .82rem;
        color: #b8add0;
    }
    .hero-meta i { color: #a855f7; margin-right: 5px; }
    .hero-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .btn-hero-share {
        background: rgba(255, 255, 255, .08);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 999px;
        padding: 9px 18px;
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
    }
    .btn-hero-share:hover { background: rgba(255, 255, 255, .15); color: #fff; }
    .btn-hero-edit {
        background: linear-gradient(90deg, #9333ea, #7c3aed);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: 9px 20px;
        font-size: .85rem;
        font-weight: 700;
        box-shadow: 0 8px 20px rgba(147, 51, 234, .4);
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }
    .profile-hero-stats {
        border-top: 1px solid rgba(255, 255, 255, .08);
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: rgba(15, 10, 28, .28);
    }
    .hero-stat-item {
        padding: 16px 12px;
        text-align: center;
        border-right: 1px solid rgba(255, 255, 255, .08);
    }
    .hero-stat-item:last-child { border-right: none; }
    .hero-stat-item h4 {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 800;
        color: #fff;
    }
    .hero-stat-item span { font-size: .76rem; color: #9b93b3; }

    .profile-card {
        background: #fff;
        border-radius: 20px;
        padding: 22px 24px;
        box-shadow: 0 10px 26px rgba(90, 60, 140, .05);
        margin-bottom: 22px;
        transition: box-shadow .25s ease;
    }
    .profile-card.highlight-pulse {
        box-shadow: 0 0 0 3px rgba(124, 58, 237, .35), 0 14px 32px rgba(90, 60, 140, .12);
    }
    .profile-card-title {
        font-size: .95rem;
        font-weight: 800;
        color: #2b2440;
        margin-bottom: 14px;
    }
    .skills-wrap { display: flex; flex-wrap: wrap; gap: 8px; }
    .skill-tag {
        background: #f3eefc;
        color: #6d28d9;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: .78rem;
        font-weight: 600;
    }
    .quick-skill-chip {
        border: 1px dashed #d8b4fe;
        background: #faf7ff;
        color: #7c3aed;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: .74rem;
        font-weight: 600;
        cursor: pointer;
        transition: .15s;
    }
    .quick-skill-chip:hover {
        background: #7c3aed;
        color: #fff;
    }
    .web-list { display: flex; flex-direction: column; gap: 12px; }
    .web-item {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #4c4463;
        font-size: .85rem;
        font-weight: 500;
        word-break: break-word;
    }
    .web-item:hover { color: #7c3aed; }
    .web-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        background: #f3eefc;
        color: #7c3aed;
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; flex-shrink: 0;
    }
    .profile-tabs {
        background: #f3eefc;
        padding: 5px;
        border-radius: 999px;
        display: inline-flex;
        gap: 4px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .profile-tab-btn {
        border: none;
        background: transparent;
        color: #6b647c;
        font-weight: 600;
        font-size: .84rem;
        padding: 7px 18px;
        border-radius: 999px;
        cursor: pointer;
        transition: .2s;
    }
    .profile-tab-btn.active {
        background: #fff;
        color: #7c3aed;
        box-shadow: 0 4px 12px rgba(90, 60, 140, .08);
    }
    .photo-upload-box {
        border: 1.5px dashed #e2d8f3;
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 22px;
        background: #fcfbff;
        flex-wrap: wrap;
    }
    .photo-preview {
        width: 68px; height: 68px;
        border-radius: 50%;
        overflow: hidden;
        background: linear-gradient(135deg, #60a5fa, #7c3aed);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.25rem; flex-shrink: 0;
    }
    .photo-preview img { width: 100%; height: 100%; object-fit: cover; }
    .btn-upload-pill {
        border: 1px solid #e2d8f3;
        background: #fff;
        color: #3b3354;
        border-radius: 999px;
        padding: 6px 16px;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px;
        transition: .15s;
    }
    .btn-upload-pill:hover { border-color: #7c3aed; color: #7c3aed; }
    .btn-remove-pill {
        border: 1px solid #fecdd3;
        background: #fff;
        color: #e11d48;
        border-radius: 999px;
        padding: 6px 16px;
        font-size: .8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex; align-items: center; gap: 6px;
        transition: .15s;
    }
    .btn-remove-pill:hover { background: #ffe4e6; }
    .profile-label {
        font-size: .82rem;
        font-weight: 700;
        color: #2b2440;
        margin-bottom: 6px;
        display: block;
    }
    .profile-input {
        border: 1px solid #eae3f5;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: .88rem;
        color: #2b2440;
        background: #fff;
        width: 100%;
        transition: .2s;
    }
    .profile-input:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
    }
    .profile-input[readonly] {
        background: #f8f5fd;
        color: #7c7394;
    }
    @media (max-width: 768px) {
        .profile-hero-stats { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection

@section('content')
@if((int) $nv->trang_thai === 2)
    <div class="alert alert-warning border-0 shadow-sm mb-3" style="border-radius:14px">
        <i class="fas fa-hourglass-half me-2"></i>
        <strong>Tài khoản đang chờ Admin phê duyệt:</strong> Vui lòng hoàn thiện hồ sơ, tải lên <strong>Ảnh đại diện</strong> và <strong>File CV</strong> bên dưới để Quản trị viên xét duyệt.
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius:14px">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- BANNER HERO TRÊN CÙNG --}}
<div class="profile-hero">
    <div class="profile-hero-top">
        <div class="profile-hero-left">
            <div class="hero-avatar-wrap">
                <div class="hero-avatar-inner">
                    @if($nv->anh_dai_dien)
                        <img id="heroAvatarImg" src="{{ asset($nv->anh_dai_dien) }}" alt="{{ $nv->ho_ten }}">
                    @else
                        <span id="heroAvatarInitials">{{ $nv->initials() }}</span>
                        <img id="heroAvatarImg" src="" alt="{{ $nv->ho_ten }}" style="display:none">
                    @endif
                </div>
            </div>
            <div>
                <h3 class="hero-name">{{ $nv->ho_ten }}</h3>
                <div class="hero-role">
                    {{ $nv->chucvu ? $nv->chucvu->ten_chucvu : 'Nhân viên / Ứng viên' }}
                    <span>&bull; {{ $nv->phongban ? $nv->phongban->ten_phongban : ($currentTenant->ten_dn ?? 'Chưa phân phòng ban') }}</span>
                </div>
                <div class="hero-meta">
                    <span><i class="fas fa-building"></i> {{ $currentTenant->ten_dn ?? 'HappyTime SaaS' }}</span>
                    @if($nv->dia_chi)
                        <span><i class="fas fa-location-dot"></i> {{ $nv->dia_chi }}</span>
                    @endif
                    <span><i class="far fa-envelope"></i> {{ $nv->email }}</span>
                    <span><i class="far fa-calendar"></i> Member since {{ $nv->created_at ? $nv->created_at->format('Y') : date('Y') }}</span>
                </div>
            </div>
        </div>

        <div class="hero-actions">
            @if($nv->cv_file)
                <a href="{{ asset($nv->cv_file) }}" target="_blank" class="btn-hero-share">
                    <i class="fas fa-file-pdf"></i> Xem CV
                </a>
            @else
                <span class="btn-hero-share">
                    <i class="fas fa-id-badge"></i> {{ $nv->ma_nv }}
                </span>
            @endif
            <button type="button" class="btn-hero-edit" onclick="jumpToEditProfile()">
                <i class="fas fa-pen"></i> Edit Profile
            </button>
        </div>
    </div>

    <div class="profile-hero-stats">
        <div class="hero-stat-item">
            <h4>{{ $shiftCount ?? 0 }}</h4>
            <span>Ca làm việc</span>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $nv->chucvu ? number_format($nv->chucvu->he_so_luong, 1) : '1.0' }}</h4>
            <span>Hệ số lương</span>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $nv->roleLabel() }}</h4>
            <span>Vai trò</span>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $nv->profile_completion }}%</h4>
            <span>Hoàn thiện hồ sơ</span>
        </div>
    </div>
</div>

{{-- BỐ CỤC 2 CỘT --}}
<div class="row g-4">
    {{-- CỘT TRÁI --}}
    <div class="col-lg-4">
        {{-- THẺ TIẾN ĐỘ HOÀN THIỆN HỒ SƠ --}}
        <div class="profile-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="profile-card-title mb-0">Mức độ hoàn thiện</div>
                <span class="badge rounded-pill {{ $nv->profile_completion >= 80 ? 'text-bg-success' : 'text-bg-primary' }}">
                    {{ $nv->profile_completion }}%
                </span>
            </div>
            <div class="progress mb-2" style="height:8px;border-radius:999px;background:#f3eefc;">
                <div class="progress-bar" style="width:{{ $nv->profile_completion }}%;background:linear-gradient(90deg,#8b5cf6,#ec4899);border-radius:999px;"></div>
            </div>
            <div class="muted" style="font-size:.78rem;">
                @if($nv->profile_completion >= 100)
                    <i class="fas fa-circle-check text-success me-1"></i> Hồ sơ cá nhân của bạn đã hoàn thiện 100%!
                @else
                    Bổ sung đầy đủ Ảnh đại diện, CV, Giới thiệu, Kỹ năng và Ngày sinh để đạt 100%.
                @endif
            </div>
        </div>

        {{-- KỸ NĂNG & CV --}}
        <div class="profile-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="profile-card-title mb-0">Skills &amp; Chuyên môn</div>
                <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none" style="font-size:.78rem;color:#7c3aed;" onclick="jumpToEditProfile('inputKyNang')">
                    <i class="fas fa-pen me-1"></i>Sửa
                </button>
            </div>
            <div class="skills-wrap">
                @foreach($nv->skills_list as $skill)
                    <span class="skill-tag">{{ $skill }}</span>
                @endforeach
            </div>

            <hr class="my-3" style="border-color:#f1ecf8">
            <div class="profile-card-title mb-2">Hồ sơ CV đính kèm</div>
            @if($nv->cv_file)
                <div class="d-flex align-items-center justify-content-between p-2 rounded-3" style="background:#f8f5fd;border:1px solid #eee7f8">
                    <div class="d-flex align-items-center gap-2 text-truncate">
                        <i class="fas fa-file-lines text-primary"></i>
                        <span class="small fw-semibold text-truncate">{{ basename($nv->cv_file) }}</span>
                    </div>
                    <a href="{{ asset($nv->cv_file) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3" style="background:#7c3aed;border:none;font-size:.75rem">
                        Mở xem
                    </a>
                </div>
            @else
                <div class="small text-muted">Chưa tải lên tệp CV nào.</div>
            @endif
        </div>

        {{-- LIÊN HỆ & LIÊN KẾT MẠNG XÃ HỘI --}}
        <div class="profile-card">
            <div class="profile-card-title">Liên hệ &amp; Trực tuyến</div>
            <div class="web-list">
                <a href="mailto:{{ $nv->email }}" class="web-item">
                    <span class="web-icon"><i class="far fa-envelope"></i></span>
                    <span>{{ $nv->email }}</span>
                </a>
                <div class="web-item">
                    <span class="web-icon"><i class="fas fa-phone"></i></span>
                    <span>{{ $nv->so_dien_thoai ?: 'Chưa cập nhật số điện thoại' }}</span>
                </div>
                <div class="web-item">
                    <span class="web-icon"><i class="fas fa-cake-candles"></i></span>
                    <span>
                        {{ $nv->ngay_sinh ? $nv->ngay_sinh->format('d/m/Y') : 'Chưa cập nhật ngày sinh' }}
                        · {{ $nv->gioi_tinh_label }}
                    </span>
                </div>
                <div class="web-item">
                    <span class="web-icon"><i class="fas fa-location-dot"></i></span>
                    <span>{{ $nv->dia_chi ? ($nv->dia_chi . ', ' . ($nv->quoc_gia ?: 'Việt Nam')) : 'Chưa cập nhật địa chỉ' }}</span>
                </div>
                @if($nv->linkedin_url)
                    <a href="{{ $nv->linkedin_url }}" target="_blank" rel="noopener" class="web-item">
                        <span class="web-icon"><i class="fab fa-linkedin-in"></i></span>
                        <span class="text-truncate">{{ $nv->linkedin_url }}</span>
                    </a>
                @endif
                @if($nv->website_url)
                    <a href="{{ $nv->website_url }}" target="_blank" rel="noopener" class="web-item">
                        <span class="web-icon"><i class="fas fa-globe"></i></span>
                        <span class="text-truncate">{{ $nv->website_url }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- CỘT PHẢI: OVERVIEW / EDIT PROFILE / PASSWORD --}}
    <div class="col-lg-8">
        <div class="profile-card" id="profileWorkspaceCard">
            <div class="profile-tabs">
                <button type="button" class="profile-tab-btn" id="tabBtn-overview" onclick="switchTab('overview')">
                    <i class="fas fa-id-card-clip me-1"></i> Overview
                </button>
                <button type="button" class="profile-tab-btn active" id="tabBtn-edit" onclick="switchTab('edit')">
                    <i class="fas fa-user-pen me-1"></i> Edit Profile
                </button>
                <button type="button" class="profile-tab-btn" id="tabBtn-password" onclick="switchTab('password')">
                    <i class="fas fa-lock me-1"></i> Đổi mật khẩu
                </button>
            </div>

            {{-- TAB 1: OVERVIEW --}}
            <div id="tabPane-overview" style="display:none">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Giới thiệu bản thân (About)</h6>
                    <button type="button" class="btn btn-sm btn-light rounded-pill fw-semibold" onclick="jumpToEditProfile()">
                        <i class="fas fa-pen me-1 text-primary"></i> Chỉnh sửa hồ sơ
                    </button>
                </div>
                <div class="p-3 rounded-3 mb-4" style="background:#faf8ff;border:1px solid #eee7f8;">
                    <p class="mb-0 small" style="line-height:1.65;color:#3f3759;">
                        {{ $nv->gioi_thieu ?: ('Nhân sự ' . $nv->ho_ten . ' (' . $nv->ma_nv . ') đang công tác tại ' . ($currentTenant->ten_dn ?? 'doanh nghiệp') . '. Nhấn Chỉnh sửa hồ sơ để cập nhật lời giới thiệu bản thân.') }}
                    </p>
                </div>

                <h6 class="fw-bold mb-3">Thông tin chi tiết</h6>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Họ và tên</div>
                            <div class="fw-bold">{{ $nv->ho_ten }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Mã nhân viên</div>
                            <div class="fw-bold">{{ $nv->ma_nv }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Email công việc</div>
                            <div class="fw-bold">{{ $nv->email }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Số điện thoại</div>
                            <div class="fw-bold">{{ $nv->so_dien_thoai ?: 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Ngày sinh &amp; Giới tính</div>
                            <div class="fw-bold">
                                {{ $nv->ngay_sinh ? $nv->ngay_sinh->format('d/m/Y') : '—' }} · {{ $nv->gioi_tinh_label }}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Địa chỉ</div>
                            <div class="fw-bold">{{ $nv->dia_chi ? ($nv->dia_chi . ', ' . ($nv->quoc_gia ?: 'Việt Nam')) : 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Phòng ban</div>
                            <div class="fw-bold">{{ $nv->phongban ? $nv->phongban->ten_phongban : 'Chưa xếp phòng' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8f5fd">
                            <div class="small text-muted">Chức vụ</div>
                            <div class="fw-bold">{{ $nv->chucvu ? $nv->chucvu->ten_chucvu : 'Chưa phân chức vụ' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: EDIT PROFILE HOÀN CHỈNH --}}
            <div id="tabPane-edit">
                <form action="{{ route('hoso.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- UPLOAD ẢNH ĐẠI DIỆN --}}
                    <div class="photo-upload-box">
                        <div class="photo-preview">
                            @if($nv->anh_dai_dien)
                                <img id="formAvatarImg" src="{{ asset($nv->anh_dai_dien) }}" alt="{{ $nv->ho_ten }}">
                            @else
                                <span id="formAvatarInitials">{{ $nv->initials() }}</span>
                                <img id="formAvatarImg" src="" alt="{{ $nv->ho_ten }}" style="display:none">
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold" style="font-size:.92rem">Ảnh đại diện (Profile Photo)</div>
                            <div class="text-muted" style="font-size:.78rem;margin-bottom:10px">
                                Hỗ trợ PNG, JPG hoặc WEBP, khuyến nghị ảnh vuông tối thiểu 400x400px (tối đa 4MB).
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <label for="avatarInput" class="btn-upload-pill">
                                    <i class="fas fa-arrow-up-from-bracket"></i> Chọn ảnh mới
                                </label>
                                <input type="file" id="avatarInput" name="anh_dai_dien" accept="image/*" class="d-none" onchange="previewSelectedAvatar(this)">

                                @if($nv->anh_dai_dien)
                                    <button type="submit" name="remove_avatar" value="1" formnovalidate class="btn-remove-pill" onclick="return confirm('Xóa ảnh đại diện hiện tại?')">
                                        <i class="far fa-trash-can"></i> Xóa ảnh
                                    </button>
                                @endif
                                <span id="selectedAvatarName" class="small text-success fw-semibold ms-1"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- HỌ TÊN & SỐ ĐIỆN THOẠI --}}
                        <div class="col-md-6">
                            <label class="profile-label">Họ và tên (Full Name) <span class="text-danger">*</span></label>
                            <input type="text" id="inputHoTen" name="ho_ten" value="{{ old('ho_ten', $nv->ho_ten) }}" class="profile-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Số điện thoại (Phone)</label>
                            <input type="text" name="so_dien_thoai" value="{{ old('so_dien_thoai', $nv->so_dien_thoai) }}" class="profile-input" placeholder="VD: 0909123456">
                        </div>

                        {{-- NGÀY SINH & GIỚI TÍNH --}}
                        <div class="col-md-6">
                            <label class="profile-label">Ngày sinh (Date of Birth)</label>
                            <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $nv->ngay_sinh ? $nv->ngay_sinh->format('Y-m-d') : '') }}" class="profile-input">
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Giới tính (Gender)</label>
                            @php $gt = old('gioi_tinh', $nv->gioi_tinh ?? ''); @endphp
                            <select name="gioi_tinh" class="profile-input">
                                <option value="">-- Chọn giới tính --</option>
                                <option value="Nam" {{ $gt === 'Nam' ? 'selected' : '' }}>Nam</option>
                                <option value="Nu" {{ $gt === 'Nu' ? 'selected' : '' }}>Nữ</option>
                                <option value="Khac" {{ $gt === 'Khac' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>

                        {{-- PHÒNG BAN & CHỨC VỤ (Admin được chỉnh trực tiếp, NV xem readonly) --}}
                        @if(auth()->user()->isAdmin())
                            <div class="col-md-6">
                                <label class="profile-label">Phòng ban (Department)</label>
                                <select name="phongban_id" class="profile-input">
                                    <option value="">-- Chọn phòng ban --</option>
                                    @foreach($phongbans ?? [] as $pb)
                                        <option value="{{ $pb->id }}" {{ (string) old('phongban_id', $nv->phongban_id) === (string) $pb->id ? 'selected' : '' }}>
                                            {{ $pb->ten_phongban }} ({{ $pb->ma_phongban }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Chức vụ (Job Title)</label>
                                <select name="chucvu_id" class="profile-input">
                                    <option value="">-- Chọn chức vụ --</option>
                                    @foreach($chucvus ?? [] as $cv)
                                        <option value="{{ $cv->id }}" {{ (string) old('chucvu_id', $nv->chucvu_id) === (string) $cv->id ? 'selected' : '' }}>
                                            {{ $cv->ten_chucvu }} (Hệ số x{{ number_format($cv->he_so_luong, 1) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label class="profile-label">Phòng ban (Department)</label>
                                <input type="text" value="{{ $nv->phongban ? $nv->phongban->ten_phongban : 'Chưa phân phòng ban' }}" class="profile-input" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="profile-label">Chức vụ (Job Title)</label>
                                <input type="text" value="{{ $nv->chucvu ? $nv->chucvu->ten_chucvu : ('Nhân viên (' . $nv->roleLabel() . ')') }}" class="profile-input" readonly>
                            </div>
                        @endif

                        {{-- GIỚI THIỆU BẢN THÂN (ABOUT) --}}
                        <div class="col-12">
                            <label class="profile-label">Giới thiệu bản thân (About / Bio)</label>
                            <textarea name="gioi_thieu" rows="3" class="profile-input" placeholder="Giới thiệu ngắn gọn về kinh nghiệm, mục tiêu công việc và thế mạnh chuyên môn của bạn...">{{ old('gioi_thieu', $nv->gioi_thieu) }}</textarea>
                        </div>

                        {{-- KỸ NĂNG CHUYÊN MÔN --}}
                        <div class="col-12">
                            <label class="profile-label">Kỹ năng chuyên môn (Skills — phân cách bằng dấu phẩy)</label>
                            <input type="text" id="inputKyNang" name="ky_nang" value="{{ old('ky_nang', $nv->ky_nang) }}" class="profile-input" placeholder="VD: Laravel, PHP, MySQL, Quản trị nhân sự, Giao tiếp">
                            <div class="d-flex align-items-center gap-1 flex-wrap mt-2">
                                <span class="muted me-1" style="font-size:.74rem;">Thêm nhanh:</span>
                                @foreach(['Laravel', 'PHP', 'MySQL', 'Excel', 'Quản lý dự án', 'Giao tiếp', 'Làm việc nhóm'] as $suggested)
                                    <button type="button" class="quick-skill-chip" onclick="appendSkill('{{ $suggested }}')">+ {{ $suggested }}</button>
                                @endforeach
                            </div>
                        </div>

                        {{-- ĐỊA CHỈ & QUỐC GIA --}}
                        <div class="col-md-8">
                            <label class="profile-label">Địa chỉ liên hệ (Address)</label>
                            <input type="text" name="dia_chi" value="{{ old('dia_chi', $nv->dia_chi) }}" class="profile-input" placeholder="VD: Số 18 Ung Văn Khiêm, Long Xuyên, An Giang">
                        </div>
                        <div class="col-md-4">
                            <label class="profile-label">Quốc gia (Country)</label>
                            <input type="text" name="quoc_gia" value="{{ old('quoc_gia', $nv->quoc_gia ?: 'Việt Nam') }}" class="profile-input">
                        </div>

                        {{-- EMAIL & LIÊN KẾT MẠNG XÃ HỘI --}}
                        <div class="col-md-6">
                            <label class="profile-label">Email tài khoản</label>
                            <input type="email" name="email" value="{{ old('email', $nv->email) }}" class="profile-input" {{ auth()->user()->isAdmin() ? '' : 'readonly' }}>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">LinkedIn URL</label>
                            <input type="text" name="linkedin_url" value="{{ old('linkedin_url', $nv->linkedin_url) }}" class="profile-input" placeholder="linkedin.com/in/username">
                        </div>

                        <div class="col-md-12">
                            <label class="profile-label">Website / Portfolio / GitHub cá nhân</label>
                            <input type="text" name="website_url" value="{{ old('website_url', $nv->website_url) }}" class="profile-input" placeholder="github.com/username hoặc portfolio.vn">
                        </div>

                        {{-- CV / RESUME --}}
                        <div class="col-12">
                            <label class="profile-label">CV / Resume đính kèm (PDF, DOC, DOCX, Ảnh - Tối đa 10MB)</label>
                            <input type="file" name="cv_file" accept=".pdf,.doc,.docx,image/*" class="profile-input">
                            @if($nv->cv_file)
                                <div class="mt-2 d-flex align-items-center justify-content-between flex-wrap gap-2 p-2 px-3 rounded-3" style="background:#f8f5fd;">
                                    <div class="small">
                                        <i class="fas fa-check-circle text-success me-1"></i>
                                        Tệp hiện tại: <a href="{{ asset($nv->cv_file) }}" target="_blank" class="fw-semibold text-decoration-none">{{ basename($nv->cv_file) }}</a>
                                    </div>
                                    <button type="submit" name="remove_cv" value="1" formnovalidate class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2" style="font-size:.75rem;" onclick="return confirm('Xóa tệp CV đính kèm hiện tại?')">
                                        <i class="far fa-trash-can me-1"></i> Xóa CV
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="muted small"><i class="fas fa-shield-halved text-primary me-1"></i>Dữ liệu được xác thực qua FormRequest &amp; lưu cô lập theo doanh nghiệp</span>
                        <button type="submit" class="btn-create border-0 px-4 py-2">
                            <i class="fas fa-floppy-disk me-1"></i> Lưu thay đổi (Save Changes)
                        </button>
                    </div>
                </form>
            </div>

            {{-- TAB 3: PASSWORD --}}
            <div id="tabPane-password" style="display:none">
                <form action="{{ route('hoso.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_action" value="password">

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="profile-label">Mật khẩu hiện tại</label>
                            <input type="password" name="current_password" class="profile-input" placeholder="Nhập mật khẩu hiện tại..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Mật khẩu mới</label>
                            <input type="password" name="new_password" class="profile-input" placeholder="Tối thiểu 6 ký tự..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="profile-label">Xác nhận mật khẩu mới</label>
                            <input type="password" name="new_password_confirmation" class="profile-input" placeholder="Nhập lại mật khẩu mới..." required>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn-create border-0 px-4 py-2">
                            <i class="fas fa-key me-1"></i> Cập nhật mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var activeTab = @json(session('active_tab', $errors->any() ? 'edit' : 'edit'));
        if (['overview', 'edit', 'password'].includes(activeTab)) {
            switchTab(activeTab);
        }
    });

    function switchTab(tabName) {
        ['overview', 'edit', 'password'].forEach(function(name) {
            document.getElementById('tabPane-' + name).style.display = (name === tabName) ? 'block' : 'none';
            document.getElementById('tabBtn-' + name).classList.toggle('active', name === tabName);
        });
    }

    function jumpToEditProfile(focusId) {
        switchTab('edit');
        var card = document.getElementById('profileWorkspaceCard');
        if (card) {
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
            card.classList.add('highlight-pulse');
            setTimeout(function() { card.classList.remove('highlight-pulse'); }, 1200);
        }
        var target = document.getElementById(focusId || 'inputHoTen');
        if (target) {
            setTimeout(function() { target.focus(); }, 300);
        }
    }

    function appendSkill(skillName) {
        var input = document.getElementById('inputKyNang');
        if (!input) return;
        var current = input.value.split(',').map(function(s) { return s.trim(); }).filter(Boolean);
        var exists = current.some(function(s) { return s.toLowerCase() === skillName.toLowerCase(); });
        if (!exists) {
            current.push(skillName);
            input.value = current.join(', ');
        }
        input.focus();
    }

    function previewSelectedAvatar(input) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            document.getElementById('selectedAvatarName').textContent = 'Đã chọn: ' + file.name;
            var reader = new FileReader();
            reader.onload = function(e) {
                var formImg = document.getElementById('formAvatarImg');
                var heroImg = document.getElementById('heroAvatarImg');
                var formInit = document.getElementById('formAvatarInitials');
                var heroInit = document.getElementById('heroAvatarInitials');

                if (formImg) { formImg.src = e.target.result; formImg.style.display = 'block'; }
                if (heroImg) { heroImg.src = e.target.result; heroImg.style.display = 'block'; }
                if (formInit) { formInit.style.display = 'none'; }
                if (heroInit) { heroInit.style.display = 'none'; }
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
