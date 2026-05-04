<?php

class Database {
    private $host = "localhost";
    private $db_name = "copa_do_mundo";
    private $user = "root";
    private $password = "alunolab";
    public  $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->user,
                $this->password

            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die ("Erro na conexão: " . $e->getMessage());
        }
        return $this->conn;
    }
}

?>

