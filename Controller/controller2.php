<?php
require_once 'conexaoBD.php';

$mensagem = "";
$status_erro = false;

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Captura e sanitização dos novos campos
    $dados = [
        'nome_aluno'         => $_POST['nome_aluno'],                                                                                     
        'tipo_ocorrencia'    => $_POST['tipo_ocorrencia'], // Valor do ENUM vindo do <select>
        'descricao'          => $_POST['descricao'],
        'providencia_tomada' => $_POST['providencia_tomada']
    ];

    try {
        // SQL ajustado para a tabela Ocorrencias
        $sql = "INSERT INTO Ocorrencias (nome_aluno, tipo_ocorrencia, descricao, providencia_tomada) 
                VALUES (:nome_aluno, :tipo_ocorrencia, :descricao, :providencia_tomada)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);

        // Se você usar o header Location, a variável $mensagem some (porque a página recarrega).
        // Para a mensagem aparecer na View, você pode passar via GET:
        header("Location: ../View/Inicio.php?sucesso=1");
        exit; // Sempre use exit após um header Location

    } catch (PDOException $e) {
        $status_erro = true;
        $mensagem = "❌ Erro ao salvar no banco: " . $e->getMessage();
        // Se der erro, não redireciona para você conseguir ler o erro na tela
    }
}
?>