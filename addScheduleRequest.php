<?php
global $conn;
require_once('../../database.php');

$facility_ID = $_POST['facility_ID'];
$employee_ID = $_POST['employee_ID'];
$scheduleDate = $_POST['scheduleDate'];
$startTime = $_POST['startTime'];
$endTime = $_POST['endTime'];

$sql_submitSchedule = "INSERT INTO `ScheduleTable`(`facility_ID`, `employee_ID`, `scheduleDate`, `startTime`, `endTime`)
VALUES ('$facility_ID', '$employee_ID', '$scheduleDate', '$startTime', '$endTime')";

$query = mysqli_query($conn, $sql_submitSchedule);

if ($query) {
    echo 'Success';
} else {
    echo 'Failure';
}