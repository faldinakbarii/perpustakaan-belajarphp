<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require __DIR__ .  '\..\config\database.php';

function ShowsUseAssoc($query) {
    global $database;

    $hasil = [];
    $result = mysqli_query($database, $query);
    while ($results = mysqli_fetch_assoc($result)) {
        $hasil[] = $results;
    }

    return $hasil;
}

function InsertBuku($data) {
    global $database;

    // define
    $kode = $data["kode_buku"];
    $judul = $data["judul_buku"];
    $kategori = $data["kategori_buku"];
    $penerbit = $data["penerbit_buku"];
    $penulis = $data["penulis_buku"];
    $tahunterbit = $data["tahun_terbit"];
    $jumlah = $data["jumlah_buku"];
    $deskripsi = $data["deskripsi"];
    $foto = upload();

    
    if ($foto == "0x004") return "NOTUPLOADED##";
    if ($foto == "0x0021") return "BIGGERSIZE##";
    if ($foto == "0x0404") return "NOTVALIDEXT##";

    // insert
    $query = "INSERT INTO buku VALUES(NULL, '$kode', '$judul', '$kategori', '$penerbit', '$penulis', '$tahunterbit', '$deskripsi', '$foto', '$jumlah', '0', '1')";
    mysqli_query($database, $query);

    return mysqli_affected_rows($database);
}

function upload() {
    //define
    $namaFile = $_FILES["foto"]["name"];
    $tmpName = $_FILES["foto"]["tmp_name"];
    $error = $_FILES["foto"]["error"];
    $size = $_FILES["foto"]["size"];

    // cek file udah diupload atau belum
    if ($error === 4) {
        return "0x004";
    }

    // cek ukuran file
    if ($size > 2100152) {
        return "0x0021";
    }

    // cek ekstensi file
    $ekstensiValid = ["jpg", "png", "jpeg"];
    $ekstensiUser = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiUser, $ekstensiValid)) {
        return "0x0404";
    }

    // upload
    $namaFile = uniqid() . "." . $ekstensiUser;

    move_uploaded_file($tmpName, "../assets/img/$namaFile");

    return $namaFile;
}

function deleteBuku($id) {
    global $database;
    mysqli_query($database, "DELETE FROM buku WHERE id = '$id'");
    return mysqli_affected_rows($database);
}

function EditBuku($data) {
    global $database;

    // define
    $id = $data["id"];
    $kode = $data["kode_buku"];
    $judul = $data["judul_buku"];
    $kategori = $data["kategori_buku"];
    $penerbit = $data["penerbit_buku"];
    $penulis = $data["penulis_buku"];
    $tahunterbit = $data["tahun_terbit"];
    $jumlah = $data["jumlah_buku"];
    $deskripsi = $data["deskripsi"];
    $fotoLama = $data["fotoLama"];

    if ($_FILES["foto"]["error"] === 4) {
        $foto = $fotoLama;
    } else {
        $foto = upload();
    }

    if ($foto == "0x004") return "NOTUPLOADED##";
    if ($foto == "0x0021") return "BIGGERSIZE##";
    if ($foto == "0x0404") return "NOTVALIDEXT##";

    // edit
    $query = "UPDATE buku SET 
                kode_buku = '$kode',
                judul_buku = '$judul',
                kategori_buku = '$kategori',
                penerbit_buku = '$penerbit',
                penulis_buku = '$penulis',
                tahun_terbit = '$tahunterbit',
                jumlah_buku = '$jumlah',
                deskripsi = '$deskripsi',
                foto = '$foto'
            WHERE id = '$id'";
    
    mysqli_query($database, $query);

    return mysqli_affected_rows($database);
}

function LoginUser($credentials) {
    global $database;

    // define 
    $nisn = $credentials["nisn"];
    $password = $credentials["password"];

    // check username
    $checkUsername = mysqli_query($database, "SELECT nisn FROM member WHERE nisn = '$nisn'");
    if (mysqli_num_rows($checkUsername)) {
        // check password
        $checkPassword = ShowsUseAssoc("SELECT password FROM member WHERE nisn = '$nisn'")[0];
        if (password_verify($password, $checkPassword["password"])) {
            $_SESSION["loginUser"] = true;
            $_SESSION["dataUser"] = ShowsUseAssoc("SELECT * FROM member WHERE nisn = '$nisn'")[0];

            // remember me
            if (isset($credentials["remember"])) {
                $token = bin2hex(random_bytes(64));
                mysqli_query($database, "UPDATE member SET cookie_token = '$token' WHERE nisn = '$nisn'");
                setcookie("idn", $token, time() + (7 * 24 * 60 * 60), "/");
            }

            header("Location: ../");
        }
    }
}

