<?php
session_start();
include('../connection.php');

if (!isset($_SESSION['landlord_login_status']) || $_SESSION['landlord_login_status'] !== true) {
    header("Location:../index.html");
    exit;
}

$landlord_id = $_SESSION['landlord_id'];

$query = "SELECT rp.property_id, rp.apartment_name, rp.bhk_type, rp.rent, rp.location_link, rp.status, rp.rental
          FROM rental_properties rp
          WHERE rp.landlord_id = '$landlord_id'";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landlord Dashboard</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .action-btn {
            padding: 5px 10px;
            margin: 5px;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #2196F3;
            color: white;
        }
        .delete-btn {
            background-color: #FF5722;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }

        nav {
            position: relative;
        }

        .menu-btn {
            font-size: 24px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 10px 15px;
            color: #fff;
            background-color: #3498db;
            border-radius: 5px;
            margin-right: 10px;
        }

        .menu-btn:hover {
            background-color: #2980b9;
        }

    </style>
</head>
<body>

<header>
    <div class="logo">eliterentals</div>
    <nav>
        <button  onclick="goto()">New Property</button>
        <a href="../logout.php" >Logout</a>
    </nav>
</header>

<h2>Landlord Dashboard</h2>

<script>
    function goto() {
        window.location.href = 'addProperty.html';
    }

    function loadLandlordDetails(property_id) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "get_landlord_details.php?property_id=" + property_id, true);
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            try {
                var response = JSON.parse(xhr.responseText);
                if (response.error) {
                    console.error(response.error);
                } else {
                    document.getElementById("modal-name").innerText = response.full_name;
                    document.getElementById("modal-email").innerText = response.email;
                    document.getElementById("modal-phone").innerText = response.phone;

                    var modal = document.getElementById("myModal");
                    modal.style.display = "block";
                }
            } catch (e) {
                console.error("Error parsing JSON response: ", e);
            }
        } else if (xhr.readyState == 4) {
            console.error("Error: " + xhr.status + " " + xhr.statusText);
        }
    };

    xhr.send();
}


    function closeModal() {
        console.log("Closing modal...");
        var modal = document.getElementById("myModal");
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        var modal = document.getElementById("myModal");
        if (event.target == modal) {
            console.log("Clicked outside modal, closing it...");
            modal.style.display = "none";
        }
    }
</script>

<h3>My Properties for Rent</h3>

<table>
    <thead>
        <tr>
            <th>Rental Name</th>
            <th>Apartment Name</th>
            <th>BHK Type</th>
            <th>Rent</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            $property_id = $row['property_id'];
            $rental = $row['rental'];
            $apartment_name = $row['apartment_name'];
            $bhk_type = $row['bhk_type'];
            $rent = $row['rent'];
            $location_link = $row['location_link'];
            $status = $row['status'];

            echo "<tr>
                    <td><a href='javascript:void(0);' class='action-btn' onclick='loadLandlordDetails($property_id)'>$rental</a></td>
                    <td>$apartment_name</td>
                    <td>$bhk_type</td>
                    <td>$rent</td>
                    <td>$location_link</td>
                    <td>$status</td>
                    <td>
                        <a href='edit_property.php?id=$property_id' class='action-btn edit-btn'>Edit</a>
                        <a href='delete_property.php?id=$property_id' class='action-btn delete-btn'>Delete</a>
                    </td>
                </tr>";
        }
        ?>
    </tbody>
</table>

<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Tenant Details</h3>
        <p><strong>Name:</strong> <span id="modal-name"></span></p>
        <p><strong>Email:</strong> <span id="modal-email"></span></p>
        <p><strong>Phone Number:</strong> <span id="modal-phone"></span></p>
    </div>
</div>

</body>
</html>
