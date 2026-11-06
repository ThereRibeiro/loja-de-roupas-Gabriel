<?php
include 'partials/head.php';
include 'partials/header.php';
include 'partials/nav.php';

$produtos = [
    [
        "id" => 1,
        "nome" => "Jaqueta Jeans Oversized",
        "imagem_ref" => "Jaqueta-Jeans-Oversized.jfif",
        "preco" => 199.90,
        "categoria" => "Vitrine de Destaques"
    ],
    [
        "id" => 2,
        "nome" => "Calça Chino Slim",
        "imagem_ref" => "Calça-Chino-Slim.webp",
        "preco" => 129.90,
        "categoria" => "Vitrine de Destaques"
    ],
    [
        "id" => 3,
        "nome" => "Vestido Midi Casual",
        "imagem_ref" => "Vestido-Midi-Casual",
        "preco" => 149.90,
        "categoria" => "Vitrine de Destaques"
    ]
];
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Vitrine de Destaques</h2>
        <a href="cadastro-produto.php" class="btn btn-success">Adicionar Novo</a>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php foreach ($produtos as $produto): ?>
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <h5 class="card-title text-dark"><?= htmlspecialchars($produto['nome']) ?></h5>
                        <p class="text-muted small">Img: <?= htmlspecialchars($produto['imagem_ref']) ?></p>
                        <h4 class="text-primary my-3">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></h4>
                        <button class="btn btn-outline-primary w-100">Comprar</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php
include 'partials/footer.php';
?>