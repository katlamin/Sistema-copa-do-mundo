<?php
require_once 'Selecao/models/Selecao.php';
require_once 'Selecao/config/Database.php';


class SelecaoController {
    private $db;
    private $selecoes;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->selecoes = new Selecao($this->db);  
    }

    public function index() {
        $times = $this->selecoes->buscarSelecoes();
        require_once 'Selecao/views/lista.php';  
    }

    public function salvar() {  
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome' => htmlspecialchars(trim($_POST['nome'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo'] ?? ''), ENT_QUOTES, 'UTF-8'),  
                'titulos' => htmlspecialchars(trim($_POST['titulos'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'criado_em' => htmlspecialchars(trim($_POST['criado_em'] ?? date('Y-m-d H:i:s')), ENT_QUOTES, 'UTF-8'),
                'bandeira' => null

            ];

            //Bandeira

            if (isset($_FILES['bandeira']) && $_FILES['bandeira']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'assets/bandeiras/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                
                // Correção: Definir a extensão corretamente
                $file_ext = strtolower(pathinfo($_FILES['bandeira']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_ext, $allowed) && $_FILES['bandeira']['size'] <= 2*1024*1024) {
                    $file_name = uniqid('band_') . '.' . $file_ext;
                    $file_path = $upload_dir . $file_name;
                  
                    if (move_uploaded_file($_FILES['bandeira']['tmp_name'], $file_path)) {
                        $dados['bandeira'] = $file_path;
                    }
                }
            }

            

            if (empty($dados['nome']) || empty($dados['grupo'])) {
                header("Location: index.php?status=erro&msg=Preencha todos os campos!");
                exit;
            }

            if ($this->selecoes->salvar($dados)) {
                header("Location: index.php?status=sucesso");
            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
            }
            exit;
        }
    }

    public function novo() {
        require_once 'Selecao/views/create.php';
    }

    public function editar($id) {
        $time = $this->selecoes->buscarSelecoesPorId($id);
        if ($time) {
            require_once 'Selecao/views/editar.php';
        } else {
            header("Location: index.php?status=erro&msg=Seleção não encontrada");
            exit;
        }    
        
    }

    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id' => (int)($_POST['id'] ?? 0),
                'nome' => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo' => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos' => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em' => htmlspecialchars(trim($_POST['criado_em']), ENT_QUOTES, 'UTF-8')
            ];

            if (empty($dados['nome']) || empty($dados['grupo'])) {  // ← Validação adicionada
                header("Location: index.php?status=erro&msg=Preencha os campos obrigatórios");
                exit;
            }

            if ($this->selecoes->atualizarDados($dados)) {
                header("Location: index.php?status=sucesso&msg=Atualizado!");
                exit;
            } else {
                header("Location: index.php?status=erro&msg=Erro ao atualizar");
                exit;
            }
        }
    }

    public function deletar($id) {
        if (is_numeric($id) && $this->selecoes->deletar($id)) {
            header("Location: index.php?status=sucesso&msg=Excluído!");
        } else {
            header("Location: index.php?status=erro&msg=Erro ao excluir");
        }
        exit;
       
    }
}
?>