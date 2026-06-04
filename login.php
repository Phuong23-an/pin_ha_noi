<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu đã đăng nhập rồi thì chuyển hướng
if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    header("Location: /pin_ha_noi/index.php");
    exit();
}
if(isset($_SESSION['user_id']) && isset($_SESSION['login_type'])) {
    if($_SESSION['login_type'] == 'admin') {
        header("Location: index.php?controller=dashboard&action=index");
    } else {
        header("Location: index.php");
    }
    exit();
}

require_once 'config/database.php';

$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    
    $database = new Database();
    $conn = $database->getConnection();
    
    // Kiểm tra trong bảng users (admin/staff/client)
    $query = "SELECT * FROM users WHERE (username = :username OR email = :username OR phone = :username) AND password = :password";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user['role'] == 'admin' || $user['role'] == 'staff') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_type'] = 'admin';
            
            header("Location: index.php?controller=dashboard&action=index");
            exit();
        } elseif ($user['role'] == 'client') {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $user['id'];
            $_SESSION['customer_name'] = $user['fullname'];
            $_SESSION['customer_email'] = $user['email'];
            $_SESSION['customer_phone'] = $user['phone'];
            $_SESSION['login_type'] = 'customer';
            $_SESSION['role'] = 'client';
            
            if($redirect == 'checkout') {
                header("Location: /pin_ha_noi/checkout.php");
            } else {
                header("Location: /pin_ha_noi/index.php");
            }
            exit();
        }
    }
    
    // Đã loại bỏ kiểm tra bảng customers cũ
    
    $error = "Sai tên đăng nhập hoặc mật khẩu!";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Pin Hà Nội</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/pin_ha_noi/assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <i class="fas fa-battery-full"></i>
                <h3>Pin Hà Nội</h3>
                <p>Đăng nhập tài khoản của bạn</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-user"></i> Tên đăng nhập
                    </label>
                    <input type="text" name="username" class="form-control" placeholder="Nhập tên đăng nhập" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Mật khẩu
                    </label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login">
                    <i class="fas fa-sign-in-alt"></i> Đăng nhập
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="/pin_ha_noi/views/client/register.php<?php echo $redirect ? '?redirect=' . urlencode($redirect) : ''; ?>" class="text-decoration-none">Chưa có tài khoản? Đăng ký</a>
                <br>
                <a href="/pin_ha_noi/index.php" class="text-muted small">← Về trang chủ</a>
            </div>
            
        </div>
    </div>
</body>
</html>