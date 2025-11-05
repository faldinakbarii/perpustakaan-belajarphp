<?php
require __DIR__ . '/../include/functions.php';

$keyword = $_GET["keyword"];

// pagination
$jumlahDataSatuHalaman = 12;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

if (trim($keyword) === '') {
    $semua = ShowsUseAssoc("SELECT * FROM buku WHERE visibility = '1' LIMIT $index, $jumlahDataSatuHalaman");
} else {
    $query = "SELECT * FROM buku WHERE
                judul_buku LIKE '%$keyword%' OR
                penulis_buku LIKE '%$keyword%'";
    $semua = ShowsUseAssoc($query);
}
?>
<?php if (empty($semua)): ?>
    <div class="empty" style="display: flex; justify-content: center; align-items: center; text-align: center;">
        <p style="font-style: italic; color: grey;">Buku tidak ditemukan.</p>
    </div>
<?php else: ?>
    <?php foreach ($semua as $buku): ?>
        <div class="book-card">
            <div class="book-cover">
                <img src="assets/img/<?= $buku["foto"] ?>" alt="">
            </div>
            <div class="book-info">
                <div class="book-title"><?= $buku["judul_buku"] ?></div>
                <div class="book-author"><?= $buku["penulis_buku"] ?></div>
                <span class="book-status status-available">Tersedia: <?= $buku["jumlah_buku"] ?></span>
                <span class="book-status status-peminjam">Peminjam/bulan: <?= $buku["peminjam"] ?></span>
            </div>
            <div class="see">
                <a href="details.php?i=<?= $buku["id"]; ?>"><button>Lihat</button></a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>