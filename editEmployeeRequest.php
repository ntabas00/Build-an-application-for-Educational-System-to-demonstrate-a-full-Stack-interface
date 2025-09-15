<?php
global $conn;
require_once("../database.php");
function EditEmployee($ID, $facility_ID, $employeeType, $startDate, $endDate): bool
{
    global $conn, $isSecondaryTeacherAdded, $isSecondaryTeacherCreated, $isSecondaryTeacherDeleted;
    $isSecondaryTeacherAdded = false;
    $isSecondaryTeacherCreated = false;
    $isSecondaryTeacherDeleted = false;

    $endDateValue = ($endDate === null || $endDate === '') ? 'NULL' : "'$endDate'";

    $secondaryteacher = "SELECT `employeeType`
    FROM Employee
    WHERE ID = " . $ID . "
    AND facility_ID = " . $facility_ID;

    $query_SecondaryTeacher = mysqli_query($conn, $secondaryteacher);
    $row_SecondaryTeacher = mysqli_fetch_assoc($query_SecondaryTeacher);


    $sql = "UPDATE `Employee` 
        SET `facility_ID` = '$facility_ID', `employeeType` = '$employeeType', `startDate` = '$startDate', `endDate` = $endDateValue
        WHERE `ID` = '$ID' AND `facility_ID` = '$facility_ID'";
    $query = mysqli_query($conn, $sql);

    if ($row_SecondaryTeacher['employeeType'] == 'SecondaryTeacher' && $employeeType == 'SecondaryTeacher') {
        $isSecondaryTeacherAdded = UpdateSecondaryTeacher($ID, $facility_ID);
    } else if ($employeeType == 'SecondaryTeacher') {
        $isSecondaryTeacherCreated = AddSecondaryTeacher($conn, $ID);
    } else if ($row_SecondaryTeacher['employeeType'] == 'SecondaryTeacher') {
        $sql = "DELETE FROM `SecondaryTeacher` 
        WHERE `ID` = '$ID' AND `facility_ID` = '$facility_ID'";
        $query = mysqli_query($conn, $sql);
        if ($query)
            $isSecondaryTeacherDeleted = true;
    }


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
    $employeeType = $_POST['employeeType'];
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];

    if (EditEmployee($ID, $facility_ID, $employeeType, $startDate, $endDate)) {
        global $isSecondaryTeacherAdded, $isSecondaryTeacherCreated, $isSecondaryTeacherDeleted;
        if ($isSecondaryTeacherAdded)
            echo "Success Update";
        else if ($isSecondaryTeacherCreated)
            echo "Success Created";
        else if ($isSecondaryTeacherDeleted)
            echo "Success Deleted";
        else echo "Success";
    } else {
        echo "Failed";
    }
}

function UpdateSecondaryTeacher($ID, $facility_ID): bool
{
    global $conn;

    $specializedSubject = $_POST['specializedSubject'];
    $isSchoolAdministrative = $_POST['isSchoolAdministrative'];
    $isProgramDirector = $_POST['isProgramDirector'];
    $isCounselor = $_POST['isCounselor'];

    $sql = "UPDATE `SecondaryTeacher` 
        SET `specializedSubject` = '$specializedSubject', `isSchoolAdministrative` = '$isSchoolAdministrative', `isProgramDirector` = '$isProgramDirector', `isCounselor` = $isCounselor
        WHERE `ID` = '$ID' AND `facility_ID` = '$facility_ID'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}

function AddSecondaryTeacher($conn, $ID): bool
{
    $facility_ID = $_POST['facility_ID'];
    $specializedSubject = $_POST['specializedSubject'];
    $isSchoolAdministrative = $_POST['isSchoolAdministrative'];
    $isProgramDirector = $_POST['isProgramDirector'];
    $isCounselor = $_POST['isCounselor'];

    $sql_TeacherInsertion = "INSERT INTO `SecondaryTeacher` (`ID`, `facility_ID`, `specializedSubject`, `isSchoolAdministrative`, `isProgramDirector`, `isCounselor`)
                            VALUES ('$ID', '$facility_ID', '$specializedSubject', '$isSchoolAdministrative', '$isProgramDirector', '$isCounselor')";
    $mysqli_query = mysqli_query($conn, $sql_TeacherInsertion);
    if ($mysqli_query) {
        if (mysqli_affected_rows($conn) > 0) {
            return true;
        }
    }
    return false;
}
