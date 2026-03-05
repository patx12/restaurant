<?php
$stmt = $pdo->query("SELECT * FROM Customers");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM MenuItems");
$menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("
    SELECT o.*, c.first_name, c.last_name, m.dish_name, m.price 
    FROM Orders o
    JOIN Customers c ON o.customer_id = c.customer_id
    JOIN MenuItems m ON o.item_id = m.item_id
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>