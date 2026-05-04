<?php
class Jogador {
    private $conn;
    private $table = "jogadores";

    public function __construct($db){
        $this->conn = $db;
    }

    // CREATE
    public function salvar($player){ 
        $query = "INSERT INTO " . $this->table . "(nome, posicao, numero_da_camisa, selecao_id) VALUES (:nome, :posicao, :numero_da_camisa, :selecao_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nome', $player['nome']);
        $stmt->bindParam(':posicao', $player['posicao']);
        $stmt->bindParam(':numero_da_camisa', $player['numero_da_camisa']);
        $stmt->bindParam(':selecao_id', $player['selecao_id']);
        return $stmt->execute();
    }

    // READ ALL
    public function buscarJogadores() {
        // 1. No SELECT, usamos j.nome para pegar o nome do jogador
        // 2. Usamos j.* para pegar todos os campos do jogador e s.nome para o nome da seleção
        $query = "SELECT j.*, s.nome as selecao_nome 
                  FROM " . $this->table . " j 
                  LEFT JOIN selecoes s ON j.selecao_id = s.id 
                  ORDER BY j.nome ASC";
    
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ BY ID
    public function buscarPorId($id) {
        if (empty($id) || !is_numeric($id)) return false;
        $query = "SELECT * FROM " . $this->table . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(1, (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    }

    // UPDATE
    public function atualizar($dados){
        $query = "UPDATE " . $this->table . " SET 
                  nome = :nome, posicao = :posicao, numero_da_camisa = :numero_da_camisa, selecao_id = :selecao_id
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':posicao', $dados['posicao']);
        $stmt->bindParam(':numero_da_camisa', $dados['numero_da_camisa']);  
        $stmt->bindParam(':selecao_id', $dados['selecao_id']);              
        $stmt->bindParam(':id', $dados['id']);
        return $stmt->execute();
    }

    // DELETE
    public function deletar($id){
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>