<?php
require __DIR__ . '/../db/conexao.php';


if (isset($_GET['excluir'])) {
    $idExcluir = intval($_GET['excluir']);
    $stmt = $conexao->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->bind_param("i", $idExcluir);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php?pagina=estoque");
    exit;
}


$sql = "SELECT produtos.*, categorias.nome_categoria 
        FROM produtos 
        INNER JOIN categorias ON produtos.categoria_id = categorias.id 
        ORDER BY produtos.id DESC";
$resultado = $conexao->query($sql);


require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Controle de Estoque</h2>
        <a href="index.php?pagina=cadastro" class="btn btn-dark">
            <i class="bi bi-plus-lg"></i> Adicionar Novo
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#ID</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>
                        <?php while ($produto = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold text-secondary">#<?= $produto['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($produto['nome']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($produto['nome_categoria']) ?></span></td>
                                <td class="text-success fw-bold">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                                <td class="text-end">
                                    <a href="index.php?pagina=estoque&excluir=<?= $produto['id'] ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Excluir"
                                        onclick="return confirm('Tem certeza que deseja excluir esta peça?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhum produto cadastrado no estoque.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>