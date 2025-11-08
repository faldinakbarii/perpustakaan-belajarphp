<?php
session_start();
require __DIR__ . '/include/functions.php';

if (!isset($_SESSION["loginUser"]) && isset($_COOKIE["idn"])) {
    $token = mysqli_real_escape_string($database, $_COOKIE["idn"]);
    $user = ShowsUseAssoc("SELECT * FROM member WHERE cookie_token = '$token'");

    if ($user && count($user) > 0) {
        $_SESSION["loginUser"] = true;
        $_SESSION["dataUser"] = $user[0];
    }
}

if (!isset($_SESSION["loginUser"]) || !isset($_SESSION["dataUser"])) {
    header("Location: index.php");
    exit;
}

$nisn = $_SESSION["dataUser"]["nisn"];

$normal = ShowsUseAssoc("SELECT * FROM requests WHERE nisn = '$nisn'");
$null = ShowsUseAssoc("SELECT * FROM requests WHERE nisn = '$nisn' AND status IS NULL");
$onestatement = ShowsUseAssoc("SELECT * FROM requests WHERE nisn = '$nisn' AND status = '1'");
$zerostatement = ShowsUseAssoc("SELECT * FROM requests WHERE nisn = '$nisn' AND status = '0'");

?>




<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Perpustakaan Digital</title>
    <link rel="stylesheet" href="assets/css/profile.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <span>📚</span>
                <span>Perpustakaan Digital</span>
            </a>

            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <h1>Profil Saya</h1>
        <div class="breadcrumb">
            <a href="../index.php">Beranda</a>
            <span>/</span>
            <span>Profil</span>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-content">
        <div class="profile-container">
            <!-- Profile Sidebar -->
            <aside class="profile-sidebar">
                <div class="profile-avatar-container">
                    <div class="profile-avatar-large">
                        <?= strtoupper(substr($_SESSION["dataUser"]['username'], 0, 1)); ?>
                    </div>
                    <div class="profile-name"><?= $_SESSION["dataUser"]["username"] ?></div>
                    <div class="profile-email"><?= $_SESSION["dataUser"]["nisn"] ?></div>
                </div>

                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number">
                            <?= count(ShowsUseAssoc("SELECT * FROM requests WHERE status = '1' AND nisn = '$nisn'")); ?>
                        </div>
                        <div class="stat-label">Dipinjam</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?= ShowsUseAssoc("SELECT pengembalian FROM member WHERE nisn = '$nisn'")[0]["pengembalian"]; ?></div>
                        <div class="stat-label">Dikembalikan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">
                            <?= count(ShowsUseAssoc("SELECT * FROM requests WHERE status IS NULL AND nisn = '$nisn'")); ?>
                        </div>
                        <div class="stat-label">Menunggu Persetujuan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">
                            <?= count(ShowsUseAssoc("SELECT * FROM requests WHERE status = '0' AND nisn = '$nisn'")); ?>
                        </div>
                        <div class="stat-label">Ditolak</div>
                    </div>
                </div>
            </aside>

            <!-- Profile Content -->
            <div class="profile-content">
                <!-- Personal Information -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <span>📋</span>
                            <span>Informasi Pribadi</span>
                        </h2>
                    </div>

                    <div class="form-group">
                        <div class="form-field">
                            <label class="form-label">Username</label>
                            <div class="form-value"><?= $_SESSION["dataUser"]["username"] ?></div>
                        </div>
                        <div class="form-field">
                            <label class="form-label">NISN</label>
                            <div class="form-value"><?= $_SESSION["dataUser"]["nisn"] ?></div>
                        </div>
                    </div>
                </div>

                <!-- Current Books -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <span>📚</span>
                            <span>Buku Yang Sedang Dipinjam (Disetujui)</span>
                        </h2>
                    </div>
                    <div class="books-list">
                        <?php if (count($onestatement) > 0): ?>
                            <?php foreach ($onestatement as $requests): ?>
                                <div class="book-item">
                                    <div class="book-cover-small">
                                        <img src="" width="70">
                                    </div>
                                    <div class="book-details">
                                        <div class="book-title"><?= $requests["judul_buku"]; ?></div>
                                        <div class="book-meta"><?= $requests["penulis_buku"]; ?> •
                                            <?= $requests["kategori_buku"]; ?>
                                        </div>
                                        <div class="due-info">
                                            <span>📅 Dipinjam: <?= $requests["tanggal_pinjam"] ?></span>
                                            <span>•</span>
                                            <span class="due-date safe">Jatuh tempo: <?= $requests["tanggal_kembali"]; ?></span>
                                        </div>
                                        <div class="return-btn">
                                            <a href="action/return.php?i=<?= $requests["id"]; ?>" onclick="confirmDelete('Apakah anda yakin ingin mengembalikan buku?', this); return false;"><button>Kembalikan</button></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <p>Belum ada buku....</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <span>📚</span>
                            <span>Menunggu persetujuan</span>
                        </h2>
                    </div>

                    <div class="books-list">
                        <?php if (count($null) > 0): ?>
                            <?php foreach ($null as $requests): ?>
                                <div class="book-item">
                                    <div class="book-cover-small">
                                        <img src="" width="70">
                                    </div>
                                    <div class="book-details">
                                        <div class="book-title"><?= $requests["judul_buku"] ?></div>
                                        <div class="book-meta"><?= $requests["penulis_buku"] ?> •
                                            <?= $requests["kategori_buku"] ?>
                                        </div>
                                        <div class="due-info">
                                            <span>📅 Tanggal Pinjam: <?= $requests["tanggal_pinjam"] ?></span>
                                            <span>•</span>
                                            <span class="due-date safe">📅 Tanggal Kembali:
                                                <?= $requests["tanggal_kembali"] ?></span>
                                        </div>
                                        <div class="return-btn">
                                            <a href="action/cancel.php?i=<?= $requests["id"]; ?>" id="delete"
                                                onclick="confirmDelete('Operasi ini akan membatalkan permintaan anda!', this); return false;"><button>Batalkan</button></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <p>Belum ada buku....</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">
                            <span>📚</span>
                            <span>Ditolak</span>
                        </h2>

                        <h2 class="card-title">
                            <a href="action/deleteall.php"><button>Hapus Semua</button></a>
                        </h2>
                    </div>

                    <div class="books-list">
                        <?php if (count($zerostatement) > 0): ?>
                            <?php foreach ($zerostatement as $requests): ?>
                                <div class="book-item">
                                    <div class="book-cover-small">
                                        <img src="" width="70">
                                    </div>
                                    <div class="book-details">
                                        <div class="book-title"><?= $requests["judul_buku"] ?></div>
                                        <div class="book-meta"><?= $requests["penulis_buku"] ?> •
                                            <?= $requests["kategori_buku"] ?>
                                        </div>
                                        <div class="due-info">
                                            <span>📅 Tanggal Pinjam: <?= $requests["tanggal_pinjam"] ?></span>
                                            <span>•</span>
                                            <span class="due-date safe">📅 Tanggal Kembali:
                                                <?= $requests["tanggal_kembali"] ?></span>
                                        </div>
                                        <div class="return-btn">
                                            <a href="action/cancel.php?i=<?= $requests["id"]; ?>" id="delete"><button>Hapus</button></a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <p>Belum ada buku....</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Perpustakaan Digital. All rights reserved.</p>
        <p>Jl. Pendidikan No. 123, Kota Anda</p>
    </footer>

    <script>
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        }

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            const navMenu = document.getElementById('navMenu');
            const menuToggle = document.querySelector('.menu-toggle');
            const navContainer = document.querySelector('.nav-container');

            if (navMenu && !navContainer.contains(event.target)) {
                navMenu.classList.remove('active');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module">
        import { confirmDelete, confirmChange } from './assets/js/alert.js';
    </script>
</body>

</html>