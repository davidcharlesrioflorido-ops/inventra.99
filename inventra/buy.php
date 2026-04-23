<?php
include 'config.php';

$product_id = (int) $_POST['product_id'];
$name = trim($_POST['name']);
$address = trim($_POST['address']);
$contact = trim($_POST['contact']);
$qty = (int) $_POST['quantity'];

if ($qty <= 0) {
    die("Invalid quantity");
}

$conn->begin_transaction();

try {

    // LOCK PRODUCT
    $product = $conn->query("
        SELECT quantity 
        FROM products 
        WHERE id = $product_id 
        FOR UPDATE
    ")->fetch_assoc();

    if (!$product) {
        throw new Exception("Product not found");
    }

    if ($product['quantity'] < $qty) {
        throw new Exception("Not enough stock");
    }

    // ESCAPE INPUT
    $name = mysqli_real_escape_string($conn, $name);
    $address = mysqli_real_escape_string($conn, $address);
    $contact = mysqli_real_escape_string($conn, $contact);

    // CUSTOMER
    $customer = $conn->query("
        SELECT id FROM customers 
        WHERE name = '$name'
        LIMIT 1
    ")->fetch_assoc();

    if ($customer) {
        $customer_id = $customer['id'];
    } else {
        $conn->query("
            INSERT INTO customers(name, address, contact)
            VALUES('$name', '$address', '$contact')
        ");
        $customer_id = $conn->insert_id;
    }

    // ORDER
    $conn->query("
        INSERT INTO orders(product_id, customer_id, quantity, created_at)
        VALUES ($product_id, $customer_id, $qty, NOW())
    ");

    // UPDATE STOCK
    $conn->query("
        UPDATE products 
        SET quantity = quantity - $qty
        WHERE id = $product_id
    ");

    $conn->commit();

    header("Location: webproducts.php?success=1");
    exit;

} catch (Exception $e) {

    $conn->rollback();
    die("Error: " . $e->getMessage());
}
?>