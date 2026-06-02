<?php
include('../connection.php');

if (isset($_GET['property_id'])) {
    $property_id = $_GET['property_id'];

    $query = "SELECT u.full_name, u.email, u.phone
              FROM users u
              JOIN rental_properties rp ON u.user_id = rp.rental
              WHERE rp.property_id = '$property_id'";

    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'No data found for this property']);
    }
} else {
    echo json_encode(['error' => 'Property ID is missing']);
}
?>
