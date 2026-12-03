<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = $banco->prepare("
        INSERT INTO Jogo
        (nome, id_plataforma, id_genero, status, avaliacao)
        VALUES (?, ?, ?, ?, ?)
    ");

    $sql->execute([
        $_POST['nome'],
        $_POST['plataforma'],
        $_POST['genero'],
        $_POST['status'],
        $_POST['avaliacao'] === '' ? null : $_POST['avaliacao']
    ]);

    header('Location: biblioteca.php');
    exit;
}

$plataformas = $banco->query("SELECT * FROM Plataforma");
$generos = $banco->query("SELECT * FROM Genero");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Jogo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h2>Save Point</h2>
    <nav>
        <a href="index.php">Início</a>
        <a href="biblioteca.php">Meus Jogos</a>
    </nav>
</header>

<main>
    <h1>Cadastrar Jogo</h1>

    <form method="POST">

        <label>Nome do Jogo</label>
        <input name="nome" placeholder="Digite o nome do jogo" required>

        <label>Plataforma</label>
        <select name="plataforma" required>
            <option value="">Selecione a plataforma</option>
            <?php foreach ($plataformas as $p): ?>
                <option value="<?= $p['id_plataforma'] ?>">
                    <?= h($p['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Gênero</label>
        <select name="genero" required>
            <option value="">Selecione o gênero</option>
            <?php foreach ($generos as $g): ?>
                <option value="<?= $g['id_genero'] ?>">
                    <?= h($g['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="status" required>
            <option value="">Selecione o status</option>
            <option>Quero jogar</option>
            <option>Jogando</option>
            <option>Concluído</option>
            <option>Abandonado</option>
        </select>

        <label>Avaliação (Opcional)</label>
        <select name="avaliacao">
            <option value="">Selecione uma nota de 0 a 5</option>
            <?php for ($i = 0; $i <= 5; $i++): ?>
                <option><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <div class="botoes">
            <button type="submit">Salvar</button>
            <a class="botao" href="index.php">Voltar</a>
        </div>

    </form>
</main>

<footer>Save Point © 2026</footer>

</body>
</html>