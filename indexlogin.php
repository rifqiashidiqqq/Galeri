<?php
    include "koneksi.php";

    if($_SESSION['status'] == 'login'){
      $username = $_SESSION['username'];
      $hasil = mysqli_query($koneksi, "SELECT * from user WHERE username = '$username' ");
      while($data = mysqli_fetch_array($hasil))
      {
        $_SESSION['username'] = $data['username'];
        $_SESSION['userid'] = $data['userid'];
      }
    }else{
      echo say("Anda Belum Login, Silahkan Login Terlebih dahulu", "login.php");
    }

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      body{
        margin-top: 5em;
      }
      .nav{
        padding: 8px 20px 8px 20px;
      }

      .search{
        width: 70%;
      }

      .user{
        text-transform: capitalize;
      }

      .link-nav{
        color: white;
        text-decoration: none;
        font-size: 18px;
      }

      .link-nav:hover{
        color: green;
      }

      .foot{
        margin-top: 5em;
        padding-top: 17em;
      }

      .footer{
          padding: 20px;
        }

      .tambah{
        padding: 10px;
        margin-bottom: 8em;
      }

    </style>
  </head>
  <body>

  <nav class="navbar navbar-dark bg-dark fixed-top d-flex justify-content-between">
  <div class="nav container-fluid">
  <div>
    <a class="navbar-brand" href="indexlogin.php"> <b>Galeri Foto</b> </a>
    <a class="navbar-brand" href="indexlogin.php">Album</a>
    <a class="navbar-brand" href="foto.php">Foto</a>
  </div>
  
  <form action="indexlogin.php" method="GET" class="d-flex search ms-5" role="search">
    <input name="katacari" class="search form-control me-2" type="search" placeholder="Search" aria-label="Search">
    <input type="submit" class="btn btn-success" name="cari" value="Search">
  </form>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
      <div class="offcanvas-header">
        <h3 class="user offcanvas-title" id="offcanvasDarkNavbarLabel"><?php echo $_SESSION['username']; ?></h3>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div><hr>
      <div class="offcanvas-body">
        <div align="center" class="d-flex justify-content-evenly">
          <a class="link-nav active" aria-current="page" href="albumsaya.php">
            <button class="btn btn-light px-4 py-2" name="album">Tambah Album</button>
          </a>
          <a class="link-nav active" aria-current="page" href="fotosaya.php">
            <button class="btn btn-light px-4 py-2" name="foto">Tambah Foto</button>
          </a>
        </div><br><hr>
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="link-nav active" aria-current="page" href="albumsaya.php"><b>Album Saya</b></a>
          </li>
          <li class="nav-item">
            <a class="link-nav active" aria-current="page" href="fotosaya.php"><b>Foto Anda</b></a>
          </li>
          
        </ul>
        <footer class="foot" align="right">
          <a href="proses.php?logout=logout">
            <button class="btn btn-success">Logout</button>
          </a>
        </footer>
      </div>
    </div>
  </div>
</nav>

<div class="tambah">
  <h1 align="center">Galeri Album</h1>  
<hr>
<div style="gap: 20px;" class="d-flex justify-content-evenly flex-wrap">
  <?php
      if(isset($_GET['cari'])){
        $cari = $_GET['cari'];
        $katacari = $_GET['katacari'];

        $hasil = mysqli_query($koneksi, "SELECT * from album JOIN user ON album.userid = user.userid WHERE nama_album LIKE '%".$katacari."%' ");
      }else{
        $hasil = mysqli_query($koneksi, "SELECT * from album JOIN user ON album.userid = user.userid ");
      }


    while($data = mysqli_fetch_array($hasil))
    {
  ?>
  <div class="card" style="width: 18rem;">
    <img src="file/<?=$data['cover'];?>" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title"><?=$data['nama_album'];?></h5>
      <a href="lanjutan.php?id=<?=$data['albumid'];?>" class="btn btn-primary">Detail</a>
      <p align="right" class="card-text"><b>-<?=$data['username'];?></b></p>
    </div>
  </div>
  <?php } ?>
</div>
</div>

<div align="center" class="footer text-bg-secondary">
  <footer>
    &copy; UKK XII-RPL | Muhammad Rifqi Ashidiq
  </footer>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>


