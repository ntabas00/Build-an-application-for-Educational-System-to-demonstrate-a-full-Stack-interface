<?php
require_once("../database.php");

if (isset($_POST['ID'])) {
    $ID = $_POST['ID'];
    if (isset($_POST['isMinistry'])) {
        if (DeleteMinistry($ID)) {

            if (!DeleteFacility($ID)) {
                echo "Failed";
            } else {
                echo "Success";
            }
        } else {
            echo "Failed";
        }
    } else {
        if (DeleteFacility($ID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    }
}

function DeleteFacility($ID): bool
{
    global $conn;
    $deletedFacility = false;
    $deletedEducation = false;
    $deletedManagement = false;

    $stmt = mysqli_prepare($conn, "DELETE FROM `EducationFacility` WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $ID);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $deletedEducation = true;
        }
    } else {
        $deletedEducation = false;
        error_log("Delete failed: " . mysqli_error($conn));
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM `ManagementFacility` WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $ID);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $deletedManagement = true;
        }
    } else {
        $deletedManagement = false;
        error_log("Delete failed: " . mysqli_error($conn));
    }

    if ($deletedEducation || $deletedManagement) {
        $sqlDeleteEmployees = mysqli_prepare($conn, "DELETE FROM `Employee` WHERE facility_ID = ?");
        mysqli_stmt_bind_param($sqlDeleteEmployees, "i", $ID);

        mysqli_stmt_execute($sqlDeleteEmployees);

        $stmt = mysqli_prepare($conn, "DELETE FROM `Facility` WHERE ID = ?");
        mysqli_stmt_bind_param($stmt, "i", $ID);

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                return true;
            }
        } else {
            error_log("Delete failed: " . mysqli_error($conn));
            return false;
        }
    } else {
        return false;
    }

}

function DeleteMinistry($ID): bool
{
    global $conn;

    $stmt = mysqli_prepare($conn, "DELETE FROM `Ministry` WHERE ID = ?");
    mysqli_stmt_bind_param($stmt, "i", $ID);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            return true;
        }
    } else {
        error_log("Delete failed: " . mysqli_error($conn));
    }

    return false;
}
