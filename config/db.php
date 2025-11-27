<?php
$host = "localhost";
$dbname = "gaming_boole";
$user = "root";
$pass = "";

$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error){
    die("Conexión fallida: ".$conn->connect_error);
}
$conn->set_charset("utf8");
?>