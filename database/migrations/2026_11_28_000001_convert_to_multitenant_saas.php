<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvertToMultitenantSaas extends Migration
{
    public function up()
    {
        // 0. Bảng doanhnghiep (Tenants)
        if (!Schema::hasTable('doanhnghiep')) {
            Schema::create('doanhnghiep', function (Blueprint $table) {
                $table->increments('id');
                $table->string('ma_dn', 30)->unique();
                $table->string('slug', 100)->unique();
                $table->string('ten_dn', 150);
                $table->string('mst', 30)->nullable();
                $table->string('email_lien_he', 100)->nullable();
                $table->string('so_dien_thoai', 20)->nullable();
                $table->string('dia_chi', 255)->nullable();
                $table->string('logo', 255)->nullable();
                $table->string('goi_cuoc', 20)->default('Free');
                $table->integer('gioi_han_nv')->default(20);
                $table->date('ngay_het_han')->nullable();
                $table->tinyInteger('trang_thai')->default(1);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        // 1. Bảng phongban
        if (!Schema::hasTable('phongban')) {
            Schema::create('phongban', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->string('ma_phongban', 20);
                $table->string('ten_phongban', 100);
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['doanhnghiep_id', 'ma_phongban'], 'uq_phongban_dn_ma');
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
            });
        } elseif (!Schema::hasColumn('phongban', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('phongban', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
            $this->dropUniqueIfExists('phongban', 'phongban_ma_phongban_unique');
            $this->dropUniqueIfExists('phongban', 'ma_phongban');
            Schema::table('phongban', function (Blueprint $table) {
                $table->unique(['doanhnghiep_id', 'ma_phongban'], 'uq_phongban_dn_ma');
            });
        }

        // 2. Bảng chucvu
        if (!Schema::hasTable('chucvu')) {
            Schema::create('chucvu', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->string('ten_chucvu', 100);
                $table->float('he_so_luong')->default(1.0);
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
            });
        } elseif (!Schema::hasColumn('chucvu', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('chucvu', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
        }

        // 3. Bảng nhanvien
        if (!Schema::hasTable('nhanvien')) {
            Schema::create('nhanvien', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id')->nullable();
                $table->string('ma_nv', 20);
                $table->string('ho_ten', 100);
                $table->string('email', 100)->unique();
                $table->string('mat_khau', 255);
                $table->string('so_dien_thoai', 15)->nullable();
                $table->string('anh_dai_dien', 255)->nullable();
                $table->string('cv_file', 255)->nullable();
                $table->unsignedInteger('phongban_id')->nullable();
                $table->unsignedInteger('chucvu_id')->nullable();
                $table->string('vai_tro', 20)->default('Employee');
                $table->tinyInteger('trang_thai')->default(1);
                $table->timestamp('created_at')->useCurrent();
                $table->unique(['doanhnghiep_id', 'ma_nv'], 'uq_nhanvien_dn_manv');
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
                $table->foreign('phongban_id')->references('id')->on('phongban')->onDelete('set null');
                $table->foreign('chucvu_id')->references('id')->on('chucvu')->onDelete('set null');
            });
        } elseif (!Schema::hasColumn('nhanvien', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('nhanvien', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->nullable()->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE `nhanvien` MODIFY COLUMN `vai_tro` ENUM('SuperAdmin', 'Admin', 'Manager', 'Employee') DEFAULT 'Employee'");
            }
            $this->dropUniqueIfExists('nhanvien', 'nhanvien_ma_nv_unique');
            $this->dropUniqueIfExists('nhanvien', 'ma_nv');
            Schema::table('nhanvien', function (Blueprint $table) {
                $table->unique(['doanhnghiep_id', 'ma_nv'], 'uq_nhanvien_dn_manv');
            });
        }

        // 4. Bảng calamviec
        if (!Schema::hasTable('calamviec')) {
            Schema::create('calamviec', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->string('ma_ca', 20);
                $table->string('ten_ca', 100);
                $table->time('gio_bat_dau');
                $table->time('gio_ket_thuc');
                $table->float('so_gio_cong')->default(8.0);
                $table->string('mau_nhan', 10)->default('#3B82F6');
                $table->unique(['doanhnghiep_id', 'ma_ca'], 'uq_calamviec_dn_maca');
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
            });
        } elseif (!Schema::hasColumn('calamviec', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('calamviec', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
            $this->dropUniqueIfExists('calamviec', 'calamviec_ma_ca_unique');
            $this->dropUniqueIfExists('calamviec', 'ma_ca');
            Schema::table('calamviec', function (Blueprint $table) {
                $table->unique(['doanhnghiep_id', 'ma_ca'], 'uq_calamviec_dn_maca');
            });
        }

        // 5. Bảng phanca
        if (!Schema::hasTable('phanca')) {
            Schema::create('phanca', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->unsignedInteger('nhanvien_id');
                $table->unsignedInteger('calamviec_id');
                $table->date('ngay_lam_viec');
                $table->string('ghi_chu', 255)->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['doanhnghiep_id', 'ngay_lam_viec']);
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
                $table->foreign('nhanvien_id')->references('id')->on('nhanvien')->onDelete('cascade');
                $table->foreign('calamviec_id')->references('id')->on('calamviec')->onDelete('cascade');
            });
        } elseif (!Schema::hasColumn('phanca', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('phanca', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index(['doanhnghiep_id', 'ngay_lam_viec']);
            });
        }

        // 6. Bảng chamcong
        if (!Schema::hasTable('chamcong')) {
            Schema::create('chamcong', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->unsignedInteger('phanca_id');
                $table->dateTime('gio_checkin')->nullable();
                $table->dateTime('gio_checkout')->nullable();
                $table->string('trang_thai', 20)->default('DungGio');
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
                $table->foreign('phanca_id')->references('id')->on('phanca')->onDelete('cascade');
            });
        } elseif (!Schema::hasColumn('chamcong', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('chamcong', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
        }

        // 7. Bảng dontu
        if (!Schema::hasTable('dontu')) {
            Schema::create('dontu', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('doanhnghiep_id');
                $table->unsignedInteger('nhanvien_id');
                $table->string('loai_don', 20);
                $table->date('ngay_nop');
                $table->date('ngay_ap_dung');
                $table->text('ly_do')->nullable();
                $table->string('trang_thai', 20)->default('ChoDuyet');
                $table->unsignedInteger('nguoi_duyet_id')->nullable();
                $table->index('doanhnghiep_id');
                $table->foreign('doanhnghiep_id')->references('id')->on('doanhnghiep')->onDelete('cascade');
                $table->foreign('nhanvien_id')->references('id')->on('nhanvien')->onDelete('cascade');
                $table->foreign('nguoi_duyet_id')->references('id')->on('nhanvien')->onDelete('set null');
            });
        } elseif (!Schema::hasColumn('dontu', 'doanhnghiep_id')) {
            $defaultDnId = $this->ensureDefaultTenant();
            Schema::table('dontu', function (Blueprint $table) use ($defaultDnId) {
                $table->unsignedInteger('doanhnghiep_id')->default($defaultDnId)->after('id');
                $table->index('doanhnghiep_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('dontu');
        Schema::dropIfExists('chamcong');
        Schema::dropIfExists('phanca');
        Schema::dropIfExists('calamviec');
        Schema::dropIfExists('nhanvien');
        Schema::dropIfExists('chucvu');
        Schema::dropIfExists('phongban');
        Schema::dropIfExists('doanhnghiep');
    }

    private function ensureDefaultTenant(): int
    {
        $existing = DB::table('doanhnghiep')->orderBy('id')->first();
        if ($existing) {
            return (int) $existing->id;
        }

        return (int) DB::table('doanhnghiep')->insertGetId([
            'ma_dn' => 'HAPPYTIME',
            'slug' => 'happytime',
            'ten_dn' => 'Công ty Cổ phần HappyTime Việt Nam',
            'email_lien_he' => 'admin@happytime.vn',
            'goi_cuoc' => 'Pro',
            'gioi_han_nv' => 200,
            'trang_thai' => 1,
        ]);
    }

    private function dropUniqueIfExists(string $table, string $indexName): void
    {
        try {
            Schema::table($table, function (Blueprint $t) use ($indexName) {
                $t->dropUnique($indexName);
            });
        } catch (\Throwable $e) {
            // Index does not exist on this driver/schema
        }
    }
}
