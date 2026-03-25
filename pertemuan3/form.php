<?php $name = "Lutpan" ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h1>Halo, <?= $name;?></h1>

    <form action="output.php" method="POST">
        email : <input type="email" name="email"><br>
        password: <input type="password" name="password"><br>

        <label for="hari">Hari:</label>
        <input type="radio" name="hari" value="Rabu">Rabu
        <input type="radio" name="hari" value="Kamis">Kamis

        <input type="submit">
    </form>
</body>
</html>