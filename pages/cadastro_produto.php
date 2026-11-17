<?php
require __DIR__ . '/../db/conexao.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $categoria = $_POST['categoria'] ?? '';

    if (!empty($nome) && !empty($preco) && !empty($categoria)) {
        $stmt = $conexao->prepare("INSERT INTO produtos (nome, preco, categoria) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $nome, $preco, $categoria);

        if ($stmt->execute()) {
            $mensagem = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Sucesso!</strong> Produto cadastrado no estoque.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                         </div>';
        } else {
            $mensagem = '<div class="alert alert-danger">Erro ao cadastrar: ' . $conexao->error . '</div>';
        }
        $stmt->close();
    }
}

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?= $mensagem ?>
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0 fs-5"><i class="bi bi-tag"></i> Cadastrar Novo Produto</h4>
                </div>
                <div class="card-body p-4">
                    <form action="index.php?pagina=cadastro" method="POST">
                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold">Nome da Peça</label>
                            <input type="text" class="form-control" id="nome" name="nome" required placeholder="Ex: Jaqueta Jeans Oversized">
                        </div>
                        <div class="mb-3">
                            <label for="preco" class="form-label fw-semibold">Preço (R$)</label>
                            <input type="number" step="0.01" class="form-control" id="preco" name="preco" required placeholder="Ex: 199.90">
                        </div>
                        <div class="mb-4">
                            <label for="categoria" class="form-label fw-semibold">Categoria / Seção</label>
                            <input type="text" class="form-control" id="categoria" name="categoria" required placeholder="Ex: Vitrine de Destaques">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg">Salvar Produto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>