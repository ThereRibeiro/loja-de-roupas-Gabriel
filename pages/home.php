<?php
require __DIR__ . '/../db/conexao.php';

$resultado = $conexao->query("SELECT * FROM produtos ORDER BY id DESC");

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container my-5">
    <h2 class="text-center mb-4 fw-bold text-uppercase">Vitrine de Destaques</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($roupa = $resultado->fetch_assoc()): ?>
                <div class="col" style="max-width: 320px;">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= htmlspecialchars($roupa['imagem']) ?>" class="card-img-top img-vitrine-custom" alt="<?= htmlspecialchars($roupa['nome']) ?>" onerror="this.onerror=null; this.src='https://placehold.co'">

                        <div class="card-body d-flex flex-column justify-content-between text-center">
                            <div>
                                <span class="badge bg-light text-dark border mb-2"><?= htmlspecialchars($roupa['categoria']) ?></span>
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($roupa['nome']) ?></h5>
                            </div>
                            <div>
                                <p class="text-success fw-bold fs-5 mb-3">R$ <?= number_format($roupa['preco'], 2, ',', '.') ?></p>
                                <a href="index.php?pagina=carrinho&adicionar=<?= $roupa['id'] ?>" class="btn-dark" style="display: block; text-decoration: none;">
                                    COMPRAR
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Nenhuma roupa cadastrada na vitrine ainda.</p>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>