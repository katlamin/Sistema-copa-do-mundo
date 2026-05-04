<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Seleções de Futebol- Copa do Mundo </title>   
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar Jogador - Copa 2026</h1>
        <form method="POST" action="index.php?action=salvar_jogador" enctype="multipart/form-data">
            <p>
                <label>Nome do Jogador:</label>
                <input type="text" name="nome" required>
            </p>

            <p>
                <label>Número da Camisa: </label>
                <input type="number" name="numero_da_camisa" min="0"  max="100" required>
            </p>

            <p>
                    <label>Posição</label>
                    <select name="posicao" class="form-control">
                        <option value="Goleiro">Goleiro</option>
                        <option value="Zagueiro">Zagueiro</option>
                        <option value="Lateral">Lateral</option>
                        <option value="Volante">Volante</option>
                        <option value="Meia">Meia</option>
                        <option value="Atacante">Atacante</option>
                        <option value="Ponta">Ponta</option>
                        <option value="Centroavante">Centroavante</option>
                    </select>
            </p>

            <p>
                <label>Seleção:</label>
                <select name="selecao_id" required>
                    <option value="">Selecione</option>
                    <?php foreach ($listaSelecoes as $selecao): ?>
                        <option value="<?= $selecao['id'] ?>">
                            <?= htmlspecialchars($selecao['nome']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>

           
    
            <button type="submit" class="btn btn-primary w-100">Registrar Jogador</button>
            <a href="index.php?action=jogadores">Voltar</a>

        </form>



<script src="main.js"></script>

</body>
</html>