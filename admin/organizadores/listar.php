<?php include('../../config/conexao.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/estilo.css">
<title>Organizadores - Lista</title>
</head>
<body>
<div class="container">
    <h1>Lista de Organizadores</h1>
    <a href="cadastrar.php"><button>Novo Organizador</button></a>
    <a href="../index.php"><button>Voltar</button></a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php
        $sql = $conn->query("SELECT * FROM Organizador ORDER BY id_organizador DESC");
        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['id_organizador']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['telefone']}</td>
                    <td>
                        <a href='editar.php?id={$row['id_organizador']}'>Editar</a> |
                        <a href='excluir.php?id={$row['id_organizador']}' onclick=\"return confirm('Tem certeza que deseja excluir este organizador?');\">Excluir</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
