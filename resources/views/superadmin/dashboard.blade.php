@extends('layouts.superadmin')
@section('title', 'Tổng quan Nền tảng SaaS - Super Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Bảng điều khiển Quản trị Nền tảng (Super Admin)</h3>
        <p class="text-muted small mb-0">Giám sát toàn bộ doanh nghiệp thuê bao, dung lượng sử dụng và trạng thái dịch vụ SaaS</p>
    </div>
    <a href="{{ route('superadmin.tenants') }}" class="btn-sa-primary">
        <i class="fas fa-building-circle-check"></i> Quản lý &amp; Cấp phát Doanh nghiệp
    </a>
</div>

{{-- KPI TOÀN NỀN TẢNG --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#eef2ff;color:#4f46e5;"><i class="fas fa-building"></i></div>
            <div>
                <h3 class="fw-bold mb-0">{{ $stats['total_tenants'] }}</h3>
                <div class="text-muted small">Tổng Doanh nghiệp ({{ $stats['active_tenants'] }} hoạt động)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#ecfdf5;color:#059669;"><i class="fas fa-users"></i></div>
            <div>
                <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
                <div class="text-muted small">Tổng tài khoản nhân sự</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#f0f9ff;color:#0284c7;"><i class="fas fa-calendar-check"></i></div>
            <div>
                <h3 class="fw-bold mb-0">{{ $stats['total_shifts'] }}</h3>
                <div class="text-muted small">Lượt phân ca toàn hệ thống</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#fef3c7;color:#d97706;"><i class="fas fa-coins"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ number_format($stats['estimated_mrr'], 0, ',', '.') }}đ</h4>
                <div class="text-muted small">Doanh thu dự kiến / tháng (MRR)</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- DANH SÁCH DOANH NGHIỆP GẦN ĐÂY --}}
    <div class="col-lg-8">
        <div class="sa-card overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Doanh nghiệp hoạt động trên nền tảng</h5>
                <a href="{{ route('superadmin.tenants') }}" class="btn btn-sm btn-light rounded-pill fw-semibold">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table sa-table mb-0">
                    <thead>
                        <tr>
                            <th>DOANH NGHIỆP</th>
                            <th>GÓI SaaS</th>
                            <th>QUY MÔ NV</th>
                            <th>TRẠNG THÁI</th>
                            <th class="text-end">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTenants as $dn)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $dn->ten_dn }}</div>
                                    <div class="text-muted small">
                                        Mã: <strong>{{ $dn->ma_dn }}</strong>
                                        @if($dn->admin_chinh)
                                            · Admin: {{ $dn->admin_chinh->email }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-bg-{{ $dn->planInfo()['badge'] }}">
                                        {{ $dn->goi_cuoc }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $dn->so_nhan_vien }}</strong> / {{ $dn->gioi_han_nv }} NV
                                    <div class="text-muted" style="font-size:.74rem;">{{ $dn->so_phong_ban }} phòng ban</div>
                                </td>
                                <td>
                                    @if(!$dn->isActive())
                                        <span class="badge rounded-pill text-bg-danger">Đã khóa</span>
                                    @elseif($dn->isExpired())
                                        <span class="badge rounded-pill text-bg-warning">Hết hạn</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-success">Hoạt động</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <form method="POST" action="{{ route('superadmin.tenants.preview', $dn->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Truy cập không gian công ty">
                                                <i class="fas fa-arrow-up-right-from-square"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('superadmin.tenants.show', $dn->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                                            Chi tiết
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Chưa có doanh nghiệp nào đăng ký.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- THỐNG KÊ GÓI THUÊ BAO --}}
    <div class="col-lg-4">
        <div class="sa-card p-4 h-100">
            <h5 class="fw-bold mb-3">Phân bổ Gói thuê bao SaaS</h5>
            @foreach($planBreakdown as $code => $p)
                @php
                    $pct = $stats['total_tenants'] > 0 ? round(($p['count'] / $stats['total_tenants']) * 100) : 0;
                @endphp
                <div class="mb-3 pb-2 border-bottom" style="border-color:#f1f5f9!important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            <span class="badge rounded-pill text-bg-{{ $p['badge'] }} me-1">{{ $code }}</span>
                            <span class="small fw-semibold">{{ number_format($p['price'], 0, ',', '.') }}đ/tháng</span>
                        </div>
                        <span class="fw-bold small">{{ $p['count'] }} công ty</span>
                    </div>
                    <div class="progress" style="height:7px;border-radius:999px;">
                        <div class="progress-bar bg-{{ $p['badge'] }}" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach

            <div class="p-3 rounded-4 mt-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                <div class="small fw-bold mb-1"><i class="fas fa-shield-halved text-primary me-1"></i> Cơ chế Cô lập Multi-tenant</div>
                <div class="text-muted" style="font-size:.78rem;">
                    Mọi bảng nghiệp vụ (<code>phongban</code>, <code>chucvu</code>, <code>nhanvien</code>, <code>calamviec</code>, <code>phanca</code>, <code>chamcong</code>, <code>dontu</code>) đều được gắn khóa <code>doanhnghiep_id</code> và kiểm soát tự động bằng Global Scope.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
