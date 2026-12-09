CREATE DATABASE IF NOT EXISTS nhom13 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nhom13;

-- Bảng của thành viên khác (tạm để chạy thử, bỏ nếu đã có)
CREATE TABLE IF NOT EXISTS nguoi_dung (
  ma_nguoi_dung INT PRIMARY KEY AUTO_INCREMENT,
  ho_ten VARCHAR(100) NOT NULL,
  vai_tro ENUM('user','admin') DEFAULT 'user'
);
CREATE TABLE IF NOT EXISTS tai_lieu (
  ma_tai_lieu INT PRIMARY KEY AUTO_INCREMENT,
  tieu_de VARCHAR(200) NOT NULL,
  duong_dan VARCHAR(255) NOT NULL
);

-- Bảng 5
CREATE TABLE IF NOT EXISTS binh_luan (
  ma_binh_luan INT PRIMARY KEY AUTO_INCREMENT,
  ma_tai_lieu INT NOT NULL,
  ma_nguoi_dung INT NOT NULL,
  noi_dung TEXT NOT NULL,
  ngay_binh_luan DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu) ON DELETE CASCADE,
  FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE
);

-- Bảng 6
CREATE TABLE IF NOT EXISTS luot_tai (
  ma_luot_tai INT PRIMARY KEY AUTO_INCREMENT,
  ma_tai_lieu INT NOT NULL,
  ma_nguoi_dung INT NOT NULL,
  ngay_tai DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ma_tai_lieu) REFERENCES tai_lieu(ma_tai_lieu) ON DELETE CASCADE,
  FOREIGN KEY (ma_nguoi_dung) REFERENCES nguoi_dung(ma_nguoi_dung) ON DELETE CASCADE
);

INSERT INTO nguoi_dung (ho_ten, vai_tro) VALUES ('Admin','admin'),('Nguyễn Văn A','user'),('Trần Thị B','user');
INSERT INTO tai_lieu (tieu_de, duong_dan) VALUES
 ('Giáo trình PHP cơ bản','uploads/php.pdf'),
 ('Slide Cơ sở dữ liệu','uploads/csdl.pdf'),
 ('Đề cương môn Web','uploads/web.pdf');