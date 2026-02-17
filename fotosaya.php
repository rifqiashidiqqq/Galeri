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
        margin-top: 4em;
      }
      .nav{
        padding: 8px 20px 8px 20px;
      }

      .search{
        width: 70%;
      }
      
      .batas{
            padding: 50px;
            text-align: center;
        }

        .unggah{
            width: 100%;
        }

        .unggah1{
            width: 230%;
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
  
  <form action="fotosaya.php" method="GET" class="d-flex search ms-5" role="search">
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

<div class="d-flex mt-5">
    <div class="batas shadow pb-5 text-bg-dark">
        <?php
            $username = $_SESSION['username'];
            $hasil = mysqli_query($koneksi, "SELECT * from user WHERE username = '$username' ");
            while($data = mysqli_fetch_array($hasil))
            {
        ?>
        <form action="proses.php" method="POST" enctype="multipart/form-data">
            <b><h1>Tambah Foto</h1></b>
            <br>
            <br>
            <div class="input">
                <input name="id_username" type="text" class="login form-control " value="<?=$data['userid']?>" hidden>
                <div class="form-floating">
                    <input id="file" name="file" type="file" class="login form-control " placeholder="file" required><br>
                    <label for="file">File</label>
                </div>
                <div class="form-floating">
                    <input id="name" name="nama" type="text" class="login form-control " required><br>
                    <label for="name">Judul</label>
                </div>
                <div class="form-floating">
                    <input id="deskripsi" name="deskripsi" type="text" class="login form-control " required><br>
                    <label for="deskripsi">Deskripsi</label>
                </div>
                <div class="form-floating">
                    <input id="tanggal" name="tanggal" type="date" class="login form-control " required><br>
                    <label for="tanggal">Tanggal</label>
                </div>
                <div class="form-floating">
                    <select name="foto_album" id="foto_album" class="login form-control " required>
                    <?php
                        $userid = $_SESSION['userid'];
                        $hasil = mysqli_query($koneksi, "SELECT * from album WHERE userid = '$userid' ");
                        while($data = mysqli_fetch_array($hasil))
                        {
                    ?>
                        <option><?=$data['nama_album'];?></option>
                    <?php } ?>
                    </select>
                    <label for="foto_album">Album</label>
                </div>
            </div><br><br>
            <div>
                <button class="btn unggah btn-primary" name="foto">Unggah</button>
            </div>
        </form>
        <?php } ?>
    </div>
    <div style="width: 70%;">
        <table class="table table-light" style="text-align: center;" >
            <tr>
                <th style="padding-top: 30px;">No</th>
                <th style="padding-top: 30px;">Foto</th>
                <th style="padding-top: 30px;">Nama Album</th>
                <th style="padding-top: 30px;">Nama Foto</th>
                <th style="padding-top: 30px;">Deskripsi</th>
                <th style="padding-top: 30px;">Tanggal Pembuatan</th>
                <th style="padding-top: 30px;">Aksi</th>
            </tr>
            <?php
                $userid = $_SESSION['userid'];
                $no = 1;

                if(isset($_GET['cari'])){
                  $cari = $_GET['cari'];
                  $katacari = $_GET['katacari'];

                  $hasil = mysqli_query($koneksi, "SELECT * from foto JOIN album ON foto.albumid = album.albumid WHERE foto.userid = '$userid' AND judul_foto LIKE '%".$katacari."%' ");
                }else{
                  $hasil = mysqli_query($koneksi, "SELECT * from foto JOIN album ON foto.albumid = album.albumid WHERE foto.userid = '$userid' ");
                }

                  while($data = mysqli_fetch_array($hasil))
                {
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><img width="150rem" src="file/<?=$data['lokasi_file'];?>" alt="<?=$data['judul_foto'];?>"></td>
                <td><?=$data['nama_album'];?></td>
                <td><?=$data['judul_foto'];?></td>
                <td style="text-align: left;"><?=$data['deskripsi'];?></td>
                <td><?=$data['tanggal_unggah'];?></td>
                <td>
                    <a href="#" type="button" data-bs-toggle="modal" data-bs-target="#modal<?=$data['fotoid'];?>" class="btn btn-success px-4">Edit</button></a><hr>
                    <a href="proses.php?editfoto=<?=$data['fotoid'];?>"><button class="btn btn-danger px-3">Hapus</button>
                </td>
            </tr>

            <form action="proses.php" method="POST" enctype="multipart/form-data">
            <div class="modal fade" id="modal<?=$data['fotoid'];?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Foto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body d-flex" style="padding: 30px;">
                    <div class="input">
                        <input name="id_username" type="text" class="login form-control " value="<?=$data['userid']?>" hidden>
                        <input name="cover_lama" type="text" class="login form-control " value="<?=$data['lokasi_file']?>" hidden>
                        <input name="albumid" type="text" class="login form-control " value="<?=$data['albumid']?>" hidden>
                        <input name="fotoid" type="text" class="login form-control " value="<?=$data['fotoid']?>" hidden>
                        <div>
                            <label for=""><b>Foto :</b></label><br>
                            <img width="100rem" src="file/<?=$data['lokasi_file']?>" alt="<?=$data['judul_foto']?>">
                        </div><br>
                        <div class="form-floating">
                            <input id="file" name="file" type="file" class="unggah1 login form-control " placeholder="file"><br>
                            <label for="file">File</label>
                        </div>
                        <div class="form-floating">
                            <input id="name" name="nama" type="text" class="unggah1 login form-control " placeholder="Nama" value="<?=$data['judul_foto'];?>" required><br>
                            <label for="name">Nama</label>
                        </div>
                        <div class="form-floating">
                            <input id="deskripsi" name="deskripsi" type="text" class="unggah1 login form-control " placeholder="deskripsi" value="<?=$data['deskripsi_foto'];?>" required><br>
                            <label for="deskripsi">Deskripsi</label>
                        </div>
                        <div class="form-floating">
                            <input id="tanggal" name="tanggal" type="date" class="unggah1 login form-control " value="<?=$data['tanggal_unggah'];?>" required><br>
                            <label for="tanggal">Tanggal</label>
                        </div>
                        <div>
                            <button class="btn unggah1 btn-primary" name="editfoto">Edit</button>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            </form>

            <?php } ?>
        </table>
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


