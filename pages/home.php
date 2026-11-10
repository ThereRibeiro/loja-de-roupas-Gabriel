<?php
$roupas = [
    [
        'nome' => 'Jaqueta-Jeans-Oversized.jfif',
        'preco' => 199.90,
        'img' => 'img/jaqueta-jeans-oversized.jfif'
    ],
    [
        'nome' => 'Calça-Chino-Slim.webp',
        'preco' => 129.90,
        'img' => 'img/calca-chino-slim.webp'
    ],
    [
        'nome' => 'Vestido-Midi-Casual',
        'preco' => 149.90,
        'img' => 'img/vestido-midi-casual.webp'
    ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrine</title>

    <link rel="stylesheet" href="https://cloudflare.com">




    <style>
        .produto-card-custom {
            max-width: 240px;

            width: 100%;
        }

        .img-vitrine-custom {
            height: 240px;

            object-fit: contain;

            background-color: #f8f9fa;

        }
    </style>
</head>

<body class="bg-light">

    <main class="container my-5">

        <h2 class="text-center mb-5 fw-bold text-uppercase">Vitrine de Destaques</h2>


        <div class="d-flex flex-wrap justify-content-center gap-4">

            <?php foreach ($roupas as $roupa): ?>

                <div class="produto-card-custom">
                    <div class="card h-100 shadow-sm border-0">

                        <img src="<?= $roupa['img'] ?>" class="card-img-top img-vitrine-custom" alt="<?= $roupa['nome'] ?>">

                        <div class="card-body d-flex flex-column justify-content-between text-center">
                            <h5 class="card-title h6 text-truncate" title="<?= $roupa['nome'] ?>"><?= $roupa['nome'] ?></h5>

                            <div>
                                <p class="text-success fw-bold mb-2">R$ <?= number_format($roupa['preco'], 2, ',', '.') ?></p>
                                <button class="btn btn-dark w-100 btn-sm">Comprar</button>
                            </div>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    </main>

</body>

</html>