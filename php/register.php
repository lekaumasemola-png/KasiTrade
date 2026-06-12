<?php


include 'db_connect.php';


include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // Hash password
    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO users
    (full_name, email, phone, password)
    VALUES
    (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $full_name,
        $email,
        $phone,
        $hashed_password
    );

    if($stmt->execute()){

        echo "Registration successful!";

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
}

$conn->close();

?>