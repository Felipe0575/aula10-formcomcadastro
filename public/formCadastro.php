<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cadastro.css">
    <title>Cadastro de Itens</title>
    
</head>
<body>
    <h1>- Registro -</h1>

    <form action="cadastro.php" method="post" onsubmit="return validar()">
        <input type="text" name="nome" placeholder="Nome"><br><br>
        <input type="password" name="senha" placeholder="Senha"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>