<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Atividades</title>
</head>
<body>

<div class="card">
    <h2>📝 Nova Atividade</h2>

    <?php if ($mensagem): ?>
        <div class="alert <?php echo $status_erro ? 'error' : 'success'; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <form action="../Controller/controller1.php" method="POST">
        <input type="text" name="titulo" placeholder="Título da Atividade" required>
        <input type="text" name="disciplina" placeholder="Disciplina (ex: História)" required>
        <input type="date" name="data_entrega" required>
        <textarea name="descricao" placeholder="Breve descrição..."></textarea>
        
        <select name="status_conclusao">
            <option value="Pendente">Pendente</option>
            <option value="Em Andamento">Em Andamento</option>
            <option value="Concluído">Concluído</option>
        </select>

        <button type="submit">Cadastrar Agora</button>
    </form>
</div>

</body>
</html>