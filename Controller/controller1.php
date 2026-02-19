<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conexaoBD.php';



$mensagem = "";
$status_erro = false;

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Captura e sanitização básica
    $dados = [
        'titulo'         => filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS),
        'descricao'      => filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS),
        'disciplina'     => filter_input(INPUT_POST, 'disciplina', FILTER_SANITIZE_SPECIAL_CHARS),
        'data_entrega'   => $_POST['data_entrega'],
        'status_conclusao' => $_POST['status_conclusao']
    ];

    try {
        $sql = "INSERT INTO Atividades (titulo, descricao, disciplina, data_entrega, status_conclusao) 
                VALUES (:titulo, :descricao, :disciplina, :data_entrega, :status_conclusao)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);

        $mensagem = "✅ Atividade cadastrada com sucesso!";

        // Ao final do processamento, o Controller "chama" a View
        header("Location: ../View/Inicio.php");
    } catch (PDOException $e) {
        $status_erro = true;
        $mensagem = "❌ Erro ao salvar no banco: " . $e->getMessage();
    }
}


