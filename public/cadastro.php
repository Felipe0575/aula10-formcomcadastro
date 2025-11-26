<?php
session_start();

require "../app/functions.php";

$dataFile = "../app/users.json";
$itens = loadJson($dataFile);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nome = htmlspecialchars(trim($_POST['nome'])) ?? '';
    $senha = htmlspecialchars(trim($_POST['senha'])) ?? '';

    if (!isset($nome) || !isset($senha) || empty($nome)  || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos";
        header("Location: formCadastro.php");
        exit;
    }

    $novo = [
        "nome" => $nome,
        "senha" => password_hash($senha, PASSWORD_DEFAULT)
    ];

    $itens[] = $novo;
    saveJson($dataFile, $itens);
    header("Location: formLogin.php");
    exit;
}