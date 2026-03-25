<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
</head>
<body>
    <h2>Form pendaftaran</h2>

    <form action="landing.php" method="POST">
        Nama : <input type="text" name="nama"><br>
        Umur : <input type="number" name="umur"><br>
        Kelas : 
        <select name="kelas">
            <option value="web">Web Programming</option>
            <option value="mobile">Mobile</option>
            <option value="data">Sains Data</option>
        </select><br>

        Hobi : 
        <input type="checkbox" name="hobi[]" value="tidur">Tidur
        <input type="checkbox" name="hobi[]" value="makan">makan
        <input type="checkbox" name="hobi[]" value="ngoding">ngoding

        <br><input type="submit" value="Klik right now">

    </form>
</body>
</html>