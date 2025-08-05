<?php
include "connection.php";
$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$nivel = $_POST['nivel'];

$sql = $conn->query("INSERT INTO tb_user(nome,email,senha,nivel_acesso)VALUES
                    ('$nome','$email','$senha','$nivel')");

echo "<h1>Cadastro efetuado com sucesso!</h1>";
echo "<a href=form_login.php>Logar</a>";

?>