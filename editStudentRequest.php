<?php
global $conn;
require_once("../database.php");
function EditStudent($ID, $education_ID,  $schoolLevel, $startDate, $endDate): bool
{
    global $conn;


    $endDateValue = ($endDate === null || $endDate === '') ? 'NULL' : "'$endDate'";




    $sql = "UPDATE `Student` 
        SET `education_ID` = '$education_ID', `schoolLevel` = '$schoolLevel', `startDate` = '$startDate', `endDate` = $endDateValue
        WHERE `ID` = '$ID' AND `education_ID` = '$education_ID'";
    $query = mysqli_query($conn, $sql);


    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}

///change the first one  ID: sid,
//                    education_ID: education_ID,
//                    schoolLevel: schoolLevel,
//                    startDate: startDate,
//                    endDate: endDate
if (isset($_POST['ID'])) {

    $ID = $_POST['ID'];
    $education_ID = $_POST['education_ID'];
    $schoolLevel = $_POST['schoolLevel'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    if (EditStudent($ID, $education_ID, $schoolLevel, $startDate, $endDate)) {
        echo "Success";
    } else {
        echo "Failed";
    }
}
