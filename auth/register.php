<?php 
require __DIR__ . '/../include/functions.php';

if (isset($_POST["register"])) {
    $registerUSer = RegisterUser($_POST);
    if ($registerUSer === "NOTSAME##") {
        $status = 'notsame';
    } else if ($registerUSer === "NOTVALIDNISN##") {
        $status = 'nisnnotvalid';
    } else if ($registerUSer === "NAVAILUSRNM##") {
        $status = 'usernameregistered';
    } else if ($registerUSer === "AVAILREGIST##") {
        $status = 'registered';
    } else if (!$registerUSer) {
        $status ='error';
    } else if ($registerUSer > 0) {
        $status = 'success';
    }
}



?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan Digital</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="bg-animation">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <div class="login-container">
        <div class="login-header">
            <div class="logo-container">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <h1>Perpustakaan Digital</h1>
            <p>Sistem Manajemen Perpustakaan Sekolah</p>
        </div>

        <div class="login-form">
            <div class="welcome-text">
                <h2>Selamat Datang!</h2>
                <p>Silakan register sebelum login.</p>
            </div>

            <div class="info-box">
                <strong>📌 Informasi:</strong> Gunakan password yang kuat!
            </div>

            <form id="loginForm" action="" method="POST">
                <div class="form-group">
                    <label for="nisn">NISN (Nomor Induk Siswa Nasional)</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="nisn" name="nisn" placeholder="Masukkan NISN Anda" required maxlength="10">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nisn">Username</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="nisn" name="username" placeholder="Masukkan username Anda" required maxlength="10">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <span class="password-toggle" onclick="togglePassword()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" id="eyeIcon">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </span>
                        <input type="password" id="passwordC" name="passwordConfirmation" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="loginBtn" name="register">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span id="loginText">Register!</span>
                </button>

                <div class="divider">atau</div>

                <div class="register-link">
                    Sudah punya akun? <a href="login.php">Login </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordInputC = document.getElementById('passwordC');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }

            if (passwordInputC.type === 'password') {
                passwordInputC.type = 'text';
            } else {
                passwordInputC.type = 'password';
            }
        }
    </script>
    <script type="module">
        import { showSuccess, showError } from '../assets/js/alert.js';

        const status = '<?= $status ?>';

        if (status == 'error') {
            showError('Gagal mendaftar!');
        } else if (status == 'notsame') {
            showError('Password tidak sama dengan konfirmasi!');
        } else if (status == 'nisnnotvalid') {
            showError('NISN harus angka!');
        } else if (status == 'usernameregistered') {
            showError('Username telah terdaftar');
        } else if (status == 'registered') {
            showError('Anda telah terdaftar!');
        } else if (status == 'success') {
            showSuccess('Kamu berhasil mendaftar!');
        }
    </script>
</body>
</html>