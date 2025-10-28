<?php
require_once(__DIR__ . "/koneksi.php");

// Ambil ID dari URL
$id = $_GET['id'] ?? '';

// Ambil data film berdasarkan ID
$sql = "SELECT * FROM film WHERE id = '$id'";
$result = $koneksi->query($sql);
$data = $result->fetch_assoc(); // ambil satu baris data
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="bg-success bg-opacity-10">
    
    <div class="container my-5 bg-white p-4 rounded-3 shadow-lg">
    <h2 class="text-center">Edit Film</h2>
    <form action="update.php" method="get">
        <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">

      <div class="mb-3">
        <label for="judul">Judul Film:</label><br>
        <input type="text" id="judul" name="judulBaru" class="form-control" value="<?php echo ($data['judul'])?>"><br>
      </div> 

      <div class="mb-3">
        <label for="genre">Genre:</label><br>
        <select name="genreBaru" id="genre" class="form-select">
        <option value="horror">Horror</option>
        <option value="comedy">Komedi</option>
        <option value="romance">Romance</option>
        <option value="action">Action</option>
        </select>
<br>
      </div>
        
      <div>
        <label for="tahun">Tahun Rilis:</label><br>
        <input type="text" id="tahun" name="tahunBaru" class="form-control" value="<?php echo ($data['tahun']) ?>"><br>
      </div>

      <div class="mb-3">
        <label for="sutradara">Sutradara:</label><br>
        <input type="text" id="sutradara" name="sutradaraBaru" class="form-control" value="<?php echo ($data['sutradara']) ?>"><br><br>
      </div>
      
        <input type="submit" value="Submit" class="btn btn-primary">
    </form>
</div>

    
  </body>
</html>