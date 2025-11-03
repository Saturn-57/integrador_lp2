<?php
include('../../config/conexao.php');

if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id = $_GET['id'];

// Carregar dados atuais
$stmt = $conn->prepare("SELECT * FROM Local WHERE id_local = ?");
$stmt->execute([$id]);
$local = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$local) {
    echo "Local não encontrado.";
    exit;
}

// Atualizar dados
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome_local'];
    $endereco = $_POST['endereco'];
    $capacidade = $_POST['capacidade'];

    $update = $conn->prepare("UPDATE Local SET nome_local=?, endereco=?, capacidade=? WHERE id_local=?");
    $update->execute([$nome, $endereco, $capacidade, $id]);

    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/estilo.css">
<title>Editar Local</title>
</head>
<body>
<div class="container">
    <h1>Editar Local</h1>
    <form method="POST">
        <label>Nome do Local:</label><br>
        <input type="text" name="nome_local" value="<?= htmlspecialchars($local['nome_local']) ?>" required><br><br>

        <label>Endereço:</label><br>
        <input type="text" name="endereco" value="<?= htmlspecialchars($local['endereco']) ?>" required><br><br>

        <label>Capacidade:</label><br>
        <input type="number" name="capacidade" value="<?= htmlspecialchars($local['capacidade']) ?>" required><br><br>

        <input type="submit" value="Atualizar">
        <a href="listar.php"><button type="button">Cancelar</button></a>
    </form>
</div>
</body>
</html>
