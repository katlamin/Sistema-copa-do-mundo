<?php
require_once 'Selecao/controllers/SelecaoController.php';
require_once 'Selecao/controllers/JogadorController.php'; // Novo controller
require_once 'Selecao/config/Database.php';
require_once 'Selecao/models/Selecao.php';

ini_set('upload_max_filesize', '5M');
ini_set('post_max_size', '10M');
ini_set('max_execution_time', 300);

// 1. Defina as variáveis de controle LOGO NO INÍCIO
$action = $_GET['action'] ?? 'index'; 
$id = $_GET['id'] ?? null;

$app = new SelecaoController();
$jogadorApp = new JogadorController(); // Instância para jogadores

// 2. Lógica de Roteamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificamos qual ação de salvamento disparar
    switch ($action) {
        case 'atualizar':
            $app->atualizarDados();
            break;
        case 'salvar_jogador':
            $jogadorApp->salvar_jogador();
            break;
        default:
            $app->salvar();
            break;
    }
} else {
    // Ações via GET (navegação)
    switch ($action) {
        case 'novo':
            $app->novo();
            break;
        case 'editar':
            $app->editar($id);
            break;
        case 'deletar':
            $app->deletar($id);
            break;
        case 'jogadores': // Rota para listar todos os jogadores
            $jogadorApp->index();
            break;
        case 'criar_jogadores': // Rota para o formulário de novo jogador
            $jogadorApp->novo($id);
            break;
        case 'index':
        default:
            $app->index();  
            break;
    }
}