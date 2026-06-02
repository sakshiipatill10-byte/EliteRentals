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

    $query = "SELECT * FROM rental_properties WHERE property_id = '$property_id' AND landlord_id = '$landlord_id'";
    $result = mysqli_query($conn, $query);
    $property = mysqli_fetch_assoc($result);

    if ($property) {
        $apartment_name = $property['apartment_name'];
        $total_floors = $property['total_floors'];
        $total_towers = $property['total_towers'];
        $flat_number = $property['flat_number'];
        $square_feet = $property['square_feet'];
        $furnishing_type = $property['furnishing_type'];
        $bhk_type = $property['bhk_type'];
        $year_of_construction = $property['year_of_construction'];
        $no_of_units = $property['no_of_units'];
        $location_link = $property['location_link'];
        $facing = $property['facing'];
        $parking = $property['parking'];
        $house_amenities = $property['house_amenities'];
        $society_amenities = $property['society_amenities'];
        $tenant_preference = $property['tenant_preference'];
        $rent = $property['rent'];
        $security_deposit = $property['security_deposit'];
        $water_bill = $property['water_bill'];
        $maintenance = $property['maintenance'];
        $no_of_attached_bathrooms = $property['no_of_attached_bathrooms'];
        $no_of_common_bathrooms = $property['no_of_common_bathrooms'];
    } else {
        echo "Property not found.";
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $new_apartment_name = mysqli_real_escape_string($conn, $_POST['apartment_name']);
        $new_total_floors = mysqli_real_escape_string($conn, $_POST['total_floors']);
        $new_total_towers = mysqli_real_escape_string($conn, $_POST['total_towers']);
        $new_flat_number = mysqli_real_escape_string($conn, $_POST['flat_number']);
        $new_square_feet = mysqli_real_escape_string($conn, $_POST['square_feet']);
        $new_furnishing_type = mysqli_real_escape_string($conn, $_POST['furnishing_type']);
        $new_bhk_type = mysqli_real_escape_string($conn, $_POST['bhk_type']);
        $new_year_of_construction = mysqli_real_escape_string($conn, $_POST['year_of_construction']);
        $new_no_of_units = mysqli_real_escape_string($conn, $_POST['no_of_units']);
        $new_location_link = mysqli_real_escape_string($conn, $_POST['location_link']);
        $new_facing = mysqli_real_escape_string($conn, $_POST['facing']);
        $new_parking = mysqli_real_escape_string($conn, $_POST['parking']);
        $new_house_amenities = mysqli_real_escape_string($conn, $_POST['house_amenities']);
        $new_society_amenities = mysqli_real_escape_string($conn, $_POST['society_amenities']);
        $new_tenant_preference = mysqli_real_escape_string($conn, $_POST['tenant_preference']);
        $new_rent = mysqli_real_escape_string($conn, $_POST['rent']);
        $new_security_deposit = mysqli_real_escape_string($conn, $_POST['security_deposit']);
        $new_water_bill = mysqli_real_escape_string($conn, $_POST['water_bill']);
        $new_maintenance = mysqli_real_escape_string($conn, $_POST['maintenance']);
        $new_no_of_attached_bathrooms = mysqli_real_escape_string($conn, $_POST['no_of_attached_bathrooms']);
        $new_no_of_common_bathrooms = mysqli_real_escape_string($conn, $_POST['no_of_common_bathrooms']);

        $update_query = "UPDATE rental_properties SET 
            apartment_name = '$new_apartment_name', 
            total_floors = '$new_total_floors',
            total_towers = '$new_total_towers',
            flat_number = '$new_flat_number',
            square_feet = '$new_square_feet',
            furnishing_type = '$new_furnishing_type',
            bhk_type = '$new_bhk_type',
            year_of_construction = '$new_year_of_construction',
            no_of_units = '$new_no_of_units',
            location_link = '$new_location_link',
            facing = '$new_facing',
            parking = '$new_parking',
            house_amenities = '$new_house_amenities',
            society_amenities = '$new_society_amenities',
            tenant_preference = '$new_tenant_preference',
            rent = '$new_rent',
            security_deposit = '$new_security_deposit',
            water_bill = '$new_water_bill',
            maintenance = '$new_maintenance',
            no_of_attached_bathrooms = '$new_no_of_attached_bathrooms',
            no_of_common_bathrooms = '$new_no_of_common_bathrooms'
            WHERE property_id = '$property_id' AND landlord_id = '$landlord_id'";

        if (mysqli_query($conn, $update_query)) {

            echo "<script>window.location='dashboard.php'</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "Invalid property ID.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Property</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #45a049;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.row {
            display: flex;
            gap: 20px;
        }

        .form-group .row > div {
            flex: 1;
        }
    </style>
</head>
<body>

    <form action="edit_property.php?id=<?php echo $property_id; ?>" method="POST">
        <h2>Edit Property</h2>

        <div class="form-group">
            <label for="apartment_name">Apartment Name:</label>
            <input type="text" id="apartment_name" name="apartment_name" value="<?php echo $apartment_name; ?>" required>
        </div>

        <div class="form-group row">
            <div>
                <label for="total_floors">Total Floors:</label>
                <input type="number" id="total_floors" name="total_floors" value="<?php echo $total_floors; ?>" required>
            </div>
            <div>
                <label for="total_towers">Total Towers:</label>
                <input type="number" id="total_towers" name="total_towers" value="<?php echo $total_towers; ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="flat_number">Flat Number:</label>
            <input type="text" id="flat_number" name="flat_number" value="<?php echo $flat_number; ?>" required>
        </div>

        <div class="form-group">
            <label for="square_feet">Square Feet:</label>
            <input type="number" id="square_feet" name="square_feet" value="<?php echo $square_feet; ?>" required>
        </div>

        <div class="form-group">
            <label for="furnishing_type">Furnishing Type:</label>
            <select id="furnishing_type" name="furnishing_type">
                <option value="Fully Furnished" <?php echo ($furnishing_type == 'Fully Furnished') ? 'selected' : ''; ?>>Fully Furnished</option>
                <option value="Semi Furnished" <?php echo ($furnishing_type == 'Semi Furnished') ? 'selected' : ''; ?>>Semi Furnished</option>
                <option value="Unfurnished" <?php echo ($furnishing_type == 'Unfurnished') ? 'selected' : ''; ?>>Unfurnished</option>
            </select>
        </div>

        <div class="form-group">
            <label for="bhk_type">BHK Type:</label>
            <input type="text" id="bhk_type" name="bhk_type" value="<?php echo $bhk_type; ?>" required>
        </div>

        <div class="form-group">
            <label for="year_of_construction">Year of Construction:</label>
            <input type="number" id="year_of_construction" name="year_of_construction" value="<?php echo $year_of_construction; ?>" required>
        </div>

        <div class="form-group">
            <label for="no_of_units">No. of Units:</label>
            <input type="number" id="no_of_units" name="no_of_units" value="<?php echo $no_of_units; ?>" required>
        </div>

        <div class="form-group">
            <label for="location_link">Location Link:</label>
            <input type="text" id="location_link" name="location_link" value="<?php echo $location_link; ?>" required>
        </div>

        <div class="form-group">
            <label for="facing">Facing:</label>
            <input type="text" id="facing" name="facing" value="<?php echo $facing; ?>" required>
        </div>

        <div class="form-group">
            <label for="parking">Parking:</label>
            <select id="parking" name="parking">
                <option value="Yes" <?php echo ($parking == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                <option value="No" <?php echo ($parking == 'No') ? 'selected' : ''; ?>>No</option>
            </select>
        </div>

        <div class="form-group">
            <label for="house_amenities">House Amenities:</label>
            <textarea id="house_amenities" name="house_amenities" required><?php echo $house_amenities; ?></textarea>
        </div>

        <div class="form-group">
            <label for="society_amenities">Society Amenities:</label>
            <textarea id="society_amenities" name="society_amenities" required><?php echo $society_amenities; ?></textarea>
        </div>

        <div class="form-group">
            <label for="tenant_preference">Tenant Preference:</label>
            <select id="tenant_preference" name="tenant_preference">
                <option value="Boys" <?php echo ($tenant_preference == 'Boys') ? 'selected' : ''; ?>>Boys</option>
                <option value="Girls" <?php echo ($tenant_preference == 'Girls') ? 'selected' : ''; ?>>Girls</option>
                <option value="Family" <?php echo ($tenant_preference == 'Family') ? 'selected' : ''; ?>>Family</option>
            </select>
        </div>

        <div class="form-group">
            <label for="rent">Rent:</label>
            <input type="text" id="rent" name="rent" value="<?php echo $rent; ?>" required>
        </div>

        <div class="form-group">
            <label for="security_deposit">Security Deposit:</label>
            <input type="text" id="security_deposit" name="security_deposit" value="<?php echo $security_deposit; ?>" required>
        </div>

        <div class="form-group">
            <label for="water_bill">Water Bill:</label>
            <select id="water_bill" name="water_bill">
                <option value="Tenant" <?php echo ($water_bill == 'Tenant') ? 'selected' : ''; ?>>Tenant</option>
                <option value="Owner" <?php echo ($water_bill == 'Owner') ? 'selected' : ''; ?>>Owner</option>
            </select>
        </div>

        <div class="form-group">
            <label for="maintenance">Maintenance:</label>
            <select id="maintenance" name="maintenance">
                <option value="Tenant" <?php echo ($maintenance == 'Tenant') ? 'selected' : ''; ?>>Tenant</option>
                <option value="Owner" <?php echo ($maintenance == 'Owner') ? 'selected' : ''; ?>>Owner</option>
            </select>
        </div>

        <div class="form-group">
            <label for="no_of_attached_bathrooms">No. of Attached Bathrooms:</label>
            <input type="number" id="no_of_attached_bathrooms" name="no_of_attached_bathrooms" value="<?php echo $no_of_attached_bathrooms; ?>" required>
        </div>

        <div class="form-group">
            <label for="no_of_common_bathrooms">No. of Common Bathrooms:</label>
            <input type="number" id="no_of_common_bathrooms" name="no_of_common_bathrooms" value="<?php echo $no_of_common_bathrooms; ?>" required>
        </div>

        <button type="submit">Update Property</button>
    </form>

</body>
</html>
