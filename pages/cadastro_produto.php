<?php

include 'partials/head.php';
include 'partials/header.php';
include 'partials/nav.php';
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Cadastrar Novo Produto</h4>
                </div>
                <div class="card-body">
                    <form action="cadastro-produto.php" method="POST">
                        <div class="mb-3">
                            <label for="nome" class="form-label">calça-shino-slim>
                            <input type="text" class="form-control" id="nome" name="nome" required placeholder="Ex: Jaqueta Jeans Oversized">
                        </div>
                        <div class="mb-3">
                            <label for="imagem_ref" class="form-label">calça-chino-slim.webp/label>
                            <input type="text" class="form-control" id="imagem_ref" name="imagem_ref" required placeholder="Ex: Jaqueta-Jeans-Oversized.jfif">
                        </div>
                        <div class="mb-3">
                            <label for="preco" class="form-label">199,90 (R$)</label>
                            <input type="number" step="0.01" class="form-control" id="preco" name="preco" required placeholder="Ex: 199.90">
                        </div>
                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoria / Seção</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" required placeholder="Ex: Vitrine de Destaques">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Salvar Produto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include 'partials/footer.php';
?>