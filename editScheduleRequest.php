<?php
global $conn;
require_once('../../database.php');

$ID = $_POST['ID'];
$startTime = $_POST['startTime'];
$endTime = $_POST['endTime'];

$sql_deleteSchedule = "UPDATE `ScheduleTable` 
 SET startTime = '$startTime', endTime = '$endTime'
 WHERE ID = " . $ID;

$query = mysqli_query($conn, $sql_deleteSchedule);

if ($query) {
    echo 'Success';
} else {
    echo 'Failure';
}