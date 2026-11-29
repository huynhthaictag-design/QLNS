@extends('layouts.app')
@section('title', 'Quản lý Phòng ban')

@section('styles')
<style>
    .avatar-stack { display: flex; align-items: center; }
    .avatar-stack .stack-item {
        width: 30px; height: 30px; border-radius: 50%;
        border: 2px solid #fff;
        margin-left: -8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff;
        overflow: hidden; background: #7c3aed;
    }
    .avatar-stack .stack-item:first-child { margin-left: 0; }
    .avatar-stack .stack-more {
        background: #ede9fe; color: #6d28d9;
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="mb-1 fw-bold">Bảng Quản lý Phòng ban</h3>
        <p class="text-muted small mb-0">Tổ chức bộ máy phòng ban, bổ nhiệm Trưởng phòng và điều phối nhân sự trực thuộc</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('phongban.export') }}" class="btn btn-light rounded-pill fw-semibold border text-success">
            <i class="fas fa-file-excel me-1"></i> Xuất Excel
        </a>
        @can('create', \App\Models\PhongBan::class)
        <button type="button" class="btn-create" data-bs-toggle="modal" data-bs-target="#createPhongBanModal">
            <i class="fas fa-plus"></i> Thêm Phòng ban
        </button>
        @endcan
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

