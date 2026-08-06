<?php
$host="localhost";$user="root";$pass="";$db="belajar_api";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("Koneksi gagal");
?>