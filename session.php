<?php
session_start();
$nome = isset($_SESSION['nome_session'])?$_SESSION['nome_session']:"";
$email = isset($_SESSION['email_session'])?$_SESSION['email_session']:"";
$nivel = isset($_SESSION['nivel_session'])?$_SESSION['nivel_session']:"";
?>