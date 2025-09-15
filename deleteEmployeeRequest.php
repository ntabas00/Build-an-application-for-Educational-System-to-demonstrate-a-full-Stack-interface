<?php
require_once("../database.php");

function DeleteEmployee($ID, $employeeType): bool
{
    global $conn;

    $stmt = mysqli_prepare($conn, "DELETE FROM `ScheduleTable` WHERE employee_ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $ID);
    if (!mysqli_stmt_execute($stmt)) {
        error_log("Deleting from ScheduleTable failed: " . mysqli_error($conn));
        return false;
    }

    if ($employeeType == 'SecondaryTeacher') {
        $stmt1 = mysqli_prepare($conn, "DELETE FROM `SecondaryTeacher` WHERE ID = ?");
        mysqli_stmt_bind_param($stmt1, "i", $ID);
        if (!mysqli_stmt_execute($stmt1)) {
            error_log("Deleting from SecondaryTeacher failed: " . mysqli_error($conn));
            return false;
        }
    }

    $stmt2 = mysqli_prepare($conn, "DELETE FROM `Employee` WHERE ID = ?");
    mysqli_stmt_bind_param($stmt2, "i", $ID);
    if (mysqli_stmt_execute($stmt2)) {
        if (mysqli_stmt_affected_rows($stmt2) > 0) {
            return true;
        }
    } else {
        error_log("Deleting from Employee failed: " . mysqli_error($conn));
    }

    return false;
}


function DeleteEmployeeFromFacility($ID, $facilityID, $isSecondaryTeacher): bool
{
    global $conn;

    $stmt = mysqli_prepare($conn, "DELETE FROM `ScheduleTable` WHERE employee_ID = ? AND facility_ID = ?");
    mysqli_stmt_bind_param($stmt, "ii", $ID, $facilityID);
    if (!mysqli_stmt_execute($stmt)) {
        error_log("Deleting from ScheduleTable failed: " . mysqli_error($conn));
        return false;
    }

    if ($isSecondaryTeacher) {
        $stmt = mysqli_prepare($conn, "DELETE FROM `SecondaryTeacher` WHERE ID = ? AND facility_ID = ?");
        mysqli_stmt_bind_param($stmt, "ii", $ID, $facilityID);
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Deleting from SecondaryTeacher failed: " . mysqli_error($conn));
            return false;
        }
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM `Employee` WHERE ID = ? AND facility_ID = ?");
    mysqli_stmt_bind_param($stmt, "ii", $ID, $facilityID);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            return true;
        }
    } else {
        error_log("Deleting from Employee failed: " . mysqli_error($conn));
    }

    return false;
}


if (isset($_POST['ID'])) {
    $ID = $_POST['ID'];
    if (!isset($_POST['facilityID'])) {
        $employeeType = $_POST['employeeType'];
        if (DeleteEmployee($ID, $employeeType)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    } else {
        $facilityID = $_POST['facilityID'];
        $isSecondaryTeacher = $_POST['isSecondaryTeacher'];
        if (DeleteEmployeeFromFacility($ID, $facilityID, $isSecondaryTeacher)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    }
}
