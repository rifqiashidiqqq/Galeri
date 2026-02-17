<?php
include "koneksi.php";

if(isset($_POST['daftar'])){
    $email = $_POST['email'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = '$username'";
    $query = mysqli_query($koneksi, $sql);
    $result = mysqli_num_rows($query);

    if($result == 0){
        $sql2 = "INSERT INTO user (username, password, nama_lengkap, email, alamat) VALUE ('$username', '$password', '$nama', '$email', '$alamat')";
        $hasil = mysqli_query($koneksi, $sql2);

        if($hasil){
            echo say("Data berhasil disimpan", "login.php");
        }else{
            echo say("Data gagal disimpan", "signup.php");
        }

    }else{
        echo say("Username telah digunakan, silahkan ganti username", "signup.php");
    }
}

if(isset($_POST['login'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($koneksi, $sql);
    $hasil = mysqli_num_rows($result);

    if($hasil == 1){
        $_SESSION['username'] = $username;
        $_SESSION['status'] = 'login';
        $status = $_SESSION['status'];
        echo say("Anda Berhasil Login", "indexlogin.php");
    }else{
        echo say("Anda Gagal Login, Silahkan Coba Lagi", "login.php");
    }
}

if(isset($_GET['logout'])){
    session_destroy();

    echo say("Anda Telah Berhasil Logout", "index.php");
}

if(isset($_POST['album'])){

	$ekstensi_diperbolehkan	= array('png','jpg');
	$file = $_FILES['file']['name'];
	$x = explode('.', $file);
	$ekstensi = strtolower(end($x));
	$ukuran	= $_FILES['file']['size'];
	$file_tmp = $_FILES['file']['tmp_name'];
    $nama = $_POST['nama'];
    $id = $_POST['id_username'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $cek = mysqli_query($koneksi, "SELECT * FROM album WHERE nama_album = '$nama' AND userid = '$id' ");
    $cekno = mysqli_num_rows($cek);	

    if($cekno == 1){
        echo say("Anda Memiliki Nama Album Yang Sama, Silahkan Coba Lagi", "albumsaya.php");
    }else{
        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
		    if($ukuran < 1044070){			
			move_uploaded_file($file_tmp, 'file/'.$file);

                $sql = "INSERT INTO album (cover, nama_album, deskripsi, tanggal_album, userid) VALUE ('$file', '$nama', '$deskripsi', '$tanggal', '$id')";
                $result = mysqli_query($koneksi, $sql);
                if($result == true){
                    echo say("Anda Berhasil Mengunggah Album", "albumsaya.php");
                }else{
                    echo say("Anda Gagal Mengunggah Album, Silahkan Coba Lagi", "albumsaya.php");
                }
		    }else{
			echo 'UKURAN FILE TERLALU BESAR';
		    }
	       }else{
		    echo 'EKSTENSI FILE YANG DI UPLOAD TIDAK DI PERBOLEHKAN';
	       }
    }
}

if(isset($_POST['foto'])){
    $iduser = $_POST['id_username'];
    $album = $_POST['foto_album'];
    $hasil = mysqli_query($koneksi, "SELECT * from album WHERE nama_album = '$album' AND userid = '$iduser' ");
    while($data = mysqli_fetch_array($hasil))
    {
        $ekstensi_diperbolehkan	= array('png','jpg');
        $file = $_FILES['file']['name'];
        $x = explode('.', $file);
        $ekstensi = strtolower(end($x));
        $ukuran	= $_FILES['file']['size'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $nama = $_POST['nama'];
        $deskripsi = $_POST['deskripsi'];
        $tanggal = $_POST['tanggal'];
        $idalbum = $data['albumid'];
        $cek = mysqli_query($koneksi, "SELECT * FROM foto JOIN album ON foto.albumid = album.albumid WHERE foto.judul_foto = '$nama' AND foto.userid = '$iduser' AND foto.albumid = '$idalbum' ");
        $cekno = mysqli_num_rows($cek);
        if($cekno == 1){
            echo say("Anda Memiliki Nama Foto Yang Sama, Silahkan Coba Lagi", "fotosaya.php");
        }else{
            if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
                if($ukuran < 1044070){			
                    move_uploaded_file($file_tmp, 'file/'.$file);
                    $sql = "INSERT INTO foto (judul_foto, tanggal_unggah, lokasi_file, deskripsi_foto, userid, albumid) VALUE ('$nama', '$tanggal', '$file', '$deskripsi', '$iduser', '$idalbum')";
                    $result = mysqli_query($koneksi, $sql);
                    if($result == true){
                        echo say("Anda Berhasil Mengunggah Foto", "fotosaya.php");
                    }else{
                        echo say("Anda Gagal Mengunggah Foto, Silahkan Coba Lagi", "fotosaya.php");
                    }
                }else{
                echo 'UKURAN FILE TERLALU BESAR';
                }
            }else{
                echo 'EKSTENSI FILE YANG DI UPLOAD TIDAK DI PERBOLEHKAN';
            }
        }

    }
}

if(isset($_POST['editalbum'])){

    $files = $_FILES['file']['name'];
    if($files == true){
        $ekstensi_diperbolehkan	= array('png','jpg');
        $file = $_FILES['file']['name'];
        $x = explode('.', $file);
        $ekstensi = strtolower(end($x));
        $ukuran	= $_FILES['file']['size'];
        $file_tmp = $_FILES['file']['tmp_name'];
        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
		    if($ukuran < 1044070){			
			move_uploaded_file($file_tmp, 'file/'.$file);
                $nama = $_POST['nama'];
                $deskripsi = $_POST['deskripsi'];
                $tanggal = $_POST['tanggal'];
                $id = $_POST['id_username'];
                $albumid = $_POST['albumid'];
        
                $sql = "UPDATE album SET nama_album='$nama', deskripsi='$deskripsi', tanggal_album='$tanggal', userid='$id', cover='$file' WHERE albumid = '$albumid'";
                $result = mysqli_query($koneksi, $sql);
                if($result == true){
                    echo say("Anda Berhasil Mengedit Album", "albumsaya.php");
                }else{
                    echo say("Anda Gagal Mengedit Album, Silahkan Coba Lagi", "albumsaya.php");
                }
		    }else{
			echo 'UKURAN FILE TERLALU BESAR';
		    }
	       }else{
		    echo 'EKSTENSI FILE YANG DI UPLOAD TIDAK DI PERBOLEHKAN';
	       }
    }else{
        $cover_lama = $_POST['cover_lama'];
        $nama = $_POST['nama'];
        $deskripsi = $_POST['deskripsi'];
        $tanggal = $_POST['tanggal'];
        $id = $_POST['id_username'];
        $albumid = $_POST['albumid'];

        $sql = "UPDATE album SET cover='$cover_lama', nama_album='$nama', deskripsi='$deskripsi', tanggal_album='$tanggal', userid='$id' WHERE albumid = '$albumid'";
        $result = mysqli_query($koneksi, $sql);
        if($result == true){
            echo say("Anda Berhasil Mengedit Album", "albumsaya.php");
        }else{
            echo say("Anda Gagal Mengedit Album, Silahkan Coba Lagi", "albumsaya.php");
        }
    }
}

if(isset($_GET['editalbum'])){
    $id = $_GET['editalbum'];
    $sql = "DELETE FROM album WHERE albumid = '$id'";
    $result = mysqli_query($koneksi, $sql);

    if($result == true){
        echo say("Anda Berhasil Menghapus Album", "albumsaya.php");
    }else{
        echo say("Anda Gagal Menghapus Album, Silahkan Coba Lagi", "albumsaya.php");
    }
}

if(isset($_POST['editfoto'])){

    $files = $_FILES['file']['name'];
    if($files == true){
        $ekstensi_diperbolehkan	= array('png','jpg');
        $file = $_FILES['file']['name'];
        $x = explode('.', $file);
        $ekstensi = strtolower(end($x));
        $ukuran	= $_FILES['file']['size'];
        $file_tmp = $_FILES['file']['tmp_name'];
        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
		    if($ukuran < 1044070){			
			move_uploaded_file($file_tmp, 'file/'.$file);
                $nama = $_POST['nama'];
                $deskripsi = $_POST['deskripsi'];
                $tanggal = $_POST['tanggal'];
                $id = $_POST['id_username'];
                $albumid = $_POST['albumid'];
                $fotoid = $_POST['fotoid'];
        
                $sql = "UPDATE foto SET judul_foto='$nama', deskripsi_foto='$deskripsi', tanggal_unggah='$tanggal', userid='$id', lokasi_file='$file', albumid='$albumid' WHERE fotoid = '$fotoid'";
                $result = mysqli_query($koneksi, $sql);
                if($result == true){
                    echo say("Anda Berhasil Mengedit Foto", "fotosaya.php");
                }else{
                    echo say("Anda Gagal Mengedit Foto, Silahkan Coba Lagi", "fotosaya.php");
                }
		    }else{
			echo 'UKURAN FILE TERLALU BESAR';
		    }
	       }else{
		    echo 'EKSTENSI FILE YANG DI UPLOAD TIDAK DI PERBOLEHKAN';
	       }
    }else{
        $cover_lama = $_POST['cover_lama'];
        $nama = $_POST['nama'];
        $deskripsi = $_POST['deskripsi'];
        $tanggal = $_POST['tanggal'];
        $id = $_POST['id_username'];
        $albumid = $_POST['albumid'];
        $fotoid = $_POST['fotoid'];

        $sql = "UPDATE foto SET judul_foto='$nama', deskripsi_foto='$deskripsi', tanggal_unggah='$tanggal', userid='$id', lokasi_file='$cover_lama', albumid='$albumid' WHERE fotoid = '$fotoid'";
        $result = mysqli_query($koneksi, $sql);
        if($result == true){
            echo say("Anda Berhasil Mengedit Foto tanpa gambar", "fotosaya.php");
        }else{
            echo say("Anda Gagal Mengedit Foto, Silahkan Coba Lagi", "fotosaya.php");
        }
    }
}

if(isset($_GET['editfoto'])){
    $id = $_GET['editfoto'];
    $sql = "DELETE FROM foto WHERE fotoid = '$id'";
    $result = mysqli_query($koneksi, $sql);

    if($result == true){
        echo say("Anda Berhasil Menghapus Foto", "fotosaya.php");
    }else{
        echo say("Anda Gagal Menghapus Foto, Silahkan Coba Lagi", "fotosaya.php");
    }
}

if(isset($_GET['like'])){
    $id = $_GET['like'];
    $albumid = $_GET['albumid'];
    $userid = $_SESSION['userid'];
    $tanggal = date('Y-m-d');

    $sql = "SELECT * FROM like_foto WHERE fotoid = '$id' AND userid = '$userid'";
    $result = mysqli_query($koneksi, $sql);
    $cek = mysqli_num_rows($result);
    $lokasi = "lanjutan.php";
    if($albumid == true){
        if($cek == 0){
            $query = "INSERT INTO like_foto (fotoid, userid, tanggal_like) VALUE ('$id', '$userid', '$tanggal')";
            $hasil = mysqli_query($koneksi, $query);
            header("Location: lanjutan.php?id=$albumid");
            exit();
        }else{
            $query = "DELETE FROM like_foto WHERE fotoid = '$id' AND userid = '$userid'";
            $hasil = mysqli_query($koneksi, $query);
            header("Location: lanjutan.php?id=$albumid");
            exit();
        }
    }else{
        if($cek == 0){
            $query = "INSERT INTO like_foto (fotoid, userid, tanggal_like) VALUE ('$id', '$userid', '$tanggal')";
            $hasil = mysqli_query($koneksi, $query);
            header("Location: foto.php");
            exit();
        }else{
            $query = "DELETE FROM like_foto WHERE fotoid = '$id' AND userid = '$userid'";
            $hasil = mysqli_query($koneksi, $query);
            header("Location: foto.php");
            exit();
        }
    }
}

if(isset($_POST['komen'])){
    
    $comment = $_POST['comment'];
    $fotoid = $_POST['fotoid'];
    $albumid = $_POST['albumid'];
    $userid = $_SESSION['userid'];
    $tanggal = date('Y-m-d');

    $query = "INSERT INTO komentar_foto (fotoid, userid, isi_komentar, tanggal_komentar) VALUE ('$fotoid', '$userid', '$comment', '$tanggal')";
    $hasil = mysqli_query($koneksi, $query);

    if($albumid == true){
        if($hasil == true){
            echo say("Anda Berhasil Menambahkan Komentar", "lanjutan.php?id=$albumid");
        }else{
            echo say("Anda Gagal Menambahkan Komentar, Silahkan Coba Lagi", "lanjutan.php?id=$albumid");
        }
    }else{
        if($hasil == true){
            echo say("Anda Berhasil Menambahkan Komentar", "foto.php");
        }else{
            echo say("Anda Gagal Menambahkan Komentar, Silahkan Coba Lagi", "foto.php");
        }
    }

}


?>