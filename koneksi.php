<?php
//menyimpan surver,username,pasword,dan database pada variabel

$host ="localhost";
$username ="root";
$pasword ="";
$database ="db_rina";

//membuat koneksi ke database
$koneksi = mysqli_connect($host,$username,$pasword,$database);

//informasi terkait koneksi
    if(!$koneksi){
        die("koneksi gagal :" . mysqli_connect_error());
    }
    echo "koneksi berhasil";
       
?>