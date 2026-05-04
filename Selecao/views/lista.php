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
        <h1>Seleções Registradas</h1>
   
    <p> 
        <a href="index.php?action=novo"> + Cadastrar Nova Seleção</a>
    </p>
    <div class="tabela">
        <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bandeira</th>
                        <th>Seleção</th>
                        <th>Grupo</th>
                        <th>Títulos</th>
                        <th>Data de Cadastro </th>
                        <th>Ações</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php foreach($times as $time) : ?>
                        <tr>
                       
                        <td><?= htmlspecialchars($time['id']) ?> </td>
                        <td>
                            <?php if ($time['bandeira']): ?>
                                <img src="<?= htmlspecialchars($time['bandeira']) ?>" 
                                    alt="<?= htmlspecialchars($time['nome']) ?>" 
                                    width="40" height="25" style="border-radius: 3px;">
                            <?php else: ?>
                                🇺🇳
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($time['nome']) ?> </td>
                        <td><?= htmlspecialchars($time['grupo']) ?> </td>
                        <td><?= $time['titulos'] ?> </td>
                        <td><?= date('d/m/Y H:i', strtotime($time['criado_em'])) ?> </td>
                            

                            <td>
                                <a href="index.php?action=editar&id=<?= $time['id'] ?>" class="btn">Editar</a>
                                <a href="index.php?action=deletar&id=<?= $time['id'] ?>" 
                                class="btn btn-danger" 
                                onclick="return confirm('Excluir <?= htmlspecialchars($time['nome']) ?>?')">Deletar</a>
                                <a href="index.php?action=jogadores&id=<?php echo $time['id']; ?>" class="btn btn-sm btn-success">Ver Elenco</a>
                                
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
        </table>

    </div>
   
    
</body>
</html>