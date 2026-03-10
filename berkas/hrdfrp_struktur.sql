-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Okt 2025 pada 09.08
-- Versi server: 10.4.14-MariaDB
-- Versi PHP: 7.2.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrdfrp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_gambar`
--

CREATE TABLE `cbt_gambar` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `gambar` longtext NOT NULL,
  `jenis_tes` varchar(50) NOT NULL,
  `width` int(11) NOT NULL,
  `height` int(11) NOT NULL,
  `test_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_jawaban`
--

CREATE TABLE `cbt_jawaban` (
  `jawaban_id` bigint(20) UNSIGNED NOT NULL,
  `jawaban_soal_id` bigint(20) UNSIGNED NOT NULL,
  `jawaban_detail` text COLLATE utf8_unicode_ci NOT NULL,
  `jawaban_benar` tinyint(1) NOT NULL DEFAULT 0,
  `jawaban_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `opsi_DISC` varchar(20) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_konfigurasi`
--

CREATE TABLE `cbt_konfigurasi` (
  `konfigurasi_id` int(11) NOT NULL,
  `konfigurasi_kode` varchar(50) NOT NULL,
  `konfigurasi_isi` varchar(500) NOT NULL,
  `konfigurasi_keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_kraeplin`
--

CREATE TABLE `cbt_kraeplin` (
  `id` int(11) NOT NULL,
  `user_id` varchar(25) NOT NULL,
  `correct_answers` int(11) NOT NULL,
  `wrong_answers` int(11) NOT NULL,
  `performance_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`performance_data`)),
  `test_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_modul`
--

