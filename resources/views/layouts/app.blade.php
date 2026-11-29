<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản lý nhân viên') - HappyTime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar: #1b1233;
            --sidebar-hover: rgba(255,255,255,.06);
            --sidebar-active: #2d1f55;
            --accent: #7c3aed;
            --accent-2: #8b5cf6;
            --page-bg: #f3eefc;
            --text-muted: #8b8499;
        }
        * { box-sizing: border-box; }
        body {
            background: var(--page-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: #2b2440;
            min-height: 100vh;
        }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 256px;
            background: linear-gradient(180deg, #1b1233 0%, #160e2c 100%);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 22px 22px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 800;
            font-size: 1.15rem;
            text-decoration: none;
        }
        .sidebar-logo .mark {
            width: 32px; height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            display: flex; align-items: center; justify-content: center;
        }
        .menu-label {
            padding: 18px 22px 8px;
            font-size: .68rem;
            letter-spacing: .12em;
            color: #7c7394;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #c5bdd8;
            padding: 9px 18px;
            margin: 2px 10px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: .9rem;
            font-weight: 500;
            transition: background .15s ease, color .15s ease;
        }
        .sidebar .nav-link i { width: 18px; text-align: center; }
        .sidebar .nav-link:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: inset 3px 0 0 var(--accent-2);
        }
        .sidebar .subnav { padding-left: 8px; }
        .sidebar .subnav .nav-link {
            font-size: .84rem;
            padding: 7px 16px 7px 42px;
            color: #9b93b3;
        }
        .sidebar .subnav .nav-link.active {
            background: #6d3ce8;
            color: #fff;
            box-shadow: none;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
        }
        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.06);
            border-radius: 14px;
            padding: 10px 12px;
            color: #fff;
        }
        .user-chip .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #60a5fa, #7c3aed);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem;
            flex-shrink: 0;
        }
        .main-wrap { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 28px 8px;
            gap: 16px;
        }
        .top-search {
            flex: 1;
            max-width: 520px;
            position: relative;
        }
        .top-search input {
            width: 100%;
            border: none;
            background: #fff;
            border-radius: 999px;
            padding: 10px 16px 10px 42px;
            box-shadow: 0 6px 18px rgba(90, 60, 140, .06);
            font-size: .9rem;
        }
        .top-search i {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: #9aa0b5;
        }
        .top-actions { display: flex; align-items: center; gap: 10px; }
        .icon-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            border: none;
            background: #fff;
            color: #5b5470;
            box-shadow: 0 6px 16px rgba(90, 60, 140, .07);
            display: inline-flex; align-items: center; justify-content: center;
            position: relative;
            text-decoration: none;
        }
        .btn-create {
            background: linear-gradient(90deg, #8b5cf6, #7c3aed);
            color: #fff !important;
            border: none;
            border-radius: 999px;
            padding: 10px 18px;
            font-weight: 700;
            font-size: .88rem;
            box-shadow: 0 8px 18px rgba(124, 58, 237, .28);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-create:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(124, 58, 237, .36);
        }
        .page-body { padding: 8px 28px 32px; }
        .stat-card {
            background: #fff;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 10px 24px rgba(90, 60, 140, .05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }
        .stat-left { display: flex; align-items: center; gap: 14px; }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .stat-icon.purple { background: #efe7ff; color: #7c3aed; }
        .stat-icon.green { background: #e7f8ef; color: #16a34a; }
        .stat-icon.amber { background: #fff4d6; color: #d97706; }
        .stat-icon.pink { background: #ffe4ea; color: #e11d48; }
        .stat-card h3 { margin: 0; font-weight: 800; font-size: 1.45rem; }
        .stat-card .label { color: #8b8499; font-size: .84rem; }
        .trend {
            font-size: .76rem;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 999px;
            white-space: nowrap;
        }
        .trend.up { background: #e7f8ef; color: #16a34a; }
        .trend.down { background: #ffe4ea; color: #e11d48; }
        .panel {
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(90, 60, 140, .06);
            overflow: hidden;
        }
        .panel-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px 8px;
            flex-wrap: wrap;
        }
        .status-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
        .status-tabs a {
            text-decoration: none;
            color: #6b647c;
            font-weight: 600;
            font-size: .86rem;
            padding: 8px 14px;
            border-radius: 999px;
        }
        .status-tabs a.active {
            background: #7c3aed;
            color: #fff;
        }
        .status-tabs .count {
            font-size: .75rem;
            opacity: .85;
            margin-left: 4px;
        }
        .toolbar-right { display: flex; gap: 8px; align-items: center; }
        .search-users { position: relative; }
        .search-users input {
            border: 1px solid #eee7f8;
            background: #f8f5fd;
            border-radius: 999px;
            padding: 8px 14px 8px 36px;
            font-size: .86rem;
            min-width: 200px;
        }
        .search-users i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: #9aa0b5; font-size: .8rem;
        }
        .btn-filter {
            border: 1px solid #eee7f8;
            background: #fff;
            border-radius: 999px;
            padding: 8px 14px;
            font-size: .85rem;
            font-weight: 600;
            color: #5b5470;
        }
        .users-table { margin: 0; }
        .users-table thead th {
            font-size: .72rem;
            letter-spacing: .06em;
            color: #9aa0b5;
            font-weight: 700;
            border-bottom: 1px solid #f1ecf8;
            background: #fff;
            padding: 12px 14px;
        }
        .users-table tbody td {
            padding: 14px;
            border-color: #f6f2fb;
            vertical-align: middle;
        }
        .users-table tbody tr:hover { background: #fbf9ff; }
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .avatar-circle {
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: .85rem; flex-shrink: 0;
            overflow: hidden;
        }
        .user-name { font-weight: 700; font-size: .92rem; margin: 0; color: #2b2440; }
        .user-mail { color: #9aa0b5; font-size: .78rem; }
        .role-pill, .status-pill {
            display: inline-flex; align-items: center; gap: 6px;
            border-radius: 999px; padding: 4px 10px;
            font-size: .75rem; font-weight: 700;
        }
        .role-admin { background: #ffe4ea; color: #e11d48; }
        .role-manager { background: #fff4d6; color: #d97706; }
        .role-user { background: #e0f4ff; color: #0284c7; }
        .status-active { color: #16a34a; }
        .status-inactive { color: #94a3b8; }
        .status-pending { color: #d97706; }
        .status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; background: currentColor; }
        .action-btn {
            width: 32px; height: 32px; border: none; background: transparent;
            color: #8b8499; border-radius: 8px;
        }
        .action-btn:hover { background: #f3eefc; color: #7c3aed; }
        .muted { color: #9aa0b5; font-size: .82rem; }
        .shift-badge {
            display: inline-flex; align-items: center; gap: 6px;
            color: #fff; border-radius: 999px; padding: 4px 10px;
            font-size: .74rem; font-weight: 700; margin: 2px;
        }
        .shift-badge button {
            border: 0; background: transparent; color: inherit; padding: 0; line-height: 1;
        }
        @media (max-width: 992px) {
            .sidebar { display: none; }
            .page-body, .topbar { padding-left: 16px; padding-right: 16px; }
        }
    </style>
    @yield('styles')
</head>
<body>
<div class="app-shell">
@php
    $authUser = auth()->user();
    $tenantObj = $currentTenant ?? ($authUser && $authUser->doanhnghiep_id ? \App\Models\DoanhNghiep::find($authUser->doanhnghiep_id) : null);
    $pendingCount = ($authUser && $authUser->canManage())
        ? \App\Models\NhanVien::where('trang_thai', 2)->count()
        : 0;
    $pendingDonCount = ($authUser && $authUser->canManage())
        ? \App\Models\DonTu::where('trang_thai', 'ChoDuyet')->count()
        : 0;
@endphp
<aside class="sidebar">
    <a href="{{ route('dashboard.index') }}" class="sidebar-logo">
        <span class="mark"><i class="fas fa-bolt"></i></span>
        <div class="min-w-0">
            <div class="text-truncate" style="line-height:1.15;">{{ $tenantObj ? $tenantObj->ma_dn : 'HappyTime' }}</div>
            <div class="text-truncate" style="font-size:.66rem;font-weight:500;color:#a99ec4;">
                {{ $tenantObj ? $tenantObj->ten_dn : 'Multi-tenant SaaS' }}
            </div>
        </div>
    </a>

    @if($tenantObj)
    <div class="mx-3 mt-1 mb-1 px-3 py-2 rounded-3 d-flex justify-content-between align-items-center" style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.07);font-size:.73rem;color:#d8b4fe;">
        <span><i class="fas fa-crown me-1 text-warning"></i>Gói {{ $tenantObj->goi_cuoc }}</span>
        <span class="text-white-50">ID: {{ $tenantObj->ma_dn }}</span>
    </div>
    @endif

    <div class="menu-label">TỔNG QUAN &amp; NHÂN SỰ</div>
    <nav class="nav flex-column">
        @if($authUser && (int) $authUser->trang_thai === 1)
        <a href="{{ route('dashboard.index') }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Tổng quan
        </a>
        @endif

        @if($authUser && $authUser->canManage())
        <a href="{{ route('nhanvien.index') }}" class="nav-link {{ request()->routeIs('nhanvien.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Quản lý Nhân sự
        </a>
        <div class="subnav nav flex-column">
            <a href="{{ route('nhanvien.index') }}" class="nav-link {{ request()->routeIs('nhanvien.index') ? 'active' : '' }}">
                Danh sách nhân viên
            </a>
            <a href="{{ route('nhanvien.pending') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('nhanvien.pending') ? 'active' : '' }}">
                <span>Duyệt nhân viên</span>
                @if($pendingCount > 0)
                    <span class="badge rounded-pill bg-warning text-dark" style="font-size:.7rem">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('nhanvien.create') }}" class="nav-link {{ request()->routeIs('nhanvien.create') ? 'active' : '' }}">
                Thêm nhân viên
            </a>
        </div>
        <a href="{{ route('phongban.index') }}" class="nav-link {{ request()->routeIs('phongban.*') ? 'active' : '' }}">
            <i class="fas fa-sitemap"></i> Quản lý Phòng ban
        </a>
        <a href="{{ route('tochuc.index') }}" class="nav-link {{ request()->routeIs('tochuc.*') ? 'active' : '' }}">
            <i class="fas fa-building-user"></i> Hồ sơ Công ty &amp; Chức vụ
        </a>
        @endif
    </nav>

    <div class="menu-label">VẬN HÀNH &amp; PHÂN CA</div>
    <nav class="nav flex-column">
        @if($authUser && (int) $authUser->trang_thai === 1)
        <a href="{{ route('phanca.index') }}" class="nav-link {{ request()->routeIs('phanca.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-days"></i> {{ $authUser->canManage() ? 'Bảng phân ca' : 'Lịch của tôi' }}
        </a>
        @if($authUser->canManage())
        <a href="{{ route('calamviec.index') }}" class="nav-link {{ request()->routeIs('calamviec.*') ? 'active' : '' }}">
            <i class="fas fa-layer-group"></i> Danh mục Ca làm
        </a>
        @endif
        <a href="{{ route('chamcong.index') }}" class="nav-link {{ request()->routeIs('chamcong.*') ? 'active' : '' }}">
            <i class="fas fa-fingerprint"></i> Chấm công
        </a>
        <a href="{{ route('dontu.index') }}" class="nav-link d-flex justify-content-between align-items-center {{ request()->routeIs('dontu.*') ? 'active' : '' }}">
            <span><i class="fas fa-file-signature me-2"></i> Đơn từ</span>
            @if($pendingDonCount > 0)
                <span class="badge rounded-pill bg-danger" style="font-size:.7rem">{{ $pendingDonCount }}</span>
            @endif
        </a>
        @endif
    </nav>

    <div class="menu-label">TÀI KHOẢN</div>
    <nav class="nav flex-column">
        @if($authUser)
        <a href="{{ route('hoso.index') }}" class="nav-link {{ request()->routeIs('hoso.*') ? 'active' : '' }}">
            <i class="fas fa-id-card"></i> Hồ sơ cá nhân
            @if((int) $authUser->trang_thai === 2)
                <span class="badge bg-warning text-dark ms-auto" style="font-size:.65rem">Đợi duyệt</span>
            @endif
        </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        @if($authUser)
        <div class="user-chip">
            @if($authUser->anh_dai_dien)
                <img src="{{ asset($authUser->anh_dai_dien) }}" alt="{{ $authUser->ho_ten }}" class="avatar" style="object-fit:cover;">
            @else
                <div class="avatar">{{ $authUser->initials() }}</div>
            @endif
            <div class="min-w-0">
                <div class="text-truncate" style="font-weight:700;font-size:.84rem;line-height:1.2">{{ $authUser->ho_ten }}</div>
                <div style="font-size:.68rem;color:#9b93b3;letter-spacing:.04em">{{ strtoupper($authUser->roleLabel()) }}</div>
            </div>
        </div>
        @endif
    </div>
</aside>

    <div class="main-wrap">
        @if(!empty($isSuperAdminPreview) && !empty($tenantObj))
            <div class="px-4 py-2 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:linear-gradient(90deg,#f59e0b,#d97706);color:#fff;font-size:.85rem;">
                <div>
                    <i class="fas fa-user-astronaut me-1"></i>
                    <strong>Chế độ Super Admin:</strong> Đang truy cập không gian dữ liệu của doanh nghiệp <strong>{{ $tenantObj->ten_dn }} ({{ $tenantObj->ma_dn }})</strong>
                </div>
                <form method="POST" action="{{ route('superadmin.exit_preview') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3 fw-semibold">
                        <i class="fas fa-arrow-left me-1"></i> Quay về Super Admin
                    </button>
                </form>
            </div>
        @endif
        <header class="topbar">
            @if($authUser && $authUser->canManage())
            <form method="GET" action="{{ route('nhanvien.index') }}" class="top-search">
                <i class="fas fa-magnifying-glass"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm kiếm nhân viên theo tên, email, mã NV...">
            </form>
            @else
            <div></div>
            @endif
            <div class="top-actions">
                @if($authUser && $authUser->canManage())
                    <a href="{{ route('nhanvien.create') }}" class="btn-create"><i class="fas fa-plus"></i> Thêm NV</a>
                @endif
                @if($authUser)
                @php
                    $unreadNotifs = collect();
                    $recentNotifs = collect();
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                            $unreadNotifs = $authUser->unreadNotifications()->take(6)->get();
                            $recentNotifs = $authUser->notifications()->take(6)->get();
                        }
                    } catch (\Throwable $e) {}
                @endphp
                <div class="dropdown">
                    <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo hệ thống">
                        <i class="far fa-bell"></i>
                        @if($unreadNotifs->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.62rem;">
                                {{ $unreadNotifs->count() }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-0" style="width:340px;border-radius:16px;overflow:hidden;">
                        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background:#faf7ff;">
                            <span class="fw-bold small">Thông báo ({{ $unreadNotifs->count() }} mới)</span>
                            @if($unreadNotifs->count() > 0)
                                <form method="POST" action="{{ route('notifications.read_all') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size:.75rem;color:#7c3aed;">Đọc tất cả</button>
                                </form>
                            @endif
                        </div>
                        <div style="max-height:300px;overflow-y:auto;">
                            @forelse($recentNotifs as $notif)
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}" class="m-0 border-bottom" style="border-color:#f4effc!important;">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 px-3 text-wrap {{ is_null($notif->read_at) ? 'bg-light' : '' }}">
                                        <div class="d-flex gap-2 align-items-start">
                                            <span class="mt-1 text-primary"><i class="fas {{ $notif->data['icon'] ?? 'fa-bell' }}"></i></span>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold" style="font-size:.82rem;">{{ $notif->data['title'] ?? 'Thông báo' }}</div>
                                                <div class="text-muted" style="font-size:.76rem;">{{ $notif->data['message'] ?? '' }}</div>
                                                <div class="text-muted mt-1" style="font-size:.68rem;">{{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}</div>
                                            </div>
                                        </div>
                                    </button>
                                </form>
                            @empty
                                <div class="text-center py-4 text-muted small">Chưa có thông báo mới.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <a href="{{ route('hoso.index') }}" class="icon-btn" style="width:auto;padding:0 12px 0 4px;border-radius:999px;gap:8px">
                    @if($authUser->anh_dai_dien)
                        <img src="{{ asset($authUser->anh_dai_dien) }}" alt="{{ $authUser->ho_ten }}" class="avatar-circle" style="width:30px;height:30px;object-fit:cover;">
                    @else
                        <span class="avatar-circle" style="width:30px;height:30px;background:linear-gradient(135deg,#60a5fa,#7c3aed);font-size:.75rem">{{ $authUser->initials() }}</span>
                    @endif
                    <span style="font-weight:700;font-size:.84rem;color:#2b2440;">{{ $authUser->ho_ten }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="icon-btn" type="submit" title="Đăng xuất"><i class="fas fa-right-from-bracket"></i></button>
                </form>
                @endif
            </div>
        </header>
        <main class="page-body">
            @if(session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-3" style="border-radius:14px">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius:14px">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
