<?php

include 'db_connect.php';

$sql = "SELECT * FROM products ORDER BY created_at DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

echo "

<div class='col-md-3'>

    <div class='product-card'>

        <img
src='uploads/{$row["image"]}'
style='width:100%; height:220px; object-fit:cover;'>

        <div class='product-info'>

            <h5>{$row['product_name']}</h5>

            <p class='price'>
                R{$row['price']}
            </p>

            <p>
                <i class='bi bi-geo-alt-fill'></i>
                {$row['location']}
            </p>

           <a
            href='product-details.php?id={$row["product_id"]}'
            class='btn btn-warning w-100'>
                View Product
            </a>

        </div>

    </div>

</div>

";

}

$conn->close();

?>