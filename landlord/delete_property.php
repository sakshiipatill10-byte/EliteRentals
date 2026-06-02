<?php
session_start();
include('../connection.php');

if (!isset($_SESSION['landlord_login_status']) || $_SESSION['landlord_login_status'] !== true) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $property_id = mysqli_real_escape_string($conn, $_GET['id']);
    $landlord_id = $_SESSION['landlord_id'];

    $check_rent_query = "SELECT * FROM rental_properties WHERE property_id = '$property_id' AND status = 'Rented'";
    $rent_result = mysqli_query($conn, $check_rent_query);

    if (mysqli_num_rows($rent_result) > 0) {
        echo "Error: This property is rented and cannot be deleted.";
    } else {
        $delete_query = "DELETE FROM rental_properties WHERE property_id = '$property_id' AND landlord_id = '$landlord_id'";
        if (mysqli_query($conn, $delete_query)) {
            echo "Property deleted successfully.";
            echo "<script>window.location='dashboard.php'</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

