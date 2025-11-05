<?php 
require __DIR__ . '/include/functions.php';



$kategori = !isset($_GET["kategori"]) ? 0 : $_GET["kategori"];
$key = $kategori == 0 ? "Semua" : $kategori;

// pagination
$jumlahDataSatuHalaman = 12;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

if ($kategori == 0) {
    $hasil = ShowsUseAssoc("SELECT * FROM buku LIMIT $index, $jumlahDataSatuHalaman");
} else {
    $hasil = ShowsUseAssoc("SELECT * FROM buku WHERE kategori_buku = '$kategori' LIMIT $index, $jumlahDataSatuHalaman");
}


?>

<?php if (isset($_SESSION["loginUser"]) AND isset($_SESSION["dataUser"])) : ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Katalog</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">📚 Perpustakaan Digital</a>
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="tentang.php">Tentang</a></li>
                <li class="user-profile">
                        <div class="profile-trigger" onclick="toggleDropdown(event)">
                            <div class="profile-avatar">
                                <?php 
                                // Get first letter of username
                                $initial = strtoupper(substr($_SESSION["dataUser"]['username'], 0, 1));
                                echo $initial;
                                ?>
                            </div>
                            <div class="profile-info">
                                <span class="profile-name"><?= $_SESSION['dataUser']["username"] ?></span>
                            </div>
                            <span class="dropdown-icon">▼</span>
                        </div>
                        <div class="dropdown-menu" id="dropdownMenu">
                                <a href="member/profil.php" class="dropdown-item">
                                    <span class="dropdown-icon-item">👤</span>
                                    <span>Profil Saya</span>
                                </a>
                                <a href="member/riwayat.php" class="dropdown-item">
                                    <span class="dropdown-icon-item">📚</span>
                                    <span>Riwayat Peminjaman</span>
                                </a>
                                <a href="member/denda.php" class="dropdown-item">
                                    <span class="dropdown-icon-item">💰</span>
                                    <span>Denda</span>
                                </a>
                            <a href="auth/logout.php" class="dropdown-item logout" onclick="return confirmLogout()">
                                <span class="dropdown-icon-item">🚪</span>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <h1>Daftar Buku berdasarkan Katalog <?= ucfirst($key) ?></h1>
            <p>Temukan banyak buku dengan kategori <?= ucfirst($key) ?></p>
            
            <input type="text" name="q" class="search-input" placeholder="Cari judul buku, penulis" id="keyword">
                <button type="submit" class="btn-search">Cari</button>
        </div>
    </section>

    <!-- Popular Books -->
    <section class="popular-books">
        <h2 class="section-title">Buku Dalam kategori <?= ucfirst($key) ?></h2>
        <div class="books-container" id="list">
            <?php if (empty($hasil)) : ?>
                <div class="empty" style="display: flex; justify-content: center; align-items: center; text-align: center;">
                <p style="font-style: italic; color: grey;">Belum ada buku.</p>
                </div>
            <?php else : ?>
            <?php foreach ($hasil as $buku) : ?>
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
                    <a href="details.php?i=<?= $buku["id"] ?>"><button>Lihat</button></a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif ?>
        </div>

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
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Perpustakaan Digital. All rights reserved.</p>
            <p>Jl. Pendidikan No. 123, Kota Anda</p>
        </div>
    </footer>

    <script type="text/javascript" src="assets/js/katalog.js">

    </script>
</body>
</html>

<?php else : ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Katalog</title>
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">📚 Perpustakaan Digital</a>
            <div class="menu-toggle" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="katalog.php">Katalog</a></li>
                <li><a href="tentang.php">Tentang</a></li>
                 <li class="btn-login-container"><a href="auth/login.php" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <h1>Daftar Buku berdasarkan Katalog <?= ucfirst($key) ?></h1>
            <p>Temukan banyak buku dengan kategori <?= ucfirst($key) ?></p>

                <input type="text" name="q" class="search-input" placeholder="Cari judul buku, penulis" id="keyword">
                <button type="submit" class="btn-search">Cari</button>
        </div>
    </section>

    <!-- Popular Books -->
    <section class="popular-books">
        <h2 class="section-title">Buku Dalam kategori <?= ucfirst($key) ?></h2>
        <div class="books-container" id="list">
            <?php if (empty($hasil)) : ?>
                <div class="empty" style="display: flex; justify-content: center; align-items: center; text-align: center;">
                <p style="font-style: italic; color: grey;">Belum ada buku.</p>
                </div>
            <?php else : ?>
            <?php foreach ($hasil as $buku) : ?>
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
                    <a href="details.php?i=<?= $buku["id"] ?>"><button>Lihat</button></a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif ?>
        </div>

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
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Perpustakaan Digital. All rights reserved.</p>
            <p>Jl. Pendidikan No. 123, Kota Anda</p>
        </div>
    </footer>

    <script type="text/javascript" src="assets/js/katalog.js">

    </script>
</body>
</html>

<?php endif; ?>