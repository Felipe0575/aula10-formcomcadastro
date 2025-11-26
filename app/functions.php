<?php

function loadJson($file) {
    if (!file_exists($file)) {
        file_put_contents($file, "[]");
    }
    return json_decode(file_get_contents($file), true);
}

function saveJson($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function findUser($nome, $senha) {
    $users = loadJson(__DIR__ . '/users.json');
    
    foreach ($users as $u) {
        if ($u['nome'] === $nome && password_verify($senha, $u['senha'])) {
            return true;
        }
    }
    return false;
}