<?php 
session_start();
require __DIR__ .  '/include/functions.php';

$populer = ShowsUseAssoc("SELECT * FROM buku WHERE visibility = '1' ORDER BY peminjam DESC LIMIT 6");
$semua = ShowsUseAssoc("SELECT * FROM buku WHERE visibility = '1'");
$total = ShowsUseAssoc("SELECT COUNT(*) AS totalbuku FROM buku");
$totalmember = ShowsUseAssoc("SELECT COUNT(*) AS totalmember FROM member");

// pagination
$jumlahDataSatuHalaman = 12;
$totalData = count(ShowsUseAssoc("SELECT * FROM buku"));
$jumlahHalaman = ceil($totalData / $jumlahDataSatuHalaman);
$halamanAktif = isset($_GET["p"]) ? $_GET["p"] : 1;
$index = ($halamanAktif * $jumlahDataSatuHalaman) - $jumlahDataSatuHalaman;

$semua = ShowsUseAssoc("SELECT * FROM buku WHERE visibility = '1' LIMIT $index, $jumlahDataSatuHalaman");

?>

<?php 

if (!isset($_SESSION["loginUser"]) && isset($_COOKIE["idn"])) {
    $token = mysqli_real_escape_string($database, $_COOKIE["idn"]);
    $user = ShowsUseAssoc("SELECT * FROM member WHERE cookie_token = '$token'");

    if ($user && count($user) > 0) {
        $_SESSION["loginUser"] = true;
        $_SESSION["dataUser"] = $user[0];
    }
}

?>

