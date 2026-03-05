<?php
require 'config.php';

// Get orders
$orders = $pdo->query("
    SELECT o.*, 
           c.first_name, c.last_name, c.phone_number,
           m.dish_name, m.price
    FROM Orders o
    JOIN Customers c ON o.customer_id = c.customer_id
    JOIN MenuItems m ON o.item_id = m.item_id
    ORDER BY o.order_date DESC
")->fetchAll();

// Handle add
if (isset($_POST['add'])) {
    // Insert customer
    $stmt = $pdo->prepare("INSERT INTO Customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['phone_number']]);
    $customer_id = $pdo->lastInsertId();
    
    // Insert menu item
    $stmt = $pdo->prepare("INSERT INTO MenuItems (dish_name, price, category) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['dish_name'], $_POST['price'], $_POST['category']]);
    $item_id = $pdo->lastInsertId();
    
    // Insert order
    $stmt = $pdo->prepare("INSERT INTO Orders (customer_id, item_id, quantity, order_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$customer_id, $item_id, $_POST['quantity'], $_POST['order_date']]);
    
    header("Location: restaurant.php");
    exit;
}

// Handle update
if (isset($_POST['update'])) {
    $order_id = $_POST['order_id'];
    
    // Update customer
    $stmt = $pdo->prepare("UPDATE Customers SET first_name=?, last_name=?, phone_number=? WHERE customer_id=?");
    $stmt->execute([$_POST['first_name'], $_POST['last_name'], $_POST['phone_number'], $_POST['customer_id']]);
    
    // Update menu item
    $stmt = $pdo->prepare("UPDATE MenuItems SET dish_name=?, price=?, category=? WHERE item_id=?");
    $stmt->execute([$_POST['dish_name'], $_POST['price'], $_POST['category'], $_POST['item_id']]);
    
    // Update order
    $stmt = $pdo->prepare("UPDATE Orders SET quantity=?, order_date=? WHERE order_id=?");
    $stmt->execute([$_POST['quantity'], $_POST['order_date'], $order_id]);
    
    header("Location: restaurant.php");
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM Orders WHERE order_id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: restaurant.php");
    exit;
}

// Get edit data
$editOrder = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("
        SELECT o.*, 
               c.customer_id, c.first_name, c.last_name, c.phone_number,
               m.item_id, m.dish_name, m.price, m.category
        FROM Orders o
        JOIN Customers c ON o.customer_id = c.customer_id
        JOIN MenuItems m ON o.item_id = m.item_id
        WHERE o.order_id = ?
    ");
    $stmt->execute([$_GET['edit']]);
    $editOrder = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Orders</title>
</head>
<body>

<h2>Kainan ni Gojo</h2>

<div style="display: flex; gap: 30px;">
    <!-- Form -->
    <div style="width: 300px;">
        <h3><?= $editOrder ? 'Edit Order' : 'Add Order' ?></h3>
        <form method="POST">
            <?php if ($editOrder): ?>
                <input type="hidden" name="order_id" value="<?= $editOrder['order_id'] ?>">
                <input type="hidden" name="customer_id" value="<?= $editOrder['customer_id'] ?>">
                <input type="hidden" name="item_id" value="<?= $editOrder['item_id'] ?>">
            <?php endif; ?>
            
            <h4>Customer Details</h4>
            <input type="text" name="first_name" placeholder="First Name" value="<?= $editOrder ? $editOrder['first_name'] : '' ?>" required><br>
            <input type="text" name="last_name" placeholder="Last Name" value="<?= $editOrder ? $editOrder['last_name'] : '' ?>" required><br>
            
            <h4>Dish Details</h4>
            <input type="text" name="dish_name" placeholder="Dish Name" value="<?= $editOrder ? $editOrder['dish_name'] : '' ?>" required><br>
            <input type="number" step="0.01" name="price" placeholder="Price" value="<?= $editOrder ? $editOrder['price'] : '' ?>" required><br>
            <input type="text" name="category" placeholder="Category" value="<?= $editOrder ? $editOrder['category'] : '' ?>"><br>
            
            <h4>Order Details</h4>
            <input type="number" name="quantity" min="1" value="<?= $editOrder ? $editOrder['quantity'] : 1 ?>" required><br>
            <label>Date (YYYY-MM-DD):</label>
            <input type="text" name="order_date" placeholder="2024-03-15" value="<?= $editOrder ? date('Y-m-d', strtotime($editOrder['order_date'])) : date('Y-m-d') ?>" required><br><br>
            
            <?php if ($editOrder): ?>
                <button type="submit" name="update">Update Order</button>
                <a href="restaurant.php">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add">Add Order</button>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table -->
    <div style="flex:1">
        <h3>Orders</h3>
        <table border="1" cellpadding="8">
            <tr>
                <th>Customer</th>
                <th>Dish</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= $o['first_name'] ?> <?= $o['last_name'] ?></td>
                <td><?= $o['dish_name'] ?></td>
                <td>$<?= $o['price'] ?></td>
                <td><?= $o['quantity'] ?></td>
                <td>$<?= number_format($o['price'] * $o['quantity'], 2) ?></td>
                <td><?= date('M d, Y', strtotime($o['order_date'])) ?></td>
                <td>
                    <a href="?edit=<?= $o['order_id'] ?>">Edit</a> |
                    <a href="?delete=<?= $o['order_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>