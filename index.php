<?php include './pages/home.php' ?>
<?php
$pagina = $_GET['pagina'] ?? 'home';

if ($pagina === 'cadastro') {
    include __DIR__ . '/pages/cadastro_produto.php';
} elseif ($pagina === 'estoque') {
    include __DIR__ . '/pages/listagem_produto.php';
} else {
    include __DIR__ . '/pages/home.php';
}
?>
