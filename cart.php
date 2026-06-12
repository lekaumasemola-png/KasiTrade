<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.html");
    exit();

}

include 'php/db_connect.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.cart_id,
               products.product_name,
               products.price,
               products.image
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.product_id
        WHERE cart.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Your Cart</h2>

    <table class="table table-bordered">

        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
        </tr>

        <?php
        $total = 0;
        ?>

        <?php while($row = $result->fetch_assoc()) { ?>

        <tr>

            <td>
                <img
                    src="uploads/<?php echo $row['image']; ?>"
                    width="100">
            </td>

            <td>
                <?php echo $row['product_name']; ?>
            </td>

            <td>
                R<?php echo $row['price']; ?>
            </td>

            <?php
            $total += $row['price'];
            ?>

        </tr>

        <?php } ?>

    </table>

    <h3 class="mt-3">
    Total: R<?php echo number_format($total, 2); ?>
        </h3>

        <a href="checkout.php" class="btn btn-success">
            Proceed to Checkout
        </a>

</div>

</body>
</html>