<?php 

    session_start();
    include 'koneksi.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query  = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $hasil  = mysqli_query($koneksi, $query);

    $data = mysqli_fetch_assoc($hasil); // mengambil data dalam 1 baris database

    if ($data) {
        $_SESSION['username'] = $data['username'];
        header('Location: landing.php');
    } else {
        echo "Login Gagal!";
    }

?>