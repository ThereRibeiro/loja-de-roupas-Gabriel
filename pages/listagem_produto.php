<?php
require_once __DIR__ . '/../db/conexao.php';

include_once __DIR__ . '/partials/head.php';
include_once __DIR__ . '/partials/header.php';
include_once __DIR__ . '/partials/nav.php';

$sql = "SELECT * FROM produtos ORDER BY id DESC";
$resultado = $conexao->query($sql);
?>

<main>
    <h2>Estoque Atual</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome do Produto</th>
                <th>Tamanho</th>
                <th>Preço</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while ($produto = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $produto['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($produto['nome']); ?></strong></td>
                        <td><?php echo htmlspecialchars($produto['tamanho']); ?></td>
                        <td class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #777;">Nenhuma roupa encontrada no estoque.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>