<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seleções – Copa do Mundo 2026</title>   
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Registro Oficial de Seleções – Mundial</h1>
    <form method="POST" action="index.php?action=salvar" enctype="multipart/form-data">
        <p>
            <label>Nome do País / Seleção:</label>
            <input type="text" name="nome" required>
        </p>

        <p>
            <label>Grupo: </label>
            <input type="text" name="grupo" required>
        </p>

        <p>
            <label>Número de Títulos: </label>
            <input type="number" name="titulos" min="0" required>
        </p>

        <p>
            <label>Data de Cadastro: </label>
            <input type="datetime-local" name="criado_em" value="<?= date('Y-m-d\TH:i') ?>">
            
        </p>
        
        <p>
            <label>Bandeira da Seleção: </label>
            <input type="file" name="bandeira" id="selecaoSelect" accept="image/*" required >
            <small>Formatos permitidos: JPG ou PNG (máx. 2MB)</small>
        </p>

        <button type="submit">Salvar Informações </button>
        <a href="index.php">Ver Seleções Cadastradas </a>
        


    </form>


</body>
</html>