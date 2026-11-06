<?php
require_once __DIR__ . '/../db/conexao.php';

include_once __DIR__ . '/partials/head.php';
include_once __DIR__ . '/partials/header.php';
include_once __DIR__ . '/partials/nav.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $tamanho = $_POST['tamanho'];

    if (!empty($nome) && !empty($preco) && !empty($tamanho)) {
        $sql = "INSERT INTO produtos (nome, preco, tamanho) VALUES (?, ?, ?)";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param("sds", $nome, $preco, $tamanho);

        if ($stmt->execute()) {
            $mensagem = "<p style='color: green; font-weight: bold; margin-bottom: 15px;'>Roupa cadastrada com sucesso!</p>";
        } else {
            $mensagem = "<p style='color: red; font-weight: bold; margin-bottom: 15px;'>Erro ao cadastrar no banco.</p>";
        }
        $stmt->close();
    } else {
        $mensagem = "<p style='color: red; font-weight: bold; margin-bottom: 15px;'>Por favor, preencha todos os campos.</p>";
    }
}
