CREATE DATABASE IF NOT EXISTS db_inventaris;
USE db_inventaris;

CREATE TABLE barang (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    jumlah INT(11) NOT NULL,
    kondisi VARCHAR(50) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
);