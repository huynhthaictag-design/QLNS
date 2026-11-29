<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin - SaaS Control Plane')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sa-sidebar: #0f172a;
            --sa-sidebar-active: #1e293b;
            --sa-accent: #6366f1;
            --sa-bg: #f1f5f9;
        }
        * { box-sizing: border-box; }
        body {
            background: var(--sa-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: #0f172a;
            min-height: 100vh;
            margin: 0;
        }
        .sa-shell { display: flex; min-height: 100vh; }
        .sa-sidebar {
            width: 268px;
            background: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .sa-brand {
            padding: 22px 22px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }
        .sa-brand .mark {
            width: 38px; height: 38px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.05rem;
        }
        .sa-section {
            padding: 18px 22px 8px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            color: #64748b;
        }
        .sa-nav-link {
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 16px;
            margin: 2px 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: .9rem;
            font-weight: 600;
            transition: .15s;
        }
        .sa-nav-link:hover { background: rgba(255,255,255,.06); color: #fff; }
        .sa-nav-link.active {
            background: var(--sa-sidebar-active);
            color: #fff;
            box-shadow: inset 3px 0 0 #38bdf8;
        }
        .sa-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .sa-topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .sa-body { padding: 24px 28px 36px; }
        .sa-card {
            background: #fff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .04);
        }
        .sa-kpi {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .sa-kpi-icon {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem; flex-shrink: 0;
        }
        .btn-sa-primary {
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            color: #fff !important;
            border: none;
            border-radius: 999px;
            padding: 9px 18px;
            font-weight: 700;
            font-size: .86rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .sa-table thead th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
        }
        .sa-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }
        @media (max-width: 992px) {
            .sa-sidebar { display: none; }
            .sa-body, .sa-topbar { padding-left: 16px; padding-right: 16px; }
        }
    </style>
</head>
<body>
<div class="sa-shell">
    <aside class="sa-sidebar">
        <a href="{{ route('superadmin.dashboard') }}" class="sa-brand">
            <span class="mark"><i class="fas fa-cloud"></i></span>
            <div>
                <div class="fw-bold" style="line-height:1.15;">HappyTime SaaS</div>
                <div style="font-size:.68rem;color:#38bdf8;font-weight:700;letter-spacing:.06em;">SUPER ADMIN PORTAL</div>
            </div>
        </a>

        <div class="sa-section">QUẢN TRỊ NỀN TẢNG</div>
        <nav class="d-flex flex-column">
            <a href="{{ route('superadmin.dashboard') }}" class="sa-nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high"></i> Tổng quan SaaS
            </a>
            <a href="{{ route('superadmin.tenants') }}" class="sa-nav-link {{ request()->routeIs('superadmin.tenants*') ? 'active' : '' }}">
                <i class="fas fa-building-shield"></i> Quản lý Doanh nghiệp
            </a>
        </nav>

        <div class="mt-auto p-3 border-top" style="border-color:rgba(255,255,255,.08)!important;">
            <div class="d-flex align-items-center gap-2 px-2 py-1">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:36px;height:36px;background:#4f46e5;font-size:.82rem;">
                    SA
                </div>
                <div class="min-w-0">
                    <div class="text-truncate fw-bold small">{{ auth()->user()->ho_ten }}</div>
                    <div style="font-size:.7rem;color:#94a3b8;">{{ auth()->user()->email }}</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="sa-main">
        <header class="sa-topbar">
            <div>
                <span class="badge rounded-pill text-bg-dark px-3 py-2">
                    <i class="fas fa-server me-1 text-info"></i> Kiến trúc Đa doanh nghiệp (Multi-tenant SaaS)
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('superadmin.tenants') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                    <i class="fas fa-list me-1"></i> Danh sách công ty
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                        <i class="fas fa-right-from-bracket me-1"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </header>

        <main class="sa-body">
            @if(session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-3" style="border-radius:14px;">
                    <i class="fas fa-circle-check me-1"></i> {{ session('status') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius:14px;">
                    <i class="fas fa-triangle-exclamation me-1"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
