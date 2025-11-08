<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require __DIR__ . '/include/functions.php';

// define
$id = $_GET["i"];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}

$hasil = ShowsUseAssoc("SELECT * FROM buku WHERE id = '$id'")[0];
$judul = $hasil["judul_buku"];
$penulis = $hasil["penulis_buku"];
$kode = $hasil["kode_buku"];
$kategori = $hasil["kategori_buku"];
$foto = $hasil["foto"];

if (!isset($_SESSION["loginUser"]) && isset($_COOKIE["idn"])) {
    $token = mysqli_real_escape_string($database, $_COOKIE["idn"]);
    $user = ShowsUseAssoc("SELECT * FROM member WHERE cookie_token = '$token'");

    if ($user && count($user) > 0) {
        $_SESSION["loginUser"] = true;
        $_SESSION["dataUser"] = $user[0];
    }
}

if (!isset($_SESSION["loginUser"]) || !isset($_SESSION["dataUser"])) {
    header("Location: auth/login.php");
    exit;
}

$tanggalSekarang = date('Y-m-d');

if (isset($_POST["requests"])) {
    $request = Request($_POST);
    if ($request === "LIMITREACH##") {
        $status = 'reachlimit';
    } else if ($request > 0) {
        $status = 'success';
    } else {
        $status = 'error';
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Buku</title>
    <link rel="stylesheet" href="assets/css/request.css">
</head>

<body>
    <div class="container">
        <div class="form-header">
            <a href="index.php" class="btn-back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <div class="form-header-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <h1>Form Peminjaman Buku</h1>
            <p>Lengkapi data diri Anda untuk meminjam buku</p>
            <p>Meminjam buku dengan username dan NISN: <?= $_SESSION["dataUser"]["username"] ?> / <?= $_SESSION["dataUser"]["nisn"] ?></p>
        </div>

        <div class="form-content">
            <div class="book-preview">
                <img src="assets/img/<?= $foto ?>" alt="Cover Buku" class="book-preview-image">
                <div class="book-preview-info">
                    <div class="book-preview-title"><?= $judul ?></div>
                    <div class="book-preview-meta">
                        <strong>Penulis:</strong> <?= $penulis ?><br>
                        <strong>Kode:</strong> <?= $kode ?><br>
                        <strong>Kategori:</strong><?= $kategori ?>
                    </div>
                </div>
            </div>

            <form id="loanForm" method="post" action="">
                <input type="hidden" name="judul" value="<?= $judul ?>">
                <input type="hidden" name="kategori" value="<?= $kategori ?>">
                <input type="hidden" name="penulis" value="<?= $penulis ?>">
                <input type="hidden" name="kode" value="<?= $kode ?>">
                <input type="hidden" name="username" value="<?= $_SESSION["dataUser"]["username"] ?>">
                <div class="form-section">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        Data Peminjam
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nama">NISN</label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </span>
                                <input type="text" id="nama" name="nisn" value="<?= $_SESSION["dataUser"]["nisn"] ?>" readonly>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="telepon">Nomor Telepon <span class="required">*</span></label>
                            <div class="input-icon-wrapper">
                                <span class="input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>
                                </span>
                                <input type="tel" id="telepon" name="telepon" placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span class="required">*</span></label>
                        <div class="input-icon-wrapper">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </span>
                            <input type="email" id="email" name="email" placeholder="email@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Lengkap <span class="required">*</span></label>
                        <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap Anda"
                            required></textarea>
                        <p class="info-text">Alamat digunakan untuk keperluan administrasi perpustakaan</p>
                    </div>
                </div>

                <div class="form-section">
                    <div class="section-title">
                        <div class="section-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        Detail Peminjaman
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggalPinjam">Tanggal Peminjaman <span class="required">*</span></label>
                            <input type="date" id="tanggalPinjam" name="tanggalPinjam" required value="<?= $tanggalSekarang ?>">
                        </div>

                        <div class="form-group">
                            <label for="tanggalKembali">Tanggal Pengembalian <span class="required">*</span></label>
                            <input type="date" id="tanggalKembali" name="tanggalKembali" required>
                            <p class="info-text">Maksimal 14 hari peminjaman</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan (Opsional)</label>
                        <textarea id="catatan" name="catatan" placeholder="Tambahkan catatan jika diperlukan"
                            rows="3"></textarea>
                    </div>
                </div>

                <div class="terms-box">
                    <h4>Syarat & Ketentuan Peminjaman:</h4>
                    <ul>
                        <li>Buku harus dikembalikan sesuai tanggal yang ditentukan</li>
                        <li>Keterlambatan pengembalian dikenakan denda Rp 1.000/hari</li>
                        <li>Buku yang rusak atau hilang akan dikenakan biaya penggantian</li>
                        <li>Perpanjangan dapat dilakukan maksimal 1 kali</li>
                        <li>Jaga kebersihan dan kondisi buku dengan baik</li>
                    </ul>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="agreement" name="agreement" required>
                    <label for="agreement">
                        Saya setuju dengan syarat dan ketentuan peminjaman buku <span class="required">*</span>
                    </label>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary" name="requests">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        Ajukan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module">
        import { showSuccess, showError } from './assets/js/alert.js';

        const status = '<?= $status ?>';

        if (status == 'success') {
            showSuccess('Permintaan peminjaman berhasil!');
        } else if (status == 'reachlimit') {
            showError('Maaf, anda telah mencapai batas peminjaman buku!');
        } else {
            showError('Permintaan peminjaman gagal!')
        }
    </script>
</body>

</html>