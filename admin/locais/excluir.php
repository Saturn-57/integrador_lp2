<?php
include('../../config/conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Local WHERE id_local = ?");
    $stmt->execute([$id]);
}

header("Location: listar.php");
exit;
?>
