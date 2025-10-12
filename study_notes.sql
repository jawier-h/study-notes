CREATE DATABASE IF NOT EXISTS study_notes;
USE study_notes;
CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM("admin","guru","siswa") NOT NULL
);
INSERT INTO users(nama,username,password,role) VALUES
("Administrator","admin","$2y$10$QqvSgjsd47eZbFtC8Dg1.e7Y49bo16KkGPBWwqYxeLh9d3vd0d4wq","admin"),
("Guru Utama","guru","$2y$10$QqvSgjsd47eZbFtC8Dg1.e7Y49bo16KkGPBWwqYxeLh9d3vd0d4wq","guru"),
("Siswa Pertama","siswa","$2y$10$QqvSgjsd47eZbFtC8Dg1.e7Y49bo16KkGPBWwqYxeLh9d3vd0d4wq","siswa");
