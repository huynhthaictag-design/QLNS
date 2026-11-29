<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhancePhongbanProfileAndNotifications extends Migration
{
    public function up()
    {
        // 1. Nâng cấp bảng phongban (Mô tả, Trưởng phòng, Trạng thái)
        if (Schema::hasTable('phongban')) {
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

        // 2. Nâng cấp bảng nhanvien (Hoàn thiện các trường thông tin Edit Profile)
        if (Schema::hasTable('nhanvien')) {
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

        // 3. Bảng notifications chuẩn của Laravel Database Notifications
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
    }

    public function down()
    {
        Schema::dropIfExists('notifications');

        if (Schema::hasTable('nhanvien')) {
            Schema::table('nhanvien', function (Blueprint $table) {
                $cols = ['ngay_sinh', 'gioi_tinh', 'dia_chi', 'quoc_gia', 'gioi_thieu', 'ky_nang', 'linkedin_url', 'website_url'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('nhanvien', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('phongban')) {
            Schema::table('phongban', function (Blueprint $table) {
                $cols = ['mo_ta', 'truong_phong_id', 'trang_thai'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('phongban', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
}
