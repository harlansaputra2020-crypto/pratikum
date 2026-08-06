<?php
include "koneksi.php";
$sql="SELECT users.id,users.name,users.email,addresses.city,companies.name AS company FROM users LEFT JOIN addresses ON users.address_id=addresses.id LEFT JOIN companies ON users.company_id=companies.id";
$r=$conn->query($sql);$d=[];while($row=$r->fetch_assoc())$d[]=$row;
header("Content-Type: application/json");echo json_encode($d);
?>