<?php
include('../../config/conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Organizador WHERE id_organizador = ?");
    $stmt->execute([$id]);
}

header("Location: listar.php");
exit;
?>
