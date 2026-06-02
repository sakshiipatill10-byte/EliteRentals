<?php
session_start();

$user_id = $_SESSION['user_id']; 

if (isset($_GET['id'])) {
    $apartment_id = $_GET['id']; 
} elseif (isset($_SESSION['apartment_id'])) {
    $apartment_id = $_SESSION['apartment_id']; 
} else {
    echo "Apartment ID is missing!";
    exit();
}

if ($apartment_id) {
    include('../connection.php');
    
    // Prepare the query using MySQLi
    $query = "SELECT * FROM rental_properties WHERE property_id = ?";
    
    // Initialize the prepared statement
    $stmt = $conn->prepare($query);
    
    // Bind the parameter to the query
    $stmt->bind_param("i", $apartment_id); // 'i' is for integer type
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    // Fetch the data as an associative array
    $apartment = $result->fetch_assoc();
    
    // Check if the apartment exists
    if ($apartment) {
        // Apartment data is available, you can use the $apartment variable
    } else {
        echo "Apartment not found.";
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Apartment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h3 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input[type="text"], input[type="email"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .button {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            width: 100%;
            margin-top: 20px;
            cursor: pointer;
        }
        .button:hover {
            background-color: #218838;
        }
        .payment-details {
            display: none;
        }
        .payment-methods {
            margin-top: 15px;
        }
        .payment-methods select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        .payment-methods input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Rent Apartment</h3>

    <form action="process_rent.php" method="POST">
        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
        <input type="hidden" name="apartment_id" value="<?php echo $apartment['property_id']; ?>">

        <label for="name">Your Name</label>
        <input type="text" name="name" id="name"  required>

        <label for="email">Email ID</label>
        <input type="email" name="email" id="email"  required>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" required>

        <label for="address">Permanent Address</label>
        <input type="text" name="address" id="address" required>

        <label for="emergency_contact">Emergency Contact Number</label>
        <input type="text" name="emergency_contact" id="emergency_contact" required>

        <label for="preferred_move_in_date">Preferred Move-in Date</label>
        <input type="date" name="preferred_move_in_date" id="preferred_move_in_date" required>

        <label for="rent_duration">Rent Duration (in months)</label>
        <select name="rent_duration" id="rent_duration" required>
            <option value="6">6 Months</option>
            <option value="12">12 Months</option>
            <option value="24">24 Months</option>
        </select>

        <label for="payment_method">Payment Method</label>
        <select name="payment_method" id="payment_method" onchange="togglePaymentFields()" required>
            <option value="">Select Payment Method</option>
            <option value="Credit Card">Credit Card</option>
            <option value="Debit Card">Debit Card</option>
            <option value="Net Banking">Net Banking</option>
            <option value="UPI">UPI</option>
        </select>

        <!-- Dynamic Payment Fields -->
        <div id="credit_card_details" class="payment-details">
            <label for="credit_card_number">Credit Card Number</label>
            <input type="text" name="credit_card_number" id="credit_card_number" placeholder="Enter Credit Card Number">

            <label for="credit_card_expiry">Expiry Date</label>
            <input type="text" name="credit_card_expiry" id="credit_card_expiry" placeholder="MM/YY">
        </div>

        <div id="debit_card_details" class="payment-details">
            <label for="debit_card_number">Debit Card Number</label>
            <input type="text" name="debit_card_number" id="debit_card_number" placeholder="Enter Debit Card Number">

            <label for="debit_card_expiry">Expiry Date</label>
            <input type="text" name="debit_card_expiry" id="debit_card_expiry" placeholder="MM/YY">
        </div>

        <div id="net_banking_details" class="payment-details">
            <label for="bank_account_number">Bank Account Number</label>
            <input type="text" name="bank_account_number" id="bank_account_number" placeholder="Enter Bank Account Number">

            <label for="bank_name">Bank Name</label>
            <input type="text" name="bank_name" id="bank_name" placeholder="Enter Bank Name">
        </div>

        <div id="upi_details" class="payment-details">
            <label for="upi_id">UPI ID</label>
            <input type="text" name="upi_id" id="upi_id" placeholder="Enter UPI ID">
        </div>

        <label for="amount">Amount to Pay</label>
        <input type="number" name="amount" id="amount" value="<?php echo $apartment['rent']; ?>" readonly>

        <button type="submit" class="button">Confirm Rental</button>
    </form>
</div>

<script>

    function togglePaymentFields() {
        var paymentMethod = document.getElementById('payment_method').value;
        var paymentDetails = document.querySelectorAll('.payment-details');
        
       
        paymentDetails.forEach(function (element) {
            element.style.display = 'none';
        });

 
        if (paymentMethod == 'Credit Card') {
            document.getElementById('credit_card_details').style.display = 'block';
        } else if (paymentMethod == 'Debit Card') {
            document.getElementById('debit_card_details').style.display = 'block';
        } else if (paymentMethod == 'Net Banking') {
            document.getElementById('net_banking_details').style.display = 'block';
        } else if (paymentMethod == 'UPI') {
            document.getElementById('upi_details').style.display = 'block';
        }
    }
</script>

</body>
</html>
