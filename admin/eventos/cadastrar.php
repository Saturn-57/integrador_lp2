<?php
include('../../config/conexao.php');

// Carregar Locais e Organizadores
$locais = $conn->query("SELECT * FROM Local")->fetchAll(PDO::FETCH_ASSOC);
$organizadores = $conn->query("SELECT * FROM Organizador")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome_evento'];
    $data = $_POST['data_evento'];
    $id_local = $_POST['id_local'];
    $id_organizador = $_POST['id_organizador'];

    $stmt = $conn->prepare("INSERT INTO Evento (nome_evento, data_evento, id_local, id_organizador) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $data, $id_local, $id_organizador]);

    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/estilo.css">
<title>Cadastrar Evento</title>
</head>
<body>
<div class="container">
    <h1>Cadastrar Evento</h1>
    <form method="POST">
        <label>Nome do Evento:</label><br>
        <input type="text" name="nome_evento" required><br><br>

        <label>Data do Evento:</label><br>
        <input type="datetime-local" name="data_evento" required><br><br>

        <label>Local:</label><br>
        <select name="id_local" required>
            <option value="">Selecione um local</option>
            <?php foreach($locais as $l): ?>
                <option value="<?= $l['id_local'] ?>"><?= htmlspecialchars($l['nome_local']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Organizador:</label><br>
        <select name="id_organizador" required>
            <option value="">Selecione um organizador</option>
            <?php foreach($organizadores as $o): ?>
                <option value="<?= $o['id_organizador'] ?>"><?= htmlspecialchars($o['nome']) ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="submit" value="Salvar">
        <a href="listar.php"><button type="button">Cancelar</button></a>
    </form>
</div>
</body>
</html>
