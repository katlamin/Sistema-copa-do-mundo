<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleções da Copa do Mundo 2026</title><style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        a { text-decoration: none; margin-right: 8px; }
        .btn { padding: 8px 12px; background: #007bff; color: white; border-radius: 4px; }
        .btn-danger { background: #dc3545; }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <h1>Jogadores Inscritos </h1>

        <p>
            
            <a href="index.php">Ir para a lista </a>
            <a href="index.php?action=criar_jogadores"class="btn btn-danger" enctype="multipart/form-data">Adicionar Jogador</a>

        </p>   

    <div class="tabela">
        <table border="1">
                <thead>
                    <tr>
                        <th>Seleção</th>
                        <th>Jogador</th>
                        <th>Posição</th>
                        <th>Nº da Camisa</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php foreach($jogadores as $jogador) : ?>
                        <tr>
                            <td><?= htmlspecialchars($jogador['selecao_nome']) ?></td>
                            <td><?= htmlspecialchars($jogador['nome']) ?> </td>
                            <td><?= htmlspecialchars($jogador['posicao']) ?> </td>
                            <td><?= $jogador['numero_da_camisa'] ?> </td>
                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
        </table>

    </div>

    
    
</body>
</html>