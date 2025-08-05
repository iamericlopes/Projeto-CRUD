<?php
include "connection.php";
$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = $conn -> query("SELECT * FROM tb_user WHERE email = '$email' and senha = '$senha'");
$sql_result = $sql->fetch(PDO::FETCH_ASSOC);
if($sql_result){
    session_start();
    $_SESSION['nome_session'] = $sql_result['nome'];
    $_SESSION['email_session'] = $email;
    $_SESSION['senha_session'] = $senha;
    $_SESSION['nivel_session'] = $sql_result['nivel_acesso'];
    header("location:index.php");

}else{
    header("location:form_login.php");
}
?>