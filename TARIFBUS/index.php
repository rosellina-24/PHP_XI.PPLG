<?php

if (@$_POST['proses']) {
    $nama = @$_POST['nama'];
    $jurusan = @$_POST['jurusan'];
    $tarif = 0;

    if($jurusan == "jakarta") {
        $tarif = 750000;
    } else if ($jurusan == "medan") {
        $tarif = 250000;
    }   

    echo "Nama Bus : $nama <br>";
    echo "Jurusan : $jurusan <br>";
    echo "Tarif : $tarif <br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TARIF BUS</title>
</head>
<body>
    <center>
        <h1>PROGRAM TARIF BUS</h1>
        <hr>
        <p>
            <form action="" method="POST">
                Nama Bus <input type="text" name="nama"><br><br>
                Jurusan <select name="jurusan" name="jurusan">
                    <option value="jakarta">Jakarta</option>
                    <option value="medan">Medan</option>
                    </select>
                    <input type="submit" value="PROSES" name="proses">
            </form>
        </p>
    </center>
</body>
</html>

