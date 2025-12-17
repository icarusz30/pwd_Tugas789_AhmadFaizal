CREATE DATABASE perpustakaan_oop;

USE perpustakaan_oop;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    penulis VARCHAR(100),
    tahun_terbit INT
);

INSERT INTO buku (judul, penulis, tahun_terbit)
VALUES ('Pemrograman Web Dasar', 'Andi Nugraha', 2021);
