<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DoanhNghiep extends Model
{
    protected $table = 'doanhnghiep';
    const UPDATED_AT = null;

    protected $fillable = [
        'ma_dn',
        'slug',
        'ten_dn',
        'mst',
        'email_lien_he',
        'so_dien_thoai',
        'dia_chi',
        'logo',
        'goi_cuoc',
        'gioi_han_nv',
        'ngay_het_han',
        'trang_thai',
    ];

    protected $casts = [
        'gioi_han_nv' => 'integer',
        'trang_thai' => 'integer',
        'ngay_het_han' => 'date',
    ];

    public static function planPresets(): array
    {
        return [
            'Free' => [
                'label' => 'Free (Miễn phí)',
                'limit' => 20,
                'price' => 0,
                'badge' => 'secondary',
            ],
            'Starter' => [
                'label' => 'Starter',
                'limit' => 50,
                'price' => 499000,
                'badge' => 'info',
            ],
            'Pro' => [
                'label' => 'Pro Business',
                'limit' => 200,
                'price' => 1490000,
                'badge' => 'primary',
            ],
            'Enterprise' => [
                'label' => 'Enterprise',
                'limit' => 9999,
                'price' => 3990000,
                'badge' => 'warning',
            ],
        ];
    }

    public function phongBans()
    {
        return $this->hasMany(PhongBan::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function chucVus()
    {
        return $this->hasMany(ChucVu::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function nhanViens()
    {
        return $this->hasMany(NhanVien::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function caLamViecs()
    {
        return $this->hasMany(CaLamViec::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function phanCas()
    {
        return $this->hasMany(PhanCa::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function chamCongs()
    {
        return $this->hasMany(ChamCong::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function donTus()
    {
        return $this->hasMany(DonTu::class, 'doanhnghiep_id')->withoutGlobalScopes();
    }

    public function isActive(): bool
    {
        return (int) $this->trang_thai === 1;
    }

    public function isExpired(): bool
    {
        if (!$this->ngay_het_han) {
            return false;
        }

        return Carbon::parse($this->ngay_het_han)->endOfDay()->isPast();
    }

    public function currentEmployeeCount(): int
    {
        return NhanVien::withoutGlobalScopes()
            ->where('doanhnghiep_id', $this->id)
            ->whereIn('trang_thai', [0, 1])
            ->count();
    }

    public function canAddEmployee(int $adding = 1): bool
    {
        return ($this->currentEmployeeCount() + $adding) <= (int) $this->gioi_han_nv;
    }

    public function planInfo(): array
    {
        $presets = self::planPresets();

        return $presets[$this->goi_cuoc] ?? $presets['Free'];
    }

    public function monthlyPrice(): int
    {
        if (!$this->isActive() || $this->isExpired()) {
            return 0;
        }

        return (int) ($this->planInfo()['price'] ?? 0);
    }

    /**
     * Khởi tạo danh mục mẫu (Phòng ban, Chức vụ, Ca làm việc) cho doanh nghiệp mới đăng ký.
     */
    public function seedDefaultCatalog(): array
    {
        $pbNs = PhongBan::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_phongban' => 'PB_HCNS'],
            ['ten_phongban' => 'Phòng Hành chính - Nhân sự']
        );
        PhongBan::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_phongban' => 'PB_KT'],
            ['ten_phongban' => 'Phòng Kỹ thuật']
        );
        PhongBan::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_phongban' => 'PB_KD'],
            ['ten_phongban' => 'Phòng Kinh doanh']
        );

        $cvGiamDoc = ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ten_chucvu' => 'Giám đốc / Quản trị'],
            ['he_so_luong' => 3.0]
        );
        ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ten_chucvu' => 'Trưởng phòng'],
            ['he_so_luong' => 2.0]
        );
        ChucVu::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ten_chucvu' => 'Nhân viên'],
            ['he_so_luong' => 1.0]
        );

        CaLamViec::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_ca' => 'CASANG'],
            ['ten_ca' => 'Ca Sáng', 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '12:00:00', 'so_gio_cong' => 4.0, 'mau_nhan' => '#F97316']
        );
        CaLamViec::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_ca' => 'CACHIEU'],
            ['ten_ca' => 'Ca Chiều', 'gio_bat_dau' => '13:00:00', 'gio_ket_thuc' => '17:00:00', 'so_gio_cong' => 4.0, 'mau_nhan' => '#A855F7']
        );
        CaLamViec::withoutGlobalScopes()->firstOrCreate(
            ['doanhnghiep_id' => $this->id, 'ma_ca' => 'CAHC'],
            ['ten_ca' => 'Ca Hành Chính', 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '17:00:00', 'so_gio_cong' => 8.0, 'mau_nhan' => '#22C55E']
        );

        return [
            'phongban' => $pbNs,
            'chucvu' => $cvGiamDoc,
        ];
    }
}
