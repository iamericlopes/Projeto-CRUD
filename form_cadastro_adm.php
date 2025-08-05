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
    <title>Tela de cadastro</title>
</head>
<body>
    <h1>Tela de cadastro</h1>
    <form action="cadastrar_adm.php" method="post">
        <input type="text" name="nome"><br>
        <input type="email" name="email"><br>
        <input type="password" name="senha"><br>
        <input type="number" name="nivel"><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>