{{-- 4 THẺ KPI PHÒNG BAN --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon purple"><i class="fas fa-sitemap"></i></div>
                <div>
                    <h3>{{ $stats['total'] }}</h3>
                    <div class="label">Tổng số phòng ban</div>
                </div>
            </div>
            <span class="trend up">Cơ cấu</span>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
                <div>
                    <h3>{{ $stats['active'] }}</h3>
                    <div class="label">Đang hoạt động</div>
                </div>
            </div>
            <span class="trend up">Active</span>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon amber"><i class="fas fa-users-gear"></i></div>
                <div>
                    <h3>{{ $stats['assigned_nv'] }}</h3>
                    <div class="label">Nhân sự đã xếp phòng</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card">
            <div class="stat-left">
                <div class="stat-icon pink"><i class="fas fa-user-Astronaut fa-user-tag"></i></div>
                <div>
                    <h3>{{ $stats['unassigned_nv'] }}</h3>
                    <div class="label">Chưa phân phòng ban</div>
                </div>
            </div>
            @if($stats['unassigned_nv'] > 0)
                <span class="trend down">Cần xếp</span>
            @endif
        </div>
    </div>
</div>

{{-- BẢNG QUẢN LÝ PHÒNG BAN --}}
<div class="panel">
    <form method="GET" action="{{ route('phongban.index') }}" class="panel-toolbar pb-3">
        <div class="status-tabs">
            <a href="{{ route('phongban.index', array_filter(['q' => $q])) }}" class="{{ $status === 'all' ? 'active' : '' }}">
                Tất cả <span class="count">{{ $stats['total'] }}</span>
            </a>
            <a href="{{ route('phongban.index', array_filter(['status' => 'active', 'q' => $q])) }}" class="{{ $status === 'active' ? 'active' : '' }}">
                Hoạt động <span class="count">{{ $stats['active'] }}</span>
            </a>
            <a href="{{ route('phongban.index', array_filter(['status' => 'inactive', 'q' => $q])) }}" class="{{ $status === 'inactive' ? 'active' : '' }}">
                Tạm ngưng <span class="count">{{ max(0, $stats['total'] - $stats['active']) }}</span>
            </a>
        </div>

        <div class="toolbar-right flex-wrap">
            @if($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="search-users">
                <i class="fas fa-magnifying-glass"></i>
                <input type="text" name="q" value="{{ $q }}" placeholder="Tìm mã, tên hoặc mô tả phòng...">
            </div>
            <button type="submit" class="btn-filter">Tìm kiếm</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table users-table align-middle mb-0">
            <thead>
                <tr>
                    <th>MÃ PHÒNG</th>
                    <th>TÊN PHÒNG BAN &amp; CHỨC NĂNG</th>
                    <th>TRƯỞNG PHÒNG</th>
                    <th>NHÂN SỰ TRỰC THUỘC</th>
                    <th>TRẠNG THÁI</th>
                    <th class="text-end">THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                @forelse($phongBans as $pb)
                    <tr>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:#f3eefc;color:#6d28d9;">
                                {{ $pb->ma_phongban }}
                            </span>
                        </td>
                        <td style="max-width:300px;">
                            <div class="fw-bold" style="font-size:.94rem;">{{ $pb->ten_phongban }}</div>
                            <div class="muted text-truncate" title="{{ $pb->mo_ta }}">
                                {{ $pb->mo_ta ?: 'Chưa cập nhật mô tả chức năng nhiệm vụ' }}
                            </div>
                        </td>
                        <td>
                            @if($pb->truongPhong)
                                <div class="d-flex align-items-center gap-2">
                                    @if($pb->truongPhong->anh_dai_dien)
                                        <img src="{{ asset($pb->truongPhong->anh_dai_dien) }}" class="avatar-circle" style="width:32px;height:32px;object-fit:cover;" alt="">
                                    @else
                                        <div class="avatar-circle" style="width:32px;height:32px;font-size:.74rem;background:{{ $pb->truongPhong->avatarColor() }}">
                                            {{ $pb->truongPhong->initials() }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold small">{{ $pb->truongPhong->ho_ten }}</div>
                                        <div class="muted" style="font-size:.72rem;">{{ $pb->truongPhong->ma_nv }}</div>
                                    </div>
                                </div>
                            @else
                                <span class="badge bg-light text-muted border fw-normal">Chưa bổ nhiệm</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($pb->nhanViens->count() > 0)
                                    <div class="avatar-stack">
                                        @foreach($pb->nhanViens->take(4) as $member)
                                            @if($member->anh_dai_dien)
                                                <img src="{{ asset($member->anh_dai_dien) }}" class="stack-item" style="object-fit:cover;" title="{{ $member->ho_ten }}">
                                            @else
                                                <span class="stack-item" style="background:{{ $member->avatarColor() }}" title="{{ $member->ho_ten }}">{{ $member->initials() }}</span>
                                            @endif
                                        @endforeach
                                        @if($pb->nhanViens->count() > 4)
                                            <span class="stack-item stack-more">+{{ $pb->nhanViens->count() - 4 }}</span>
                                        @endif
                                    </div>
                                @endif
                                <span class="small fw-semibold">{{ $pb->so_nhan_vien }} NV</span>
                            </div>
                        </td>
                        <td>
                            @if((int) ($pb->trang_thai ?? 1) === 1)
                                <span class="status-pill status-active"><span class="status-dot"></span> Hoạt động</span>
                            @else
                                <span class="status-pill status-inactive"><span class="status-dot"></span> Tạm ngưng</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light rounded-pill fw-semibold text-primary"
                                    data-bs-toggle="modal" data-bs-target="#membersModal-{{ $pb->id }}" title="Xem & điều phối nhân sự">
                                    <i class="fas fa-users me-1"></i> Nhân sự
                                </button>

                                @can('update', $pb)
                                <button type="button" class="btn btn-sm btn-light rounded-pill js-edit-pb"
                                    data-id="{{ $pb->id }}"
                                    data-ma="{{ $pb->ma_phongban }}"
                                    data-ten="{{ $pb->ten_phongban }}"
                                    data-mota="{{ $pb->mo_ta }}"
                                    data-tp="{{ $pb->truong_phong_id }}"
                                    data-status="{{ $pb->trang_thai ?? 1 }}"
                                    title="Chỉnh sửa phòng ban">
                                    <i class="fas fa-pen"></i>
                                </button>
                                @endcan

                                @can('delete', $pb)
                                <form action="{{ route('phongban.destroy', $pb->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa phòng ban {{ $pb->ten_phongban }}? Các nhân viên trong phòng sẽ chuyển sang trạng thái chưa phân phòng.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger rounded-pill" title="Xóa phòng ban">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-building-circle-exclamation fa-2x mb-2 opacity-25 d-block"></i>
                            Không tìm thấy phòng ban nào phù hợp.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($phongBans->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $phongBans->links() }}
        </div>
    @endif
</div>

{{-- MODAL QUẢN LÝ THÀNH VIÊN TỪNG PHÒNG BAN --}}
@foreach($phongBans as $pb)
<div class="modal fade" id="membersModal-{{ $pb->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:20px;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-sitemap text-primary me-2"></i>{{ $pb->ten_phongban }} ({{ $pb->ma_phongban }})
                    </h5>
                    <div class="muted">Danh sách thành viên hiện tại và phân bổ nhanh nhân sự vào phòng</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                @can('update', $pb)
                <form method="POST" action="{{ route('phongban.members.assign', $pb->id) }}" class="p-3 rounded-4 mb-3" style="background:#f8f5fd;border:1px solid #ede5fa;">
                    @csrf
                    <label class="form-label small fw-bold mb-2"><i class="fas fa-user-plus text-primary me-1"></i> Chọn nhân sự thêm vào {{ $pb->ten_phongban }} (giữ Ctrl để chọn nhiều):</label>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-9">
                            <select name="nhanvien_ids[]" class="form-select" multiple size="3" required>
                                @foreach($allNhanViens->where('phongban_id', '!=', $pb->id) as $candidate)
                                    <option value="{{ $candidate->id }}">
                                        {{ $candidate->ho_ten }} ({{ $candidate->ma_nv }}) — Hiện tại: {{ optional($candidate->phongban)->ten_phongban ?? 'Chưa phân phòng' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn-create justify-content-center py-2">
                                <i class="fas fa-check"></i> Gán vào phòng
                            </button>
                        </div>
                    </div>
                </form>
                @endcan

                <h6 class="fw-bold small text-uppercase text-muted mb-2">Thành viên trong phòng ({{ $pb->nhanViens->count() }})</h6>
                <div class="table-responsive" style="max-height:260px;">
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
                            @forelse($pb->nhanViens as $member)
                                <tr>
                                    <td>
                                        <span class="fw-bold small">{{ $member->ho_ten }}</span>
                                        <span class="badge bg-light text-dark border ms-1">{{ $member->ma_nv }}</span>
                                        @if((int) $pb->truong_phong_id === (int) $member->id)
                                            <span class="badge rounded-pill text-bg-warning ms-1">Trưởng phòng</span>
                                        @endif
                                        <div class="muted" style="font-size:.76rem;">{{ $member->email }}</div>
                                    </td>
                                    <td class="text-end">
                                        @can('update', $pb)
                                        <form method="POST" action="{{ route('phongban.members.remove', [$pb->id, $member->id]) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2" style="font-size:.75rem;">
                                                Gỡ khỏi phòng
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="text-center text-muted py-3 small">Chưa có nhân viên nào trong phòng ban này.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- MODAL THÊM PHÒNG BAN MỚI --}}
<div class="modal fade" id="createPhongBanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:20px;">
            <form method="POST" action="{{ route('phongban.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-building-circle-check text-primary me-2"></i>Thêm Phòng ban mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Mã phòng ban <span class="text-danger">*</span></label>
                            <input type="text" name="ma_phongban" class="form-control text-uppercase" placeholder="VD: PB_CNTT" value="{{ old('ma_phongban') }}" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Tên phòng ban <span class="text-danger">*</span></label>
                            <input type="text" name="ten_phongban" class="form-control" placeholder="VD: Phòng Công nghệ Thông tin" value="{{ old('ten_phongban') }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Bổ nhiệm Trưởng phòng</label>
                            <select name="truong_phong_id" class="form-select">
                                <option value="">-- Chọn Trưởng phòng (tùy chọn) --</option>
                                @foreach($allNhanViens as $nv)
                                    <option value="{{ $nv->id }}">{{ $nv->ho_ten }} ({{ $nv->ma_nv }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Trạng thái</label>
                            <select name="trang_thai" class="form-select">
                                <option value="1" selected>Hoạt động</option>
                                <option value="0">Tạm ngưng</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Mô tả chức năng / Nhiệm vụ</label>
                            <textarea name="mo_ta" rows="3" class="form-control" placeholder="Mô tả ngắn gọn nhiệm vụ chuyên môn của phòng ban...">{{ old('mo_ta') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn-create px-4">Lưu phòng ban</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL CHỈNH SỬA PHÒNG BAN --}}
<div class="modal fade" id="editPhongBanModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:20px;">
            <form method="POST" id="editPhongBanForm">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold"><i class="fas fa-pen-to-square text-primary me-2"></i>Chỉnh sửa Phòng ban</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Mã phòng ban <span class="text-danger">*</span></label>
                            <input type="text" name="ma_phongban" id="edit_pb_ma" class="form-control text-uppercase" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Tên phòng ban <span class="text-danger">*</span></label>
                            <input type="text" name="ten_phongban" id="edit_pb_ten" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Trưởng phòng</label>
                            <select name="truong_phong_id" id="edit_pb_tp" class="form-select">
                                <option value="">-- Chưa bổ nhiệm --</option>
                                @foreach($allNhanViens as $nv)
                                    <option value="{{ $nv->id }}">{{ $nv->ho_ten }} ({{ $nv->ma_nv }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Trạng thái</label>
                            <select name="trang_thai" id="edit_pb_status" class="form-select">
                                <option value="1">Hoạt động</option>
                                <option value="0">Tạm ngưng</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Mô tả chức năng / Nhiệm vụ</label>
                            <textarea name="mo_ta" id="edit_pb_mota" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn-create px-4">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.js-edit-pb').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editPhongBanForm').action = "{{ url('/phong-ban') }}/" + this.dataset.id;
            document.getElementById('edit_pb_ma').value = this.dataset.ma || '';
            document.getElementById('edit_pb_ten').value = this.dataset.ten || '';
            document.getElementById('edit_pb_mota').value = this.dataset.mota || '';
            document.getElementById('edit_pb_tp').value = this.dataset.tp || '';
            document.getElementById('edit_pb_status').value = this.dataset.status || '1';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editPhongBanModal')).show();
        });
    });
</script>
@endsection
