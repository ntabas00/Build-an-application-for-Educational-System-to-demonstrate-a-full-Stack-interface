<?php
global $conn;
require_once("../database.php");

$ID = $_GET['ID'];

$sql = "SELECT p.ID, p.firstName, p.lastName, e.employeeType
FROM ScheduleTable s
JOIN Employee e ON s.employee_ID = e.ID
JOIN Person p ON e.ID = p.ID
JOIN EducationFacility ef ON e.facility_ID = ef.ID
WHERE s.facility_ID = $ID
AND s.scheduleDate BETWEEN DATE_SUB(CURDATE(), INTERVAL 2 WEEK) AND CURDATE()
AND (e.employeeType = 'SecondaryTeacher' OR e.employeeType = 'ElementaryTeacher')
GROUP BY p.ID
ORDER BY employeeType ASC, p.firstName ASC;
";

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
            <td id='border'>Role</td>
        </tr>
       
        
    ";

    do {
        echo "
            <tr>
            <td id=\"border\">" . htmlspecialchars($row['firstName']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['lastName']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['employeeType']) . "</td>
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