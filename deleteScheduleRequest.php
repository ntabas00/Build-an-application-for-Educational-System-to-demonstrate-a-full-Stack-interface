<?php
global $conn;
require_once('../../database.php');

$ID = $_POST['ID'];

$sql_deleteSchedule = "DELETE FROM `ScheduleTable` WHERE ID = '$ID'";

$query = mysqli_query($conn, $sql_deleteSchedule);

if ($query) {
    echo 'Success';
} else {
    echo 'Failure';
}