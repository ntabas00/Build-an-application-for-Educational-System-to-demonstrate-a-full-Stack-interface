<?php
global $conn;
require_once("../../database.php");
$ID = $_GET['ID'];
$startDate = $_GET['startDate'];
$endDate = $_GET['endDate'];

if ($endDate) {
    $sql = "SELECT f.facilityName, p.firstName, p.lastName, s.scheduleDate, s.startTime, s.endTime
         FROM `Facility` f, `ScheduleTable` s, `Person` p
        WHERE f.ID= s.facility_ID AND f.ID
        AND p.ID = '$ID' and s.employee_ID = p.ID
        AND s.scheduleDate >= '$startDate' AND s.scheduleDate <= '$endDate'
        ORDER BY f.facilityName ASC, s.scheduleDate ASC, s.startTime ASC;";
} else {
    $sql = "SELECT f.facilityName, p.firstName, p.lastName, s.scheduleDate, s.startTime, s.endTime
        FROM `Facility` f, `ScheduleTable` s, `Person` p
        WHERE f.ID=s.facility_ID
        AND p.ID = '$ID'  and s.employee_ID = p.ID
        AND s.scheduleDate = '$startDate'
        ORDER BY f.facilityName ASC, s.scheduleDate ASC, s.startTime ASC;";
}
$query = mysqli_query($conn, $sql);

if ($query) {
    $row = mysqli_fetch_assoc($query);
    if ($row <= 0) {
        echo "No results to show";
        die();
    }
    echo "
        <!doctype html>
        <html lang='en'>
        <head>
        <script>console.log(window.location.href);</script>
        <meta charset='UTF-8'>
                     <meta name='viewport' content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
                                 <meta http-equiv='X-UA-Compatible' content='ie=edge'>
                     <title>Document</title>
        </head>
        <body>
        <h1>" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</h1>
        <fieldset>
        <table>
         <tr>
            <td id='border'>Facility Name</td>
            <td id='border'>Schedule Date</td>
            <td id='border'>Start Time</td>
            <td id='border'>End Time</td>
        </tr> 
    ";

    do {
        echo " <tr>
            <td id=\"border\">" . htmlspecialchars($row['facilityName']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['scheduleDate']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['startTime']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['endTime']) . "</td>
        </tr> ";

    } while ($row = mysqli_fetch_assoc($query));
}

echo "

</table>
</fieldset>
<button onclick='window.location.href=\"../DisplayEmployee.php?ID={$ID}\"'>Return</button>
</body>

</html>
<link rel='stylesheet' type='text/css' href='../style.css'>";