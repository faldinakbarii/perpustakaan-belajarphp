<?php
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$totalbuku = ShowsUseAssoc("SELECT COUNT(*) AS totalbuku FROM buku");
$nourut = 1;

// pagination
$jumlahDataSatuHalaman = 20;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

$hasil = ShowsUseAssoc("SELECT * FROM buku LIMIT $index, $jumlahDataSatuHalaman");


?>



<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Library Management</title>
    <link rel="stylesheet" href="../assets/css/data_buku.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body>
    <div class="container">
        <div class="header">
            <a href="admin.php" class="btn-back">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <h1>ㅤ Data Buku Perpustakaan</h1>
            <div class="header-actions">
                <div class="search-box">
                    <input type="text" id="keyword" placeholder="Cari buku, penulis, dan kategori.....">
                    <span class="search-icon">🔍</span>
                </div>
                <button class="btn btn-primary" onclick="window.location.href='tambah_buku.php'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Buku
                </button>
            </div>
        </div>

        <div class="table-container">
            <div class="table-info">
                <div class="table-info-text">
                    Menampilkan <span id="showingStart">1</span> - <span
                        id="showingEnd"><?= $jumlahDataSatuHalaman ?></span> dari <span
                        id="totalEntries"><?= $totalbuku[0]["totalbuku"]; ?></span> data
                </div>
            </div>

            <table id="bookTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Visibility</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="list">
                    <?php foreach ($hasil as $buku): ?>
                        <tr>
                            <td><?= $nourut; ?></td>
                            <td><?= $buku["judul_buku"]; ?></td>
                            <td><?= $buku["kategori_buku"] ?></td>
                            <td><?= $buku["penulis_buku"] ?></td>
                            <td><?= $buku["penerbit_buku"] ?></td>
                            <td><?= $buku["tahun_terbit"] ?></td>
                            <td><?= $buku["jumlah_buku"] ?></td>
                            <?php if ($buku["visibility"] == '1'): ?>
                                <td>Ditampilkan</td>
                            <?php else: ?>
                                <td>Disembunyikan</td>
                            <?php endif; ?>
                            <td class="action" id="action">
                                <?php if ($buku["visibility"] == '0'): ?>
                                    <a href="editStatusBuku.php?i=<?= $buku["id"]; ?>&s=<?= '1' ?>"
                                        onclick="confirmChange('Operasi ini akan mengubah status data!', this); return false;" id="toggle"><i
                                            class="fa-regular fa-eye fa-lg" style="color: #FFD43B;"></i></a>
                                <?php else: ?>
                                    <a href="editStatusBuku.php?i=<?= $buku["id"]; ?>&s=<?= '0' ?>"
                                        onclick="confirmChange('Operasi ini akan mengubah status data!', this); return false;" id="toggle"><i
                                            class="fa-regular fa-eye-slash fa-lg" style="color: #FFD43B;"></i></a>
                                <?php endif; ?>
                                <a href="editBuku.php?i=<?= $buku["id"]; ?>"><i class="fa-regular fa-pen-to-square fa-lg" style="color: #74C0FC;"></i></a>
                                <a href="deletebuku.php?i=<?= $buku["id"]; ?>" id="delete"
                                    onclick="confirmDelete('Operasi ini akan menghapus permanen data!', this); return false;"><i
                                        class="fa-solid fa-trash fa-lg" style="color: #ff0000;"></i></a>
                            </td>
                        </tr>
                        <?php $nourut++ ?>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="pagination" id="pagination">
                <?php if ($halamanAktif > 1) : ?>
                    <a href="?p=<?= $halamanAktif - 1 ?>"><<<</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
                    <?php if ($i == $halamanAktif): ?>
                        <a href="?p=<?= $i ?>" style="color: red;"><?= $i ?></a>
                    <?php else: ?>
                        <a href="?p=<?= $i ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($halamanAktif < $jumlahHalaman) : ?>
                    <a href="?p=<?= $halamanAktif + 1 ?>">>>></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Detail Buku -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Buku</h2>
                <button class="btn-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>


    <script type="text/javascript" src="../assets/js/databuku.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module">
        import { confirmDelete, confirmChange } from '../assets/js/alert.js';
    </script>
</body>

</html>