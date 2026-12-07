CREATE DATABASE IF NOT EXISTS pbo_pertemuan11
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan11;

CREATE TABLE IF NOT EXISTS kelas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS siswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    kelas_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_siswa_kelas FOREIGN KEY (kelas_id)
        REFERENCES kelas(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO kelas (nama_kelas) VALUES ('X PTI A'), ('XI PTI A')
ON DUPLICATE KEY UPDATE nama_kelas = VALUES(nama_kelas);

INSERT INTO siswa (nis, nama, kelas_id) VALUES
    ('24.24.033026', 'Valentina Febyola Kurniawaty', 1),
    ('24.24.033001', 'Rina Kartika', 1),
    ('24.24.033002', 'Bima Pratama', 2)
ON DUPLICATE KEY UPDATE nama = VALUES(nama);
