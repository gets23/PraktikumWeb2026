<?php

    $hostname = "localhost"; // alamat server database
    $username = "root"; // username database
    $password = ""; // password dari database (default dari XAMPP itu kosong)
    $database = "tamu"; // nama database di PHPMYADMIN

    $koneksi = mysqli_connect($hostname, $username, $password, $database); // membuat koneksi ke db

    // jika koneksi gagal, maka akan menghentikan program dan menampilkan error
    if(!$koneksi) {
        die("Koneksi Gagal: " . mysqli_connect_error());
    }

?>