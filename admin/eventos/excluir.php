<?php
include('../../config/conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Evento WHERE id_evento = ?");
    $stmt->execute([$id]);
}

header("Location: listar.php");
exit;
?>
