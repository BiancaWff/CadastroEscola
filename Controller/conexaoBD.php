<?php

$host    = 'localhost';
$db      = 'Escola';
$user    = 'root';
$pass    = '1234';   
$charset = 'utf8mb4';

$dsn     = "mysql:host=$host;dbname=$db;charset=$charset";

// var_dump($dsn);
// CODIGOS OPCIONAIS PARA O FUTURO DA BIBI
// $options = [
//     PDO::ATTR_ERRMODE             => PDO::ERRMODE_EXCEPTION,  // Lança erros caso algo dê errado
//     PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,        // Retorna os dados como array associativo
//     PDO::ATTR_EMULATE_PREPARES    => false,                   // Desativa emulação para maior segurança
// ];

// CONEXAO DO BANCO COM OPTIONS
// $pdo = new PDO($dsn, $user, $pass, $options);

try {
    $pdo = new PDO($dsn, $user, $pass);
    // echo "Conexão realizada com sucesso!"; // Descomente para testar
} catch (\PDOException $e) {
    // Se der erro, exibe a mensagem
    die("Erro na conexão: " . $e->getMessage());
}

?>