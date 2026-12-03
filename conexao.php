<?php
if (!is_dir(__DIR__ . '/database')) {
    mkdir(__DIR__ . '/database');
}
$banco = new PDO('sqlite:' . __DIR__ . '/database/savepoint.db');
$banco->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$banco->exec("PRAGMA foreign_keys = ON");

$banco->exec("
    CREATE TABLE IF NOT EXISTS Plataforma (
        id_plataforma INTEGER PRIMARY KEY,
        nome TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS Genero (
        id_genero INTEGER PRIMARY KEY,
        nome TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS Jogo (
        id_jogo INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        id_plataforma INTEGER NOT NULL,
        id_genero INTEGER NOT NULL,
        status TEXT NOT NULL,
        avaliacao INTEGER CHECK(avaliacao BETWEEN 0 AND 5),
        FOREIGN KEY(id_plataforma) REFERENCES Plataforma(id_plataforma),
        FOREIGN KEY(id_genero) REFERENCES Genero(id_genero)
    );

    INSERT OR IGNORE INTO Plataforma VALUES
    (1, 'PC'),
    (2, 'PlayStation'),
    (3, 'Xbox'),
    (4, 'Nintendo Switch');

    INSERT OR IGNORE INTO Genero VALUES
    (1, 'Aventura'),
    (2, 'Simulação'),
    (3, 'RPG'),
    (4, 'Ação'),
    (5, 'Estratégia');
");

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>