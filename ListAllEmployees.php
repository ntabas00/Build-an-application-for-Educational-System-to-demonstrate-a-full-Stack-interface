<?php
global $conn;
require_once("../database.php");
$ID = $_GET['ID'];

$sql = "SELECT e.ID, e.employeeType, p.firstName, p.lastName, e.startDate, p.dob, p.medicareCardNumber, p.phoneNumber, p.address, p.city, p.province, p.postalCode, p.citizenship, p.email, f.facilityName
FROM Employee e
JOIN Person p ON e.ID = p.ID
JOIN Facility f ON e.facility_ID = f.ID
WHERE f.ID = $ID AND e.endDate IS NULL -- to ensure the employee is currently working
GROUP BY e.employeeType, p.firstName, p.lastName
ORDER BY e.employeeType ASC, p.firstName ASC, p.lastName ASC;";

$query = mysqli_query($conn, $sql);
if ($query) {
    $row = mysqli_fetch_assoc($query);
    $facilityName = $row['facilityName'];
    echo "
<!doctype html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport'
          content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='ie=edge'>
    <title>Facility</title>
</head>
<body>
<h1>List of All Employees in $facilityName</h1>
<table>
    <tr>
        <td id='border'>ID</td>
        <td id='border'>Role</td>
        <td id='border'>First Name</td>
        <td id='border'>Last Name</td>
        <td id='border'>Start Date</td>
        <td id='border'>Date of Birth</td>
        <td id='border'>Phone Number</td>
        <td id='border'>Medicare Card Number</td>
        <td id='border'>Address</td>
        <td id='border'>Postal Code</td>
        <td id='border'>City</td>
        <td id='border'>Province</td>
        <td id='border'>Citizenship</td>
        <td id='border'>Email</td>
    </tr>";


    if ($row == null) {
        echo "</table><i> There are no employees in any facility. </i>";
    } else {
        while ($row != null) {
            echo "<tr><td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . $row['employeeType'] . "</td>
                <td id='border'>" . $row['firstName'] . "</td>
                <td id='border'>" . $row['lastName'] . "</td>
                <td id='border'>" . $row['startDate'] . "</td>
                <td id='border'>" . $row['dob'] . "</td>
                <td id='border'>" . $row['phoneNumber'] . "</td>
                <td id='border'>" . $row['medicareCardNumber'] . "</td>
                <td id='border'>" . $row['address'] . "</td>
                <td id='border'>" . $row['postalCode'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['province'] . "</td>
                <td id='border'>" . $row['citizenship'] . "</td>
                <td id='border'>" . $row['email'] . "</td>";

            $row = mysqli_fetch_assoc($query);
        }
    }
} else {
    echo "<tr><td id='border'>No query</td></tr>";
}
?>
<br>
</table>
<button onclick="history.back()">Return</button>
</body>
</html>

