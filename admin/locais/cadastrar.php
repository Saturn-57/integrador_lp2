<?php
include('../../config/conexao.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome_local'];
    $endereco = $_POST['endereco'];
    $capacidade = $_POST['capacidade'];

    $stmt = $conn->prepare("INSERT INTO Local (nome_local, endereco, capacidade) VALUES (?, ?, ?)");
    $stmt->execute([$nome, $endereco, $capacidade]);
    header("Location: listar.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/estilo.css">
    <title>Cadastrar Local</title>
</head>
<body>
<div class="container">
    <h1>Novo Local</h1>
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome_local" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" required><br><br>

        <label>Capacidade:</label><br>
        <input type="number" name="capacidade" required><br><br>

        <input type="submit" value="Salvar">
    </form>
</div>
</body>
</html>
