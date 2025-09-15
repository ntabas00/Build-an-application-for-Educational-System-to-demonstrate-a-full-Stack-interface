<?php
require_once("../database.php");

function DeleteStudent($ID): bool
{
    global $conn;
    // Using prepared statements to prevent SQL injection
    $stmt = mysqli_prepare($conn, "DELETE FROM `Student` WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $ID);

    if (mysqli_stmt_execute($stmt)) {
        // Check if any rows were affected
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            return true;
        }
    } else {
        error_log("Delete failed: " . mysqli_error($conn));
    }

    return false;
}

function DeleteStudentFromFacility($ID, $facilityID): bool
{
    global $conn;
    $stmt = mysqli_prepare($conn, "DELETE FROM `Student` WHERE ID = ? AND education_ID = ?");
    mysqli_stmt_bind_param($stmt, "ii", $ID, $facilityID);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            return true;
        }
    } else {
        error_log("Deleting from Student failed: " . mysqli_error($conn));
    }

    return false;
}


if (isset($_POST['ID'])) {
    $ID = $_POST['ID'];
    if (!isset($_POST['EducationFacilityID'])) {
        if (DeleteStudent($ID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    } else {
        $EducationFacilityID = $_POST['EducationFacilityID'];
        if (DeleteStudentFromFacility($ID, $EducationFacilityID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    }
