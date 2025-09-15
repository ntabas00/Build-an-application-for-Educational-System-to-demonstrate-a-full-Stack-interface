<?php
global $conn;
require_once("../database.php");
function DeregisterStudent($ID, $education_ID,   $endDate): bool
{
    global $conn;




    $sql = "UPDATE `Student` 
        SET  `endDate` = '$endDate'
        WHERE `ID` = '$ID' AND `education_ID` = '$education_ID' ";
    $query = mysqli_query($conn, $sql);


    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}

if (isset($_POST['ID'])) {

    $ID = $_POST['ID'];
    $facility_ID = $_POST['facility_ID'];

    $endDate = date('Y-m-d');

    if (DeregisterStudent($ID, $facility_ID, $endDate)) {

        echo "Success";
    } else {
        echo "Failed";
    }
}
