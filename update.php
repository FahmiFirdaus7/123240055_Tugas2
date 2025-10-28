<?php
require_once(__DIR__ . "/koneksi.php");

$id = $_GET['id'] ?? '';
$judulBaru = $_GET['judulBaru'] ?? '';
$genreBaru = $_GET['genreBaru'] ?? '';
$tahunBaru = $_GET['tahunBaru'] ?? '';
$sutradaraBaru = $_GET['sutradaraBaru'] ?? '';

$sql = "SELECT id FROM film WHERE id = '$id'";
$result = $koneksi->query($sql);

if ($result && $result->num_rows > 0) {
    $sqlBaru = "UPDATE film 
                SET judul='$judulBaru', 
                    genre='$genreBaru', 
                    tahun='$tahunBaru', 
                    sutradara='$sutradaraBaru' 
                WHERE id = '$id'";
    
    $resultBaru = $koneksi->query($sqlBaru);

    if ($resultBaru) {
        header("Location: index.php");
    } else {
        echo "Gagal update data: " . $koneksi->error;
    }
} else {
    echo "Data dengan ID tersebut tidak ditemukan.";
}

?>

