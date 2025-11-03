<?php include('../../config/conexao.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/estilo.css">
    <title>Locais - Lista</title>
</head>
<body>
<div class="container">
    <h1>Lista de Locais</h1>
    <a href="cadastrar.php"><button>Novo Local</button></a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Endereço</th>
            <th>Capacidade</th>
            <th>Ações</th>
        </tr>
        <?php
        $sql = $conn->query("SELECT * FROM Local");
        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['id_local']}</td>
                    <td>{$row['nome_local']}</td>
                    <td>{$row['endereco']}</td>
                    <td>{$row['capacidade']}</td>
                    <td>
                        <a href='editar.php?id={$row['id_local']}'>Editar</a> |
                        <a href='excluir.php?id={$row['id_local']}'>Excluir</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
