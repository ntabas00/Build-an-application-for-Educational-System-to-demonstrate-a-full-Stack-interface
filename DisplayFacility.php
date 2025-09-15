<?php
global $conn;
require_once("../database.php");

$ID = $_GET['ID'];
$sql = "SELECT *
FROM `Facility` f 
           JOIN `Ministry` m ON m.minister_ID = f.minister_ID
where m.ID = " . $ID . " 
AND NOT f.ID = m.ID";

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
        <meta charset='UTF-8'>
                     <meta name='viewport' content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
                                 <meta http-equiv='X-UA-Compatible' content='ie=edge'>
                     <title>Document</title>
        </head>
        <body>
        <h1>Selected Facilities</h1>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>Minister ID</td>
            <td id='border'>Facility Name</td>
            <td id='border'>Address</td>
            <td id='border'>City</td>
            <td id='border'>Province</td>
            <td id='border'>postal Code</td>
            <td id='border'>Phone Number</td>
            <td id='border'>Web address</td>
            <td id='border'>Capacity</td>
            <td id='border'>isPrimarySchool</td>
            <td id='border'>isMiddleSchool</td>
            <td id='border'>isHighSchool</td>
            <td id='border'>Management Type</td>
        </tr>";

    do {
        echo "<tr>
                <td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . $row['minister_ID'] . "</td>
                <td id='border'>" . $row['facilityName'] . "</td>
                <td id='border'>" . $row['address'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['province'] . "</td>
                <td id='border'>" . $row['postalCode'] . "</td>
                <td id='border'>" . $row['phoneNumber'] . "</td>
                <td id='border'>" . $row['webaddress'] . "</td>
                <td id='border'>" . $row['capacity'] . "</td>
                <td id='border'><a href='EditFacility.php?ID=" . htmlspecialchars($row['ID']) . "'>Edit</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='DeleteFacility(\"" . $row['ID'] . "\")'>Delete</a></td>
            </tr>";
    } while ($row = mysqli_fetch_assoc($query));
    echo "
</table>
        
        </body>
        </html>";
} else {
    echo "Query Failed";
}

?>