<?php
class Database {
    // IMPORTANT: Replace these with YOUR InfinityFree database details
    private $host = "sql303.infinityfree.com";  // Your InfinityFree MySQL server
    private $db_name = "if0_40878211_blood_bank";  // Your database name (with epiz_ prefix)
    private $username = "if0_40878211";  // Your database username
    private $password = "mSFh2LcHOMzh";  // Password you created
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo json_encode([
                'success' => false,
                'message' => 'Connection error: ' . $exception->getMessage()
            ]);
        }
        return $this->conn;
    }
}
?>