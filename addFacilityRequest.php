<?php
global $conn;
require_once("../database.php");

$personID = '';
if (!isset($_POST['existingPerson'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $personID = AddPerson($conn, $firstName, $lastName);
} else {
    $personID = $_POST['ministerID'];
}

$facilityName = $_POST['facilityName'];
$ID = AddFacility($conn, $facilityName);

if (isset($_POST['facilityType'])){
    if (!AddPresidentEmployee($conn, $personID, $ID)) {
        echo "<script> alert('Failure'); window.location.href='AddFacility.php?ID=" . $_POST['ID'] . "&mID=" . $_POST['mID'] . "';</script>";
    }

    $facilityTYPE = $_POST['facilityType'];
    if ($facilityTYPE === 'isManagementFacility')
        if (AddManagementFacility($conn, $ID, $personID)) {
            echo 'successful';
            echo "<script> alert('Successfully added'); window.location.href='Facility.php?ID=" . $_POST['ID'] . "&mID=" . $_POST['mID'] . "'</script>";
        } else
            echo "<script> alert('Failure'); window.location.href='AddFacility.php?ID=" . $_POST['ID'] . "&mID=" . $_POST['mID'] . "';</script>";


    else
        if (AddEducationalFacility($conn, $ID, $personID)){
            echo 'successful';
            echo "<script> alert('Successfully added'); window.location.href='Facility.php?ID=" . $_POST['ID'] . "&mID=" . $_POST['mID'] . "'</script>";
        } else {
            echo "<script> alert('Failure'); window.location.href='AddFacility.php?ID=" . $_POST['ID'] . "&mID=" . $_POST['mID'] . "'</script>";
        }
}

//Inserts a new Facility and returns ID
function AddFacility($conn, $facilityName)
{
    $minister_ID = $_POST['mID'];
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

function AddManagementFacility($conn, $ID, $personID){
    $managementType = $_POST['managementType'];
    $sql_FacilityInsertion = "INSERT INTO `ManagementFacility` (`ID`, `president_ID`, `managementType`)
    VALUES ('$ID', '$personID', '$managementType')";

    $query = mysqli_query($conn, $sql_FacilityInsertion);

    if ($query) {
        return true;

    } else {
        return false;
    }
}

function AddEducationalFacility($conn, $ID, $personID){
    $isPrimarySchool = isset($_POST['isPrimarySchool']) ? 1 : 0;
    $isMiddleSchool = isset($_POST['isMiddleSchool']) ? 1 : 0;
    $isHighSchool = isset($_POST['isHighSchool']) ? 1 : 0;

    $sql_FacilityInsertion = "INSERT INTO `EducationFacility` (`ID`, `principle_ID`, `isPrimarySchool`, `isMiddleSchool`, `isHighSchool`)
    VALUES ('$ID', '$personID', '$isPrimarySchool', '$isMiddleSchool', '$isHighSchool')";

    $query = mysqli_query($conn, $sql_FacilityInsertion);

    if ($query) {
        return true;

    } else {
        return false;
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

function AddPresidentEmployee($conn, $ID, $FID){
    $employeeType = 'President';
    $startDate = date('Y-m-d');

    $sql_PersonInsertion = "INSERT INTO `Employee` (`ID`, `facility_ID`, `employeeType`, `startDate`)
VALUES ('$ID', '$FID', '$employeeType', '$startDate')";

    $query = mysqli_query($conn, $sql_PersonInsertion);
    if ($query){
        return true;
    } else {
        return false;
    }
}