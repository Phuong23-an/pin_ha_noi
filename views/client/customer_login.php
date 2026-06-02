<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu đã đăng nhập thì chuyển về trang chủ
if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    header("Location: /pin_ha_noi/index.php");
    exit();
}

$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../../config/database.php';
    
    $email = trim($_POST['email']);
    $password = md5($_POST['password']);
    
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "SELECT * FROM customer_accounts WHERE (email = :email OR phone = :email) AND password = :password";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['customer_logged_in'] = true;
        $_SESSION['customer_id'] = $customer['id'];
        $_SESSION['customer_name'] = $customer['fullname'];
        $_SESSION['customer_email'] = $customer['email'];
        $_SESSION['customer_phone'] = $customer['phone'];
        
        // Chuyển hướng về trang chủ (đường dẫn tuyệt đối)
        if($redirect == 'checkout') {
            header("Location: /pin_ha_noi/checkout.php");
        } else {
            header("Location: /pin_ha_noi/index.php");
        }
        exit();
    } else {
        $error = "Email/SĐT hoặc mật khẩu không đúng!";
    }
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
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 0;
        }
        .login-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 400px;
            margin: 0 auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .btn-login {
            background: linear-gradient(135deg, #0099FF 0%, #0077CC 100%);
            border: none;
            padding: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h3 class="text-center mb-4">Đăng nhập tài khoản</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Email / Số điện thoại</label>
                    <input type="text" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login">Đăng nhập</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="register.php">Chưa có tài khoản? Đăng ký</a>
                <br>
                <a href="/pin_ha_noi/index.php" class="text-muted">← Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>