<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        $user= $_POST['email'];
        $pass= $_POST['password'];

        if($user=="D1041231058"&& $pass== "nelsondavey"){
            header("Location: suksesmasuk.php");
            exit;
        }else {
            echo"<script>alert('Username dan Password salah! username: D1041231058 dan password: nelsondavey');</script>";
        }
    }
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login-Satu-UNTAN</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="img/png" href="https://assets.siakadcloud.com/uploads/untan/logoaplikasi/1440.jpg" sizes="16x16">
    <link href="https://assets.siakadcloud.com/assets/v1/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    
</head>
<body class="loginpage">
    <div class="container">
        <div class="row">
            <div class="form-box col-1">
                <div class="univ-identity-box col-2">
                   <div class="univ-text">
                        <h4 class="welcome text-light">
                            Selamat Datang
                        </h4>
                        <div class="clearfix"></div>
                        <h2 class="no-margin text-light">Sistem Administrasi Terintergrasi</h2>
                        <h3 class="no-margin"><b>Universitas Tanjungpura</b></h3>
                    </div>
                </div>
                <div class="form-login col-3" align="center">
                    <img src="https://assets.siakadcloud.com/uploads/untan/logoaplikasi/1440.jpg" class="logo">
                    <b>
                        <span class="text-center masuktxt">
                            Masuk dan Verifikasi
                        </span>
                    </b>
                    <p style="margin-bottom: 15px;">
                        <strong>Baru!</strong>
                        Nikmati Kemudahan sistem autentifikasi tunggal untuk mengakses semua layanan dengan satu akun.
                    </p>
                    <form method="POST">
                        <div class="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <span id="error-msg"></span>
                        </div>
                        <div class="login">
                            <div class="row">
                                <div class="logbut">
                                    <a href="https://sso.sevima.com/sessions/google?client_id=84f03a0e-a33a-461e-ba01-4eeb500bcf31&amp;redirect_uri=https://satu.untan.ac.id/gate/authsso&amp;response_type=code" class="button" style="font-weight: 600;">
                                        <img src="https://quantum.sevima.com/assets/images/logo-google.svg" alt=""> Google
                                    </a>
                                </div>
                            </div>
                            <div class="login-email">
                                <span class="title-line"></span>
                                <p class="title-text">atau lanjutkan dengan</p>
                            </div>
                            <div class="form-group">
                                <span><strong>Email/akun pengguna</strong></span><span style="color:red">*</span>
                                <input type="text" name="email" id="email" class="form-control input-line" placeholder="Masukkan email/NIM/NIP/username yang terdaftar" required="true" autocomplete="off" value="">
                            </div>
                            <div class="form-group" style="margin-bottom: -5px;">
                                <span><strong>Password</strong></span><span style="color:red">*</span>
                                <div class="password">
                                    <input type="password" id="password" name="password" class="form-control input-line" placeholder="Masukkan password" required="true" autocomplete="off">
                                    <span id="toggle-password" name="toggle-password">
                                        <i class="showbtn fa fa-eye-slash"></i>
                                    </span>
                                </div>
                            </div>
                            <a href="https://sso.sevima.com/users/password-reset?client_id=84f03a0e-a33a-461e-ba01-4eeb500bcf31&amp;redirect_uri=https://satu.untan.ac.id/gate/login" class="lupasandi text-center pull-right">Lupa kata sandi?</a>
                            <div class="form-group" align="center">
                                <button type="submit" name="masuk" class="btn">Masuk</button>
                            </div>
                        </div>
                    </form>
                    <div>
                        <small>
                            <span class="text-center text-muted">Powered By</span>
                        </small>
                        <span class="text-center text-grey"><a href="https://sevima.com/" target="_blank"><img width="120" src="https://assets.siakadcloud.com/assets/v1/img/logo-sevima-platform-200.png"></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        // Fungsi untuk toggle show/hide password
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.querySelector('#toggle-password i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            }
        }

        // Event listener untuk tombol toggle password
        document.getElementById('toggle-password').addEventListener('click', togglePassword);

        // Optional: Allow pressing Enter to submit form
        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.querySelector('form').submit();
            }
        });
    </script>
</body>
</html>