<?php
require 'conexao.php';

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = $banco->prepare("
        UPDATE Jogo SET nome = ?, id_plataforma = ?,
        id_genero = ?, status = ?, avaliacao = ?
        WHERE id_jogo = ?
    ");

    $sql->execute([
        $_POST['nome'],
        $_POST['plataforma'],
        $_POST['genero'],
        $_POST['status'],
        $_POST['avaliacao'] === '' ? null : $_POST['avaliacao'],
        $id
    ]);

    header('Location: biblioteca.php');
    exit;
}

$sql = $banco->prepare("SELECT * FROM Jogo WHERE id_jogo = ?");
$sql->execute([$id]);
$jogo = $sql->fetch(PDO::FETCH_ASSOC);

if (!$jogo) {
    exit('Jogo não encontrado.');
}

$plataformas = $banco->query("SELECT * FROM Plataforma");
$generos = $banco->query("SELECT * FROM Genero");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Jogo</title>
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
    <h1>Editar Jogo</h1>

    <form method="POST">

        <label>Nome do Jogo</label>
        <input name="nome" value="<?= h($jogo['nome']) ?>" required>

        <label>Plataforma</label>
        <select name="plataforma">
            <?php foreach ($plataformas as $p): ?>
                <option value="<?= $p['id_plataforma'] ?>"
                    <?= $p['id_plataforma'] == $jogo['id_plataforma']
                    ? 'selected' : '' ?>>
                    <?= h($p['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Gênero</label>
        <select name="genero">
            <?php foreach ($generos as $g): ?>
                <option value="<?= $g['id_genero'] ?>"
                    <?= $g['id_genero'] == $jogo['id_genero']
                    ? 'selected' : '' ?>>
                    <?= h($g['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="status">
            <?php foreach (['Quero jogar', 'Jogando',
            'Concluído', 'Abandonado'] as $status): ?>
                <option <?= $status == $jogo['status']
                    ? 'selected' : '' ?>>
                    <?= h($status) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Avaliação (Opcional)</label>
        <select name="avaliacao">
            <option value="">Sem avaliação</option>
            <?php for ($i = 0; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"
                    <?= $jogo['avaliacao'] !== null &&
                    $i == $jogo['avaliacao'] ? 'selected' : '' ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <div class="botoes">
            <button>Salvar alterações</button>
            <a class="botao" href="biblioteca.php">Voltar</a>
        </div>

    </form>
</main>

<footer>Save Point © 2026</footer>

</body>
</html>