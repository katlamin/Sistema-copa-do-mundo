<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Dados da Seleção</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Dados </h1>

    <?php 
    // HELPER safe() - SUBSTITUI htmlspecialchars
    function safe($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
    ?>
    
    <?php if (isset($time) && $time): ?>

    <form method="POST" action="index.php?action=atualizar&id=<?= $time['id'] ?>">
        <input type="hidden" name="id" value="<?= $time['id']?>">

        <p>
            <label>Nome da Seleção: </label>
            <input type="text" name="nome" value="<?= safe($time['nome'])?>" required maxlength="'100">
        </p>

        <p>
            <label>Grupo da Copa: </label>
            <input type="text" name="grupo" value="<?= safe($time['grupo'])?>" required maxlength="10">
        </p>

        <p>
            <label>Títulos Mundiais</label>
            <input type="number" name="titulos" value="<?= safe($time['titulos'])?>" min="0" max="10" required>
        </p>

        <p>
            <label>Criado Em: </label>
            <input type="datetime-local" name="criado_em" value="<?= date('Y-m-d\TH:i', strtotime($time['criado_em'])) ?>">
        </p>

        <button type="submit"> Salvar Alterações </button>
        <a href="index.php"> ⬅️ Voltar à lista</a>
    </form> 
    
    <?php else: ?>
        <p style="color: red;">❌ Seleção não encontrada!</p>
        <a href="index.php">← Voltar à Lista</a>
    <?php endif; ?>

</body>
</html>