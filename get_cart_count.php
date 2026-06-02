<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/models/Cart.php';

$count = 0;

if(isset($_SESSION['customer_logged_in']) && $_SESSION['customer_logged_in'] === true) {
    $cartModel = new Cart();
    $count = $cartModel->getTotalItems($_SESSION['customer_id']);
}

echo json_encode(['count' => $count]);
?>