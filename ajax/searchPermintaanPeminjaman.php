<?php
require __DIR__ . '/../include/functions.php';

$keyword = $_GET["keyword"];

$jumlahDataSatuHalaman = 20;
$totalData = count(ShowsUseAssoc("SELECT * FROM requests"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

$nourut = 1;

if (trim($keyword) === '') {
    $semua = ShowsUseAssoc("SELECT * FROM requests LIMIT $index, $jumlahDataSatuHalaman");
} else {
    $query = "SELECT * FROM requests WHERE
            judul_buku LIKE '%$keyword%' OR
            kode LIKE '%$keyword%' OR
            nisn LIKE '%$keyword%' OR
            username LIKE '%$keyword%'";

    $semua = ShowsUseAssoc($query);
}

?>
<tbody id="list">
    <?php foreach ($semua as $buku): ?>
        <?php if ($buku["status"] === NULL): ?>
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