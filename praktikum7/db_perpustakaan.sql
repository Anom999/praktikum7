
CREATE DATABASE perpustakaan
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE perpustakaan;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun YEAR NOT NULL,
    stok INT NOT NULL
);

INSERT INTO buku (judul, penulis, tahun, stok)
VALUES
('Laskar Pelangi', 'Andrea Hirata', 2005, 5),
('Kambing Jantan', 'Raditya Dika', 2005, 5),
('Dilan 1990', 'Pidi Baiq', 2014, 7),
('Manusia Setengah Salmon', 'Raditya Dika', 2011, 6),
('Marmut Merah Jambu', 'Raditya Dika', 2010, 4),
('Koala Kumal', 'Raditya Dika', 2015, 8),
('Cinta Brontosaurus', 'Raditya Dika', 2006, 5);