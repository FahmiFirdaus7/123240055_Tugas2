<?php
require_once(__DIR__ . "/koneksi.php");

$id = $_GET['id'] ?? '';
$sql = "DELETE FROM film WHERE id = '$id'";




if ($id) {
    
    $result = $koneksi->query($sql);

    if ($result) {
        
        header("Location: index.php");
    } else {
        
        header("Location: index.php");
    }
} else {
    
    header("Location: index.php");
}

?>
