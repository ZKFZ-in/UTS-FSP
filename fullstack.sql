-- =====================================================
-- Database : fullstack
-- User     : root, password kosong
-- Tabel    : soal, jawaban
-- =====================================================

CREATE DATABASE IF NOT EXISTS fullstack;
USE fullstack;

-- Hapus dulu supaya file ini bisa di-import berulang kali
-- (jawaban dihapus lebih dulu karena punya foreign key ke soal)
DROP TABLE IF EXISTS jawaban;
DROP TABLE IF EXISTS soal;

-- -----------------------------------------------------
-- Tabel soal
-- -----------------------------------------------------
CREATE TABLE soal (
  idsoal INT NOT NULL AUTO_INCREMENT,
  nomor INT NOT NULL,
  pertanyaan TEXT NOT NULL,
  halaman_ke INT NOT NULL,
  PRIMARY KEY (idsoal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Tabel jawaban
-- -----------------------------------------------------
CREATE TABLE jawaban (
  idjawaban INT NOT NULL AUTO_INCREMENT,
  idsoal INT NOT NULL,
  isi_jawaban TEXT NOT NULL,
  benarkah TINYINT(1) NOT NULL,
  PRIMARY KEY (idjawaban),
  CONSTRAINT fk_jawaban_soal FOREIGN KEY (idsoal)
    REFERENCES soal (idsoal)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Data soal (10 nomor)
-- Halaman 1 : nomor 1, 2       (2 soal)
-- Halaman 2 : nomor 3          (1 soal)
-- Halaman 3 : nomor 4, 5       (2 soal)
-- Halaman 4 : nomor 6, 7, 8    (3 soal)
-- Halaman 5 : nomor 9, 10      (2 soal)
-- -----------------------------------------------------
INSERT INTO soal (idsoal, nomor, pertanyaan, halaman_ke) VALUES
(1, 1, 'Siapa nama saudara Upin?', 1),
(2, 2, 'Siapa nama nenek Upin?', 1),
(3, 3, 'Berikut ini adalah bukan nama teman Upin, kecuali', 2),
(4, 4, 'Siapa nama kakak Upin dan Ipin?', 3),
(5, 5, 'Upin dan Ipin bersekolah di?', 3),
(6, 6, 'Di kampung apa Upin dan Ipin tinggal?', 4),
(7, 7, 'Siapa teman Upin yang gemar berpantun?', 4),
(8, 8, 'Siapa teman perempuan Upin yang berasal dari keluarga Tionghoa?', 4),
(9, 9, 'Siapa teman Upin yang berasal dari Indonesia?', 5),
(10, 10, 'Apa hubungan antara Upin dan Ipin?', 5);

-- -----------------------------------------------------
-- Data jawaban (tiap soal 4 opsi, 1 yang benar)
-- benarkah : 1 = benar, 0 = salah
-- -----------------------------------------------------
INSERT INTO jawaban (idsoal, isi_jawaban, benarkah) VALUES
-- soal 1
(1, 'Ipin', 1),
(1, 'Ehsan', 0),
(1, 'Fizi', 0),
(1, 'Mail', 0),
-- soal 2
(2, 'Opah', 1),
(2, 'Kak Ros', 0),
(2, 'Cikgu Melur', 0),
(2, 'Tok Dalang', 0),
-- soal 3
(3, 'Unyil', 0),
(3, 'Jarjit', 1),
(3, 'Android', 0),
(3, 'Kak Ros', 0),
-- soal 4
(4, 'Kak Ros', 1),
(4, 'Mei Mei', 0),
(4, 'Susanti', 0),
(4, 'Cikgu Melur', 0),
-- soal 5
(5, 'Tadika Mesra', 1),
(5, 'SD Harapan', 0),
(5, 'Tadika Ceria', 0),
(5, 'Sekolah Cemerlang', 0),
-- soal 6
(6, 'Kampung Durian Runtuh', 1),
(6, 'Kampung Pisang', 0),
(6, 'Kampung Rambutan', 0),
(6, 'Kampung Salak', 0),
-- soal 7
(7, 'Jarjit', 1),
(7, 'Fizi', 0),
(7, 'Ehsan', 0),
(7, 'Mail', 0),
-- soal 8
(8, 'Mei Mei', 1),
(8, 'Susanti', 0),
(8, 'Kak Ros', 0),
(8, 'Cikgu Melur', 0),
-- soal 9
(9, 'Susanti', 1),
(9, 'Mei Mei', 0),
(9, 'Fizi', 0),
(9, 'Ehsan', 0),
-- soal 10
(10, 'Kembar', 1),
(10, 'Sepupu', 0),
(10, 'Teman sekelas', 0),
(10, 'Tetangga', 0);
