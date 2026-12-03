<?php
require 'conexao.php';

$busca = $_GET['busca'] ?? '';

$sql = $banco->prepare("
    SELECT Jogo.*, Plataforma.nome AS plataforma,
    Genero.nome AS genero
    FROM Jogo
    JOIN Plataforma USING(id_plataforma)
    JOIN Genero USING(id_genero)
    WHERE Jogo.nome LIKE ?
    ORDER BY Jogo.nome
");

$sql->execute(["%$busca%"]);
$jogos = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meus Jogos</title>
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
    <h1>Meus Jogos</h1>
    <p>Gerencie sua biblioteca de jogos.</p>

    <form method="GET" class="busca">
        <input name="busca" placeholder="Buscar jogo..."
               value="<?= h($busca) ?>">
        <button>Buscar</button>
    </form>

    <a class="botao" href="cadastro.php">Novo Jogo</a>

    <table>
        <tr>
            <th>Jogo</th>
            <th>Plataforma</th>
            <th>Gênero</th>
            <th>Status</th>
            <th>Nota</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($jogos as $jogo): ?>
        <tr>
            <td><?= h($jogo['nome']) ?></td>
            <td><?= h($jogo['plataforma']) ?></td>
            <td><?= h($jogo['genero']) ?></td>
            <td><?= h($jogo['status']) ?></td>
            <td><?= h($jogo['avaliacao'] ?? '-') ?></td>
            <td>
                <a class="botao"
                   href="editar.php?id=<?= $jogo['id_jogo'] ?>">
                    Editar
                </a>

                <form class="acoes" method="POST" action="excluir.php"
                      onsubmit="return confirm('Deseja excluir este jogo?')">
                    <input type="hidden" name="id"
                           value="<?= $jogo['id_jogo'] ?>">
                    <button>Excluir</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p>Total de jogos: <?= count($jogos) ?></p>
</main>

<footer>Save Point © 2026</footer>

</body>
</html>