<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="resumo">
        <h1>Resumo das Seleções</h1>
        <p>Total de seleções: <?= $resumo['total_selecoes'] ?></p>
        <p>Total de títulos: <?= $resumo['total_titulos'] ?></p>

    </div>

    <div class="titulos_grupo">

        <h1>Títulos por Grupo</h1>
        <table border="1">
        <tr>
            <th>Grupo</th>
            <th>Títulos</th>
        </tr>

        <?php foreach ($selecaoPorGrupo as $g): ?>
        <tr>
            <td><?= $g['grupo'] ?></td>
            <td><?= $g['total'] ?></td>
        </tr>
        <?php endforeach; ?>
        </table>


    </div>

    <div class="filtro_grupo">
        <?php if (!empty($selecoes)): ?>
            <table border="1">
                <tr>
                    <th>Nome</th>
                    <th>Grupo</th>
                    <th>Títulos</th>
                </tr>

        <?php foreach ($selecoes as $s): ?>
            <tr>
                <td><?= $s['nome'] ?></td>
                <td><?= $s['grupo'] ?></td>
                <td><?= $s['titulos'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

    </div>
    
    
</body>
</html>