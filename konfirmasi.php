<?php

require_once(__DIR__ . "/koneksi.php");

$sql = "SELECT * FROM film";
$result = $koneksi->query($sql);

$id = $_GET['id'] ?? '';
$judul = $_GET['judul'] ?? '';
$genre = $_GET['genre'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$sutradara = $_GET['sutradara'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script>
        alert("Yakin ingin menghapus data ini?");
        confirmButton = confirm("Tekan OK untuk menghapus atau Cancel untuk kembali ke Home");
        if (confirmButton) {
            window.location.href = "delete.php?id=<?php echo $id; ?>";
        } else {
            window.location.href = "index.php";
        }
    </script>
</body>
</html>