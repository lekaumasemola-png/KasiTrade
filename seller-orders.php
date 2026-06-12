<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

include 'php/db_connect.php';

$seller_id = $_SESSION['user_id'];

$sql = "SELECT
            orders.order_id,
            products.product_name,
            orders.quantity,
            orders.total_price,
            orders.payment_method,
            orders.order_date
        FROM orders
        INNER JOIN products
        ON orders.product_id = products.product_id
        WHERE products.user_id = ?
        ORDER BY orders.order_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $seller_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

    <title>My Sales</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">My Sales</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>
                <th>Order ID</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Payment Method</th>
                <th>Date</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

                <td><?php echo $row['order_id']; ?></td>

                <td><?php echo $row['product_name']; ?></td>

                <td><?php echo $row['quantity']; ?></td>

                <td>R<?php echo $row['total_price']; ?></td>

                <td><?php echo $row['payment_method']; ?></td>

                <td><?php echo $row['order_date']; ?></td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

    <a href="products.php" class="btn btn-primary">
        Back to Products
    </a>

</div>

</body>
</html>