CREATE DATABASE IF NOT EXISTS `qlns` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `qlns`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `dontu`;
DROP TABLE IF EXISTS `chamcong`;
DROP TABLE IF EXISTS `phanca`;
DROP TABLE IF EXISTS `calamviec`;
DROP TABLE IF EXISTS `nhanvien`;
DROP TABLE IF EXISTS `chucvu`;
DROP TABLE IF EXISTS `phongban`;
DROP TABLE IF EXISTS `doanhnghiep`;
SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- 0. BẢNG DOANH NGHIỆP (TENANTS - KIẾN TRÚC MULTI-TENANT SaaS)
-- =========================================================
CREATE TABLE IF NOT EXISTS `doanhnghiep` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_dn` VARCHAR(30) NOT NULL UNIQUE COMMENT 'Mã doanh nghiệp dùng khi nhân viên đăng ký (VD: HAPPYTIME)',
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `ten_dn` VARCHAR(150) NOT NULL,
    `mst` VARCHAR(30) DEFAULT NULL COMMENT 'Mã số thuế',
    `email_lien_he` VARCHAR(100) DEFAULT NULL,
    `so_dien_thoai` VARCHAR(20) DEFAULT NULL,
    `dia_chi` VARCHAR(255) DEFAULT NULL,
    `logo` VARCHAR(255) DEFAULT NULL,
    `goi_cuoc` ENUM('Free', 'Starter', 'Pro', 'Enterprise') DEFAULT 'Free',
    `gioi_han_nv` INT NOT NULL DEFAULT 20 COMMENT 'Giới hạn số nhân sự tối đa theo gói SaaS',
    `ngay_het_han` DATE DEFAULT NULL COMMENT 'Ngày hết hạn thuê bao (NULL = Không giới hạn)',
    `trang_thai` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm khóa dịch vụ',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 1. BẢNG PHÒNG BAN (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `phongban` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `ma_phongban` VARCHAR(20) NOT NULL,
    `ten_phongban` VARCHAR(100) NOT NULL,
    `mo_ta` VARCHAR(255) DEFAULT NULL,
    `truong_phong_id` INT DEFAULT NULL,
    `trang_thai` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_phongban_dn_ma` (`doanhnghiep_id`, `ma_phongban`),
    INDEX `idx_phongban_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_phongban_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 2. BẢNG CHỨC VỤ (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `chucvu` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `ten_chucvu` VARCHAR(100) NOT NULL,
    `he_so_luong` FLOAT DEFAULT 1.0,
    INDEX `idx_chucvu_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_chucvu_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 3. BẢNG NHÂN VIÊN & NGƯỜI DÙNG NỀN TẢNG
