<?php
$conn = new mysqli("localhost", "root", "Senai@118");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$sql = "
CREATE DATABASE IF NOT EXISTS gamedex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gamedex;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO usuarios (usuario, senha) VALUES ('leila', 'eduardo');

CREATE TABLE IF NOT EXISTS desenvolvedoras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    pais VARCHAR(100) NOT NULL,
    porte VARCHAR(50) NOT NULL,
    logo VARCHAR(255) NOT NULL DEFAULT '',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    genero VARCHAR(100) NOT NULL,
    desenvolvedora_id INT NOT NULL,
    plataforma VARCHAR(100) NOT NULL,
    trailer VARCHAR(255) NOT NULL DEFAULT '',
    sinopse TEXT,
    capa VARCHAR(255) NOT NULL DEFAULT '',
    FOREIGN KEY (desenvolvedora_id) REFERENCES desenvolvedoras(id) ON DELETE CASCADE
);
";

if ($conn->multi_query($sql)) {
    echo "Banco 'gamedex' e tabelas criados com sucesso!";
} else {
    echo "Erro ao criar banco: " . $conn->error;
}
?>