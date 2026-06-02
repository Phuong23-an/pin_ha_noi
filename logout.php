<?php
session_start();

// Lưu lại login_type trước khi xóa session
$login_type = isset($_SESSION['login_type']) ? $_SESSION['login_type'] : '';

// Xóa toàn bộ session
session_destroy();

// Redirect về trang phù hợp
if($login_type == 'admin') {
    // Admin logout -> về trang login admin
    header("Location: login.php");
} else {
    // Khách hàng logout -> về trang chủ
    header("Location: index.php");
}
exit();
?>