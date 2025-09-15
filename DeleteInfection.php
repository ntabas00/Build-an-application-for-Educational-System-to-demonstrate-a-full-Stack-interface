<?php
require_once ("../database.php");

if (isset($_POST['ID'])) {
    $ID = $_POST['ID'];
    if (!isset($_POST['iID'])) {
        if (DeleteInfection($ID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    } else {
        $iID = $_POST['iID'];
        if (DeleteInfection($ID, $iID)) {
            echo "Success";
        } else {
            echo "Failed";
        }
    }
}

function DeleteInfection($ID, $iID = null): bool
{
    global $conn;

    if ($iID == null) {
        $stmt = mysqli_prepare($conn, "DELETE FROM `Infection` WHERE person_ID = ?");
        mysqli_stmt_bind_param($stmt, "i", $ID);
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM `Infection` WHERE person_ID = ? AND ID = ?");
        mysqli_stmt_bind_param($stmt, "ii", $ID, $iID);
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
