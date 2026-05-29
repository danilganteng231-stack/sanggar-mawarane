CREATE DATABASE sanggar_mawarane;
USE sanggar_mawarane;

CREATE TABLE kegiatan(
id INT AUTO_INCREMENT PRIMARY KEY,
judul VARCHAR(255),
deskripsi TEXT,
tanggal DATE,
gambar VARCHAR(255)
);

CREATE TABLE galeri(
id INT AUTO_INCREMENT PRIMARY KEY,
judul VARCHAR(255),
gambar VARCHAR(255)
);

CREATE TABLE layanan(
id INT AUTO_INCREMENT PRIMARY KEY,
judul VARCHAR(255),
deskripsi TEXT,
gambar VARCHAR(255)
);
