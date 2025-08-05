<?php
    include "session.php";
    if($email == ""){
        header("location:index.php");
    }else if($email != "" && $nivel > 1){
        header("location:index.php");
    }

    include "connection.php";
    $sql = $conn->query("SELECT * FROM tb_user WHERE id_user = 2");
    $sql_result = $sql->fetch(PDO::FETCH_ASSOC);
    $n = $sql_result['nome'];
    $e = $sql_result['email'];
    $s = $sql_result['senha'];
    $na = $sql_result['nivel_acesso'];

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
        <input type="text" name="nome" value="<?php echo $n ?>"><br>
        <input type="email" name="email" value="<?php echo $e ?>"><br>
        <input type="text" name="senha" value="<?php echo $s ?>"><br>
        <input type="number" name="nivel" value="<?php echo $na ?>"><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>