<?php 
require __DIR__ . '/include/functions.php';

$id = $_GET["i"];

if (!isset($id)) {
    header("Location: index.php");
    exit;
}

$hasil = ShowsUseAssoc("SELECT * FROM buku WHERE id = '$id'")[0];

?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Perpustakaan</title>
    <link rel="stylesheet" href="assets/css/details.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>

        <div class="book-detail-wrapper">
            <div class="book-image-section">
                <span class="category-badge" id="categoryBadge"><?= $hasil["kategori_buku"]; ?></span>
                <img src="assets/img/<?= $hasil["foto"] ?>" 
                     alt="Cover Buku" 
                     class="book-cover"
                     id="bookCover">
            </div>

            <div class="book-info-section">
                <h1 class="book-title" id="bookTitle"><?= $hasil["judul_buku"] ?></h1>
                <div class="book-code" id="bookCode">Kode: <?= $hasil["kode_buku"] ?></div>

                <div class="book-meta">
                    <div class="meta-item">
                        <div class="meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <div class="meta-content">
                            <span class="meta-label">Penulis</span>
                            <span class="meta-value" id="bookAuthor"><?= $hasil["penulis_buku"] ?></span>
                        </div>
                    </div>

                    <div class="meta-item">
                        <div class="meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                        </div>
                        <div class="meta-content">
                            <span class="meta-label">Penerbit</span>
                            <span class="meta-value" id="bookPublisher"><?= $hasil["penerbit_buku"] ?></span>
                        </div>
                    </div>

                    <div class="meta-item">
                        <div class="meta-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        <div class="meta-content">
                            <span class="meta-label">Tahun Terbit</span>
                            <span class="meta-value" id="bookYear"><?= $hasil["tahun_terbit"] ?></span>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="availability-section">
                    <div class="availability-header">
                        <span class="availability-title">Ketersediaan Buku</span>
                        <span class="availability-count">
                            <span id="availableCount"><?= $hasil["jumlah_buku"] ?></span>
                        </span>
                    </div>
                    <span class="status-badge status-limited" id="statusBadge">
                        ⚠️ Stok Terbatas
                    </span>
                </div>

                <div class="description-section">
                    <h3 class="description-title">Deskripsi</h3>
                    <p class="description-text" id="bookDescription">
                        <?= $hasil["deskripsi"] ?>
                    </p>
                </div>

                <?php if ($hasil["jumlah_buku"] != 0) : ?>
                <a href="request.php?i=<?= $hasil["id"]; ?>" style="text-decoration: none;"><button class="btn btn-primary" id="requestBtn" type="submit" name="request">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4"></path>    
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                        Request Peminjaman
                </button></a>
                <?php else : ?>
                    <h2 style="text-align: center; color: red;">Buku habis terpinjam! :<</h2>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>