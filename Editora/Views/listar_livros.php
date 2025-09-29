<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lista de livros</title>
</head>
<body>
    <h1>Lista de livros</h1>

    <table border="1">
        <tr>
            <th>Título</th>
            <th>Sinopse</th>
            <th>Gênero</th>
            <th>Ano</th>
        </tr>
        <?php
        if (!empty($retorno)) {
            foreach ($retorno as $dado) {
                $titulo = isset($dado->titulo) ? $dado->titulo : '';
                $sinopse = isset($dado->sinopse) ? $dado->sinopse : '';
                $genero = isset($dado->genero) ? $dado->genero : '';
                $ano = isset($dado->ano) ? $dado->ano : '';

                echo "<tr>
                        <td>{$titulo}</td>
                        <td>{$sinopse}</td>
                        <td>{$genero}</td>
                        <td>{$ano}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Nenhum livro encontrado.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
