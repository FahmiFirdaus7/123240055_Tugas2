<?php
require_once(__DIR__."/koneksi.php");
if(!$koneksi){
    die("koneksi gagal:" . mysqli_connect_error());
}

echo "<br>";

    $id = $_GET['id'] ?? '';
    $judul = $_GET['judul'] ?? '';
    $genre = $_GET['genre'] ?? '';
    $tahun = $_GET['tahun'] ?? '';
    $sutradara = $_GET['sutradara'] ?? '';

    $sql = "INSERT INTO film (id, judul, genre, tahun, sutradara) VALUES (?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("sssss", $id, $judul, $genre, $tahun, $sutradara); 

    if($stmt->execute()){
        header("Location: index.php");
    }
    else{
        header("Location: tambah.php");
        alert("Gagal menambahkan data: ");
    }
    
    $stmt->close();
    $koneksi->close();
?>