<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../Controller/controller2.php" method="post">

        <label for="nome_aluno">Nome do Aluno</label>
        <input type="text" name="nome_aluno" id="nome_aluno">
<br>
        <label for="tipo_ocorrencia">Tipo da Ocorrencia</label>
        <input type="text" name="tipo_ocorrencia" id="tipo_ocorrencia">
<br>
        <label for="descricao">Descrição</label>
        <input type="text" name="descricao" id="descricao">
<br>
        <label for="providencia_tomada">Providencia</label>
        <input type="text" name="providencia_tomada" id="providencia_tomada">
<br>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>

<!-- 'nome_aluno'         => $_POST['nome_aluno'],                                                                                     
        'tipo_ocorrencia'    => $_POST['tipo_ocorrencia'],
        'descricao'          => $_POST['descricao'],
        'providencia_tomada' => $_POST['providencia_tomada'] -->