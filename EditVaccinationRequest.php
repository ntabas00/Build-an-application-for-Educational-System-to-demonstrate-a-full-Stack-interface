<?php
global $conn;
require_once("../database.php");

if (isset($_POST['vID'])) {
    $ID = $_POST['vID'];
    $vaccinationType = $_POST['vaccinationType'];
    $vaccinationDate = $_POST['vaccinationDate'];


    if (EditVaccination($ID, $vaccinationType, $vaccinationDate)) {
        echo "Success";
    } else {
        echo "Failed";
    }
}

function EditVaccination($ID, $vaccinationType, $vaccinationDate): bool
{
    global $conn;
    $sql = "UPDATE `Vaccination` 
        SET `vaccinationType` = '$vaccinationType', `vaccinationDate` = '$vaccinationDate'
        WHERE `ID` = '$ID'";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}