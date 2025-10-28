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

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg bg-success" >
  <div class="container-fluid">
    <h1 class="navbar-brand text-white" >Manajemen Film</h1>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active text-white" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="tambah.php">Tambah Film</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <div class="container mt-5">
  <h1>Selamat Datang di Manajemen Film</h1>
  <p>Ini adalah daftar film anda.</p>
    <div class="row">
      <div class="col-md-7">
      <table class="columns text-center">
        <thead class="text-center bg-success bg-opacity-50">
          <tr>
            <th>No.</th>
            <th>ID</th>
            <th>Judul Film</th>
            <th>Genre</th>
            <th>Tahun <br> Rilis</th>
            <th>Sutradara</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($result->num_rows > 0) {
              $no = 1;
              while ($data = $result->fetch_assoc()) {
                  echo "<tr class='bg-success bg-opacity-10'>";
                  echo "<td class=text-center>" . $no++ . "</td>";
                  echo "<td class=text-center>" . $data['id'] . "</td>";
                  echo "<td class=text-center>" . $data['judul'] . "</td>";
                  echo "<td class=text-center>" . $data['genre'] . "</td>";
                  echo "<td class=text-center>" . $data['tahun'] . "</td>";
                  echo "<td class=text-center>" . $data['sutradara'] . "</td>";
                  echo "<td>
                          <a href='edit.php?id=" . $data['id'] . "' class='btn btn-primary btn-sm'>Edit</a>
                          <a href='konfirmasi.php?id=" . $data['id'] . "' class='btn btn-danger btn-sm'>Hapus</a>
                        </td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='6' class='text-center'>Belum ada data film</td></tr>";
          }
          ?>
        </tbody>
      </table>
        </div>
        <div class="col-md-5 d-flex flex-column align-items-center">
                <img src="https://img.freepik.com/premium-vector/happy-sad-theater-masks-theatrical-scene-with-red-curtains-illustration_302982-43.jpg?semt=ais_hybrid&w=740&q=80"
                     alt="Poster Film"
                     class="img-fluid rounded mb-3 shadow">
            </div>
      </div>
    </div>
  </body>
</html>