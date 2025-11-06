<?php
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$totalpermintaan = ShowsUseAssoc("SELECT COUNT(*) AS totalpermintaan FROM requests");
$nourut = 1;

// pagination
$jumlahDataSatuHalaman = 20;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

$hasil = ShowsUseAssoc("SELECT * FROM requests LIMIT $index, $jumlahDataSatuHalaman");

?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Peminjaman - Library Management</title>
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

            <h1>ㅤ Data Permintaan Peminjaman</h1>
            <div class="header-actions">
                <div class="search-box">
                    <input type="text" id="keyword" placeholder="Cari buku, kode, nisn, dan username.....">
                    <span class="search-icon">🔍</span>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-info">
                <div class="table-info-text">
                    Menampilkan <span id="showingStart">1</span> - <span
                        id="showingEnd"><?= $jumlahDataSatuHalaman ?></span> dari <span
                        id="totalEntries"><?= $totalpermintaan[0]["totalpermintaan"]; ?></span> data
                </div>
            </div>

            <table id="bookTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Kode</th>
                        <th>Username</th>
                        <th>NISN</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="list">
                    <?php foreach ($hasil as $buku): ?>
                        <?php if ($buku["status"] === NULL || $buku["status"] == 2) : ?>
                        <tr>
                            <td><?= $nourut; ?></td>
                            <td><?= $buku["judul_buku"]; ?></td>
                            <td><?= $buku["kode"] ?></td>
                            <td><?= $buku["username"] ?></td>
                            <td><?= $buku["nisn"] ?></td>
                            <td><?= $buku["alamat"] ?></td>
                            <td><?= $buku["email"] ?></td>
                            <td><?= $buku["telepon"] ?></td>
                            <td><?= $buku["tanggal_pinjam"] ?></td>
                            <td><?= $buku["tanggal_kembali"] ?></td>
                            <td class="action" id="action">
                                <a href="request.php?i=<?= $buku["id"]; ?>&s=1"><i class="fa-regular fa-square-check fa-lg"
                                        style="color: #63E6BE;"></i></a>
                                <a href="request.php?i=<?= $buku["id"]; ?>&s=0" id="delete"
                                    onclick="confirmDelete('Operasi ini akan menolak permintaan peminjaman!', this); return false;"><i
                                        class="fa-solid fa-xmark fa-lg" style="color: #ff0000;"></i></a>
                            </td>
                        </tr>
                        <?php $nourut++ ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="pagination" id="pagination">
                <?php if ($halamanAktif > 1): ?>
                    <a href="?p=<?= $halamanAktif - 1 ?>">
                        <<<< /a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
                            <?php if ($i == $halamanAktif): ?>
                                <a href="?p=<?= $i ?>" style="color: red;"><?= $i ?></a>
                            <?php else: ?>
                                <a href="?p=<?= $i ?>"><?= $i ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($halamanAktif < $jumlahHalaman): ?>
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


    <script type="text/javascript" src="../assets/js/permintaanPeminjaman.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module">
        import { confirmDelete, confirmChange } from '../assets/js/alert.js';
    </script>
</body>

</html>