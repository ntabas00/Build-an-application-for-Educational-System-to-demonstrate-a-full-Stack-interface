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
<h1>Facility</h1>
<a href="AddFacility.php?ID=<?php echo $_GET['ID']; ?>&mID=<?php echo $_GET['mID']; ?>">Add a new Facility</a>
<table>
    <tr>
        <td id='border'>ID</td>
        <td id='border'>Minister ID</td>
        <td id='border'>Type</td>
        <td id='border'>Facility Name</td>
        <td id='border'>Address</td>
        <td id='border'>City</td>
        <td id='border'>Province</td>
        <td id='border'>postal Code</td>
        <td id='border'>Phone Number</td>
        <td id='border'>Web address</td>
        <td id='border'>Capacity</td>
        <td id='border'>is PrimarySchool</td>
        <td id='border'>is MiddleSchool</td>
        <td id='border'>is HighSchool</td>
        <td id='border'>Management Type</td>
    </tr>
    <?php
    $mID = $_GET['mID'];
    $ID = $_GET['ID'];

    $sql = "(SELECT ef.ID, f.minister_ID, f.facilityName, f.address, f.city, f.province, f.postalCode, f.phoneNumber, f.webaddress, f.capacity, ef.isPrimarySchool, ef.isMiddleSchool, ef.isHighSchool, NULL as managementType, 'EducationFacility' AS type
             FROM `Facility` f
             LEFT JOIN `EducationFacility` ef ON ef.ID = f.ID
             WHERE f.minister_ID = $mID AND NOT f.ID = $ID AND ef.ID IS NOT NULL)
    
            UNION
    
            (SELECT mf.ID, f.minister_ID, f.facilityName, f.address, f.city, f.province, f.postalCode, f.phoneNumber, f.webaddress, f.capacity, NULL as isPrimarySchool, NULL as isMiddleSchool, NULL as isHighSchool, mf.managementType, 'ManagementFacility' AS type
             FROM `Facility` f
             LEFT JOIN `ManagementFacility` mf ON mf.ID = f.ID
             WHERE f.minister_ID = $mID AND NOT f.ID = $ID AND mf.ID IS NOT NULL)";

    $query = mysqli_query($conn, $sql);
    if ($query) {
        $row = mysqli_fetch_assoc($query);
        if ($row == null) {
            echo "</table><i> There are no Facilities";
        } else {
            while ($row != null) {
                echo "<tr><td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . $row['minister_ID'] . "</td>
                <td id='border'>" . $row['type'] . "</td>
                <td id='border'>" . $row['facilityName'] . "</td>
                <td id='border'>" . $row['address'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['province'] . "</td>
                <td id='border'>" . $row['postalCode'] . "</td>
                <td id='border'>" . $row['phoneNumber'] . "</td>
                <td id='border'>" . $row['webaddress'] . "</td>
                <td id='border'>" . $row['capacity'] . "</td>
                <td id='border'>" . ($row['isPrimarySchool'] == null ? 'N/A' : ($row['isPrimarySchool'] == 1 ? 'Yes' : 'No')) . "</td>
                <td id='border'>" . ($row['isMiddleSchool'] == null ? 'N/A' : ($row['isMiddleSchool'] == 1 ? 'Yes' : 'No')) . "</td>
                <td id='border'>" . ($row['isHighSchool'] == null ? 'N/A' : ($row['isHighSchool'] == 1 ? 'Yes' : 'No')) . "</td>
                <td id='border'>" . ($row['managementType'] == null ? 'N/A' : $row['managementType']) . "</td>
                <td id='border'><a href='SpecificFacility.php?ID=" . htmlspecialchars($row['ID']) . "'>Display</a></td>
                <td id='border'><a href='EditFacility.php?ID=" . htmlspecialchars($row['ID']) . "'>Edit</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='DeleteFacility(\"" . $row['ID'] . "\")'>Delete</a></td></tr>";

                $row = mysqli_fetch_assoc($query);
            }
        }
    } else {
        echo "<tr><td id='border'>No query</td></tr>";
    }
    ?>
    <br>
</table>
</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
    function DeleteFacility(id) {
        if (confirm("Are you sure you want to delete this ministry?")) {
            $.ajax({
                url: 'deleteFacilityRequest.php',
                type: 'post',
                data: {
                    ID: id
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Ministry deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting Ministry.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>
</html>
