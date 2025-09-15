<?php
global $conn;
require_once("../database.php");
?>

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
<h1>List of All Facilities</h1>
<table>
    <tr>
        <td id='border'>ID</td>
        <td id='border'>First Name</td>
        <td id='border'>Last Name</td>
        <td id='border'>Facility Name</td>
        <td id='border'>Address</td>
        <td id='border'>City</td>
        <td id='border'>Province</td>
        <td id='border'>Postal Code</td>
        <td id='border'>Phone Number</td>
        <td id='border'>Web address</td>
        <td id='border'>Type</td>
        <td id='border'>Capacity</td>
        <td id='border'>Number of Employees</td>
    </tr>
    <?php

    $sql = "SELECT f.ID,f.facilityName, f.address, f.city, f.province,f.postalCode,f.phoneNumber, f.webaddress, f.capacity,
CASE
    WHEN MF.ID IS NOT NULL THEN 'Management'
    WHEN EF.ID IS NOT NULL THEN 'Education'
    ELSE 'Ministry'
END AS facilityType,
P.firstName,
P.lastName,
COUNT(E.ID) AS Number_of_Employees
FROM Facility f
LEFT JOIN ManagementFacility MF ON f.ID = MF.ID
LEFT JOIN EducationFacility EF ON f.ID = EF.ID
LEFT JOIN Employee E ON f.ID = E.facility_ID
LEFT JOIN Person P ON MF.president_ID = P.ID
GROUP BY f.ID, f.facilityName, f.address, f.city, f.province, f.postalCode, f.phoneNumber, f.webaddress, P.firstName, P.lastName, f.capacity
ORDER BY f.province ASC, f.city ASC, facilityType ASC, Number_of_Employees ASC;";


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
                <td id='border'>" . $row['facilityName'] . "</td>
                <td id='border'>" . $row['address'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['province'] . "</td>
                <td id='border'>" . $row['postalCode'] . "</td>
                <td id='border'>" . $row['phoneNumber'] . "</td>
                <td id='border'>" . $row['webaddress'] . "</td>
                <td id='border'>" . $row['facilityType'] . "</td>
                <td id='border'>" . $row['capacity'] . "</td>
                <td id='border'>" . $row['Number_of_Employees'] . "</td>";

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

