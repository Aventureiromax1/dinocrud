<?php
// =============================================
//  CONFIGURAÇÃO DO BANCO DE DADOS
//  Altere os valores abaixo conforme seu ambiente
// =============================================
$host    = 'localhost';
$db      = 'dinossauros_db';
$user    = 'root';
$pass    = '';
$charset = 'utf8mb4';

$dsn     = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;color:red;">
        <h2>❌ Erro de Conexão com o Banco de Dados</h2>
        <p>' . $e->getMessage() . '</p>
        <p>Verifique as configurações em <code>db.php</code></p>
    </div>');
}

// Cria o banco de dados se não existir e recria a conexão
try {
    $pdoRoot = new PDO("mysql:host=$host;charset=$charset", $user, $pass, $options);
    $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    unset($pdoRoot);
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Silencia erro se já existir
}

// Criação da tabela principal
$pdo->exec("
    CREATE TABLE IF NOT EXISTS dinossauros (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        nome          VARCHAR(255)  NOT NULL,
        periodo       VARCHAR(150)  DEFAULT NULL,
        dieta         VARCHAR(100)  DEFAULT NULL,
        comprimento   VARCHAR(100)  DEFAULT NULL,
        peso          VARCHAR(100)  DEFAULT NULL,
        descricao     TEXT          DEFAULT NULL,
        imagem_url    VARCHAR(1000) DEFAULT NULL,
        tipo_cadastro ENUM('manual','automatico') DEFAULT 'manual',
        criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");
