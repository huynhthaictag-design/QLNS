<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PhongBan extends Model
{
    use BelongsToTenant;

    protected $table = 'phongban';
    const UPDATED_AT = null;

    protected $fillable = [
        'doanhnghiep_id',
        'ma_phongban',
        'ten_phongban',
        'mo_ta',
        'truong_phong_id',
        'trang_thai',
    ];

    protected $casts = [
        'trang_thai' => 'integer',
        'created_at' => 'datetime',
    ];

    public function truongPhong()
    {
        return $this->belongsTo(NhanVien::class, 'truong_phong_id');
    }

    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'phongban_id');
    }

    public function activeNhanViens()
    {
        return $this->hasMany(NhanVien::class, 'phongban_id')->where('trang_thai', 1);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('trang_thai', 1);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $kw = trim((string) $keyword);
        if ($kw === '') {
            return $query;
        }

        return $query->where(function (Builder $sub) use ($kw) {
            $sub->where('ten_phongban', 'like', "%{$kw}%")
                ->orWhere('ma_phongban', 'like', "%{$kw}%")
                ->orWhere('mo_ta', 'like', "%{$kw}%");
        });
    }

    public function getStatusLabelAttribute(): string
    {
        return (int) ($this->trang_thai ?? 1) === 1 ? 'Hoạt động' : 'Tạm ngưng';
    }
}
