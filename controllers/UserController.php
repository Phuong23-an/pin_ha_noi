<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__) . '/config/database.php';

class UserController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        $query = "SELECT * FROM users WHERE role != 'client' ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include dirname(__DIR__) . '/views/admin/users.php';
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = md5($_POST['password']);
            $fullname = $_POST['fullname'];
            $role = $_POST['role'];
            
            $query = "INSERT INTO users (username, password, fullname, role) VALUES (:username, :password, :fullname, :role)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':role', $role);
            
            if($stmt->execute()) {
                $_SESSION['success'] = "Thêm nhân viên thành công!";
            } else {
                $_SESSION['error'] = "Có lỗi xảy ra!";
            }
            header("Location: index.php?controller=user&action=index");
            exit();
        }
    }

    public function delete() {
        $id = $_GET['id'];
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if($stmt->execute()) {
            $_SESSION['success'] = "Xóa nhân viên thành công!";
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra!";
        }
        header("Location: index.php?controller=user&action=index");
        exit();
    }
}
?>