<?php 
    $nama = $_POST['nama'];
    $umur = $_POST['umur'];
    $kelas = $_POST['kelas'];
    $hobi = $_POST['hobi'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>landing</title>
</head>
<body>
    <h4>Terimakasih sudah mendaftar</h4>
    <?php 
        echo "<p>Nama : $nama</p><br>";
        echo "<p>Umur : $umur</p><br>";
        echo "<p>kelas : $kelas</p><br>";
        echo "<p>Hobi :";
            foreach($hobi as $item){
                echo $item . ", ";
            }
        echo "</p><br>";
    ?>
</body>
</html>