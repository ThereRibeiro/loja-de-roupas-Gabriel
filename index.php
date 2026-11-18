<?php
$pagina = $_GET['pagina'] ?? 'home';

if ($pagina === 'cadastro') {
    require __DIR__ . '/pages/cadastro_produto.php';
} elseif ($pagina === 'estoque') {
    require __DIR__ . '/pages/listagem_produto.php';
} else {
    require __DIR__ . '/pages/home.php';
}
