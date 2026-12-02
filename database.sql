CREATE DATABASE IF NOT EXISTS kantin_digital CHARACTER SET utf8mb4;
USE kantin_digital;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS detail_transaksi, transaksi, produk, kategori, users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(60) NOT NULL,username VARCHAR(30) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('superadmin','owner','kasir') NOT NULL DEFAULT 'kasir',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE kategori(id INT AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(50) NOT NULL) ENGINE=InnoDB;
CREATE TABLE produk(id INT AUTO_INCREMENT PRIMARY KEY,kategori_id INT NOT NULL,nama VARCHAR(80) NOT NULL,harga INT NOT NULL,stok INT NOT NULL DEFAULT 0,gambar VARCHAR(100) NOT NULL DEFAULT 'default.svg',FOREIGN KEY(kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT) ENGINE=InnoDB;
CREATE TABLE transaksi(id INT AUTO_INCREMENT PRIMARY KEY,kode VARCHAR(20) NOT NULL UNIQUE,user_id INT NOT NULL,tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,subtotal INT NOT NULL,diskon_persen INT NOT NULL DEFAULT 0,diskon INT NOT NULL DEFAULT 0,total INT NOT NULL,bayar INT NOT NULL,kembalian INT NOT NULL,FOREIGN KEY(user_id) REFERENCES users(id)) ENGINE=InnoDB;
CREATE TABLE detail_transaksi(id INT AUTO_INCREMENT PRIMARY KEY,transaksi_id INT NOT NULL,produk_id INT NOT NULL,harga INT NOT NULL,qty INT NOT NULL,subtotal INT NOT NULL,FOREIGN KEY(transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,FOREIGN KEY(produk_id) REFERENCES produk(id)) ENGINE=InnoDB;
INSERT INTO users(nama,username,password,role) VALUES
('Super Admin','superadmin','$2y$12$w8K0XeWqv4TvMJfg5N29OeHJ5P7E3kQHbOuzy0ea5lROkKn4X/22K','superadmin'),
('Owner Kantin','owner','$2y$12$xW3QdyREoypuDK8JbMOC1eqPfqTwH7VvNiourH.iJWMDNG6Uwn1O6','owner'),
('Kasir Satu','kasir1','$2y$12$8KEgiJJqHsCt6Fc9PEbaxOg87MYjRgjyOwHLw24up8Z9bLF/jxL.e','kasir');
INSERT INTO kategori(nama) VALUES ('Makanan Berat'),('Snack & Gorengan'),('Minuman'),('Roti & Kue');
INSERT INTO produk(kategori_id,nama,harga,stok,gambar) VALUES
(1,'Nasi Goreng',12000,30,'nasi-goreng.svg'),
(1,'Mie Ayam',10000,25,'mie-ayam.svg'),
(1,'Ayam Geprek',13000,20,'ayam-geprek.svg'),
(1,'Soto Ayam',11000,18,'soto-ayam.svg'),
(1,'Bakso',10000,22,'bakso.svg'),
(2,'Gorengan',1000,80,'gorengan.svg'),
(2,'Keripik Kentang',5000,40,'keripik-kentang.svg'),
(2,'Cilok',3000,50,'cilok.svg'),
(2,'Sosis Bakar',4000,35,'sosis-bakar.svg'),
(2,'Kentang Goreng',8000,28,'kentang-goreng.svg'),
(3,'Es Teh Manis',3000,60,'es-teh-manis.svg'),
(3,'Jus Jeruk',6000,30,'jus-jeruk.svg'),
(3,'Air Mineral',3000,100,'air-mineral.svg'),
(3,'Susu Coklat',5000,40,'susu-coklat.svg'),
(3,'Kopi Susu',7000,25,'kopi-susu.svg'),
(4,'Roti Coklat',4000,30,'roti-coklat.svg'),
(4,'Donat',3500,36,'donat.svg'),
(4,'Brownies',6000,20,'brownies.svg');
