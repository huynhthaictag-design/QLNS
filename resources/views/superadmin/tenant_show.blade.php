@extends('layouts.superadmin')
@section('title', $dn->ten_dn . ' - Chi tiết Thuê bao SaaS')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-dark">{{ $dn->ma_dn }}</span>
            <h3 class="fw-bold mb-0">{{ $dn->ten_dn }}</h3>
        </div>
        <p class="text-muted small mb-0">Quản trị gói thuê bao, giới hạn tài nguyên và danh sách tài khoản của doanh nghiệp</p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('superadmin.tenants.preview', $dn->id) }}">
            @csrf
            <button type="submit" class="btn-sa-primary">
                <i class="fas fa-arrow-up-right-from-square"></i> Truy cập Workspace Công ty
            </button>
        </form>
        <a href="{{ route('superadmin.tenants') }}" class="btn btn-light border rounded-pill px-3 fw-semibold">Quay lại</a>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-3" style="border-radius:14px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- THỐNG KÊ TÀI NGUYÊN CÔ LẬP CỦA CÔNG TY --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#eef2ff;color:#4f46e5;"><i class="fas fa-user-check"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $tenantStats['nhanvien_active'] }} / {{ $dn->gioi_han_nv }}</h4>
                <div class="text-muted small">Nhân sự Active ({{ $tenantStats['nhanvien_pending'] }} chờ duyệt)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#ecfdf5;color:#059669;"><i class="fas fa-sitemap"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $tenantStats['phongban_count'] }} PB · {{ $tenantStats['calamviec_count'] }} Ca</h4>
                <div class="text-muted small">Danh mục nội bộ</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#f0f9ff;color:#0284c7;"><i class="fas fa-calendar-days"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $tenantStats['phanca_count'] }}</h4>
                <div class="text-muted small">Lượt phân ca ({{ $tenantStats['chamcong_count'] }} chấm công)</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="sa-kpi">
            <div class="sa-kpi-icon" style="background:#fef2f2;color:#dc2626;"><i class="fas fa-file-signature"></i></div>
            <div>
                <h4 class="fw-bold mb-0">{{ $tenantStats['dontu_count'] }}</h4>
                <div class="text-muted small">Đơn từ nội bộ</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- CẤU HÌNH THUÊ BAO & THÔNG TIN DOANH NGHIỆP --}}
    <div class="col-lg-5">
        <div class="sa-card p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-sliders text-primary me-2"></i>Cấu hình Gói SaaS &amp; Doanh nghiệp</h5>
            <form method="POST" action="{{ route('superadmin.tenants.update', $dn->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-bold">Tên doanh nghiệp</label>
                    <input type="text" name="ten_dn" class="form-control" value="{{ old('ten_dn', $dn->ten_dn) }}" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Mã DN (Workspace ID)</label>
                        <input type="text" name="ma_dn" class="form-control text-uppercase fw-bold" value="{{ old('ma_dn', $dn->ma_dn) }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Mã số thuế</label>
                        <input type="text" name="mst" class="form-control" value="{{ old('mst', $dn->mst) }}">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Gói cước SaaS</label>
                        <select name="goi_cuoc" class="form-select">
                            @foreach($plans as $key => $info)
                                <option value="{{ $key }}" {{ old('goi_cuoc', $dn->goi_cuoc) === $key ? 'selected' : '' }}>
                                    {{ $info['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Giới hạn nhân sự tối đa</label>
                        <input type="number" name="gioi_han_nv" class="form-control" value="{{ old('gioi_han_nv', $dn->gioi_han_nv) }}" min="1" required>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Ngày hết hạn thuê bao</label>
                        <input type="date" name="ngay_het_han" class="form-control" value="{{ old('ngay_het_han', $dn->ngay_het_han ? $dn->ngay_het_han->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Trạng thái dịch vụ</label>
                        <select name="trang_thai" class="form-select">
                            <option value="1" {{ (int) old('trang_thai', $dn->trang_thai) === 1 ? 'selected' : '' }}>Hoạt động (Active)</option>
                            <option value="0" {{ (int) old('trang_thai', $dn->trang_thai) === 0 ? 'selected' : '' }}>Tạm khóa (Suspended)</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Email liên hệ</label>
                        <input type="email" name="email_lien_he" class="form-control" value="{{ old('email_lien_he', $dn->email_lien_he) }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" class="form-control" value="{{ old('so_dien_thoai', $dn->so_dien_thoai) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Địa chỉ</label>
                    <input type="text" name="dia_chi" class="form-control" value="{{ old('dia_chi', $dn->dia_chi) }}">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn-sa-primary justify-content-center py-2">
                        <i class="fas fa-floppy-disk"></i> Lưu cấu hình Thuê bao
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- DANH SÁCH TÀI KHOẢN THUỘC DOANH NGHIỆP & HỖ TRỢ RESET MẬT KHẨU --}}
    <div class="col-lg-7">
        <div class="sa-card overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Tài khoản thuộc {{ $dn->ten_dn }} ({{ $users->count() }})</h5>
                <span class="small text-muted">Hỗ trợ đặt lại mật khẩu khi khách hàng yêu cầu</span>
            </div>
            <div class="table-responsive">
                <table class="table sa-table mb-0">
                    <thead>
                        <tr>
                            <th>MÃ NV</th>
                            <th>HỌ TÊN &amp; EMAIL</th>
                            <th>VAI TRÒ</th>
                            <th>TRẠNG THÁI</th>
                            <th class="text-end">CẤP LẠI MẬT KHẨU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $u)
                            <tr>
                                <td><span class="badge bg-light text-dark border">{{ $u->ma_nv }}</span></td>
                                <td>
                                    <div class="fw-bold small">{{ $u->ho_ten }}</div>
                                    <div class="text-muted" style="font-size:.76rem;">{{ $u->email }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $u->vai_tro === 'Admin' ? 'text-bg-danger' : ($u->vai_tro === 'Manager' ? 'text-bg-warning' : 'text-bg-secondary') }}">
                                        {{ $u->vai_tro }}
                                    </span>
                                </td>
                                <td>
                                    @if((int) $u->trang_thai === 1)
                                        <span class="text-success small fw-bold">Active</span>
                                    @elseif((int) $u->trang_thai === 2)
                                        <span class="text-warning small fw-bold">Đợi duyệt</span>
                                    @else
                                        <span class="text-secondary small fw-bold">Đã khóa</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('superadmin.tenants.reset_password', [$dn->id, $u->id]) }}" class="d-inline-flex gap-1 align-items-center">
                                        @csrf
                                        <input type="text" name="new_password" class="form-control form-control-sm" placeholder="Mật khẩu mới..." style="width:125px;" required minlength="6">
                                        <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill px-2">Lưu</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Doanh nghiệp này chưa có tài khoản nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
