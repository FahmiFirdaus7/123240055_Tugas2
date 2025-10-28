<?php

$host = "localhost";
$port = "3306";
$username = "root";
$password = "";
$database = "film";

$koneksi = NULL;

try{
    $koneksi = new mysqli ($host, $username, $password, $database);
} catch (Exception $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}

?>