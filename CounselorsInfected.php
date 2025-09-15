<?php
global $conn;
require_once("../database.php");
?>

<script>console.log(window.location.href)</script>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Facility</title>
</head>
<body>
<h1>Counselors who got Infected at least 3 times</h1>
<table>
    <tr>
        <td id='border'>ID</td>
        <td id='border'>First Name</td>
        <td id='border'>Last Name</td>
        <td id='border'>Start Date</td>
        <td id='border'>Role</td>
        <td id='border'>Date of Birth</td>
        <td id='border'>Email</td>
        <td id='border'>Total Number of Hours</td>
    </tr>
    <?php

    $sql = "WITH ScheduledHours AS (
    SELECT
        employee_ID,
        facility_ID,
        SUM(TIMESTAMPDIFF(MINUTE, startTime, endTime) / 60) AS totalHoursScheduled
    FROM
        ScheduleTable
    GROUP BY
        employee_ID,
        facility_ID
),

 InfectionCount AS (
     SELECT
         person_ID,
         COUNT(ID) AS infectionCount
     FROM
         Infection
     WHERE
             infectionType = 'COVID-19'
     GROUP BY
         person_ID
 )

SELECT
    e.ID,
    p.firstName,
    p.lastName,
    e.startDate,
    CASE
        WHEN e.employeeType = 'SecondaryTeacher' THEN 'Secondary Teacher'
        ELSE 'Unknown'
        END AS role,
    p.dob,
    p.email,
    sh.totalHoursScheduled
FROM
    Employee e
        JOIN
    SecondaryTeacher st ON e.ID = st.ID AND st.facility_ID = e.facility_ID
        JOIN
    Person p ON e.ID = p.ID
        JOIN
    ScheduledHours sh ON e.ID = sh.employee_ID AND sh.facility_ID = e.facility_ID
        JOIN
    InfectionCount ic ON e.ID = ic.person_ID
WHERE
        st.isCounselor = TRUE
  AND e.endDate IS NULL
  AND ic.infectionCount >= 3
GROUP BY
    e.ID,
    p.firstName,
    p.lastName,
    e.startDate,
    e.employeeType,
    p.dob,
    p.email,
    sh.totalHoursScheduled
ORDER BY
    p.firstName ASC,
    p.lastName ASC;
;";


    $query = mysqli_query($conn, $sql);
    if ($query) {
        $row = mysqli_fetch_assoc($query);
        if ($row == null) {
            echo "</table><i> There are no Facilities in the System";
        } else {
            while ($row != null) {
                echo "<tr><td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . $row['firstName'] . "</td>
                <td id='border'>" . $row['lastName'] . "</td>
                <td id='border'>" . $row['startDate'] . "</td>
                <td id='border'>" . $row['role'] . "</td>
                <td id='border'>" . $row['dob'] . "</td>
                <td id='border'>" . $row['email'] . "</td>
                <td id='border'>" . $row['totalHoursScheduled'] ."</td>";

                $row = mysqli_fetch_assoc($query);
            }
        }
    } else {
        echo "<tr><td id='border'>No query</td></tr>";
    }
    ?>
    <br>
</table>
<button onclick="window.location.href='../index.php'">Return</button>
</body>
</html>


