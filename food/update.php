<?php
require 'config.php';

if (isset($_POST['update'])) {
    $order_id = $_POST['order_id'];
    $customer_id = $_POST['customer_id'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $order_date = $_POST['order_date'];

    $pdo->beginTransaction();
    
    try {
        $stmt = $pdo->prepare("UPDATE Orders SET customer_id = ?, item_id = ?, quantity = ?, order_date = ? WHERE order_id = ?");
        $stmt->execute([$customer_id, $item_id, $quantity, $order_date, $order_id]);
        
        $pdo->commit();
        header("Location: restaurant.php");
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>