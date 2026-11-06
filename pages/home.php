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
    <title>Vitrine </title>
  
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>

<body class="bg-light">

    <main class="container my-5">
      
        <h2 class="text-center mb-4 fw-bold text-uppercase">Vitrine de Destaques</h2>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 justify-content-center">
            <?php foreach ($roupas as $roupa): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $roupa['img'] ?>" class="card-img-top w-100" alt="<?= $roupa['nome'] ?>" style="aspect-ratio: 1 / 1; object-fit: cover;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <h5 class="card-title h6"><?= $roupa['nome'] ?></h5>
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