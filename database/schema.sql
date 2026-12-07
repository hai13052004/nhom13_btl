CREATE TABLE if NOT EXISTS nguoi_dung (
ma_nguoi_dung INT UNSIGNED AUTO_INCREMENT PRIMARY 	KEY,
ho_ten VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
mat_khau VARCHAR(255) NOT NULL,
anh_dai_dien VARCHAR(255) null,
vai_tro ENUM('user','admin')NOT NULL DEFAULT 'user',
ngay_tao DATETIME NOT null DEFAULT CURRENT_TIMESTAMP,
trang_thai TINYINT(1) NOT NULL DEFAULT 0
)
ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ;
CREATE TABLE if NOT EXISTS tai_lieu (
ma_tai_lieu INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
ma_nguoi_dung INT UNSIGNED NOT NULL,
ma_danh_muc INT UNSIGNED null,
tieu_de VARCHAR(255) NOT NULL,
mo_ta TEXT NULL,
ten_tep VARCHAR(255) NOT NULL,
duong_dan_tep  VARCHAR(255) NOT NULL UNIQUE,
loai_tep VARCHAR(50) NOT NULL,
kich_thuoc_tep BIGINT unsigned NOT NULL,
che_do_hien_thi ENUM ('rieng_tu','cong_khai','chia_se') NOT NULL DEFAULT 'cong_khai',
ngay_tai_len DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
ngay_cap_nhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT  fk_tai_lieu_nguoi_dung
FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung)
ON DELETE CASCADE
ON UPDATE CASCADE,
CONSTRAINT fk_tai_lieu_danh_muc
FOREIGN KEY (ma_danh_muc) REFERENCES danh_muc(ma_danh_muc)
ON DELETE SET NULL
ON UPDATE CASCADE
)


CREATE TABLE if NOT EXISTS chia_se_tai_lieu (
ma_chia_se INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
ma_tai_lieu INT UNSIGNED NOT NULL,
ma_nguoi_gui INT UNSIGNED NOT NULL,
ma_nguoi_nhan INT UNSIGNED NOT NULL,
quyen ENUM('xem','sua') NOT NULL DEFAULT 'xem',
ngay_chia_se DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT uq_chia_se_tai_lieu_nguoi_nhan
UNIQUE (ma_tai_lieu, ma_nguoi_nhan),

CONSTRAINT fk_chia_se_tai_lieu
FOREIGN KEY(ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu)
ON DELETE CASCADE
ON UPDATE CASCADE,

CONSTRAINT fk_chia_se_nguoi_gui
FOREIGN KEY (ma_nguoi_gui) REFERENCES nguoi_dung(ma_nguoi_dung)
ON DELETE CASCADE
ON UPDATE CASCADE,

CONSTRAINT fk_chia_se_nguoi_nhan
FOREIGN KEY (ma_nguoi_nhan) REFERENCES nguoi_dung(ma_nguoi_dung)
on DELETE CASCADE
ON UPDATE CASCADE
)