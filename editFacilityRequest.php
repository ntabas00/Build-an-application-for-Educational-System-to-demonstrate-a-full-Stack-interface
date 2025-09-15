<?php
global $conn;
require_once("../database.php");

if (isset($_POST['ID'])) {

    $ID = $_POST['ID'];

    $facilityUpdated = EditFacility($ID);

    if (isset($_POST['managementType'])) {
        if (EditManagementFacility($ID) || $facilityUpdated)
            echo "Success";
        else echo "Failed";
    } else if (isset($_POST['isHighSchool'])) {
        if (EditEducationFacility($ID) || $facilityUpdated)
            echo "Success";
        else echo "Failed";
    }

}

function EditFacility($ID): bool
{
    global $conn;

    $facilityName = $_POST['facilityName'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $postalCode = $_POST['postalCode'];
    $phoneNumber = $_POST['phoneNumber'];
    $webaddress = $_POST['webaddress'];
    $capacity = $_POST['capacity'];

    $sql = "UPDATE `Facility` 
        SET `facilityName` = '$facilityName', `address` = '$address', 
            `city` = '$city', `province` = '$province', 
            `postalCode` = '$postalCode', `phoneNumber` = '$phoneNumber',
            `webaddress` = '$webaddress', `capacity` = '$capacity'
        WHERE `ID` = '$ID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}

function EditManagementFacility($ID): bool
{
    global $conn;
    $managementType = $_POST['managementType'];

    $sql = "UPDATE `ManagementFacility` 
        SET `managementType` = '$managementType'
        WHERE `ID` = '$ID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}

function EditEducationFacility($ID): bool
{
    global $conn;
    $isPrimarySchool = $_POST['isPrimarySchool'];
    $isMiddleSchool = $_POST['isMiddleSchool'];
    $isHighSchool = $_POST['isHighSchool'];

    $sql = "UPDATE `EducationFacility` 
        SET `isPrimarySchool` = '$isPrimarySchool', `isMiddleSchool` = '$isMiddleSchool', `isHighSchool` = '$isHighSchool'
        WHERE `ID` = '$ID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}