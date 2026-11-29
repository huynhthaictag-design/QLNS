@extends('layouts.app')
@section('title', 'Tổ chức & Phòng ban')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="mb-1 fw-bold">Doanh nghiệp &amp; Cơ cấu Tổ chức</h3>
        <p class="text-muted small mb-0">Quản lý thông tin thuê bao công ty, phòng ban và danh mục chức vụ nội bộ</p>
    </div>
    @if($tenant)
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge rounded-pill text-bg-primary px-3 py-2">
                <i class="fas fa-crown me-1"></i> Gói {{ $tenant->goi_cuoc }} · {{ $usedSlots }}/{{ $tenant->gioi_han_nv }} nhân sự
            </span>
        </div>
    @endif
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

@if($tenant)
<div class="row g-4 mb-4">
    {{-- HỒ SƠ DOANH NGHIỆP --}}
    <div class="col-lg-7">
        <div class="panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-building text-primary me-2"></i>Hồ sơ Doanh nghiệp</h5>
                <span class="badge rounded-pill bg-light text-dark border">Workspace ID: <strong>{{ $tenant->ma_dn }}</strong></span>
            </div>

            <form method="POST" action="{{ route('tochuc.company.update') }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-bold">Tên doanh nghiệp</label>
                        <input type="text" name="ten_dn" class="form-control" value="{{ old('ten_dn', $tenant->ten_dn) }}" {{ auth()->user()->isAdmin() ? 'required' : 'readonly' }}>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Mã số thuế</label>
                        <input type="text" name="mst" class="form-control" value="{{ old('mst', $tenant->mst) }}" {{ auth()->user()->isAdmin() ? '' : 'readonly' }}>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Email liên hệ</label>
                        <input type="email" name="email_lien_he" class="form-control" value="{{ old('email_lien_he', $tenant->email_lien_he) }}" {{ auth()->user()->isAdmin() ? '' : 'readonly' }}>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" class="form-control" value="{{ old('so_dien_thoai', $tenant->so_dien_thoai) }}" {{ auth()->user()->isAdmin() ? '' : 'readonly' }}>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Địa chỉ trụ sở</label>
                        <input type="text" name="dia_chi" class="form-control" value="{{ old('dia_chi', $tenant->dia_chi) }}" {{ auth()->user()->isAdmin() ? '' : 'readonly' }}>
                    </div>
                </div>
                @if(auth()->user()->isAdmin())
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn-create">
                            <i class="fas fa-floppy-disk me-1"></i> Lưu thông tin công ty
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- THÔNG TIN GÓI THUÊ BAO SaaS & LINK MỜI NHÂN VIÊN --}}
    <div class="col-lg-5">
        <div class="panel p-4 h-100 d-flex flex-column justify-content-between" style="background:linear-gradient(155deg,#1b1233 0%,#2d1f55 100%);color:#fff;">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge rounded-pill" style="background:rgba(255,255,255,.15);">GÓI DỊCH VỤ SaaS</span>
                    <span class="fw-bold text-warning">{{ $tenant->planInfo()['label'] }}</span>
                </div>
                <h4 class="fw-bold mb-1">{{ $tenant->ten_dn }}</h4>
                <p class="small mb-3" style="color:#c5bdd8;">
                    Dữ liệu nhân sự, phân ca, chấm công và đơn từ của công ty bạn được cô lập hoàn toàn trên nền tảng.
                </p>

                @php
                    $quotaPct = $tenant->gioi_han_nv > 0 ? min(100, round(($usedSlots / $tenant->gioi_han_nv) * 100)) : 0;
                    $inviteUrl = route('register', ['ma_dn' => $tenant->ma_dn]);
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Hạn mức nhân sự đang dùng</span>
                        <strong>{{ $usedSlots }} / {{ $tenant->gioi_han_nv }} NV ({{ $quotaPct }}%)</strong>
                    </div>
                    <div class="progress" style="height:8px;background:rgba(255,255,255,.15);border-radius:999px;">
                        <div class="progress-bar bg-info" style="width:{{ $quotaPct }}%;border-radius:999px;"></div>
                    </div>
                </div>

                <div class="small mb-3" style="color:#d8b4fe;">
                    <i class="far fa-calendar-check me-1"></i>
                    Hạn thuê bao: <strong>{{ $tenant->ngay_het_han ? $tenant->ngay_het_han->format('d/m/Y') : 'Không giới hạn' }}</strong>
                </div>
            </div>

            <div class="p-3 rounded-4" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);">
                <div class="small fw-bold mb-1">Link mời nhân viên tự đăng ký hồ sơ:</div>
                <div class="input-group input-group-sm">
                    <input type="text" id="inviteLinkInput" class="form-control bg-dark text-white border-0" value="{{ $inviteUrl }}" readonly>
                    <button class="btn btn-light fw-bold" type="button" onclick="navigator.clipboard.writeText(document.getElementById('inviteLinkInput').value); this.innerHTML='<i class=\'fas fa-check text-success\'></i> Đã chép';">
                        <i class="far fa-copy"></i> Sao chép
                    </button>
                </div>
                <div class="mt-2" style="font-size:.75rem;color:#c5bdd8;">
                    Hoặc cung cấp mã doanh nghiệp: <strong class="text-white">{{ $tenant->ma_dn }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- QUẢN LÝ PHÒNG BAN & CHỨC VỤ --}}
