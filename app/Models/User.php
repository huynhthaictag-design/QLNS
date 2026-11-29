<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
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

    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    public function phanCas()
    {
        return $this->hasMany(PhanCa::class, 'nhanvien_id');
    }

    public function phongBan()
    {
        return $this->belongsTo(PhongBan::class, 'phongban_id', 'id');
    }

    public function chucvu()
    {
        return $this->belongsTo(ChucVu::class, 'chucvu_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->vai_tro === 'SuperAdmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->vai_tro, ['Admin', 'SuperAdmin'], true);
    }

    public function canManage(): bool
    {
        return in_array($this->vai_tro, ['Admin', 'Manager', 'SuperAdmin'], true) && (int) $this->trang_thai === 1;
    }

    public function isActive(): bool
    {
        return (int) $this->trang_thai === 1;
    }

    public function isPending(): bool
    {
        return (int) $this->trang_thai === 2;
    }

    public function roleLabel(): string
    {
        if ($this->vai_tro === 'SuperAdmin') {
            return 'Super Admin';
        }
        if ((int) $this->trang_thai === 2) {
            return 'Đợi duyệt';
        }
        if ($this->vai_tro === 'Employee' || $this->vai_tro === 'User') {
            return 'User';
        }

        return $this->vai_tro ?: 'User';
    }

    public function initials(): string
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
}
