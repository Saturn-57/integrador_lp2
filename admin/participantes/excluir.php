<?php
include('../../config/conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Participante WHERE id_participante = ?");
    $stmt->execute([$id]);
}

header("Location: listar.php");
exit;
?>
