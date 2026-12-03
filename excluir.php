<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    $sql = $banco->prepare("DELETE FROM Jogo WHERE id_jogo = ?");
    $sql->execute([$id]);
}

header('Location: biblioteca.php');
exit;
?>