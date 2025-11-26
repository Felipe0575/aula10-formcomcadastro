<?php
session_start();

if ($_SESSION["logado"]) {
    header("Location: public/formCadastro.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/index.css">
    <title>Início</title>
</head>
<body>
    <h2>Bem-vindo, Admin!</h2>
    <a href="public/logout.php" target="_blank">Sair</a>

</body>
</html>