<?php
class Selecao {
    private $conn;
    private $table = "selecoes";

    public function __construct($db){
        $this->conn = $db;
    }

    //Create
    public function salvar($dados){ //create: adicionar e salvar novas seleções
        $query = "INSERT INTO " . $this->table. "(bandeira, nome, grupo, titulos, criado_em) VALUES (:bandeira, :nome, :grupo, :titulos, :criado_em)";
        $stmt = $this->conn->prepare($query);

        //Blindar SQL
        $stmt->debugDumpParams();

        $stmt->bindParam(':bandeira', $dados['bandeira']);
        $stmt -> bindParam(':nome', $dados['nome']);
        $stmt -> bindParam(':grupo', $dados['grupo']);
        $stmt -> bindParam(':titulos', $dados['titulos']);
        $stmt -> bindParam(':criado_em', $dados['criado_em']);

        return $stmt->execute();

    }

    //Read
    public function buscarSelecoes(){ //read: ler e buscar todas as seleções disponíveis
        $query = "SELECT * FROM " . $this->table . " ORDER BY id ASC";
        $stmt = $this->conn->prepare($query); //prepara a consulta SQL
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    //Read
    public function buscarSelecoesPorId($id) {
        if (empty($id) || !is_numeric($id)) return false;
        
        // HARDCODE para teste (elimina concatenação)
        $query = "SELECT * FROM selecoes WHERE id = ? LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(1, (int)$id, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    
    
}
    //Update
    public function atualizarDados($dados){
        $query = "UPDATE " . $this->table . "
            SET nome =:nome, grupo =:grupo, titulos =:titulos, criado_em =:criado_em
            WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        //Blindar SQL
        $stmt -> bindParam(':nome', $dados['nome']);
        $stmt -> bindParam(':grupo', $dados['grupo']);
        $stmt -> bindParam(':titulos', $dados['titulos']);
        $stmt -> bindParam(':criado_em', $dados['criado_em']);
        $stmt -> bindParam(':id', $dados['id']);
        return $stmt->execute();
    }


    public function deletar($id){
        $query = "DELETE FROM " . $this->table . " WHERE id= ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();

    }

    public function dashboardResumo() {
        $sql = "SELECT 
                    COUNT(*) as total_selecoes,
                    SUM(titulos) as total_titulos
                FROM selecoes";
    
        return $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
    }
    
    public function titulosPorGrupo() {
        $sql = "SELECT grupo, SUM(titulos) as total
                FROM selecoes
                GROUP BY grupo
                ORDER BY grupo";
    
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function filtrarPorGrupo($grupo) {
        $sql = "SELECT * FROM selecoes WHERE grupo = :grupo";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':grupo', $grupo);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>