-- (SuperAdmin có doanhnghiep_id = NULL; nhân sự công ty có doanhnghiep_id > 0)
-- =========================================================
CREATE TABLE IF NOT EXISTS `nhanvien` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT DEFAULT NULL,
    `ma_nv` VARCHAR(20) NOT NULL,
    `ho_ten` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `mat_khau` VARCHAR(255) NOT NULL,
    `so_dien_thoai` VARCHAR(15) DEFAULT NULL,
    `ngay_sinh` DATE DEFAULT NULL,
    `gioi_tinh` VARCHAR(15) DEFAULT NULL,
    `dia_chi` VARCHAR(255) DEFAULT NULL,
    `quoc_gia` VARCHAR(80) DEFAULT 'Việt Nam',
    `gioi_thieu` TEXT DEFAULT NULL,
    `ky_nang` VARCHAR(500) DEFAULT NULL,
    `linkedin_url` VARCHAR(255) DEFAULT NULL,
    `website_url` VARCHAR(255) DEFAULT NULL,
    `anh_dai_dien` VARCHAR(255) DEFAULT NULL,
    `cv_file` VARCHAR(255) DEFAULT NULL,
    `phongban_id` INT DEFAULT NULL,
    `chucvu_id` INT DEFAULT NULL,
    `vai_tro` ENUM('SuperAdmin', 'Admin', 'Manager', 'Employee') DEFAULT 'Employee',
    `trang_thai` TINYINT(1) DEFAULT 1 COMMENT '1: Active, 0: Locked, 2: Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_nhanvien_dn_manv` (`doanhnghiep_id`, `ma_nv`),
    INDEX `idx_nhanvien_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_nhanvien_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_nhanvien_pb` FOREIGN KEY (`phongban_id`) REFERENCES `phongban`(`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_nhanvien_cv` FOREIGN KEY (`chucvu_id`) REFERENCES `chucvu`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 4. BẢNG CA LÀM VIỆC (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `calamviec` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `ma_ca` VARCHAR(20) NOT NULL,
    `ten_ca` VARCHAR(100) NOT NULL,
    `gio_bat_dau` TIME NOT NULL,
    `gio_ket_thuc` TIME NOT NULL,
    `so_gio_cong` FLOAT DEFAULT 8.0,
    `mau_nhan` VARCHAR(10) DEFAULT '#3B82F6',
    UNIQUE KEY `uq_calamviec_dn_maca` (`doanhnghiep_id`, `ma_ca`),
    INDEX `idx_calamviec_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_calamviec_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 5. BẢNG PHÂN CA (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `phanca` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `nhanvien_id` INT NOT NULL,
    `calamviec_id` INT NOT NULL,
    `ngay_lam_viec` DATE NOT NULL,
    `ghi_chu` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_phanca_dn_ngay` (`doanhnghiep_id`, `ngay_lam_viec`),
    CONSTRAINT `fk_phanca_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_phanca_nv` FOREIGN KEY (`nhanvien_id`) REFERENCES `nhanvien`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_phanca_ca` FOREIGN KEY (`calamviec_id`) REFERENCES `calamviec`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 6. BẢNG CHẤM CÔNG (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `chamcong` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `phanca_id` INT NOT NULL,
    `gio_checkin` DATETIME DEFAULT NULL,
    `gio_checkout` DATETIME DEFAULT NULL,
    `trang_thai` ENUM('DungGio', 'DiTre', 'VeSom', 'VangMat') DEFAULT 'DungGio',
    INDEX `idx_chamcong_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_chamcong_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_chamcong_pc` FOREIGN KEY (`phanca_id`) REFERENCES `phanca`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 7. BẢNG ĐƠN TỪ (CÔ LẬP THEO DOANH NGHIỆP)
-- =========================================================
CREATE TABLE IF NOT EXISTS `dontu` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `doanhnghiep_id` INT NOT NULL,
    `nhanvien_id` INT NOT NULL,
    `loai_don` ENUM('NghiPhep', 'DoiCa', 'DiTreVeSom') NOT NULL,
    `ngay_nop` DATE NOT NULL,
    `ngay_ap_dung` DATE NOT NULL,
    `ly_do` TEXT,
    `trang_thai` ENUM('ChoDuyet', 'DaDuyet', 'TuChoi') DEFAULT 'ChoDuyet',
    `nguoi_duyet_id` INT DEFAULT NULL,
    INDEX `idx_dontu_dn` (`doanhnghiep_id`),
    CONSTRAINT `fk_dontu_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dontu_nv` FOREIGN KEY (`nhanvien_id`) REFERENCES `nhanvien`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_dontu_duyet` FOREIGN KEY (`nguoi_duyet_id`) REFERENCES `nhanvien`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- 8. BẢNG NOTIFICATIONS (LARAVEL DATABASE NOTIFICATIONS)
-- =========================================================
CREATE TABLE IF NOT EXISTS `notifications` (
    `id` CHAR(36) NOT NULL PRIMARY KEY,
    `type` VARCHAR(191) NOT NULL,
    `notifiable_type` VARCHAR(191) NOT NULL,
    `notifiable_id` BIGINT UNSIGNED NOT NULL,
    `data` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    INDEX `idx_notifications_notifiable` (`notifiable_type`, `notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- NẠP DỮ LIỆU MẪU MULTI-TENANT SaaS (MẬT KHẨU MẶC ĐỊNH: 123456)
-- =========================================================

-- 1. Tạo 2 Doanh nghiệp (Tenants) độc lập
INSERT INTO `doanhnghiep` (`id`, `ma_dn`, `slug`, `ten_dn`, `mst`, `email_lien_he`, `so_dien_thoai`, `dia_chi`, `goi_cuoc`, `gioi_han_nv`, `ngay_het_han`, `trang_thai`) VALUES
(1, 'HAPPYTIME', 'happytime', 'Công ty Cổ phần HappyTime Việt Nam', '0108889999', 'contact@happytime.vn', '0909123456', 'Long Xuyên, An Giang', 'Pro', 200, DATE_ADD(CURRENT_DATE, INTERVAL 365 DAY), 1),
(2, 'TECHNOVA', 'technova', 'Công ty TNHH Công nghệ TechNova', '0316668888', 'hr@technova.vn', '0918888999', 'Quận 1, TP. Hồ Chí Minh', 'Starter', 50, DATE_ADD(CURRENT_DATE, INTERVAL 180 DAY), 1);

-- 2. Phòng ban riêng biệt cho từng doanh nghiệp (cùng mã PB_NS, PB_KT nhưng thuộc 2 công ty khác nhau)
INSERT INTO `phongban` (`id`, `doanhnghiep_id`, `ma_phongban`, `ten_phongban`) VALUES
(1, 1, 'PB_NS', 'Phòng Nhân sự'),
(2, 1, 'PB_KT', 'Phòng Kỹ thuật'),
(3, 2, 'PB_NS', 'Ban Quản trị Nhân lực'),
(4, 2, 'PB_KT', ' Trung tâm Phát triển Phần mềm');

-- 3. Chức vụ riêng biệt cho từng doanh nghiệp
INSERT INTO `chucvu` (`id`, `doanhnghiep_id`, `ten_chucvu`, `he_so_luong`) VALUES
(1, 1, 'Trưởng phòng', 2.0),
(2, 1, 'Nhân viên', 1.0),
(3, 2, 'Giám đốc Công nghệ', 3.0),
(4, 2, 'Kỹ sư Phần mềm', 1.5);

-- 4. Ca làm việc riêng cho từng doanh nghiệp
INSERT INTO `calamviec` (`id`, `doanhnghiep_id`, `ma_ca`, `ten_ca`, `gio_bat_dau`, `gio_ket_thuc`, `so_gio_cong`, `mau_nhan`) VALUES
(1, 1, 'CASANG', 'Ca Sáng', '08:00:00', '12:00:00', 4.0, '#F97316'),
(2, 1, 'CACHIEU', 'Ca Chiều', '13:00:00', '17:00:00', 4.0, '#A855F7'),
(3, 1, 'CAEXCEL', 'Ca Hành Chính Linh Hoạt', '08:30:00', '17:30:00', 8.0, '#22C55E'),
(4, 2, 'CASANG', 'Ca Sáng TechNova', '08:30:00', '12:00:00', 3.5, '#0EA5E9'),
(5, 2, 'CAFULL', 'Ca Full-time Agile', '09:00:00', '18:00:00', 8.0, '#6366F1');

-- 5. Tài khoản Super Admin toàn nền tảng + Nhân sự của từng công ty (Mật khẩu tất cả: 123456)
INSERT INTO `nhanvien` (`id`, `doanhnghiep_id`, `ma_nv`, `ho_ten`, `email`, `mat_khau`, `so_dien_thoai`, `phongban_id`, `chucvu_id`, `vai_tro`, `trang_thai`) VALUES
(1, NULL, 'SA001', 'Super Admin (Quản trị Nền tảng)', 'superadmin@happytime.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', '0900000001', NULL, NULL, 'SuperAdmin', 1),
(2, 1, 'NV001', 'Nguyễn Huy Minh (Admin HappyTime)', 'admin@happytime.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', '0901111222', 1, 1, 'Admin', 1),
(3, 1, 'NV002', 'Trần Minh Anh (NV HappyTime)', 'nv@happytime.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', '0901111333', 2, 2, 'Employee', 1),
(4, 2, 'NV001', 'Lê Hoàng Nam (Admin TechNova)', 'admin@technova.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', '0912222333', 3, 3, 'Admin', 1),
(5, 2, 'NV002', 'Phạm Thu Hà (Dev TechNova)', 'dev@technova.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', '0912222444', 4, 4, 'Employee', 1);

-- 6. Phân ca mẫu cô lập theo từng doanh nghiệp
INSERT INTO `phanca` (`doanhnghiep_id`, `nhanvien_id`, `calamviec_id`, `ngay_lam_viec`, `ghi_chu`) VALUES
(1, 2, 1, CURRENT_DATE, 'Điều hành ca sáng'),
(1, 3, 3, CURRENT_DATE, 'Trực kỹ thuật'),
(2, 4, 5, CURRENT_DATE, 'Sprint Planning'),
(2, 5, 5, CURRENT_DATE, 'Phát triển tính năng');
