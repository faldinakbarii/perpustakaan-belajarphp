<?php 
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}


$totalbuku = ShowsUseAssoc("SELECT COUNT(*) AS totalbuku FROM buku")[0];

$bukupopuler = ShowsUseAssoc("SELECT * FROM buku ORDER BY peminjam DESC LIMIT 10");
$totalmember = ShowsUseAssoc("SELECT COUNT(*) AS totalmember FROM member")[0];

?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <div class="menu-toggle" onclick="toggleSidebar()">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <h1 class="page-title">Dashboard</h1>
                <a href="auth/logout.php" onclick="return confirm('Apakah anda yakin ingin logout?')"><button>Logout</button></a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">📚</div>
                    <div class="stat-info">
                        <h3><?= $totalbuku["totalbuku"]; ?></h3>
                        <p>Total Buku</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">👥</div>
                    <div class="stat-info">
                        <h3><?= $totalmember["totalmember"]; ?></h3>
                        <p>Total Anggota</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon yellow">📤</div>
                    <div class="stat-info">
                        <h3>125</h3>
                        <p>Sedang Dipinjam</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">⚠️</div>
                    <div class="stat-info">
                        <h3>15</h3>
                        <p>Terlambat</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="content-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h2 class="card-title">Aksi Cepat</h2>
                </div>
                <div class="quick-actions">
                    <a href="tambah_buku.php" class="action-btn">
                        <span class="action-icon">➕</span>
                        <span>Tambah Buku</span>
                    </a>
                    <a href="data_buku.php" class="action-btn">
                        <span class="action-icon">📚</span>
                        <span>Data Buku</span>
                    </a>
                    <a href="permintaanPeminjaman.php" class="action-btn">
                        <span class="action-icon">📤</span>
                        <span>Permintaan Peminjaman</span>
                    </a>
                    <a href="prosesKembaliBuku.php" class="action-btn">
                        <span class="action-icon">📥</span>
                        <span>Proses Kembali</span>
                    </a>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Recent Transactions -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Peminjaman Terbaru</h2>
                        <a href="peminjaman/index.php" class="btn-view-all">Lihat Semua →</a>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Budi Santoso</td>
                                    <td>Laskar Pelangi</td>
                                    <td>01 Nov 2025</td>
                                    <td><span class="status-badge status-borrowed">Dipinjam</span></td>
                                </tr>
                                <tr>
                                    <td>Siti Aminah</td>
                                    <td>Bumi Manusia</td>
                                    <td>31 Okt 2025</td>
                                    <td><span class="status-badge status-borrowed">Dipinjam</span></td>
                                </tr>
                                <tr>
                                    <td>Ahmad Hidayat</td>
                                    <td>Negeri 5 Menara</td>
                                    <td>30 Okt 2025</td>
                                    <td><span class="status-badge status-returned">Dikembalikan</span></td>
                                </tr>
                                <tr>
                                    <td>Dewi Lestari</td>
                                    <td>Perahu Kertas</td>
                                    <td>25 Okt 2025</td>
                                    <td><span class="status-badge status-overdue">Terlambat</span></td>
                                </tr>
                                <tr>
                                    <td>Eko Prasetyo</td>
                                    <td>Cantik Itu Luka</td>
                                    <td>29 Okt 2025</td>
                                    <td><span class="status-badge status-borrowed">Dipinjam</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Activity Feed -->
                <div class="content-card">
                    <div class="card-header">
                        <h2 class="card-title">Aktivitas Terkini</h2>
                    </div>
                    <div class="activity-feed">
                        <div class="activity-item">
                            <div class="activity-icon blue">📚</div>
                            <div class="activity-content">
                                <h4>Buku Baru Ditambahkan</h4>
                                <p>5 buku baru telah ditambahkan ke koleksi</p>
                                <div class="activity-time">2 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon green">👤</div>
                            <div class="activity-content">
                                <h4>Anggota Baru Terdaftar</h4>
                                <p>3 anggota baru telah mendaftar</p>
                                <div class="activity-time">4 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon red">⚠️</div>
                            <div class="activity-content">
                                <h4>Peringatan Keterlambatan</h4>
                                <p>15 peminjaman melewati batas waktu</p>
                                <div class="activity-time">5 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon green">📥</div>
                            <div class="activity-content">
                                <h4>Buku Dikembalikan</h4>
                                <p>8 buku telah dikembalikan hari ini</p>
                                <div class="activity-time">6 jam yang lalu</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon blue">💰</div>
                            <div class="activity-content">
                                <h4>Pembayaran Denda</h4>
                                <p>Rp 150.000 denda telah dibayarkan</p>
                                <div class="activity-time">1 hari yang lalu</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Books -->
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">10 Buku Paling Populer</h2>
                </div>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Total Pinjam / bulan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bukupopuler as $populer) : ?>
                            <tr>
                                <td><?= $populer["judul_buku"] ?></td>
                                <td><?= $populer["penulis_buku"]; ?></td>
                                <td><?= $populer["kategori_buku"]; ?></td>
                                <td><strong><?= $populer["peminjam"]; ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script type="text/javascript" src="../assets/js/admin.js">
    </script>
</body>
</html>