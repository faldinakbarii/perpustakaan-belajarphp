<?php 
session_start();
require __DIR__ . '/../include/functions.php';

if (!isset($_SESSION["loginAdmin"])) {
    header("Location: auth/login.php");
    exit;
}

$id = $_GET["i"];


if (!isset($id)) {
    header("Location: data_buku.php");
    exit;
}

$hasil = ShowsUseAssoc("SELECT * FROM buku WHERE id = '$id'")[0];

if (isset($_POST["simpan"])) {
    $editbuku = EditBuku($_POST);
    if ($editbuku === "NOTUPLOADED##") {
        $status = "notuploaded";
    } else if ($editbuku === "BIGGERSIZE##") {
        $status = "filebigger";
    } else if ($editbuku === "NOTVALIDEXT##") {
        $status = "wrongext";
    } else if ($editbuku > 0) {
        $status = "success";
    } else {
        $status = "error";
    }
}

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
    <div class="container">
        <a href="data_buku.php" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
        </a>
        <h1>📚 Edit Data Buku</h1>
        <p class="subtitle">Edit data buku sesuai kebutuhan yang diperlukan.</p>

        <form id="formBuku" method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $hasil["id"]; ?>">
            <input type="hidden" name="fotoLama" value="<?= $hasil["foto"]; ?>">
            <div class="form-group">
                <label for="kode_buku">Kode Buku <span class="required">*</span></label>
                <input type="text" id="kode_buku" name="kode_buku" maxlength="16" required value="<?= $hasil["kode_buku"] ?>"
                    placeholder="Masukkan kode unik buku">
                <p class="info-text">Maksimal 16 karakter</p>
            </div>

            <div class="form-group">
                <label for="judul_buku">Judul Buku <span class="required">*</span></label>
                <input type="text" id="judul_buku" name="judul_buku" maxlength="128" required value="<?= $hasil["judul_buku"] ?>"
                    placeholder="Masukkan judul buku">
            </div>

            <div class="form-group">
                <label for="kategori_buku">Kategori Buku <span class="required">*</span></label>
                <select id="kategori_buku" name="kategori_buku" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Fiksi" <?php if ($hasil["kategori_buku"] == "Fiksi") echo "selected"; ?>>Fiksi</option>
                    <option value="Non-Fiksi" <?php if ($hasil["kategori_buku"] == "Non-Fiksi") echo "selected"; ?>>Non-Fiksi</option>
                    <option value="Sains" <?php if ($hasil["kategori_buku"] == "Sains") echo "selected"; ?>>Sains</option>
                    <option value="Teknologi" <?php if ($hasil["kategori_buku"] == "Teknologi") echo "selected"; ?>>Teknologi</option>
                    <option value="Sejarah" <?php if ($hasil["kategori_buku"] == "Sejarah") echo "selected"; ?>>Sejarah</option>
                    <option value="Biografi" <?php if ($hasil["kategori_buku"] == "Biografi") echo "selected"; ?>>Biografi</option>
                    <option value="Lainnya" <?php if ($hasil["kategori_buku"] == "Lainnya") echo "selected"; ?>>Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label for="penerbit_buku">Penerbit Buku <span class="required">*</span></label>
                <input type="text" id="penerbit_buku" name="penerbit_buku" maxlength="128" required value="<?= $hasil["penerbit_buku"] ?>"
                    placeholder="Masukkan nama penerbit">
            </div>

            <div class="form-group">
                <label for="penulis_buku">Penulis Buku <span class="required">*</span></label>
                <input type="text" id="penulis_buku" name="penulis_buku" maxlength="128" required value="<?= $hasil["penulis_buku"] ?>"
                    placeholder="Masukkan nama penulis">
            </div>

            <div class="form-group">
                <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" min="1500" max="2500" required value="<?= $hasil["tahun_terbit"]; ?>"
                    placeholder="Contoh: 2024">
            </div>

            <div class="form-group">
                <label for="jumlah_buku">Jumlah Buku <span class="required">*</span></label>
                <input type="number" id="jumlah_buku" name="jumlah_buku" min="0" required  value="<?= $hasil["jumlah_buku"] ?>"
                    placeholder="Masukkan jumlah stok buku">
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Buku</label>
                <textarea id="deskripsi" name="deskripsi"
                    placeholder="Masukkan deskripsi atau sinopsis buku (opsional)"><?= $hasil["deskripsi"] ?></textarea>
            </div>

            <div class="form-group">
                <label for="foto">Foto Cover Buku<span class="required">* Abaikan jika tidak ingin diubah!</span></label>
                <img src="../assets/img/<?= $hasil["foto"] ?>" width="100">
                <div class="file-input-wrapper">
                    <input type="file" id="foto" name="foto">
                </div>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit" name="simpan" id="simpan">Ubah Data Buku</button>
            </div>
        </form>
    </div>

    <script type="text/javascript" src="../assets/js/admin.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="module">
        import { showSuccess, showError } from '../assets/js/alert.js';

        const status = '<?= $status ?>';

        if (status == 'success') {
            showSuccess('Data buku berhasil diubah!');
    
        } else if (status == "notuploaded") {
            showError('Upload file terlebih dahulu!');
            
        } else if (status == "wrongext") {
            showError('Format file tidak valid!');
            
        } else if (status == 'filebigger') {
            showError('Ukuran file terlalu besar!');
            
        } else {
            showError('Data buku gagal diubah!');
            
        }
    </script>
</body>

</html>