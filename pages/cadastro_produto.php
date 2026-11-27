<?php
require __DIR__ . '/../db/conexao.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $categoria_id = $_POST['categoria_id'] ?? '';
    $imagem = $_POST['imagem_url'] ?? '';

    if (isset($_FILES['imagem_arquivo']) && $_FILES['imagem_arquivo']['error'] === UPLOAD_ERR_OK) {
        $pastaDestino = __DIR__ . '/../img/';
        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0777, true);
        }
        $extensao = pathinfo($_FILES['imagem_arquivo']['name'], PATHINFO_EXTENSION);
        $novoNome = uniqid('roupa_') . '.' . $extensao;
        if (move_uploaded_file($_FILES['imagem_arquivo']['tmp_name'], $pastaDestino . $novoNome)) {
            $imagem = 'img/' . $novoNome;
        }
    }

    if (!empty($nome) && !empty($preco) && !empty($categoria_id)) {
        $stmt = $conexao->prepare("INSERT INTO produtos (nome, preco, categoria_id, imagem) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $nome, $preco, $categoria_id, $imagem);


        if ($stmt->execute()) {
            $mensagem = '<div class="alert alert-success"><strong>Sucesso!</strong> Produto cadastrado com foto na vitrine e no estoque.</div>';
        } else {
            $mensagem = '<div class="alert alert-danger">Erro ao cadastrar: ' . $conexao->error . '</div>';
        }
        $stmt->close();
    }
}

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
$categorias = $conexao->query("SELECT id, nome_categoria FROM categorias ORDER BY nome_categoria ASC");
?>

<main class="container my-5">
    <div class="form-container">
        <?= $mensagem ?>
        <div class="card">
            <div class="card-header-dark">
                <h4><i class="bi bi-tag"></i> Cadastrar Novo Produto</h4>
            </div>
            <div class="card-body" style="text-align: left;">
                <form action="index.php?pagina=cadastro" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nome">Nome da Peça</label>
                        <input type="text" id="nome" name="nome" required placeholder="Ex: Jaqueta Jeans Oversized">
                    </div>

                    <div class="form-group">
                        <label for="preco">Preço (R$)</label>
                        <input type="number" step="0.01" id="preco" name="preco" required placeholder="Ex: 199.90">
                    </div>

                    <<div class="form-group">
                        <label for="categoria_id">Categoria / Seção</label>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">Selecione uma categoria</option>
                            <?php while ($cat = $categorias->fetch_assoc()): ?>
                                <option value="<?= $cat['id'] ?>">
                                    <?= htmlspecialchars($cat['nome_categoria']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
            </div>

            <div class="form-group">
                <label for="imagem_arquivo">Escolher Foto do Computador (Opcional)</label>
                <input type="file" id="imagem_arquivo" name="imagem_arquivo" accept="image/*">
            </div>

            <div class="form-group">
                <label for="imagem_url">Ou Cole o Link da Foto (Opcional)</label>
                <input type="text" id="imagem_url" name="imagem_url" placeholder="https://...">
            </div>

            <button type="submit" class="btn-dark">Salvar Produto</button>
            </form>
        </div>
    </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>