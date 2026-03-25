<?php 
    //percabangan if-else
    $umur = 15;
    if ($umur < 17){
        echo "Status: belum cukup umur untuk mengikuti workshop <br>";
        if ($umur > 10){
            echo "ikut workshop untuk remaja yaa<br>";
        }
    } else {
        echo "Status: Silahkan ikut workshop!";
    }

    //switch
    $kelas = "web";
    switch($kelas){
        case "web":
            echo "Ayo belajar web <br>";
            break;
        case "mobile":
            echo "Ayo belajar flutter";
            break;
        default:
            echo "boleh kok belajar yang lain";
    }

    //perulangan 
    //while, do while, for
    $cuaca = "mendung";
    $i = 1;
    while($cuaca == "mendung" && $i <=5){
        echo "sedia payung yaa <br>";
        $i++;
    }

    $hujan = true;
    $a = 1;
    do {
        echo "cek cuaca hari ini <br>";

        if ($hujan){
            echo "pakai payung<br>";
        } else {
            echo "sedia payung aja yaa takut ujan<br>";
        }

        $a++;
    } while ($a <=3);

    //for
    for($j = 1; $j <10; $j++){
        echo $j;
    }

    //array asosiatif
    $matkul = ["web"=>"senin", "algo"=>"rabu", "PB"=>"jumat"];
    echo $matkul["web"];

    $identitas = ["nama"=> "Niki", "NIM"=>127, "umur"=> 30];
    echo $identitas["umur"];


    //
    $hobi = ["Tidur", "ngoding"];
    foreach($hobi as $item){
        echo $item . ", ";
    }
?>