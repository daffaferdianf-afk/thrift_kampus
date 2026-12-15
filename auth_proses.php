<?php
require 'config/koneksi.php';

$redirect = $_POST['redirect_url'] ?? 'index.php';

// PROSES LOGIN DARI POPUP
if (isset($_POST['login_popup'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($user = mysqli_fetch_assoc($res)) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['kampus']  = $user['kampus'];
            $_SESSION['no_wa']   = $user['no_wa'];
            $_SESSION['role']    = $user['role'];
            if ($user['role'] === 'admin' && $redirect === 'index.php') { $redirect = 'admin.php'; }
            header("Location: " . $redirect);
            exit;
        }
    }
    $_SESSION['auth_error'] = "Email atau password salah! Silakan coba lagi.";
    $_SESSION['open_modal'] = "login";
    header("Location: " . $redirect);
    exit;
}

// PROSES DAFTAR DARI POPUP
if (isset($_POST['daftar_popup'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $kampus = mysqli_real_escape_string($conn, $_POST['kampus']);
    $no_wa  = preg_replace('/[^0-9]/', '', $_POST['no_wa']);
    if (substr($no_wa, 0, 1) == '0') $no_wa = '62' . substr($no_wa, 1);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['auth_error'] = "Email sudah terdaftar! Silakan masuk menggunakan akunmu.";
        $_SESSION['open_modal'] = "register";
        header("Location: " . $redirect);
        exit;
    } else {
        mysqli_query($conn, "INSERT INTO users (nama, email, password, kampus, no_wa) VALUES ('$nama', '$email', '$pass', '$kampus', '$no_wa')");
        $user_id = mysqli_insert_id($conn);
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['nama']    = $nama;
        $_SESSION['kampus']  = $kampus;
        $_SESSION['no_wa']   = $no_wa;
        $_SESSION['role']    = 'user';
        header("Location: " . $redirect);
        exit;
    }
}
?>
