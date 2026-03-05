<?php
require 'config.php';

if (isset($_POST['add'])) {
    $customer_id = $_POST['customer_id'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $order_date = $_POST['order_date'];

    $pdo->beginTransaction();
    
    try {
        $stmt = $pdo->prepare("INSERT INTO Orders (customer_id, item_id, order_date, quantity) VALUES (?, ?, ?, ?)");
        $stmt->execute([$customer_id, $item_id, $order_date, $quantity]);
        
        $pdo->commit();
        header("Location: restaurant.php");
        exit;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>