<?php
    include "session.php";
    if($email == ""){
        header("location:index.php");
    }else if($email != "" && $nivel > 1){
        header("location:index.php");
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de adm</title>
</head>
<body>
    <ul>
        <li><a href="form_cadastro_adm.php">Cadastrar</a></li>
        <li><a href="form_atualizar_adm.php">Atualizar</a></li>
        <li><a href="form_deletar.php">Deletar</a></li>
        <li><a href="form_consultar.php">Consultar</a></li>
    </ul>
</body>
</html>