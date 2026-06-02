
<?php
session_start();
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $check_email_query = "SELECT * FROM landlords WHERE email = '$email'";
    $result = mysqli_query($conn, $check_email_query);

    if (mysqli_num_rows($result) > 0) {
        echo "This email is already registered.";
    } else {
        $unique_id = "ID" . rand(1000, 9999);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $register_query = "INSERT INTO landlords (full_name, number, email, password, unique_id) 
                           VALUES ('$full_name', '$number', '$email', '$hashed_password', '$unique_id')";

        if (mysqli_query($conn, $register_query)) {
            $_SESSION['landlord_login_status'] = true;
            $_SESSION['landlord_id'] = $unique_id;
            echo "Registration successful! Your unique ID is: $unique_id";
            echo "<script>window.location='landlord/dashboard.php'</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
