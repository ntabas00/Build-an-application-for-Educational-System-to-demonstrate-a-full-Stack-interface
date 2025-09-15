<?php
global $conn;
require_once("../database.php");

$ID = $_GET['ID'];
$startDate = $_GET['startDate'];
$endDate = $_GET['endDate'];

$sql = "SELECT p.firstName, p.lastName, SUM(TIMESTAMPDIFF(MINUTE, s.startTime, s.endTime) / 60.0) AS totalHours
    FROM ScheduleTable s
    JOIN Employee e ON s.employee_ID = e.ID AND e.facility_ID = s.facility_ID
    JOIN Person p ON e.ID = p.ID
    WHERE s.facility_ID = '$ID'
    AND s.scheduleDate BETWEEN '$startDate' AND '$endDate'
    AND (e.employeeType = 'SecondaryTeacher' OR e.employeeType = 'ElementaryTeacher')
    GROUP BY p.ID, p.firstName, p.lastName
    ORDER BY p.firstName ASC, p.lastName ASC";

$query = mysqli_query($conn, $sql);

if ($query) {
    $row = mysqli_fetch_assoc($query);
    if ($row <= 0) {
        echo "No results to show";
        echo "<br><button onclick='window.history.back()'>Return</button>";
        die();
    }
    echo "
        <!doctype html>
        <html lang='en'>
        <head>
        <meta charset='UTF-8'>
                     <meta name='viewport' content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
                                 <meta http-equiv='X-UA-Compatible' content='ie=edge'>
                     <title>Document</title>
        </head>
        <body>
        <h1>Teachers who have been on schedule for past 2 weeks</h1>
        <fieldset>
        <table>
         <tr>
            <td id='border'>First Name</td>
            <td id='border'>Last Name</td>
            <td id='border'>Total Hours</td>
        </tr>
       
        
    ";

    do {

        echo "
            <tr>
            <td id=\"border\">" . htmlspecialchars($row['firstName']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['lastName']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['totalHours']) . "</td>
            </tr>";
    } while ($row = mysqli_fetch_assoc($query));

    echo "
    </table>
    </fieldset>
    <button onclick='window.history.back()'>Return</button>
    </body>
    </html>
    ";
}