function RegisterUser($credentials) {
    global $database;

    // define
    $nisn = $credentials["nisn"];
    $username = $credentials["username"];
    $password = $credentials["password"];
    $passwordC = $credentials["passwordConfirmation"];

    // validasi nisn
    if (!ValidasiNISN($nisn)) {
        return "NOTVALIDNISN##";
    }

    $checkNISN = mysqli_query($database, "SELECT * FROM member WHERE nisn = '$nisn'");
    if (mysqli_num_rows($checkNISN)) {
        return "AVAILREGIST##";
    }

    // validasi username
    $username = stripslashes(strtolower($username));

    $checkUsername = mysqli_query($database, "SELECT * FROM member WHERE username = '$username'");
    if (mysqli_num_rows($checkUsername)) {
        return "NAVAILUSRNM##";
    }

    // validasi password
    $password = mysqli_real_escape_string($database, $password);

    if ($password !== $passwordC) {
        return "NOTSAME##";
    }

    // encrypt pw
    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($database, "INSERT INTO member VALUES(NULL, '$nisn', '$username', '$password', NULL, NULL)");

    return mysqli_affected_rows($database);
}

function ValidasiNISN($nisn) {
    // Pastikan hanya angka dan panjang 10 digit
    if (preg_match('/^[0-9]{10}$/', $nisn)) {
        return true;
    } else {
        return false;
    }
}

function Request($data) {
    global $database;

    // define
    $nisn = $data["nisn"];
    $telepon = $data["telepon"];
    $email = $data["email"];
    $alamat = $data["alamat"];
    $tanggalpinjam = $data["tanggalPinjam"];
    $tanggalkembali = $data["tanggalKembali"];
    $catatan = $data["catatan"];
    $judul = $data["judul"];
    $kode = $data["kode"];
    $username = $data["username"];
    $kategori = $data["kategori"];
    $penulis = $data["penulis"];

    // cek limit peminjaman user
    $checkUserBorrow = mysqli_query($database, "SELECT nisn FROM requests WHERE nisn = '$nisn'");
    if (mysqli_num_rows($checkUserBorrow) > 4) {
        return "LIMITREACH##";
    }

    // insert
    $query = "INSERT INTO requests VALUES(NULL, '$username', '$nisn', '$alamat', '$telepon', '$email', '$judul', '$penulis', '$kategori', '$kode', '$tanggalpinjam', '$tanggalkembali', '$catatan', NULL, NULL)";

    mysqli_query($database, $query);

    return mysqli_affected_rows($database);
}

function LoginAdmin($credentials) {
    global $database;

    // define
    $username = $credentials["username"];
    $password = $credentials["password"];

    // cek username
    $checkUsername = mysqli_query($database, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($checkUsername) > 0) {
        // cek password
        $checkPassword = ShowsUseAssoc("SELECT password FROM admin WHERE username = '$username'")[0];
        if (password_verify($password, $checkPassword["password"])) {
            $_SESSION["loginAdmin"] = true;
            $_SESSION["dataAdmin"] = ShowsUseAssoc("SELECT * FROM admin WHERE username = '$username'")[0];

            header("Location: ../admin.php");
        } else {
            return false;
        }
    } else {
        return false;
    }

}

function RegisterAdmin($credentials) {
    global $database;

    // define
    $username = $credentials["username"];
    $password = $credentials["password"];
    $passwordC = $credentials["passwordConfirmation"];

    // validasi username
    $username = stripslashes(strtolower($username));

    $checkUsername = mysqli_query($database, "SELECT * FROM admin WHERE username = '$username'");
    if (mysqli_num_rows($checkUsername)) {
        return "NAVAILUSRNM##";
    }

    // validasi password
    $password = mysqli_real_escape_string($database, $password);

    if ($password !== $passwordC) {
        return "NOTSAME##";
    }

    // encrypt pw
    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($database, "INSERT INTO admin VALUES(NULL, '$username', '$password')");

    return mysqli_affected_rows($database);
}