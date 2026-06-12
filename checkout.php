<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Checkout</h2>

    <form action="place_order.php" method="POST">

        <div class="mb-3">

            <label class="form-label">
                Select Payment Method
            </label>

            <select
                name="payment_method"
                class="form-control"
                required>

                <option value="">
                    Choose Payment Method
                </option>

                <option value="Cash on Collection">
                    Cash on Collection
                </option>

                <option value="EFT">
                    EFT / Bank Transfer
                </option>

                <option value="PayFast">
                    PayFast
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="btn btn-success">

            Place Order

        </button>

    </form>

</div>

</body>
</html>