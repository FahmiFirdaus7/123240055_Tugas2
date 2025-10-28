<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add</title>
  </head>
  <body class="bg-success bg-opacity-10">
   <nav class="navbar navbar-expand-lg bg-success" >
  <div class="container-fluid">
    <h1 class="navbar-brand text-white" href="#">Manajemen Film</h1>
    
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
<div class="container my-5 bg-white p-4 rounded-3 shadow-lg">
    <h2 class="text-center">Tambah Film</h2>
    <form action="create.php" method="get">
        
    <div class="mb-3">
        <label for="judul">Judul Film:</label><br>
        <input type="text" id="judul" name="judul" class="form-control"><br>
    </div>

    <div class="mb-3">
        <label for="genre">Genre:</label><br>
        <select name="genre" id="genre" class="form-select">
        <option value="horror">Horror</option>
        <option value="comedy">Komedi</option>
        <option value="romance">Romance</option>
        <option value="action">Action</option>
        </select>
    </div>

    <br>

    <div class="mb-3">
        <label for="tahun">Tahun Rilis:</label><br>
        <input type="text" id="tahun" name="tahun" class="form-control"><br>
    </div>
    <div class="mb-3">
        <label for="sutradara">Sutradara:</label><br>
        <input type="text" id="sutradara" name="sutradara" class="form-control"><br><br>
        <input type="submit" value="Submit" class="btn btn-primary">
    </form>
</div>
    <script>
  document.getElementById("formTambah").addEventListener("submit", function(event) {
    if (!confirm("Apakah Anda yakin ingin menambahkan film ini?")) {
      event.preventDefault(); 
    }
  });
</script>
  </body>
</html>