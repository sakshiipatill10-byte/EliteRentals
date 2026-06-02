<?php
session_start();
include '../connection.php';


if (!isset($_SESSION['landlord_id'])) {
    echo "You must be logged in as a landlord.";
    exit;
}


$landlordId = (string)$_SESSION['landlord_id'];  


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
    $errors = [];

    $apartmentName = mysqli_real_escape_string($conn, trim($_POST['apartmentName']));
    $totalFloors = (int)$_POST['totalFloors'];
    $totalTowers = (int)$_POST['totalTowers'];
    $flatNumber = mysqli_real_escape_string($conn, trim($_POST['flatNumber']));
    $squareFeet = (int)$_POST['squareFeet'];
    $furnishingType = mysqli_real_escape_string($conn, trim($_POST['furnishingType']));
    $bhkType = mysqli_real_escape_string($conn, trim($_POST['bhkType']));
    $yearOfConstruction = (int)$_POST['yearOfConstruction'];
    $noOfUnits = (int)$_POST['noOfUnits'];
    $locationLink = mysqli_real_escape_string($conn, filter_var(trim($_POST['locationLink']), FILTER_SANITIZE_URL));
    $facing = mysqli_real_escape_string($conn, trim($_POST['facing']));
    $parking = mysqli_real_escape_string($conn, trim($_POST['parking']));
    $houseAmenities = mysqli_real_escape_string($conn, trim($_POST['houseAmenities']));
    $societyAmenities = mysqli_real_escape_string($conn, trim($_POST['societyAmenities']));
    $tenantPreference = mysqli_real_escape_string($conn, trim($_POST['tenantPreference']));
    $rent = (float)$_POST['rent'];
    $securityDeposite = (float)$_POST['securityDeposite'];
    $waterBill = mysqli_real_escape_string($conn, trim($_POST['waterBill']));
    $maintenance = mysqli_real_escape_string($conn, trim($_POST['maintenance']));
    $noOfAttachedBathrooms = (int)$_POST['noOfAttachedBathrooms'];
    $noOfCommonBathrooms = (int)$_POST['noOfCommonBathrooms'];

 
    $uploadedFiles = [];
    if (isset($_FILES['photos'])) {
        foreach ($_FILES['photos']['tmp_name'] as $key => $tmpName) {
            $fileName = basename($_FILES['photos']['name'][$key]);
            $targetDir = "../images/";
            $targetFile = $targetDir . $fileName;
            if (move_uploaded_file($tmpName, $targetFile)) {
                $uploadedFiles[] = $targetFile;
            }
        }
    }


    $photos = implode(",", $uploadedFiles);


    $sql = "INSERT INTO rental_properties (apartment_name, total_floors, total_towers, flat_number, square_feet, furnishing_type, bhk_type, year_of_construction, no_of_units, location_link, facing, parking, house_amenities, society_amenities, tenant_preference, rent, security_deposit, water_bill, maintenance, no_of_attached_bathrooms, no_of_common_bathrooms, landlord_id, photos)
            VALUES ('$apartmentName', $totalFloors, $totalTowers, '$flatNumber', $squareFeet, '$furnishingType', '$bhkType', $yearOfConstruction, $noOfUnits, '$locationLink', '$facing', '$parking', '$houseAmenities', '$societyAmenities', '$tenantPreference', $rent, $securityDeposite, '$waterBill', '$maintenance', $noOfAttachedBathrooms, $noOfCommonBathrooms, '$landlordId', '$photos')";

    if (mysqli_query($conn, $sql)) {
        echo "Rental property submitted successfully!";
        echo "<script>window.location='dashboard.php'</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
