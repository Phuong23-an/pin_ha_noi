<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Kiểm tra Database</h2>";

require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

if($conn) {
    echo "<p style='color:green'>✓ Kết nối database thành công!</p>";
    
    // Kiểm tra bảng orders
    $result = $conn->query("SHOW TABLES LIKE 'orders'");
    if($result->rowCount() > 0) {
        echo "<p style='color:green'>✓ Bảng orders tồn tại</p>";
        
        // Kiểm tra cấu trúc bảng orders
        $columns = $conn->query("DESCRIBE orders");
        echo "<h3>Cấu trúc bảng orders:</h3>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        while($col = $columns->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$col['Field']}</td>";
            echo "<td>{$col['Type']}</td>";
            echo "<td>{$col['Null']}</td>";
            echo "<td>{$col['Key']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red'>✗ Bảng orders KHÔNG tồn tại! Cần tạo database.</p>";
    }
    
    // Kiểm tra bảng order_details
    $result = $conn->query("SHOW TABLES LIKE 'order_details'");
    if($result->rowCount() > 0) {
        echo "<p style='color:green'>✓ Bảng order_details tồn tại</p>";
    } else {
        echo "<p style='color:red'>✗ Bảng order_details KHÔNG tồn tại!</p>";
    }
    
} else {
    echo "<p style='color:red'>✗ Kết nối database thất bại!</p>";
}
?>