<?php
global $conn;
require_once("../database.php");

if (isset($_POST['iID'])) {
    $ID = $_POST['iID'];
    $infectionType = $_POST['infectionType'];
    $infectionDate = $_POST['infectionDate'];


    if (EditInfection($ID, $infectionType, $infectionDate)) {
        echo "Success";
    } else {
        echo "Failed";
    }
}

function EditInfection($ID, $infectionType, $infectionDate): bool
{
    global $conn;
    $sql = "UPDATE `Infection` 
        SET `infectionType` = '$infectionType', `infectionDate` = '$infectionDate'
        WHERE `ID` = '$ID'";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}
