<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Produto</h1>
        <form method="POST" class="form-box">
            <label>Nome:</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

            <label>Preço (R$):</label>
            <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required>

            <label>Categoria:</label>
            <select name="categoria" required>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c ?>" <?= ($produto['categoria'] == $c ? 'selected' : '') ?>>
                        <?= $c ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">Atualizar</button>
        </form>
        <a href="index.php" class="link-voltar">← Voltar</a>
    </div>
</body>
</html>
