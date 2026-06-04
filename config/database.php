<?php
class Database {
    private $host = "localhost";
    private $db_name = "phuongDT";  // Tên database phải đúng
    private $username = "root";        // Tên đăng nhập MySQL
    private $password = "123456";            // Mật khẩu (mặc định XAMPP là rỗng)
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                                  $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>