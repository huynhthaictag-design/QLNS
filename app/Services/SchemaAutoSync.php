<?php

namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SchemaAutoSync
{
    /**
     * Đảm bảo CSDL MySQL hiện hành trên WAMP tự động có đủ các cột nâng cấp v2
     * (Phòng ban nâng cao, Edit Profile đầy đủ & bảng Laravel Notifications) mà không mất dữ liệu cũ.
     */
    public static function ensureUpToDate(): void
    {
        if (Cache::get('qlns_schema_v2_synced') === true) {
            return;
        }

        try {
            if (!Schema::hasTable('phongban') || !Schema::hasTable('nhanvien')) {
                return;
            }

            if (!Schema::hasColumn('phongban', 'mo_ta') || !Schema::hasColumn('phongban', 'truong_phong_id') || !Schema::hasColumn('phongban', 'trang_thai')) {
                Schema::table('phongban', function (Blueprint $table) {
                    if (!Schema::hasColumn('phongban', 'mo_ta')) {
                        $table->string('mo_ta', 255)->nullable()->after('ten_phongban');
                    }
                    if (!Schema::hasColumn('phongban', 'truong_phong_id')) {
                        $table->unsignedInteger('truong_phong_id')->nullable()->after('mo_ta');
                    }
                    if (!Schema::hasColumn('phongban', 'trang_thai')) {
                        $table->tinyInteger('trang_thai')->default(1)->after('truong_phong_id');
                    }
                });
            }

            if (!Schema::hasColumn('nhanvien', 'gioi_thieu') || !Schema::hasColumn('nhanvien', 'ky_nang')) {
                Schema::table('nhanvien', function (Blueprint $table) {
                    if (!Schema::hasColumn('nhanvien', 'ngay_sinh')) {
                        $table->date('ngay_sinh')->nullable()->after('so_dien_thoai');
                    }
                    if (!Schema::hasColumn('nhanvien', 'gioi_tinh')) {
                        $table->string('gioi_tinh', 15)->nullable()->after('ngay_sinh');
                    }
                    if (!Schema::hasColumn('nhanvien', 'dia_chi')) {
                        $table->string('dia_chi', 255)->nullable()->after('gioi_tinh');
                    }
                    if (!Schema::hasColumn('nhanvien', 'quoc_gia')) {
                        $table->string('quoc_gia', 80)->nullable()->default('Việt Nam')->after('dia_chi');
                    }
                    if (!Schema::hasColumn('nhanvien', 'gioi_thieu')) {
                        $table->text('gioi_thieu')->nullable()->after('quoc_gia');
                    }
                    if (!Schema::hasColumn('nhanvien', 'ky_nang')) {
                        $table->string('ky_nang', 500)->nullable()->after('gioi_thieu');
                    }
                    if (!Schema::hasColumn('nhanvien', 'linkedin_url')) {
                        $table->string('linkedin_url', 255)->nullable()->after('ky_nang');
                    }
                    if (!Schema::hasColumn('nhanvien', 'website_url')) {
                        $table->string('website_url', 255)->nullable()->after('linkedin_url');
                    }
                });
            }

            if (!Schema::hasTable('notifications')) {
                Schema::create('notifications', function (Blueprint $table) {
                    $table->uuid('id')->primary();
                    $table->string('type');
                    $table->morphs('notifiable');
                    $table->text('data');
                    $table->timestamp('read_at')->nullable();
                    $table->timestamps();
                });
            }

            Cache::forever('qlns_schema_v2_synced', true);
        } catch (\Throwable $e) {
            // Bỏ qua nếu kết nối DB chưa sẵn sàng trong lúc chạy CLI độc lập
        }
    }
}
