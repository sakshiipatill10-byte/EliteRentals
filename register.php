<?php
include "connection.php";
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkEmailQuery = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "User already exists!";
    } else {
        $userId = 'ID' . rand(1000, 9999); // Automatically generate user_id
        $insertQuery = "INSERT INTO users (user_id, full_name, phone, email, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("sssss", $userId, $fullName, $phone, $email, $password);
        $stmt->execute();

        $_SESSION['user_id'] = $userId;
        $_SESSION['is_logged_in'] = 1;

        echo "Registration successful!";
        echo "<script>window.location='tenant/dashboard.php'</script>";
    }

    $stmt->close();
}
$conn->close();
?>
