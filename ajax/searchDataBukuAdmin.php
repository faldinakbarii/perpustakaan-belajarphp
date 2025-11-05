<?php
require __DIR__ . '/../include/functions.php';

$keyword = $_GET["keyword"];

$jumlahDataSatuHalaman = 20;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

if (trim($keyword) === '') {
    $semua = ShowsUseAssoc("SELECT * FROM buku LIMIT $index, $jumlahDataSatuHalaman");
} else {
    $query = "SELECT * FROM buku WHERE
            judul_buku LIKE '%$keyword%' OR
            penulis_buku LIKE '%$keyword%' OR
            kategori_buku LIKE '%$keyword%'";

    $semua = ShowsUseAssoc($query);
}

?>
<tbody id="list">
    <?php if (empty($semua)): ?>
        <div class="empty" style="display: flex; justify-content: center; align-items: center; text-align: center;">
            <p style="font-style: italic; color: grey;">Buku tidak ditemukan.</p>
        </div>
    <?php else: ?>
        <?php $nourut = 1 ?>
        <?php foreach ($semua as $buku): ?>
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
                <td class="action">
                    <?php if ($buku["visibility"] == '0'): ?>
                        <a href="editStatusBuku.php?i=<?= $buku["id"]; ?>&s=<?= '1' ?>"
                            onclick="confirmChange('Operasi ini akan mengubah status data!', this); return false;"><i
                                class="fa-regular fa-eye fa-lg" style="color: #FFD43B;"></i></a>
                    <?php else: ?>
                        <a href="editStatusBuku.php?i=<?= $buku["id"]; ?>&s=<?= '0' ?>"
                            onclick="confirmChange('Operasi ini akan mengubah status data!', this); return false;"><i
                                class="fa-regular fa-eye-slash fa-lg" style="color: #FFD43B;"></i></a>
                    <?php endif; ?>
                    <a href=""><i class="fa-regular fa-pen-to-square fa-lg" style="color: #74C0FC;"></i></a>
                    <a href="deletebuku.php?i=<?= $buku["id"]; ?>" id="delete"
                        onclick="confirmDelete('Operasi ini akan menghapus permanen data!', this); return false;"><i
                            class="fa-solid fa-trash fa-lg" style="color: #ff0000;"></i></a>
                </td>
            </tr>
            <?php $nourut++ ?>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>