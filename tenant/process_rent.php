<?php
session_start();
include('../connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user_id = $_SESSION['user_id'];  
    $apartment_id = $_POST['apartment_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $emergency_contact = $_POST['emergency_contact'];
    $preferred_move_in_date = $_POST['preferred_move_in_date'];
    $rent_duration = $_POST['rent_duration'];
    $payment_method = $_POST['payment_method'];
    $amount = $_POST['amount'];


    $payment_details = null;
    if ($payment_method == 'Credit Card') {
        $payment_details = [
            'card_number' => $_POST['credit_card_number'],
            'expiry_date' => $_POST['credit_card_expiry']
        ];
    } elseif ($payment_method == 'Debit Card') {
        $payment_details = [
            'card_number' => $_POST['debit_card_number'],
            'expiry_date' => $_POST['debit_card_expiry']
        ];
    } elseif ($payment_method == 'Net Banking') {
        $payment_details = [
            'account_number' => $_POST['bank_account_number'],
            'bank_name' => $_POST['bank_name']
        ];
    } elseif ($payment_method == 'UPI') {
        $payment_details = [
            'upi_id' => $_POST['upi_id']
        ];
    }


    $query = "INSERT INTO rental_bookings (user_id, apartment_id, name, email, phone, address, emergency_contact, preferred_move_in_date, rent_duration, payment_method, amount, payment_details) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sissssssssss", $user_id, $apartment_id, $name, $email, $phone, $address, $emergency_contact, $preferred_move_in_date, $rent_duration, $payment_method, $amount, json_encode($payment_details));

    if ($stmt->execute()) {

        $update_query = "UPDATE rental_properties 
                         SET rental = ?, status = 'Rented' 
                         WHERE property_id = ? AND status = 'Available'";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("si", $user_id, $apartment_id);
        $update_stmt->execute();
        
      
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: Unable to process your booking. Please try again.";
    }
}

?>
