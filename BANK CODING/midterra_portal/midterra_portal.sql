-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Okt 2025 pada 13.52
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `midterra_portal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', 'midterra123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` int(11) NOT NULL,
  `nama_jurusan` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `posts`
--

CREATE TABLE `posts` (
  `id_post` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `posts`
--

INSERT INTO `posts` (`id_post`, `judul`, `isi`, `tanggal`, `foto`) VALUES
(4, 'Profil Admin Midterra', 'Nama       : Star\r\nUmur       : 17 Tahun\r\nHobi       : Membaca, Ngoding\r\nDunia asal : Bumi\r\nJurusan    : Pengembangan Realita dan Meta', '2025-10-03 08:30:21', '1759483313_YeonwoosInnocence.jpeg'),
(6, 'Petarung Cell legendaris terlihat di halaman sekolah : Dikejar oleh si penjaga tangan besar', '“Pagi ini suasana halaman utama SMK Antar Dunia Midterra mendadak gempar. Seorang sosok misterius tanpa kepala, yang dikenal banyak dunia dengan julukan Beheaded, tiba-tiba terlihat berjalan santai di antara para siswa.\r\n\r\nNamun, ketenangan itu tidak berlangsung lama. Tak lama kemudian, makhluk penjaga dengan tangan raksasa—yang biasa ditempatkan di gerbang timur akademi—menyadari keberadaannya dan langsung melakukan pengejaran.\r\n\r\nPara siswa yang menyaksikan kejadian tersebut berlarian menjauh, sementara sebagian lainnya justru bersorak dan berusaha mendokumentasikan momen langka ini.\r\n\r\nPihak akademi belum memberikan pernyataan resmi terkait alasan kedatangan Beheaded. Apakah ia sekadar tersesat dalam perpindahan antar dunia, atau memang sedang mencari sesuatu di Midterra? Satu hal yang pasti, kejadian ini akan dikenang sebagai salah satu hari paling heboh di halaman sekolah.”', '2025-10-03 11:25:54', '1759483554_1202594.jpg'),
(7, 'Perubahan Jadwal Ujian Midterra Semester Ganjil!', 'Pihak administrasi SMK Midterra mengumumkan perubahan jadwal ujian semester ganjil tahun ajaran ini. Penyesuaian dilakukan untuk memberikan waktu tambahan bagi siswa yang mengikuti proyek interdimensional dan program kolaboratif antar jurusan. Perubahan ini mencakup penyesuaian waktu pelaksanaan tiap mata pelajaran serta revisi format ujian bagi beberapa jurusan teknik dan desain. Semua siswa diharapkan memeriksa portal secara berkala untuk memastikan tidak ada yang terlewat. Selain itu, pihak sekolah menyediakan sesi konsultasi bagi siswa yang membutuhkan bimbingan tambahan agar persiapan ujian tetap optimal.', '2025-10-03 12:17:14', '1759486634_download (10).jpeg'),
(8, 'Seminar Eksplorasi Dunia Lain – Daftar Sekarang!', 'SMK Midterra mengadakan seminar eksklusif tentang eksplorasi dunia alternatif yang terbuka untuk siswa dan alumni. Seminar ini mencakup presentasi tentang metode navigasi antar dunia, teknologi pendukung, serta praktik lapangan yang aman. Para peserta dapat mengikuti sesi interaktif, diskusi panel, dan simulasi eksplorasi yang realistis. Seminar ini tidak hanya memberikan pengetahuan teoretis, tetapi juga pengalaman langsung yang meningkatkan kemampuan adaptasi siswa di lingkungan lintas dimensi.', '2025-10-03 12:21:36', '1759486896_Carte de Tolkien, carte de la terre du milieu, le seigneur des anneaux, le seigneur des.jpeg'),
(9, 'Eksperimen Biologi Antar Dunia: Rekap Hari Kedua', 'Hari kedua eksperimen biologi antar dunia fokus pada pengamatan fauna multiverse yang unik. Siswa belajar mengidentifikasi spesies yang memiliki adaptasi fisik dan perilaku berbeda sesuai dimensi asalnya. Aktivitas ini menekankan pentingnya metodologi ilmiah, pencatatan data yang tepat, dan kolaborasi antar tim. Rekap hari ini menyoroti temuan menarik, seperti pola migrasi energi makhluk hidup dan reaksi ekosistem terhadap intervensi manusia.', '2025-10-03 12:23:38', '1759487018_download (11).jpeg'),
(10, 'Bahasa Arcana: Tips Cepat Menghafal Kosakata Interdimensional', 'Bahasa Arcana merupakan bahasa antar dunia yang digunakan dalam berbagai proyek sekolah Midterra. Untuk menghafal kosakata dengan cepat, guru menyarankan metode mnemonik dan pengulangan visual. Siswa diajarkan membuat kartu flash dengan simbol dan arti kata, serta menghubungkan kata dengan pengalaman nyata di dunia mereka sendiri. Selain itu, latihan percakapan dengan partner dimensi membantu siswa meningkatkan kemampuan berbicara dan memahami konteks bahasa. Tips ini terbukti efektif untuk siswa dari semua jurusan yang perlu menguasai bahasa antar dimensi dalam waktu singkat.', '2025-10-03 12:36:20', '1759487780_download (12).jpeg'),
(11, 'Cara Efektif Mengatur Proyek Bersama Tim Lintas Dimensi', 'Kolaborasi antar siswa lintas jurusan menjadi bagian penting di SMK Midterra. Agar proyek berjalan lancar, siswa diajarkan metode manajemen proyek interdimensional: pembagian tugas sesuai keahlian, penggunaan tools digital untuk koordinasi, serta evaluasi berkala. Tips ini membantu siswa memahami pentingnya komunikasi, fleksibilitas, dan penyelesaian masalah secara kreatif. Dengan pendekatan ini, proyek menjadi lebih terstruktur, efisien, dan menghasilkan karya yang bisa dipresentasikan dalam kompetisi maupun publikasi.', '2025-10-03 12:47:20', '1759488440_download (13).jpeg'),
(12, 'Legenda Si Kesatria Pengembara : Dia yang tak pernah berhenti berjalan', 'Di tanah Arcana, cerita tentang Si Kesatria Pengembara masih hidup dalam bisikan rakyat dan legenda yang diceritakan dari generasi ke generasi. Putra seorang raja dan petarung tangguh ini jatuh cinta pada seorang kesatria wanita dari kerajaan musuh. Meski cinta mereka terlarang, mereka berhasil melarikan diri, memulai hidup baru di tempat yang jauh dari dunia yang menentang mereka. Sayangnya, kedamaian itu tak bertahan lama. Kedua kerajaan menemukan mereka, dan menurut hukum kuno, darah dari kerajaan yang saling bermusuhan tak boleh bersatu. Dalam serangan brutal itu, sang kesatria wanita tewas saat sedang mengandung anak pertama mereka.\r\n\r\nKehilangan yang begitu menyakitkan membangkitkan kekuatan misterius dalam diri Si Kesatria Pengembara. Ia membantai pasukan yang menyerang rumahnya, dan sejak saat itu memilih pengembaraan yang panjang. Namun, meski legenda menakutkan, ia dikenal tidak hanya karena kekuatannya, tetapi juga karena kebaikannya: banyak pengelana, pelancong, dan mereka yang tersesat di hutan atau padang rumput bertemu dengannya dan selamat berkat bantuannya. Sosoknya sering terlihat berdiri sendiri di hutan, menuntun yang bingung menuju jalan mereka, atau menyalakan api bagi mereka yang terjebak dalam gelap.\r\n\r\nKisahnya menjadi simbol dualitas — seorang kesatria yang pernah merasakan cinta dan kehilangan, yang tidak pernah berhenti berjalan, dan yang memilih menggunakan kekuatannya untuk menolong mereka yang membutuhkan. Di Arcana, namanya masih disebut, bukan hanya sebagai legenda perang, tetapi sebagai penjaga yang mengembara, pelindung bagi yang tersesat, dan legenda yang tak pernah benar-benar hilang.', '2025-10-03 12:59:26', '1759489303_download (15).jpeg'),
(13, 'Alumni TSG: Game Antar Dimensi Mendunia!', 'Alumni Rekayasa Sistem & Game Antar Dunia berhasil mempublikasikan game lintas dimensi mereka ke pasar global. Artikel ini menceritakan perjalanan mereka dari konsep awal di Midterra hingga pengembangan dan rilis resmi. Alumni berbagi tips penting seperti manajemen waktu, kolaborasi antar tim, dan penggunaan teknologi terkini. Cerita ini menginspirasi siswa untuk percaya bahwa ide kreatif mereka bisa menjadi karya nyata yang diakui di dunia internasional.', '2025-10-03 13:28:02', '1759490882_download (16).jpeg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indeks untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id_post`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `posts`
--
ALTER TABLE `posts`
  MODIFY `id_post` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
