<?php
$koneksi = mysqli_connect("localhost", "root", "", "PKL_Muthya");
if (mysqli_connect_errno()){
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
$base_url = "http://localhost/PKL_Muthya/";
?>