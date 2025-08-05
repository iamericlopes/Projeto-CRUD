<?php
include "session.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página principal</title>
</head>
<body>
    <nav>
        <!-- ul>li*2>a -->
        <ul>
            <?php 
                if($email != "" && $nivel == 1){
                    echo "<li>$nome</li>";
                    echo "<li><a href=adm.php>Adm</a></li>";
                    echo "<li><a href=logout.php>Sair</a></li>";
                }
                else if($email != "" && $nivel > 1){
                    echo "<li>$nome</li>"; 
                    echo "<li><a href=cliente.php>Cliente</a></li>";  
                    echo "<li><a href=logout.php>Sair</a></li>";
                }
                else{
                    echo "<li><a href=form_login.php>Login</a></li>";
                    echo "<li><a href=form_cadastro.php>Cadastre-se</a></li>";
                }
            ?>
            
        </ul>
    </nav>
</body>
</html>