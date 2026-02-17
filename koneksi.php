<?php
session_start();

function say($pesan, $lokasi){
    $js =   "<script>
                window.alert('$pesan');
                window.location = '$lokasi';
            </script>";
    return $js;
}

$koneksi = mysqli_connect("localhost", "root", "", "galeri");

if($koneksi){

}else{
    echo ("Gagal melakukan koneksi terhadap MYSQL : "  .mysqli_error());
}
?>