<?php
include('../../config/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../../css/estilo.css">
<title>Eventos - Lista</title>
</head>
<body>
<div class="container">
    <h1>Lista de Eventos</h1>
    <a href="cadastrar.php"><button>Novo Evento</button></a>
    <a href="../index.php"><button>Voltar</button></a>
    <table>
        <tr>
            <th>ID</th> 
            <th>Nome</th>
            <th>Data</th>
            <th>Local</th>
            <th>Organizador</th>
            <th>Ações</th>
        </tr>
        <?php
        $sql = $conn->query("
            SELECT e.id_evento, e.nome_evento, e.data_evento, l.nome_local, o.nome AS organizador
            FROM Evento e
            LEFT JOIN Local l ON e.id_local = l.id_local
            LEFT JOIN Organizador o ON e.id_organizador = o.id_organizador
            ORDER BY e.id_evento DESC
        ");
        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>{$row['id_evento']}</td>
                    <td>{$row['nome_evento']}</td>
                    <td>{$row['data_evento']}</td>
                    <td>{$row['nome_local']}</td>
                    <td>{$row['organizador']}</td>
                    <td>
                        <a href='editar.php?id={$row['id_evento']}'>Editar</a> |
                        <a href='excluir.php?id={$row['id_evento']}' onclick=\"return confirm('Tem certeza que deseja excluir este evento?');\">Excluir</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
