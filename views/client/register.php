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
        $check = $conn->prepare("SELECT id FROM customer_accounts WHERE email = :email OR phone = :phone");
        $check->bindParam(':email', $email);
        $check->bindParam(':phone', $phone);
        $check->execute();
        
        if($check->rowCount() > 0) {
            $error = "Email hoặc số điện thoại đã được đăng ký!";
        } else {
            try {
                // BẮT ĐẦU TRANSACTION
                $conn->beginTransaction();
                
                // 1. Thêm vào bảng customer_accounts (tài khoản đăng nhập)
                $hashed_password = md5($password);
                $query1 = "INSERT INTO customer_accounts (fullname, email, phone, password, address) 
                           VALUES (:fullname, :email, :phone, :password, :address)";
                $stmt1 = $conn->prepare($query1);
                $stmt1->bindParam(':fullname', $fullname);
                $stmt1->bindParam(':email', $email);
                $stmt1->bindParam(':phone', $phone);
                $stmt1->bindParam(':password', $hashed_password);
                $stmt1->bindParam(':address', $address);
                $stmt1->execute();
                
                $customer_account_id = $conn->lastInsertId();
                
                // 2. KIỂM TRA xem khách hàng đã có trong bảng customers chưa (theo số điện thoại)
                $checkCustomer = $conn->prepare("SELECT id FROM customers WHERE phone = :phone");
                $checkCustomer->bindParam(':phone', $phone);
                $checkCustomer->execute();
                
                if($checkCustomer->rowCount() == 0) {
                    // 3. Thêm vào bảng customers (danh sách khách hàng)
                    $query2 = "INSERT INTO customers (fullname, phone, email, address, created_at) 
                               VALUES (:fullname, :phone, :email, :address, NOW())";
                    $stmt2 = $conn->prepare($query2);
                    $stmt2->bindParam(':fullname', $fullname);
                    $stmt2->bindParam(':phone', $phone);
                    $stmt2->bindParam(':email', $email);
                    $stmt2->bindParam(':address', $address);
                    $stmt2->execute();
                }
                
                // COMMIT TRANSACTION
                $conn->commit();
                
                $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                // Chuyển hướng về trang đăng nhập sau 2 giây
                header("refresh:2;url=/pin_ha_noi/views/client/customer_login.php");
                
            } catch(Exception $e) {
                // ROLLBACK nếu có lỗi
                $conn->rollBack();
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
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 0;
        }
        .register-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .btn-register {
            background: linear-gradient(135deg, #0099FF 0%, #0077CC 100%);
            border: none;
            padding: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-box">
            <h3 class="text-center mb-4">Đăng ký tài khoản</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Họ tên</label>
                    <input type="text" name="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Xác nhận mật khẩu</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Địa chỉ</label>
                    <textarea name="address" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-register">Đăng ký</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="customer_login.php">Đã có tài khoản? Đăng nhập</a>
                <br>
                <a href="/pin_ha_noi/index.php" class="text-muted">← Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>