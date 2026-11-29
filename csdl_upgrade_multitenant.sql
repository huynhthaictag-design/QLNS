-- =====================================================================
-- SCRIPT NÂNG CẤP CSDL HIỆN TẠI LÊN MULTI-TENANT SaaS (GIỮ NGUYÊN DỮ LIỆU CŨ)
-- Sử dụng khi bạn đang có sẵn CSDL `qlns` phiên bản đơn doanh nghiệp
-- =====================================================================
USE `qlns`;

-- 1. Tạo bảng doanhnghiep
CREATE TABLE IF NOT EXISTS `doanhnghiep` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ma_dn` VARCHAR(30) NOT NULL UNIQUE,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `ten_dn` VARCHAR(150) NOT NULL,
    `mst` VARCHAR(30) DEFAULT NULL,
    `email_lien_he` VARCHAR(100) DEFAULT NULL,
    `so_dien_thoai` VARCHAR(20) DEFAULT NULL,
    `dia_chi` VARCHAR(255) DEFAULT NULL,
    `logo` VARCHAR(255) DEFAULT NULL,
    `goi_cuoc` ENUM('Free', 'Starter', 'Pro', 'Enterprise') DEFAULT 'Free',
    `gioi_han_nv` INT NOT NULL DEFAULT 20,
    `ngay_het_han` DATE DEFAULT NULL,
    `trang_thai` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Khởi tạo doanh nghiệp mặc định cho toàn bộ dữ liệu hiện có
INSERT IGNORE INTO `doanhnghiep` (`id`, `ma_dn`, `slug`, `ten_dn`, `email_lien_he`, `goi_cuoc`, `gioi_han_nv`, `trang_thai`)
VALUES (1, 'HAPPYTIME', 'happytime', 'Công ty Cổ phần HappyTime Việt Nam', 'admin@happytime.vn', 'Pro', 200, 1);

-- 3. Thêm cột doanhnghiep_id vào các bảng nghiệp vụ và gán về doanh nghiệp #1
ALTER TABLE `phongban` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;
ALTER TABLE `chucvu` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;
ALTER TABLE `nhanvien` ADD COLUMN `doanhnghiep_id` INT DEFAULT 1 AFTER `id`;
ALTER TABLE `calamviec` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;
ALTER TABLE `phanca` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;
ALTER TABLE `chamcong` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;
ALTER TABLE `dontu` ADD COLUMN `doanhnghiep_id` INT NOT NULL DEFAULT 1 AFTER `id`;

-- 4. Mở rộng ENUM vai_tro của nhanvien để hỗ trợ SuperAdmin
ALTER TABLE `nhanvien` MODIFY COLUMN `vai_tro` ENUM('SuperAdmin', 'Admin', 'Manager', 'Employee') DEFAULT 'Employee';

-- 5. Chuyển đổi các ràng buộc UNIQUE toàn cục sang UNIQUE theo từng doanh nghiệp
ALTER TABLE `phongban` DROP INDEX `ma_phongban`, ADD UNIQUE KEY `uq_phongban_dn_ma` (`doanhnghiep_id`, `ma_phongban`);
ALTER TABLE `nhanvien` DROP INDEX `ma_nv`, ADD UNIQUE KEY `uq_nhanvien_dn_manv` (`doanhnghiep_id`, `ma_nv`);
ALTER TABLE `calamviec` DROP INDEX `ma_ca`, ADD UNIQUE KEY `uq_calamviec_dn_maca` (`doanhnghiep_id`, `ma_ca`);

-- 6. Bổ sung khóa ngoại tham chiếu đến doanhnghiep
ALTER TABLE `phongban` ADD CONSTRAINT `fk_phongban_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `chucvu` ADD CONSTRAINT `fk_chucvu_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `nhanvien` ADD CONSTRAINT `fk_nhanvien_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `calamviec` ADD CONSTRAINT `fk_calamviec_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `phanca` ADD CONSTRAINT `fk_phanca_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `chamcong` ADD CONSTRAINT `fk_chamcong_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;
ALTER TABLE `dontu` ADD CONSTRAINT `fk_dontu_dn` FOREIGN KEY (`doanhnghiep_id`) REFERENCES `doanhnghiep`(`id`) ON DELETE CASCADE;

-- 7. Tạo tài khoản Super Admin mặc định (Mật khẩu: 123456)
INSERT IGNORE INTO `nhanvien` (`doanhnghiep_id`, `ma_nv`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `trang_thai`)
VALUES (NULL, 'SA001', 'Super Admin (Quản trị Nền tảng)', 'superadmin@happytime.vn', '$2y$12$BGQ0JtK3B3xwrWZEDovJ5On.5xb2fJxC0raNDrCzJAGmoRdS.6UZq', 'SuperAdmin', 1);
