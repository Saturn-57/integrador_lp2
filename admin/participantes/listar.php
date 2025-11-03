<?php
include('../../config/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/estilo.css">
<title>Participantes - Lista</title>
</head>
<body>
<div class="container">
    <h1>Lista de Participantes</h1>
    <a href="cadastrar.php"><button>Novo Participante</button></a>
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
        $sql = $conn->query("SELECT * FROM Participante ORDER BY id_participante DESC");
        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['id_participante']}</td>
                    <td>{$row['nome']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['telefone']}</td>
                    <td>
                        <a href='editar.php?id={$row['id_participante']}'>Editar</a> |
                        <a href='excluir.php?id={$row['id_participante']}' onclick=\"return confirm('Deseja realmente excluir?');\">Excluir</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
