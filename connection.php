<?php
$server = "VPR0687139W11-1\SQLEXPRESS";
$banco = "banco_crud";
$user = "sa";
$pass = "123456";

try{
    $conn = new PDO("sqlsrv:server=$server;Database=$banco",$user,$pass);
}catch(PDOException $e){
    echo $e->getMessage();
}


?>