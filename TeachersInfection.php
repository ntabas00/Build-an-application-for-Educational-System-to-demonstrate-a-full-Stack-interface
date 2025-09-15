<?php
global $conn, $row;
require_once("../database.php");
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
        <h1>Teachers who Got Infected</h1>
    
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>First Name</td>
            <td id='border'>Last Name</td>
            <td id='border'>Infection Date</td>
            <td id='border'>Facility Name</td>
        </tr>";

$sql = "SELECT p.ID,p.firstName, p.lastName, i.infectionDate, f.facilityName
        FROM `Person` p
        JOIN `Infection` i ON p.ID = i.person_ID
        JOIN `Employee` e ON p.ID = e.ID
        JOIN `Facility` f ON e.facility_ID = f.ID
        WHERE i.infectionType = 'COVID-19' AND i.infectionDate >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND employeeType IN ('SecondaryTeacher','ElementaryTeacher')
        ORDER BY f.facilityName ASC, p.firstName ASC;";
$query = mysqli_query($conn, $sql);


while ($row = mysqli_fetch_assoc($query)) {
    echo "
        <tr>
            <td id='border'>" . $row['ID'] . "</td>
            <td id='border'>" . $row['firstName'] . "</td>
            <td id='border'>" . $row['lastName'] . "</td>
            <td id='border'>" . $row['infectionDate'] . "</td>
            <td id='border'>" . $row['facilityName'] . "</td>
        </tr>
    ";
}

echo "
</table>
<button onclick=\"window.location.href='Infection.php'\">Return</button>
</body>
</html>
";

?>


