<?php
    include "koneksi.php";

    if($_SESSION['status'] == 'login'){
      $username = $_SESSION['username'];
      $hasil = mysqli_query($koneksi, "SELECT * from user WHERE username = '$username' ");
      while($data = mysqli_fetch_array($hasil))
      {
        $_SESSION['username'] = $data['username'];
        $_SESSION['userid'] = $data['userid'];
        $_SESSION['albumid'] = $_GET['id'];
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
      body{
        padding-top: 4em;
        margin: 0;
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

      .link_aja{
        text-decoration: none;
      }

      .tambah{
        padding: 10px;
      }

      .foot{
        padding-top: 22em;
      }

      .footer{
            padding: 20px;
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
  
  <form action="lanjutan.php" method="GET" class="d-flex search ms-5" role="search">
    <input name="katacari" class="search form-control me-2" type="search" placeholder="Search" aria-label="Search">
    <input name="id" class="search form-control me-2" type="hidden" value="<?=$_SESSION['albumid']?>">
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
            <a class="link-nav active" aria-current="page" href="fotosaya.php"><b>Foto Saya</b></a>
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

<div class="container-fluid">
    <div class="row flex-nowrap">
        <div style="width: 25%;" class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark">
        <br>
            <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                <a href="/" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                    <span class="fs-5 d-none d-sm-inline"><h5>Deskripsi Album</h5></span>
                </a>
                <div >
                <?php
                  $albumid = $_GET['id'];
                  $hasil = mysqli_query($koneksi, "SELECT * from album JOIN user ON album.userid = user.userid WHERE albumid = '$albumid'  ");
                  while($data = mysqli_fetch_array($hasil))
                  {
                ?>
                <div>
                <div class="card" style="width: 18rem;">
                  <img src="file/<?=$data['cover'];?>" class="card-img-top" alt="...">
                </div>
                <hr>
                </div>
                <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                    <li class="nav-item">
                      <label for="nama"><b>Nama Album :</b></label>
                      <p id="nama"><?=$data['nama_album'];?></p>
                    </li>
                    <li class="nav-item">
                      <label for="deskripsi"><b>Deskripsi Album :</b></label>
                      <p id="deskripsi"><?=$data['deskripsi'];?></p>
                    </li>
                    <li class="nav-item">
                      <label for="tanggal"><b>Tanggal Album Dibuat :</b></label>
                      <p id="tanggal"><?=$data['tanggal_album'];?></p>
                    </li>
                    <li class="nav-item">
                      <label for="user"><b>User Pembuat :</b></label>
                      <p id="user"><?=$data['username'];?></p>
                    </li>
                </ul>
                <?php } ?>
                </div>
            </div>
        </div>
        <div class="col py-3">
          <div class="tambah">
            <h1 align="center">Galeri Foto</h1>  
          <hr>
          <div class="d-flex justify-content-evenly flex-wrap" style="gap: 20px;">
            <?php
              if(isset($_GET['cari'])){
                $cari = $_GET['cari'];
                $katacari = $_GET['katacari'];
                $albumid1 = $_GET['id'];

                $hasil = mysqli_query($koneksi, "SELECT * from foto JOIN user ON foto.userid = user.userid JOIN album ON foto.albumid = album.albumid WHERE album.albumid = '$albumid1' AND judul_foto LIKE '%".$katacari."%' ");
              }else{
                  $albumid1 = $_GET['id'];
                  $hasil = mysqli_query($koneksi, "SELECT * from foto JOIN user ON foto.userid = user.userid JOIN album ON foto.albumid = album.albumid WHERE album.albumid = '$albumid1' ");
              }

              while($data = mysqli_fetch_array($hasil))
              { ?>
            <div class="card" style="width: 18rem;">
              <img src="file/<?=$data['lokasi_file'];?>" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title"><?=$data['judul_foto'];?></h5>
                <label for="albumfoto"><b>Album :</b></label>
                <p><b><?=$data['nama_album']?></b></p>

                <div style="gap: 20px;" class="d-flex justify-content-start">
                  <div>
                    <div>
                      <?php
                        $fotoid = $data['fotoid'];
                        $userid = $_SESSION['userid'];

                        $sql = "SELECT * FROM like_foto WHERE fotoid = '$fotoid' AND userid = '$userid' ";
                        $result = mysqli_query($koneksi, $sql);
                        $cek = mysqli_num_rows($result);

                        $sql1 = "SELECT * FROM like_foto WHERE fotoid = '$fotoid' ";
                        $result1 = mysqli_query($koneksi, $sql1);
                        $cek1 = mysqli_num_rows($result1);

                        if($cek == 1){?>
                          <div>
                            <a class="link_aja" id="like" href="proses.php?like=<?=$data['fotoid'];?>&albumid=<?=$data['albumid'];?>">
                              <i class="fa fa-heart"></i>
                              <label for="like"><?php echo $cek1;?> Like</label>
                            </a>
                          </div>
                        <?php }else{ ?>
                          <div>
                            <a class="link_aja" id="like" href="proses.php?like=<?=$data['fotoid'];?>&albumid=<?=$data['albumid'];?>">
                              <i class="fa-regular fa-heart"></i>
                            <label for="like"><?php echo $cek1;?> Like</label>
                            </a>
                          </div>
                        <?php } ?>
                    </div>
                  </div>
                  <?php 
                    $sql2 = "SELECT * FROM komentar_foto WHERE fotoid = '$fotoid'";
                    $result2 = mysqli_query($koneksi, $sql2);
                    $cek2 = mysqli_num_rows($result2);
                  ?>
                  <div>
                    <a for="comment" class="link_aja" href="#" data-bs-toggle="modal" data-bs-target="#modal<?=$data['fotoid'];?>">
                      <i class="fa-regular fa-comment"></i>
                      <label><?php echo $cek2;?> Comment</label>
                    </a>
                  </div>
                </div><hr>
                <div align="right">
                  <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#modal<?=$data['fotoid'];?>"><button class="btn btn-primary">Deskripsi</button></a>
                </div>
              </div>
            </div>

            <div class="modal fade" id="modal<?=$data['fotoid'];?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Deskripsi Foto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="d-flex justify-content-center">
                      <div align="center">
                        <div class="card" style="width: 18rem;">
                          <img src="file/<?=$data['lokasi_file'];?>" class="card-img-top" alt="...">
                        </div>
                        <div>
                          <p><b><?=$data['judul_foto'];?></b></p>
                        </div>
                      </div>
                      <div>
                        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                            <li class="nav-item">
                              <label for="deskripsi"><b>Deskripsi Foto :</b></label>
                              <p id="deskripsi"><?=$data['deskripsi_foto'];?></p>
                            </li>
                            <li class="nav-item">
                              <label for="tanggal"><b>Tanggal Foto Dibuat :</b></label>
                              <p id="tanggal"><?=$data['tanggal_unggah'];?></p>
                            </li>
                            <li class="nav-item">
                              <label for="user"><b>User Pembuat :</b></label>
                              <p id="user"><?=$data['username'];?></p>
                            </li>
                        </ul>
                      </div>
                    </div>
                    <hr>
                    <div>
                      <form action="proses.php" method="POST">
                        <input type="hidden" name="fotoid" value="<?php echo $data['fotoid'] ?>">
                        <input type="hidden" name="albumid" value="<?php echo $data['albumid'] ?>">
                        <div style="gap: 10px;" class="d-flex justify-content-start">
                          <div style="width: 200%;" class="form-floating">
                            <input  id="user" name="comment" type="text" class="login form-control " placeholder="Tambahkan Komentar" required><br>
                            <label for="user">Tambahkan Komentar</label>
                          </div>
                          <div>
                            <button type="submit" class="btn btn-primary px-3 py-2" name="komen">Tambah</button>
                          </div>
                        </div>
                      </form>
                    </div><hr>
                    <?php 
                    $hasil1 = mysqli_query($koneksi, "SELECT * FROM komentar_foto JOIN user ON komentar_foto.userid = user.userid WHERE fotoid = '$fotoid'  ");
                    while($data1 = mysqli_fetch_array($hasil1))
                    { ?>
                    <div>
                      <label for=""><b>@<?=$data1['username'];?></b></label><br>
                      <label for=""><div><?=$data1['isi_komentar'];?></div></label>
                    </div><hr>

                    <?php } ?>

                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
          </div>
        </div>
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


