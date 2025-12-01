<?php
$Servidor="localhost";
$Usuario="root";
$Senha="12345678";
$Banco="dbStarSchool";

$con = new PDO("mysql:host=$Servidor;dbname=$Banco",$Usuario,$Senha);
?>