CREATE TABLE `cbt_modul` (
  `modul_id` bigint(20) UNSIGNED NOT NULL,
  `modul_nama` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `modul_aktif` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_sessions`
--

CREATE TABLE `cbt_sessions` (
  `id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `data` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_soal`
--

CREATE TABLE `cbt_soal` (
  `soal_id` bigint(20) UNSIGNED NOT NULL,
  `soal_topik_id` bigint(20) UNSIGNED NOT NULL,
  `soal_detail` text COLLATE utf8_unicode_ci NOT NULL,
  `soal_tipe` smallint(3) UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=Pilihan ganda, 2=essay, 3=jawaban singkat',
  `soal_kunci` text COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Kunci untuk soal jawaban singkat',
  `soal_difficulty` smallint(6) NOT NULL DEFAULT 1,
  `soal_aktif` tinyint(1) NOT NULL DEFAULT 0,
  `soal_timer` smallint(10) DEFAULT NULL,
  `soal_inline_answers` tinyint(1) NOT NULL DEFAULT 0,
  `soal_auto_next` tinyint(1) NOT NULL DEFAULT 0,
  `prev_soal_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes`
--

CREATE TABLE `cbt_tes` (
  `tes_id` bigint(20) UNSIGNED NOT NULL,
  `tes_nama` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tes_detail` text COLLATE utf8_unicode_ci NOT NULL,
  `tes_begin_time` datetime DEFAULT NULL,
  `tes_end_time` datetime DEFAULT NULL,
  `tes_duration_time` smallint(10) UNSIGNED NOT NULL DEFAULT 0,
  `tes_ip_range` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '*.*.*.*',
  `tes_results_to_users` tinyint(1) NOT NULL DEFAULT 0,
  `tes_detail_to_users` tinyint(1) NOT NULL DEFAULT 0,
  `tes_score_right` decimal(10,2) DEFAULT 1.00,
  `tes_score_wrong` decimal(10,2) DEFAULT 0.00,
  `tes_score_unanswered` decimal(10,2) DEFAULT 0.00,
  `tes_max_score` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tes_token` tinyint(1) DEFAULT 0,
  `jenis_test` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tesgrup`
--

CREATE TABLE `cbt_tesgrup` (
  `tstgrp_tes_id` bigint(20) UNSIGNED NOT NULL,
  `tstgrp_grup_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes_soal`
--

CREATE TABLE `cbt_tes_soal` (
  `tessoal_id` bigint(20) UNSIGNED NOT NULL,
  `tessoal_tesuser_id` bigint(20) UNSIGNED NOT NULL,
  `tessoal_user_ip` varchar(39) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tessoal_soal_id` bigint(20) UNSIGNED NOT NULL,
  `tessoal_jawaban_text` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `tessoal_nilai` decimal(10,2) DEFAULT NULL,
  `tessoal_creation_time` datetime DEFAULT NULL,
  `tessoal_display_time` datetime DEFAULT NULL,
  `tessoal_change_time` datetime DEFAULT NULL,
  `tessoal_reaction_time` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `tessoal_ragu` int(1) NOT NULL DEFAULT 0 COMMENT '1=ragu, 0=tidak ragu',
  `tessoal_order` smallint(6) NOT NULL DEFAULT 1,
  `tessoal_num_answers` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `tessoal_comment` text COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes_soal_jawaban`
--

CREATE TABLE `cbt_tes_soal_jawaban` (
  `soaljawaban_tessoal_id` bigint(20) UNSIGNED NOT NULL,
  `soaljawaban_jawaban_id` bigint(20) UNSIGNED NOT NULL,
  `soaljawaban_selected` smallint(6) NOT NULL DEFAULT -1,
  `soaljawaban_order` smallint(6) NOT NULL DEFAULT 1,
  `soaljawaban_position` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes_token`
--

CREATE TABLE `cbt_tes_token` (
  `token_id` int(11) NOT NULL,
  `token_isi` varchar(20) NOT NULL,
  `token_user_id` int(11) NOT NULL,
  `token_ts` timestamp NOT NULL DEFAULT current_timestamp(),
  `token_aktif` int(11) NOT NULL DEFAULT 1 COMMENT 'Umur Token dalam menit, 1 = 1 hari penuh',
  `token_tes_id` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes_topik_set`
--

CREATE TABLE `cbt_tes_topik_set` (
  `tset_id` bigint(20) UNSIGNED NOT NULL,
  `tset_tes_id` bigint(20) UNSIGNED NOT NULL,
  `tset_topik_id` bigint(20) UNSIGNED NOT NULL,
  `tset_tipe` smallint(6) NOT NULL DEFAULT 1,
  `tset_difficulty` smallint(6) NOT NULL DEFAULT 1,
  `tset_jumlah` smallint(6) NOT NULL DEFAULT 1,
  `tset_jawaban` smallint(6) NOT NULL DEFAULT 0,
  `tset_acak_jawaban` int(11) NOT NULL DEFAULT 1,
  `tset_acak_soal` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_tes_user`
--

CREATE TABLE `cbt_tes_user` (
  `tesuser_id` bigint(20) UNSIGNED NOT NULL,
  `tesuser_tes_id` bigint(20) UNSIGNED NOT NULL,
  `tesuser_user_id` bigint(20) UNSIGNED NOT NULL,
  `tesuser_status` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `tesuser_creation_time` datetime NOT NULL,
  `tesuser_comment` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `tesuser_token` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_topik`
--

CREATE TABLE `cbt_topik` (
  `topik_id` bigint(20) UNSIGNED NOT NULL,
  `topik_modul_id` bigint(20) UNSIGNED NOT NULL DEFAULT 1,
  `topik_nama` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `topik_detail` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `topik_aktif` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_user`
--

CREATE TABLE `cbt_user` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `user_grup_id` bigint(20) UNSIGNED NOT NULL,
  `user_name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `user_password` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `user_email` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_regdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_ip` varchar(39) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_firstname` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `TanggalLahir` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `TempatTanggalLahir` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_level` smallint(3) UNSIGNED NOT NULL DEFAULT 1,
  `user_detail` varchar(25) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nik` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `gender` varchar(25) COLLATE utf8_unicode_ci NOT NULL,
  `nomorhp` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `telepon_rumah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `suku` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `agama` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `alamatktp` text COLLATE utf8_unicode_ci NOT NULL,
  `alamat` varchar(225) COLLATE utf8_unicode_ci NOT NULL COMMENT 'alamat sekarnag',
  `status` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tanggaltes` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tanggalwawancara` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `PendidikanTerakhir` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `fotoktp` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotokk` longtext COLLATE utf8_unicode_ci NOT NULL,
  `pasfoto` longtext COLLATE utf8_unicode_ci NOT NULL,
  `vaksin1` longtext COLLATE utf8_unicode_ci NOT NULL,
  `vaksin2` longtext COLLATE utf8_unicode_ci NOT NULL,
  `vaksin3` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotosim` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotoijasahterakhir` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fototranskripnilai` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotonpwp` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotoskck` longtext COLLATE utf8_unicode_ci NOT NULL,
  `fotosio` longtext COLLATE utf8_unicode_ci NOT NULL,
  `filecv` text COLLATE utf8_unicode_ci NOT NULL,
  `nomorkeluargaterdekat` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `namakeluargaterdekat` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tempattes` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `citacita` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `hobi` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `kebangsaan` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `namaayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tempatlahirayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tanggallahirayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `pendidikanterakhirayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `pekerjaanayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `alamatayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `penghasilandalam1bulanayah` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `namaibu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tempatlahiribu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tanggallahiribu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `pendidikanterakhiribu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `pekerjaanibu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `alamatibu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `penghasilandalam1bulanibu` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `tanggal_tes` date NOT NULL,
  `cekKTP` int(11) NOT NULL,
  `cekSIM` int(11) NOT NULL,
  `cekKK` int(11) NOT NULL,
  `cekSKCK` int(11) NOT NULL,
  `cekSIO` int(11) NOT NULL,
  `cekSBN` int(11) NOT NULL,
  `V1` int(11) NOT NULL,
  `V2` int(11) NOT NULL,
  `V3` int(11) NOT NULL,
  `cekIjazah` int(11) NOT NULL,
  `cekCV` int(11) NOT NULL,
  `cekSehat` int(11) NOT NULL,
  `cekFoto` int(11) NOT NULL,
  `cekPenjamin` int(11) NOT NULL,
  `cekLamaran` int(11) NOT NULL,
  `jenjang` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `sekolah` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `jurusan` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `nilai` varchar(150) COLLATE utf8_unicode_ci NOT NULL,
  `status_wawancara` int(11) NOT NULL,
  `status_pemanggilan` int(11) NOT NULL,
  `keterangan_tolak` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `nik_user` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `nama_user` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `golongan` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `departemen` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `statusTK` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `jabatanDilamar` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `acc_direktur` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `acc_personname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `generate_nik` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `tanggalkerja` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `statusKerja` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `keterangan` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
  `kategorijabatan` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `levelmanajerial` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `klasifikasikerja` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `golongangaji` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `gaji_jamsostek` decimal(18,2) NOT NULL DEFAULT 0.00,
  `nilai_jamsostek` decimal(18,2) NOT NULL DEFAULT 0.00,
  `iuran_jks` decimal(18,2) NOT NULL DEFAULT 0.00,
  `potongan_jks` decimal(18,2) NOT NULL DEFAULT 0.00,
  `JKM` decimal(18,2) NOT NULL DEFAULT 0.00,
  `JKK` decimal(18,2) NOT NULL DEFAULT 0.00,
  `gaji_jp` decimal(18,2) NOT NULL DEFAULT 0.00,
  `rekomendasi` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `lamabekerja` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tahunStudiAwal` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `tahunStudiAkhir` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cbt_user_grup`
--

CREATE TABLE `cbt_user_grup` (
  `grup_id` bigint(20) UNSIGNED NOT NULL,
  `grup_nama` varchar(100) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_cbt_user`
--

CREATE TABLE `detail_cbt_user` (
  `id` int(11) NOT NULL,
  `user_id` varchar(150) NOT NULL,
  `perusahaan` varchar(200) NOT NULL,
  `posisi` varchar(200) NOT NULL,
  `lama_bekerja` varchar(200) NOT NULL,
  `gaji` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_hasil_wawancara`
--

CREATE TABLE `detail_hasil_wawancara` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `PENAMPILAN_SIKAP` varchar(225) NOT NULL,
  `PENGETAHUAN_PENGUASANPEKERJAAN` varchar(225) NOT NULL,
  `MOTIVASI` varchar(225) NOT NULL,
  `DRIVE_AMBISI` varchar(225) NOT NULL,
  `INISIATIF_KREATIFITAS` varchar(225) NOT NULL,
  `KOMUNIKASI` varchar(225) NOT NULL,
  `KONSEP_BERFIKIR` varchar(225) NOT NULL,
  `KEPEMIMPINAN` varchar(225) NOT NULL,
  `TES_TEKNIS` varchar(225) NOT NULL,
  `TOTAL` varchar(225) NOT NULL,
  `HITUNGAN` varchar(225) NOT NULL,
  `KEJUJURAN` varchar(225) NOT NULL,
  `TEAMWORK` varchar(225) NOT NULL,
  `WPT` varchar(225) NOT NULL,
  `TANGGUNG_JAWAB` varchar(225) NOT NULL,
  `KREATIFITAS` varchar(225) NOT NULL,
  `DISC` varchar(225) NOT NULL,
  `pewawancara` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_wawancara`
--

CREATE TABLE `hasil_wawancara` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `untuk_jabatan` varchar(100) NOT NULL,
  `untuk_debt` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(100) NOT NULL,
  `untuk_lokasi` varchar(100) NOT NULL,
  `tgl_wawancara` varchar(100) NOT NULL,
  `gaji` varchar(100) NOT NULL,
  `gajinegosiasi` varchar(100) NOT NULL,
  `gajiacc` varchar(100) NOT NULL,
  `ringkasan_wawancara` longtext NOT NULL,
  `manner` varchar(255) NOT NULL,
  `etika` varchar(255) NOT NULL,
  `pengetahuan` varchar(255) NOT NULL,
  `kesimpulan` varchar(100) NOT NULL,
  `catatan_kesimpulan` varchar(255) NOT NULL,
  `ttdhrd` text NOT NULL,
  `ttduser` text NOT NULL,
  `ttddirektur` text NOT NULL,
  `ttdwawancara` text NOT NULL,
  `foto` longtext NOT NULL,
  `kategorijabatan` varchar(100) NOT NULL,
  `golonganjabatan` varchar(100) NOT NULL,
  `leveljabatan` varchar(100) NOT NULL,
  `lokasijabatan` varchar(100) NOT NULL,
  `tanggalawalkontrak` varchar(100) NOT NULL,
  `tanggalakhirkontrak` varchar(100) NOT NULL,
  `pewawancara` varchar(100) NOT NULL,
  `nik_pewawancara` varchar(100) NOT NULL,
  `nama_pewawancara` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `kategorigaji_minta` varchar(20) NOT NULL,
  `kategorigaji_nego` varchar(20) NOT NULL,
  `ttd_user` longtext NOT NULL,
  `ttd_kadept` longtext NOT NULL,
  `ttd_kadiv` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatanbukalowongan`
--

CREATE TABLE `jabatanbukalowongan` (
  `id` int(11) NOT NULL,
  `namajabatan` varchar(100) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontrakkaryawan`
--

CREATE TABLE `kontrakkaryawan` (
  `nokontrak` varchar(100) NOT NULL,
  `NIKHRD` varchar(100) NOT NULL,
  `NamaHRD` varchar(100) NOT NULL,
  `alamatkantor` varchar(100) NOT NULL,
  `jabatanHRD` varchar(100) NOT NULL,
  `namakaryawan` varchar(100) NOT NULL,
  `ttlkaryawan` varchar(100) NOT NULL,
  `PendidikanTerakhir` varchar(100) NOT NULL,
  `JenisKelamin` varchar(100) NOT NULL,
  `agama` varchar(100) NOT NULL,
  `alamatsekarang` text NOT NULL,
  `alamatktp` text NOT NULL,
  `noktpsim` varchar(100) NOT NULL,
  `notelp` varchar(100) NOT NULL,
  `ttdpihakpertama` text NOT NULL,
  `ttdpihakkedua` text NOT NULL,
  `lokasipenerimaan` varchar(100) NOT NULL,
  `lokasikerja` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `sistemkerja` varchar(100) NOT NULL,
  `levelkerja` varchar(100) NOT NULL,
  `dibuat` varchar(100) NOT NULL,
  `tanggal` varchar(100) NOT NULL,
  `gajipokok` varchar(100) NOT NULL,
  `tunjangantetap` varchar(100) NOT NULL,
  `tunjangantidaktetap` varchar(100) NOT NULL,
  `totalupah` varchar(100) NOT NULL,
  `fotosidikjari` text NOT NULL,
  `rekening` varchar(100) NOT NULL,
  `tanggalawalkontrak` varchar(100) NOT NULL,
  `tanggalakhirkontrak` varchar(100) NOT NULL,
  `harikontrakdibuat` varchar(100) NOT NULL,
  `tanggalkontrakdibuat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_otorisasi_karyawan`
--

CREATE TABLE `log_otorisasi_karyawan` (
  `id` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(255) NOT NULL,
  `otp` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `paktaintegritas`
--

CREATE TABLE `paktaintegritas` (
  `nama` varchar(100) NOT NULL,
  `nofaktaintegritas` varchar(100) NOT NULL,
  `ttl` varchar(100) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `alamatktp` varchar(100) NOT NULL,
  `alamatsekarang` varchar(100) NOT NULL,
  `namakeluargaterdekat` varchar(100) NOT NULL,
  `nomorkontakkeluargaterdekat` varchar(100) NOT NULL,
  `fotomuka` text NOT NULL,
  `ttd` longtext NOT NULL,
  `tanggalfaktaintegritas` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendidikancalon`
--

CREATE TABLE `pendidikancalon` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `namasekolah` varchar(100) NOT NULL,
  `tempat` varchar(100) NOT NULL,
  `tahunlulus` varchar(100) NOT NULL,
  `tingkat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengalamankerjacalon`
--

CREATE TABLE `pengalamankerjacalon` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `namapt` varchar(100) NOT NULL,
  `jabatanpt` varchar(100) NOT NULL,
  `tempatpt` varchar(100) NOT NULL,
  `alasanberhenti` text NOT NULL,
  `penghasilan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengalamanorganisasi`
--

CREATE TABLE `pengalamanorganisasi` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `namaorganisasi` varchar(100) NOT NULL,
  `jabatanorganisasi` varchar(100) NOT NULL,
  `tahunorganisasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengelompokan_jabatan`
--

CREATE TABLE `pengelompokan_jabatan` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(250) NOT NULL,
  `level_pewawancara` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasicalon`
--

CREATE TABLE `prestasicalon` (
  `id` int(11) NOT NULL,
  `nik` varchar(100) NOT NULL,
  `namaprestasi` varchar(100) NOT NULL,
  `jabatanprestasi` varchar(100) NOT NULL,
  `tahunprestasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `psikogram_input`
--

CREATE TABLE `psikogram_input` (
  `NIK` varchar(100) NOT NULL,
  `N` int(11) NOT NULL,
  `G` int(11) NOT NULL,
  `A` int(11) NOT NULL,
  `L` int(11) NOT NULL,
  `P` int(11) NOT NULL,
  `I` int(11) NOT NULL,
  `T` int(11) NOT NULL,
  `V` int(11) NOT NULL,
  `X` int(11) NOT NULL,
  `S` int(11) NOT NULL,
  `B` int(11) NOT NULL,
  `O` int(11) NOT NULL,
  `R` int(11) NOT NULL,
  `D` int(11) NOT NULL,
  `C` int(11) NOT NULL,
  `Z` int(11) NOT NULL,
  `E` int(11) NOT NULL,
  `K` int(11) NOT NULL,
  `F` int(11) NOT NULL,
  `W` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_skala`
--

CREATE TABLE `tabel_skala` (
  `tes` varchar(100) NOT NULL,
  `interval` varchar(100) NOT NULL,
  `1` varchar(100) NOT NULL,
  `2` varchar(100) NOT NULL,
  `3` varchar(100) NOT NULL,
  `4` varchar(100) NOT NULL,
  `5` varchar(100) NOT NULL,
  `6` varchar(100) NOT NULL,
  `7` varchar(100) NOT NULL,
  `penjelasan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `opsi1` varchar(75) NOT NULL,
  `opsi2` varchar(75) NOT NULL,
  `keterangan` varchar(150) NOT NULL,
  `level` varchar(50) NOT NULL,
  `ts` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_akses`
--

CREATE TABLE `user_akses` (
  `id` int(11) NOT NULL,
  `level` varchar(75) NOT NULL,
  `kode_menu` varchar(50) NOT NULL,
  `add` int(2) NOT NULL DEFAULT 1 COMMENT '0=false, 1=true',
  `edit` int(2) NOT NULL DEFAULT 1 COMMENT '0=false, 1=true'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_level`
--

CREATE TABLE `user_level` (
  `id` int(11) NOT NULL,
  `level` varchar(50) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_log`
--

CREATE TABLE `user_log` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `log` varchar(250) NOT NULL,
  `ts` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_menu`
--

CREATE TABLE `user_menu` (
  `id` int(11) NOT NULL,
  `tipe` int(11) NOT NULL DEFAULT 1 COMMENT '0=parent, 1=child',
  `parent` varchar(50) DEFAULT NULL,
  `kode_menu` varchar(50) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `url` varchar(150) NOT NULL DEFAULT '#',
  `icon` varchar(75) NOT NULL DEFAULT 'fa fa-circle-o',
  `urutan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `wptiq`
--

CREATE TABLE `wptiq` (
  `BENAR` int(50) NOT NULL,
  `IQ` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cbt_gambar`
--
ALTER TABLE `cbt_gambar`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cbt_jawaban`
--
ALTER TABLE `cbt_jawaban`
  ADD PRIMARY KEY (`jawaban_id`);

--
-- Indeks untuk tabel `cbt_konfigurasi`
--
ALTER TABLE `cbt_konfigurasi`
  ADD PRIMARY KEY (`konfigurasi_id`),
  ADD UNIQUE KEY `konfigurasi_kode` (`konfigurasi_kode`);

--
-- Indeks untuk tabel `cbt_kraeplin`
--
ALTER TABLE `cbt_kraeplin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cbt_modul`
--
ALTER TABLE `cbt_modul`
  ADD PRIMARY KEY (`modul_id`),
  ADD UNIQUE KEY `ak_module_name` (`modul_nama`);

--
-- Indeks untuk tabel `cbt_sessions`
--
ALTER TABLE `cbt_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cbt_soal`
--
ALTER TABLE `cbt_soal`
  ADD PRIMARY KEY (`soal_id`),
  ADD KEY `cbt_soal_ibfk_1` (`soal_topik_id`);

--
-- Indeks untuk tabel `cbt_tes`
--
ALTER TABLE `cbt_tes`
  ADD PRIMARY KEY (`tes_id`),
  ADD UNIQUE KEY `ak_test_name` (`tes_nama`);

--
-- Indeks untuk tabel `cbt_tesgrup`
--
ALTER TABLE `cbt_tesgrup`
  ADD PRIMARY KEY (`tstgrp_tes_id`,`tstgrp_grup_id`),
  ADD KEY `p_tstgrp_test_id` (`tstgrp_tes_id`),
  ADD KEY `p_tstgrp_group_id` (`tstgrp_grup_id`);

--
-- Indeks untuk tabel `cbt_tes_soal`
--
ALTER TABLE `cbt_tes_soal`
  ADD PRIMARY KEY (`tessoal_id`),
  ADD KEY `tessoal_tesuser_id` (`tessoal_tesuser_id`);

--
-- Indeks untuk tabel `cbt_tes_soal_jawaban`
--
ALTER TABLE `cbt_tes_soal_jawaban`
  ADD PRIMARY KEY (`soaljawaban_tessoal_id`,`soaljawaban_jawaban_id`),
  ADD KEY `p_logansw_answer_id` (`soaljawaban_jawaban_id`),
  ADD KEY `p_logansw_testlog_id` (`soaljawaban_tessoal_id`);

--
-- Indeks untuk tabel `cbt_tes_token`
--
ALTER TABLE `cbt_tes_token`
  ADD PRIMARY KEY (`token_id`);

--
-- Indeks untuk tabel `cbt_tes_topik_set`
--
ALTER TABLE `cbt_tes_topik_set`
  ADD PRIMARY KEY (`tset_id`);

--
-- Indeks untuk tabel `cbt_tes_user`
--
ALTER TABLE `cbt_tes_user`
  ADD PRIMARY KEY (`tesuser_id`),
  ADD KEY `tesuser_user_id` (`tesuser_user_id`);

--
-- Indeks untuk tabel `cbt_topik`
--
ALTER TABLE `cbt_topik`
  ADD PRIMARY KEY (`topik_id`);

--
-- Indeks untuk tabel `cbt_user`
--
ALTER TABLE `cbt_user`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `nik` (`nik`);

--
-- Indeks untuk tabel `cbt_user_grup`
--
ALTER TABLE `cbt_user_grup`
  ADD PRIMARY KEY (`grup_id`);

--
-- Indeks untuk tabel `detail_cbt_user`
--
ALTER TABLE `detail_cbt_user`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `detail_hasil_wawancara`
--
ALTER TABLE `detail_hasil_wawancara`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hasil_wawancara`
--
ALTER TABLE `hasil_wawancara`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nik` (`nik`);

--
-- Indeks untuk tabel `jabatanbukalowongan`
--
ALTER TABLE `jabatanbukalowongan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kontrakkaryawan`
--
ALTER TABLE `kontrakkaryawan`
  ADD PRIMARY KEY (`nokontrak`);

--
-- Indeks untuk tabel `log_otorisasi_karyawan`
--
ALTER TABLE `log_otorisasi_karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paktaintegritas`
--
ALTER TABLE `paktaintegritas`
  ADD UNIQUE KEY `nik` (`nik`);

--
-- Indeks untuk tabel `pendidikancalon`
--
ALTER TABLE `pendidikancalon`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengalamankerjacalon`
--
ALTER TABLE `pengalamankerjacalon`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengalamanorganisasi`
--
ALTER TABLE `pengalamanorganisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengelompokan_jabatan`
--
ALTER TABLE `pengelompokan_jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `prestasicalon`
--
ALTER TABLE `prestasicalon`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `psikogram_input`
--
ALTER TABLE `psikogram_input`
  ADD PRIMARY KEY (`NIK`);

--
-- Indeks untuk tabel `tabel_skala`
--
ALTER TABLE `tabel_skala`
  ADD PRIMARY KEY (`tes`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `level` (`level`);

--
-- Indeks untuk tabel `user_akses`
--
ALTER TABLE `user_akses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `akses_kode_menu` (`kode_menu`),
  ADD KEY `akses_level` (`level`);

--
-- Indeks untuk tabel `user_level`
--
ALTER TABLE `user_level`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `level` (`level`);

--
-- Indeks untuk tabel `user_log`
--
ALTER TABLE `user_log`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user_menu`
--
ALTER TABLE `user_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_menu` (`kode_menu`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cbt_gambar`
--
ALTER TABLE `cbt_gambar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_jawaban`
--
ALTER TABLE `cbt_jawaban`
  MODIFY `jawaban_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_kraeplin`
--
ALTER TABLE `cbt_kraeplin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_soal`
--
ALTER TABLE `cbt_soal`
  MODIFY `soal_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_tes_soal`
--
ALTER TABLE `cbt_tes_soal`
  MODIFY `tessoal_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_tes_token`
--
ALTER TABLE `cbt_tes_token`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_tes_topik_set`
--
ALTER TABLE `cbt_tes_topik_set`
  MODIFY `tset_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_tes_user`
--
ALTER TABLE `cbt_tes_user`
  MODIFY `tesuser_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_topik`
--
ALTER TABLE `cbt_topik`
  MODIFY `topik_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_user`
--
ALTER TABLE `cbt_user`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `cbt_user_grup`
--
ALTER TABLE `cbt_user_grup`
  MODIFY `grup_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_cbt_user`
--
ALTER TABLE `detail_cbt_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `detail_hasil_wawancara`
--
ALTER TABLE `detail_hasil_wawancara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hasil_wawancara`
--
ALTER TABLE `hasil_wawancara`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jabatanbukalowongan`
--
ALTER TABLE `jabatanbukalowongan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `log_otorisasi_karyawan`
--
ALTER TABLE `log_otorisasi_karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pendidikancalon`
--
ALTER TABLE `pendidikancalon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengalamankerjacalon`
--
ALTER TABLE `pengalamankerjacalon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengalamanorganisasi`
--
ALTER TABLE `pengalamanorganisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengelompokan_jabatan`
--
ALTER TABLE `pengelompokan_jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `prestasicalon`
--
ALTER TABLE `prestasicalon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user_akses`
--
ALTER TABLE `user_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user_level`
--
ALTER TABLE `user_level`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user_log`
--
ALTER TABLE `user_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `user_menu`
--
ALTER TABLE `user_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cbt_soal`
--
ALTER TABLE `cbt_soal`
  ADD CONSTRAINT `cbt_soal_ibfk_1` FOREIGN KEY (`soal_topik_id`) REFERENCES `cbt_topik` (`topik_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
