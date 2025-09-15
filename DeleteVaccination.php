<?php
require_once ("../database.php");

if (isset($_POST['ID'])) {
    $ID = $_POST['ID'];
    if (!isset($_POST['vID'])) {
        if (DeleteVaccination($ID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    } else {
        $vID = $_POST['vID'];
        if (DeleteVaccination($ID, $vID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    }
}

function DeleteVaccination($ID, $vID = null): bool
{
    global $conn;

    if ($vID == null) {
        $stmt = mysqli_prepare($conn, "DELETE FROM `Vaccination` WHERE person_ID = ?");
        mysqli_stmt_bind_param($stmt, "i", $ID);
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM `Vaccination` WHERE person_ID = ? AND ID = ?");
        mysqli_stmt_bind_param($stmt, "ii", $ID, $vID);
    }

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            return true;
        }
    } else {
        error_log("Delete failed: " . mysqli_error($conn));
    }

    return false;
}