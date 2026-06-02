<?php
session_start();

if(!isset($_SESSION['order_success'])) {
    header("Location: index.php");
    exit();
}

$order_id = $_SESSION['order_success'];
unset($_SESSION['order_success']);

// Chuyển hướng sang file trong views/client để hiển thị giao diện
header("Location: views/client/order_success.php?order_id=" . $order_id);
exit();
?>