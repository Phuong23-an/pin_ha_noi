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
$success = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/../../config/database.php';
    
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address = trim($_POST['address']);
    
    if(empty($fullname) || empty($email) || empty($phone) || empty($password)) {
        $error = "Vui lòng điền đầy đủ thông tin!";
    } elseif($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } elseif(strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } else {
        $database = new Database();
        $conn = $database->getConnection();
        
        // Kiểm tra email hoặc phone đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email OR phone = :phone");
        $check->bindParam(':email', $email);
        $check->bindParam(':phone', $phone);
        $check->execute();
        
        if($check->rowCount() > 0) {
            $error = "Email hoặc số điện thoại đã được đăng ký!";
        } else {
            try {
                // 1. Thêm vào bảng users (tài khoản đăng nhập)
                $hashed_password = md5($password);
                $query1 = "INSERT INTO users (username, password, fullname, role, email, phone, address) 
                           VALUES (:username, :password, :fullname, 'client', :email, :phone, :address)";
                $stmt1 = $conn->prepare($query1);
                $stmt1->bindParam(':username', $email);
                $stmt1->bindParam(':password', $hashed_password);
                $stmt1->bindParam(':fullname', $fullname);
                $stmt1->bindParam(':email', $email);
                $stmt1->bindParam(':phone', $phone);
                $stmt1->bindParam(':address', $address);
                $stmt1->execute();
                
                $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                // Chuyển hướng về trang đăng nhập sau 2 giây
                header("refresh:2;url=/pin_ha_noi/login.php" . ($redirect ? "?redirect=" . urlencode($redirect) : ""));
                
            } catch(Exception $e) {
                $error = "Đăng ký thất bại: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Pin Hà Nội</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/pin_ha_noi/assets/css/login.css">
</head>
<body>
    <div class="login-container my-5">
        <div class="login-box">
            <div class="login-header">
                <i class="fas fa-user-plus"></i>
                <h3>Pin Hà Nội</h3>
                <p>Đăng ký tài khoản mới</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user"></i> Họ tên</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Nhập họ và tên" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Nhập địa chỉ email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-phone"></i> Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-lock"></i> Mật khẩu</label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-shield-alt"></i> Xác nhận mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-map-marker-alt"></i> Địa chỉ</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Nhập địa chỉ giao hàng mặc định"></textarea>
                </div>
                <button type="submit" class="btn-register w-100"><i class="fas fa-user-plus me-2"></i>Đăng ký</button>
            </form>
            
            <div class="text-center mt-4">
                <a href="/pin_ha_noi/login.php<?php echo $redirect ? '?redirect=' . urlencode($redirect) : ''; ?>" class="text-decoration-none">Đã có tài khoản? Đăng nhập</a>
                <br>
                <a href="/pin_ha_noi/index.php" class="text-muted small">← Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>