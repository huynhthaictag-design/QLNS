<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class NhanVien extends Model
{
    use BelongsToTenant;
    use Notifiable;

    protected $table = 'nhanvien';
    const UPDATED_AT = null;

    protected $fillable = [
        'doanhnghiep_id',
        'ma_nv',
        'ho_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'ngay_sinh',
        'gioi_tinh',
        'dia_chi',
        'quoc_gia',
        'gioi_thieu',
        'ky_nang',
        'linkedin_url',
        'website_url',
        'anh_dai_dien',
        'cv_file',
        'phongban_id',
        'chucvu_id',
        'vai_tro',
        'trang_thai',
    ];

    protected $hidden = ['mat_khau'];

    protected $casts = [
        'ngay_sinh' => 'date',
        'created_at' => 'datetime',
        'trang_thai' => 'integer',
    ];

    /**
     * Đồng bộ morph class với App\Models\User để Laravel Notifications dùng chung cho auth()->user().
     */
    public function getMorphClass()
    {
        return User::class;
    }

    public function phongban()
    {
        return $this->belongsTo(PhongBan::class, 'phongban_id');
    }

    public function chucvu()
    {
        return $this->belongsTo(ChucVu::class, 'chucvu_id');
    }

    /**
     * Eloquent Mutator: chuẩn hóa chuỗi kỹ năng phân tách bằng dấu phẩy.
     */
    public function setKyNangAttribute($value): void
    {
        if (is_array($value)) {
            $items = $value;
        } else {
            $items = explode(',', (string) $value);
        }

        $cleaned = array_values(array_unique(array_filter(array_map('trim', $items), function ($item) {
            return $item !== '';
        })));

        $this->attributes['ky_nang'] = empty($cleaned) ? null : implode(', ', $cleaned);
    }

    /**
     * Eloquent Accessor: trả về mảng kỹ năng để hiển thị dạng thẻ (tags) trên trang Profile.
     */
    public function getSkillsListAttribute(): array
    {
        if (!empty($this->ky_nang)) {
            return array_values(array_filter(array_map('trim', explode(',', $this->ky_nang))));
        }

        $defaults = [];
        if ($this->phongban) {
            $defaults[] = $this->phongban->ten_phongban;
        }
        if ($this->chucvu) {
            $defaults[] = $this->chucvu->ten_chucvu;
        }

        return array_merge($defaults, ['Làm việc nhóm', 'Quản lý thời gian']);
    }

    /**
     * Eloquent Accessor: tính tỷ lệ hoàn thiện hồ sơ cá nhân (0% -> 100%).
     */
    public function getProfileCompletionAttribute(): int
    {
        $fields = [
            !empty($this->ho_ten),
            !empty($this->so_dien_thoai),
            !empty($this->anh_dai_dien),
            !empty($this->cv_file),
            !empty($this->ngay_sinh),
            !empty($this->dia_chi),
            !empty($this->gioi_thieu),
            !empty($this->ky_nang),
        ];

        $filled = count(array_filter($fields));

        return (int) round(($filled / count($fields)) * 100);
    }

    public function getGioiTinhLabelAttribute(): string
    {
        $map = [
            'Nam' => 'Nam',
            'Nu' => 'Nữ',
            'Khac' => 'Khác',
        ];

        return $map[$this->gioi_tinh ?? ''] ?? 'Chưa cập nhật';
    }

    public function roleLabel()
    {
        if ($this->vai_tro === 'SuperAdmin') {
            return 'Super Admin';
        }
        if ($this->vai_tro === 'Employee' || $this->vai_tro === 'User') {
            return 'User';
        }

        return $this->vai_tro ?: 'User';
    }

    public function statusLabel()
    {
        if ((int) $this->trang_thai === 1) {
            return 'Active';
        }
        if ((int) $this->trang_thai === 2) {
            return 'Pending';
        }

        return 'Inactive';
    }

    public function initials()
    {
        $parts = preg_split('/\s+/', trim((string) $this->ho_ten));
        if (!$parts || $parts[0] === '') {
            return '?';
        }
        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1));
        }

        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
    }

    public function avatarColor()
    {
        $palette = ['#8b5cf6', '#06b6d4', '#f59e0b', '#ec4899', '#10b981', '#3b82f6', '#ef4444', '#14b8a6'];

        return $palette[$this->id % count($palette)];
    }
}