<?php if (isset($_SESSION["loginUser"]) || isset($_SESSION["dataUser"])) : ?>

    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Beranda</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
    </style>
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
                                <a href="profile.php" class="dropdown-item">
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
                <h1>Selamat Datang Kembali, <?= $_SESSION["dataUser"]['username'] ?>! 👋</h1>
                <p>Temukan buku favorit Anda dan terus menambah wawasan</p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-number"><?= $total[0]["totalbuku"] ?></div>
                <div class="stat-label">Koleksi Buku</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?= $totalmember[0]["totalmember"] ?></div>
                <div class="stat-label">Anggota Aktif</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">1,200</div>
                <div class="stat-label">Buku Dipinjam</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">7</div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <h2 class="section-title">Kategori Buku</h2>
        <div class="categories-container">
            <a href="katalog.php?kategori=fiksi" class="category-card">
                <div class="category-icon">📖</div>
                <div>Fiksi</div>
            </a>
            <a href="katalog.php?kategori=nonfiksi" class="category-card">
                <div class="category-icon">📚</div>
                <div>Non-Fiksi</div>
            </a>
            <a href="katalog.php?kategori=teknologi" class="category-card">
                <div class="category-icon">💻</div>
                <div>Teknologi</div>
            </a>
            <a href="katalog.php?kategori=sains" class="category-card">
                <div class="category-icon">🔬</div>
                <div>Sains</div>
            </a>
            <a href="katalog.php?kategori=sejarah" class="category-card">
                <div class="category-icon">🏛️</div>
                <div>Sejarah</div>
            </a>
            <a href="katalog.php?kategori=biografi" class="category-card">
                <div class="category-icon">👤</div>
                <div>Biografi</div>
            </a>
        </div>
    </section>

    <!-- Popular Books -->
    <section class="popular-books">
        <h2 class="section-title">Buku Populer Berdasarkan Peminjam</h2>
        <div class="books-container">
            <?php foreach ($populer as $buku) : ?>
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
        </div>
    </section>

    <!-- Semua buku -->
    <section class="popular-books">
        <h2 class="section-title">Daftar Semua Buku</h2>
        <form action="cari.php" method="post" class="search-container">
                <input type="text" name="q" class="search-input" placeholder="Cari judul buku, penulis" id="keyword">
                <button type="submit" class="btn-search" id="cari">Cari</button>
        </form>
        <div class="books-container" id="list">
            <?php foreach ($semua as $buku) : ?>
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
            <p>&copy; 2025 Perpustakaan Digital. All rights reserved.</p>
            <p>Jl. Pendidikan No. 123, Kota Anda</p>
        </div>
    </footer>

    <script type="text/javascript" src="assets/js/index.js"></script>
    <script>
        // Profile dropdown toggle
        function toggleDropdown(event) {
            event.stopPropagation();
            const trigger = event.currentTarget;
            const dropdown = document.getElementById('dropdownMenu');
            
            trigger.classList.toggle('active');
            dropdown.classList.toggle('active');
        }

        // Logout confirmation
        function confirmLogout() {
            return confirm('Apakah Anda yakin ingin logout?');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('dropdownMenu');
            const trigger = document.querySelector('.profile-trigger');
            
            if (dropdown && !event.target.closest('.user-profile')) {
                dropdown.classList.remove('active');
                if (trigger) trigger.classList.remove('active');
            }
        });

        // Enhanced toggleMenu function for mobile
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        }

        // Close menu when clicking outside (mobile)
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const menuToggle = document.querySelector('.menu-toggle');
            const navContainer = document.querySelector('.nav-container');
            
            if (navMenu && !navContainer.contains(event.target)) {
                navMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>

<?php else : ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Beranda</title>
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
            <h1>Selamat Datang di Perpustakaan Digital</h1>
            <p>Temukan ribuan koleksi buku untuk menambah wawasan Anda</p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-box">
                <div class="stat-number"><?= $total[0]["totalbuku"] ?></div>
                <div class="stat-label">Koleksi Buku</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?= $totalmember[0]["totalmember"] ?></div>
                <div class="stat-label">Anggota Aktif</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">1,200</div>
                <div class="stat-label">Buku Dipinjam</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">7</div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <h2 class="section-title">Kategori Buku</h2>
        <div class="categories-container">
            <a href="katalog.php?kategori=fiksi" class="category-card">
                <div class="category-icon">📖</div>
                <div>Fiksi</div>
            </a>
            <a href="katalog.php?kategori=nonfiksi" class="category-card">
                <div class="category-icon">📚</div>
                <div>Non-Fiksi</div>
            </a>
            <a href="katalog.php?kategori=teknologi" class="category-card">
                <div class="category-icon">💻</div>
                <div>Teknologi</div>
            </a>
            <a href="katalog.php?kategori=sains" class="category-card">
                <div class="category-icon">🔬</div>
                <div>Sains</div>
            </a>
            <a href="katalog.php?kategori=sejarah" class="category-card">
                <div class="category-icon">🏛️</div>
                <div>Sejarah</div>
            </a>
            <a href="katalog.php?kategori=biografi" class="category-card">
                <div class="category-icon">👤</div>
                <div>Biografi</div>
            </a>
        </div>
    </section>

    <!-- Popular Books -->
    <section class="popular-books">
        <h2 class="section-title">Buku Populer Berdasarkan Peminjam</h2>
        <div class="books-container">
            <?php foreach ($populer as $buku) : ?>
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
        </div>
    </section>

    <!-- Semua buku -->
     
    <section class="popular-books">
        <h2 class="section-title">Daftar Semua Buku</h2>
        <form action="cari.php" method="post" class="search-container">
                <input type="text" name="q" class="search-input" placeholder="Cari judul buku, penulis" id="keyword">
                <button type="submit" class="btn-search" id="cari">Cari</button>
        </form>
        <div class="books-container"   id="list">
            <?php foreach ($semua as $buku) : ?>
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
            <p>&copy; 2025 Perpustakaan Digital. All rights reserved.</p>
            <p>Jl. Pendidikan No. 123, Kota Anda</p>
        </div>
    </footer>

    <script type="text/javascript" src="assets/js/index.js">
    </script>
</body>
</html>
    
<?php endif; ?>