@extends('layouts.superadmin')
@section('title', 'Quản lý Doanh nghiệp (Tenants) - Super Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý Doanh nghiệp Thuê bao</h3>
        <p class="text-muted small mb-0">Cấp phát doanh nghiệp mới, điều chỉnh gói cước, khóa/mở khóa hoặc truy cập hỗ trợ từng công ty</p>
    </div>
    <button type="button" class="btn-sa-primary" data-bs-toggle="modal" data-bs-target="#createTenantModal">
        <i class="fas fa-plus"></i> Tạo Doanh nghiệp mới
    </button>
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

{{-- BỘ LỌC --}}
<div class="sa-card p-3 mb-4">
    <form method="GET" action="{{ route('superadmin.tenants') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Tìm theo tên công ty, mã DN, MST, email...">
        </div>
        <div class="col-md-3">
            <select name="plan" class="form-select" onchange="this.form.submit()">
                <option value="">-- Tất cả gói cước --</option>
                @foreach($plans as $key => $info)
                    <option value="{{ $key }}" {{ $plan === $key ? 'selected' : '' }}>{{ $info['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="locked" {{ $status === 'locked' ? 'selected' : '' }}>Đang khóa</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100 rounded-3">Lọc</button>
            <a href="{{ route('superadmin.tenants') }}" class="btn btn-light border rounded-3">Reset</a>
        </div>
    </form>
</div>

{{-- BẢNG DOANH NGHIỆP --}}
<div class="sa-card overflow-hidden">
    <div class="table-responsive">
        <table class="table sa-table mb-0">
            <thead>
                <tr>
                    <th>ID / MÃ DN</th>
                    <th>DOANH NGHIỆP &amp; LIÊN HỆ</th>
                    <th>ADMIN CÔNG TY</th>
                    <th>GÓI &amp; HẠN MỨC</th>
                    <th>HẠN DỊCH VỤ</th>
                    <th>TRẠNG THÁI</th>
                    <th class="text-end">QUẢN TRỊ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenants as $dn)
                    <tr>
                        <td>
                            <span class="badge bg-dark">{{ $dn->ma_dn }}</span>
                            <div class="text-muted" style="font-size:.72rem;">#{{ $dn->id }}</div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $dn->ten_dn }}</div>
                            <div class="text-muted small">
                                {{ $dn->mst ? 'MST: ' . $dn->mst . ' · ' : '' }}{{ $dn->dia_chi ?: 'Chưa cập nhật địa chỉ' }}
                            </div>
                        </td>
                        <td>
                            @if($dn->admin_user)
                                <div class="fw-semibold small">{{ $dn->admin_user->ho_ten }}</div>
                                <div class="text-muted" style="font-size:.76rem;">{{ $dn->admin_user->email }}</div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge rounded-pill text-bg-{{ $dn->planInfo()['badge'] }}">{{ $dn->goi_cuoc }}</span>
                            <div class="small mt-1">
                                <strong>{{ $dn->so_nhan_vien }}</strong>/{{ $dn->gioi_han_nv }} NV
                                @if($dn->so_cho_duyet > 0)
                                    <span class="text-warning fw-semibold">(+{{ $dn->so_cho_duyet }} chờ)</span>
                                @endif
                            </div>
                        </td>
                        <td class="small">
                            {{ $dn->ngay_het_han ? $dn->ngay_het_han->format('d/m/Y') : 'Không giới hạn' }}
                        </td>
                        <td>
                            @if(!$dn->isActive())
                                <span class="badge rounded-pill text-bg-danger">Tạm khóa</span>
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
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Truy cập Workspace của công ty này">
                                        <i class="fas fa-right-to-bracket"></i> Workspace
                                    </button>
                                </form>
                                <a href="{{ route('superadmin.tenants.show', $dn->id) }}" class="btn btn-sm btn-light border rounded-pill px-2" title="Cấu hình chi tiết">
                                    <i class="fas fa-gear"></i>
                                </a>
                                <form method="POST" action="{{ route('superadmin.tenants.toggle', $dn->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $dn->isActive() ? 'btn-outline-warning' : 'btn-outline-success' }} rounded-pill px-2" title="{{ $dn->isActive() ? 'Khóa dịch vụ' : 'Mở khóa dịch vụ' }}">
                                        <i class="fas {{ $dn->isActive() ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.tenants.destroy', $dn->id) }}" onsubmit="return confirm('CẢNH BÁO: Xóa vĩnh viễn doanh nghiệp {{ $dn->ten_dn }} cùng toàn bộ nhân viên, lịch phân ca và chấm công của công ty này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Xóa doanh nghiệp">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Không tìm thấy doanh nghiệp nào phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TẠO DOANH NGHIỆP MỚI --}}
<div class="modal fade" id="createTenantModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:20px;">
            <form method="POST" action="{{ route('superadmin.tenants.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-building-circle-check text-primary me-2"></i>Cấp phát Doanh nghiệp mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Tên doanh nghiệp <span class="text-danger">*</span></label>
                            <input type="text" name="ten_dn" class="form-control" value="{{ old('ten_dn') }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Mã doanh nghiệp (Workspace ID) <span class="text-danger">*</span></label>
                            <input type="text" name="ma_dn" class="form-control text-uppercase" value="{{ old('ma_dn') }}" placeholder="VD: VIETTEL" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Gói cước SaaS</label>
                            <select name="goi_cuoc" class="form-select">
                                @foreach($plans as $key => $info)
                                    <option value="{{ $key }}" {{ old('goi_cuoc', 'Starter') === $key ? 'selected' : '' }}>
                                        {{ $info['label'] }} ({{ $info['limit'] }} NV)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Giới hạn nhân sự tùy chỉnh</label>
                            <input type="number" name="gioi_han_nv" class="form-control" value="{{ old('gioi_han_nv') }}" placeholder="Theo gói nếu để trống">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Ngày hết hạn thuê bao</label>
                            <input type="date" name="ngay_het_han" class="form-control" value="{{ old('ngay_het_han') }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Mã số thuế</label>
                            <input type="text" name="mst" class="form-control" value="{{ old('mst') }}">
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Địa chỉ</label>
                            <input type="text" name="dia_chi" class="form-control" value="{{ old('dia_chi') }}">
                        </div>

                        <div class="col-12"><hr class="my-1"></div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Họ tên Admin công ty <span class="text-danger">*</span></label>
                            <input type="text" name="admin_ho_ten" class="form-control" value="{{ old('admin_ho_ten') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Email đăng nhập Admin <span class="text-danger">*</span></label>
                            <input type="email" name="admin_email" class="form-control" value="{{ old('admin_email') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Mật khẩu khởi tạo <span class="text-danger">*</span></label>
                            <input type="text" name="admin_mat_khau" class="form-control" value="123456" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn-sa-primary px-4">Khởi tạo Doanh nghiệp</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
