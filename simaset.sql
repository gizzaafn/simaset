CREATE DATABASE IF NOT EXISTS `simaset`;

USE `simaset`;

CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT(11) NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT(11) NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT(11) NOT NULL,
    `stok` INT(11) NOT NULL,
    PRIMARY KEY (`id_produk`)
) ENGINE=InnoDB;

INSERT IGNORE INTO `pengguna` (`nama`, `email`) VALUES
    ('Admin Utama', 'admin@ipwija.ac.id'),
    ('Siti Rahma', 'siti.rahma@ipwija.ac.id');

INSERT INTO `produk` (`nama_produk`, `harga`, `stok`)
SELECT * FROM (SELECT 'Laptop Asus VivoBook' AS nama_produk, 8500000 AS harga, 10 AS stok) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `produk` WHERE `nama_produk` = 'Laptop Asus VivoBook') LIMIT 1;

INSERT INTO `produk` (`nama_produk`, `harga`, `stok`)
SELECT * FROM (SELECT 'Mouse Wireless Logitech' AS nama_produk, 250000 AS harga, 25 AS stok) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM `produk` WHERE `nama_produk` = 'Mouse Wireless Logitech') LIMIT 1;
