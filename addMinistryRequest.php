<?php
global $conn;
require_once("../../database.php");

$minister_ID = '';
if (!isset($_POST['existingPerson'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $minister_ID = AddPerson($conn, $firstName, $lastName);
} else {
    $minister_ID = $_POST['ministerID'];
}

$facilityName = $_POST['facilityName'];
$ID = AddFacility($conn, $minister_ID);
AddMinistry($conn, $ID, $minister_ID);

//Inserts a new Facility and returns ID
function AddFacility($conn, $minister_ID)
{
    $facilityName = $_POST['facilityName'];
    $address = $_POST['address'];
    $postalCode = $_POST['postalCode'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $phoneNumber = $_POST['phoneNumber'];
    $webaddress = $_POST['webaddress'];
    $capacity = $_POST['capacity'];

    $sql_FacilityInsertion = "INSERT INTO `Facility` (`minister_ID`, `facilityName`, `address`, `postalCode`, `city`, `province`, `phoneNumber`, `webaddress`, `capacity`)
VALUES ('$minister_ID', '$facilityName', '$address', '$postalCode', '$city', '$province', '$phoneNumber', '$webaddress', '$capacity')";

    $query = mysqli_query($conn, $sql_FacilityInsertion);
    if ($query)
        return mysqli_insert_id($conn);
    else {
        echo 'Inserting into Facility failed';
        return -1;
    }
}

//Inserts into Ministry
function AddMinistry($conn, $ID, $minister_ID): void
{
    $sql_Verification = "SELECT * 
                        FROM `Ministry` 
                        WHERE minister_ID = '$minister_ID'";

    if (mysqli_num_rows(mysqli_query($conn, $sql_Verification)) > 0) {
        echo "<script> alert('Failure due to duplicate'); window.location.href='AddMinistry.php'</script>";
        die();
    }

    $sql_MinistryInsertion = "INSERT INTO `Ministry` (`ID`, `minister_ID`)
                            VALUES ('$ID', '$minister_ID')";
    $query = mysqli_query($conn, $sql_MinistryInsertion);


    if ($query) {

        echo 'successful';
        echo "<script> alert('Successfully added'); window.location.href='Ministry.php'</script>";

    } else {
        echo 'Inserting into Employee failed';
        echo "<script> alert('Failed to Insert'); window.location.href='AddMinistry.php')</script>";
    }


}

function AddPerson($conn, $firstName, $lastName)
{
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $postalCode = $_POST['postalCode'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $citizenship = $_POST['citizenship'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phoneNumber'];
    $medicareCardNumber = $_POST['medicareCardNumber'];
    $medicareExpiry = $_POST['medicareExpiry'];

    $sql_PersonInsertion = "INSERT INTO `Person` (`firstName`, `lastName`, `dob`, `address`, `postalCode`, `city`, `province`, `citizenship`, `gender`, `email`, `phoneNumber`, `medicareCardNumber`, `medicareExpiry`)
VALUES ('$firstName', '$lastName', '$dob', '$address', '$postalCode', '$city', '$province', '$citizenship', '$gender', '$email', '$phoneNumber', '$medicareCardNumber', '$medicareExpiry')";

    $query = mysqli_query($conn, $sql_PersonInsertion);
    if ($query)
        return mysqli_insert_id($conn);
    else {
        echo 'Inserting into Person failed';
        return -1;
    }
}