<div class="row g-4">
    {{-- CỘT PHÒNG BAN --}}
    <div class="col-lg-6">
        <div class="panel p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fas fa-sitemap text-primary me-2"></i>Danh mục Phòng ban ({{ $phongBans->count() }})</h5>

            <form method="POST" action="{{ route('tochuc.phongban.store') }}" class="row g-2 mb-3">
                @csrf
                <div class="col-sm-4">
                    <input type="text" name="ma_phongban" class="form-control form-control-sm text-uppercase" placeholder="Mã (VD: PB_MKT)" required>
                </div>
                <div class="col-sm-5">
                    <input type="text" name="ten_phongban" class="form-control form-control-sm" placeholder="Tên phòng ban..." required>
                </div>
                <div class="col-sm-3 d-grid">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-semibold" style="background:#7c3aed;border:none;">
                        <i class="fas fa-plus me-1"></i> Thêm
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table users-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>MÃ PB</th>
                            <th>TÊN PHÒNG BAN</th>
                            <th>NHÂN SỰ</th>
                            <th class="text-end">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($phongBans as $pb)
                            <tr>
                                <td><span class="badge bg-light text-dark border">{{ $pb->ma_phongban }}</span></td>
                                <td class="fw-semibold">{{ $pb->ten_phongban }}</td>
                                <td><span class="muted">{{ $pb->so_nhan_vien }} NV</span></td>
                                <td class="text-end">
                                    <form action="{{ route('tochuc.phongban.destroy', $pb->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa phòng ban {{ $pb->ten_phongban }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger rounded-pill">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa có phòng ban nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- CỘT CHỨC VỤ --}}
    <div class="col-lg-6">
        <div class="panel p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fas fa-briefcase text-primary me-2"></i>Danh mục Chức vụ ({{ $chucVus->count() }})</h5>

            <form method="POST" action="{{ route('tochuc.chucvu.store') }}" class="row g-2 mb-3">
                @csrf
                <div class="col-sm-6">
                    <input type="text" name="ten_chucvu" class="form-control form-control-sm" placeholder="Tên chức vụ (VD: Tổ trưởng)" required>
                </div>
                <div class="col-sm-3">
                    <input type="number" step="0.1" min="0.5" name="he_so_luong" class="form-control form-control-sm" placeholder="Hệ số" value="1.0" required>
                </div>
                <div class="col-sm-3 d-grid">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-semibold" style="background:#7c3aed;border:none;">
                        <i class="fas fa-plus me-1"></i> Thêm
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table users-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>CHỨC VỤ</th>
                            <th>HỆ SỐ LƯƠNG</th>
                            <th>NHÂN SỰ</th>
                            <th class="text-end">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($chucVus as $cv)
                            <tr>
                                <td class="fw-semibold">{{ $cv->ten_chucvu }}</td>
                                <td><span class="badge rounded-pill bg-primary-subtle text-primary">x{{ number_format($cv->he_so_luong, 1) }}</span></td>
                                <td><span class="muted">{{ $cv->so_nhan_vien }} NV</span></td>
                                <td class="text-end">
                                    <form action="{{ route('tochuc.chucvu.destroy', $cv->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa chức vụ {{ $cv->ten_chucvu }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger rounded-pill">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Chưa có chức vụ nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
