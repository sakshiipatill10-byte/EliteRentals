<?php
session_start();
include('../connection.php');

// Fetch filter values or set them to empty (for no filter)
$city = $_GET['city'] ?? '';
$apartment_type = $_GET['apartment_type'] ?? '';
$bhk_type = $_GET['bhk_type'] ?? '';
$min_rent = $_GET['min_rent'] ?? '';
$max_rent = $_GET['max_rent'] ?? '';
$furnishing_type = $_GET['furnishing_type'] ?? '';
$square_feet = $_GET['square_feet'] ?? '';
$parking = $_GET['parking'] ?? '';

// Start with the base query for all active properties
$query = "SELECT * FROM rental_properties WHERE 1";  // We use WHERE 1 to make sure conditions are appended correctly.

// Add filters only if they are set
if ($city) {
    $query .= " AND location_link LIKE '%$city%'";
}
if ($apartment_type) {
    $query .= " AND apartment_name LIKE '%$apartment_type%'";
}
if ($bhk_type) {
    $query .= " AND bhk_type = '$bhk_type'";
}
if ($min_rent && $max_rent) {
    $query .= " AND rent BETWEEN '$min_rent' AND '$max_rent'";
}
if ($furnishing_type) {
    $query .= " AND furnishing_type = '$furnishing_type'";
}
if ($square_feet) {
    $query .= " AND square_feet = '$square_feet'";
}
if ($parking) {
    $query .= " AND parking = '$parking'";
}

// Execute the query
$result = mysqli_query($conn, $query);

// Check if the query returned any results
if (!$result) {
    echo "Error executing query: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Rental Platform</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eaf4f1;
        }
        .header {
            background-color: #005f45;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 24px;
            font-weight: bold;
        }
        .filter-container {
            background-color: white;
            padding: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .properties-container {
            text-align: center;
            padding: 20px;
        }
        .property-card {
            display: inline-block;
            background-color: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin: 10px;
            width: 220px;
            cursor: pointer;
        }
        .property-card img {
            width: 100%;
            height: 100px;
            background-color: #ddd;
            display: block;
        }
        .property-card:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="header">Home Rental Platform</div>
    
    <div class="filter-container">
        <form action="" method="get">
            <select name="city">
                <option value="">All Cities</option>
                <option value="Mumbai" <?php echo ($city == 'Mumbai') ? 'selected' : ''; ?>>Mumbai</option>
                <option value="Kalyan" <?php echo ($city == 'Kalyan') ? 'selected' : ''; ?>>Kalyan</option>
                <option value="Ulhasnagar" <?php echo ($city == 'Ulhasnagar') ? 'selected' : ''; ?>>Ulhasnagar</option>
                <option value="Dombivali" <?php echo ($city == 'Dombivali') ? 'selected' : ''; ?>>Dombivali</option>
                <option value="Delhi" <?php echo ($city == 'Delhi') ? 'selected' : ''; ?>>Delhi</option>
            </select>
            <select name="apartment_type">
                <option value="">All Apartments</option>
                
                <option value="Apartment" <?php echo ($apartment_type == 'Apartment') ? 'selected' : ''; ?>>Apartment</option>
                <option value="Building" <?php echo ($apartment_type == 'Apartment') ? 'selected' : ''; ?>>Building</option>
            </select>
            <select name="bhk_type">
                <option value="">All BHK Types</option>
                <option value="1 BHK" <?php echo ($bhk_type == '1 BHK') ? 'selected' : ''; ?>>1 BHK</option>
                <option value="2 BHK" <?php echo ($bhk_type == '2 BHK') ? 'selected' : ''; ?>>2 BHK</option>
            </select>

            <!-- Rent input boxes instead of sliders -->
            <input type="text" name="min_rent" value="<?php echo $min_rent; ?>" placeholder="Min Rent (₹)" />
            <input type="text" name="max_rent" value="<?php echo $max_rent; ?>" placeholder="Max Rent (₹)" />
            
            <select name="furnishing_type">
                <option value="">All Furnishing Types</option>
                <option value="Furnished" <?php echo ($furnishing_type == 'Furnished') ? 'selected' : ''; ?>>Furnished</option>
                <option value="Semi Furnished" <?php echo ($furnishing_type == 'Semi Furnished') ? 'selected' : ''; ?>>Semi Furnished</option>
                <option value="Unfurnished" <?php echo ($furnishing_type == 'Unfurnished') ? 'selected' : ''; ?>>Unfurnished</option>
            </select>
            
            <select name="square_feet">
                <option value="">All Sizes</option>
                <option value="500" <?php echo ($square_feet == '500') ? 'selected' : ''; ?>>500 sq ft</option>
                <option value="1000" <?php echo ($square_feet == '1000') ? 'selected' : ''; ?>>1000 sq ft</option>
                <option value="1500" <?php echo ($square_feet == '1500') ? 'selected' : ''; ?>>1500 sq ft</option>
            </select>
            
            <select name="parking">
                <option value="">All Parking Options</option>
                <option value="Yes" <?php echo ($parking == 'Yes') ? 'selected' : ''; ?>>Parking Available</option>
                <option value="No" <?php echo ($parking == 'No') ? 'selected' : ''; ?>>No Parking</option>
            </select>
            
            <button type="submit">Apply Filters</button>
        </form>
    </div>

    <div class="properties-container">
        <h2>Recommended Properties</h2>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($property = mysqli_fetch_assoc($result)): ?>
                <a href="rent.php?id=<?php echo $property['property_id']; ?>">
                    <div class="property-card">
                        <img src="<?php echo $property['photos']; ?>" alt="Property Image">
                        <h3><?php echo $property['apartment_name']; ?></h3>
                        <p><b>Apartment-</b> <?php echo $property['bhk_type']; ?></p>
                        <p><b>City:</b> <?php echo $property['location_link']; ?></p>
                        <p><b>Budget:</b> ₹<?php echo $property['rent']; ?></p>
                        <p><b>Furnishing:</b> <?php echo $property['furnishing_type']; ?></p>
                        <p><b>Carpet Area:</b> <?php echo $property['square_feet']; ?> sq ft</p>
                        <p><b>Parking:</b> <?php echo $property['parking']; ?></p>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No properties found for your search criteria.</p>
        <?php endif; ?>
    </div>
</body>
</html>
