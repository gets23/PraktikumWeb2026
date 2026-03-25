<?php
    //scriptnya
    echo "Hello guys";

    echo "<br>";
    $nama = "Niki";
    echo "<hr> selamat pagi $nama <br>";

    // ini tanggal
    echo "hari ini tanggal" . date("D M y");


    //Operator
    //hitung luas segitiga
    //1/2 x a x t
    $alas = 10;
    $tinggi = 8;
    echo "<br> Luas segitiga = " . 0.5 * $alas * $tinggi;

    //Percabangan IF-ELSE
    $nilai = 76; 

    echo "<br> Nilai : " . $nilai."<br>";

    if($nilai>85) {
        echo "Kamu lulus Praktikum Web <br>";
    } else {
        echo "Kamu tidak lulus Praktikum Web <br>";
    }

    //SWITCH CASE
    $makanan = "";

    switch($makanan){
        case "mendoan": 
            echo "berbuka mendoan";
            break;
        case "kelapa":
            echo "Sluurpsss segaar";
            break;
        default: 
            echo "puasa woi";
            break;
    }

?>