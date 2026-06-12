<?php

session_start();

include 'php/db_connect.php';

$buyer_id = $_SESSION['user_id'];

$payment_method = $_POST['payment_method'];

$sqlCart = "SELECT cart.product_id,
                   cart.quantity,
                   products.price
            FROM cart
            INNER JOIN products
            ON cart.product_id = products.product_id
            WHERE cart.user_id = ?";

$cartStmt = $conn->prepare($sqlCart);
$cartStmt->bind_param("i", $buyer_id);
$cartStmt->execute();

$cartResult = $cartStmt->get_result();

while ($item = $cartResult->fetch_assoc()) {

    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    $total_price = $item['price'] * $quantity;

    $sql = "INSERT INTO orders
    (
        buyer_id,
        product_id,
        quantity,
        total_price,
        payment_method
    )
    VALUES
    (
        ?, ?, ?, ?, ?
    )";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iiids",
        $buyer_id,
        $product_id,
        $quantity,
        $total_price,
        $payment_method
    );

    $stmt->execute();
}

$deleteCart = "DELETE FROM cart WHERE user_id = ?";
$cartStmt = $conn->prepare($deleteCart);
$cartStmt->bind_param("i", $buyer_id);
$cartStmt->execute();

echo "<h2>Order Placed Successfully!</h2>";
echo "<p>Payment Method: " . $payment_method . "</p>";

echo "<br><br>";
echo "<a href='products.php' class='btn btn-primary'>
Continue Shopping
</a>";

$conn->close();

?>