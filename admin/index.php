<?php
// Inclui a conexão (caso precise usar algo do banco aqui)
include('../config/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../css/estilo.css">
<title>Painel Administrativo</title>
</head>
<body>
<div class="container">
    <h1>Painel Administrativo</h1>

    <nav>
        <ul>
            <li><a href="locais/listar.php">Locais</a></li>
            <li><a href="organizadores/listar.php">Organizadores</a></li>
            <li><a href="eventos/listar.php">Eventos</a></li>
            <li><a href="participantes/listar.php">Participantes</a></li>
            <li><a href="ingressos/listar.php">Ingressos</a></li>
        </ul>
    </nav>
</div>
</body>
</html>
