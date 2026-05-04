<?php
require_once 'Selecao/models/Jogador.php';  // ← Corrigido: era './models/Jogador.php' mas classe errada
require_once 'Selecao/config/Database.php';

class JogadorController {  // ← Corrigido: era SelecaoController
    private $db;
    private $jogador;  // ← Corrigido: era $selecoes

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->jogador = new Jogador($this->db);  // ← Corrigido
    }

    public function index() {
        $jogadores = $this->jogador->buscarJogadores();  // ← Corrigido
        require_once 'Selecao/views/lista_jogadores.php';  // Ajuste path se necessário
    }

    public function salvar_jogador() {  // ← Nome padronizado
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $player = [  // ← Usar $player consistente
                'nome' => htmlspecialchars(trim($_POST['nome'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'posicao' => htmlspecialchars(trim($_POST['posicao'] ?? ''), ENT_QUOTES, 'UTF-8'), 
                'numero_da_camisa' => htmlspecialchars(trim($_POST['numero_da_camisa'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'selecao_id' => (int)($_POST['selecao_id'] ?? 0)  // ← INT para FK
            ];

            if (empty($player['nome']) || empty($player['posicao']) || empty($player['selecao_id'])) {
                header("Location: index.php?status=erro&msg=Preencha todos os campos!");
                exit;
            }

            if ($this->jogador->salvar($player)) {  // ← Método correto
                header("Location: index.php?action=jogadores&status=sucesso");  // Ajuste rota
            } else {
                header("Location: index.php?action=jogadores&status=erro&msg=Erro ao salvar");
            }
            exit;
        }
    }

  

    public function novo() {
        // 1. Instanciar a model de Seleção para listar no formulário
        require_once 'Selecao/models/Selecao.php';
        $selecaoModel = new Selecao($this->db);
        $listaSelecoes = $selecaoModel->buscarSelecoes(); 

        // 2. Passar a lista para a view
        require_once 'Selecao/views/jogadores_create.php';
    }

    public function editar($id) {
        $jogador = $this->jogador->buscarPorId($id);  // ← Método correto
        if ($jogador) {
            require_once 'Selecao/models/Jogador.php';
            $jogadorModel = new Jogador($this->db);
            $elenco = $jogadorModel->buscarJogadores();
            require_once 'Selecao/views/editar.php';
        } else {
            header("Location: index.php?action=jogadores&status=erro&msg=Jogador não encontrado");
            exit;
        }    
    }

    public function atualizar() {  // ← Nome padronizado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id' => (int)($_POST['id'] ?? 0),
                'nome' => htmlspecialchars(trim($_POST['nome'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'posicao' => htmlspecialchars(trim($_POST['posicao'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'numero_da_camisa' => htmlspecialchars(trim($_POST['numero_da_camisa'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'selecao_id' => (int)($_POST['selecao_id'] ?? 0)
            ];

            if (empty($dados['nome']) || empty($dados['posicao'])) {
                header("Location: index.php?action=jogadores&status=erro&msg=Preencha os campos obrigatórios");
                exit;
            }

            if ($this->jogador->atualizar($dados)) {  // ← Método correto
                header("Location: index.php?action=jogadores&status=sucesso&msg=Atualizado!");
                exit;
            } else {
                header("Location: index.php?action=jogadores&status=erro&msg=Erro ao atualizar");
                exit;
            }
        }
    }

    public function deletar($id) {
        if (is_numeric($id) && $this->jogador->deletar($id)) {  // ← Objeto correto
            header("Location: index.php?action=jogadores&status=sucesso&msg=Excluído!");
        } else {
            header("Location: index.php?action=jogadores&status=erro&msg=Erro ao excluir");
        }
        exit;
    }
}
?>