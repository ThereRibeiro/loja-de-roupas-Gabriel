<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "loja_roupas";

$conexao = new mysqli($host , $usuario , $senha , $banco);

if($conexao->connect_error) {
    die ("  Erro de  conexao: " . $conexao->connect_error);
}
?>
