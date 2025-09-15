<?php
global $conn;
require_once("../../database.php");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ministry</title>
</head>
<body>
<h1>Ministry</h1>
<a href="AddMinistry.php">Add a new Ministry</a>
<table>
    <tr>
        <td id="border"><b>ID</td>
        <td id="border"><b>Ministry Name</td>
        <td id='border'>Minister's Name</td>
        <td id='border'>Minister's City</td>
        <td id='border'>Total Number of Management Facilities</td>
        <td id='border'>Total Number of Educational Facilities</td>
    </tr>
    <?php


    $sql = "SELECT m.ID, m.minister_ID, f.facilityName, p.firstName, p.lastName, p.city, 
          (SELECT COUNT(*) FROM ManagementFacility mf, Facility f WHERE f.ID = mf.ID AND f.minister_ID = p.ID) AS totalNumberOFManagementFacilities, 
          (SELECT COUNT(*) FROM EducationFacility ef, Facility f WHERE f.ID = ef.ID AND f.minister_ID = p.ID) AS totalNumberOFEducationalFacilities
            FROM Ministry m
            JOIN Person p ON m.minister_ID = p.ID
            JOIN Facility f on m.ID = f.ID
            GROUP BY p.firstName, p.lastName, p.city
            ORDER BY p.city ASC, totalNumberOFEducationalFacilities DESC;";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        $row = mysqli_fetch_assoc($query);
        if ($row == null) {
            echo "</table><i> There are no Ministries";
        } else {
            while ($row != null) {
                echo "<tr><td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . $row['facilityName'] . "</td>
                <td id='border'>" . $row['firstName'] . " " . $row['lastName'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['totalNumberOFManagementFacilities'] . "</td>
                <td id='border'>" . $row['totalNumberOFEducationalFacilities'] . "</td>
                <td id='border'><a href='javascript:void(0);' onclick='loadIframe(\"../Facility.php?mID=" . htmlspecialchars($row['minister_ID']) . "&ID=" . $row['ID'] . "\")'>Display</a></td>
                <td id='border'><a href='EditMinistry.php?ID=" . htmlspecialchars($row['ID']) . "'>Edit</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='deleteMinistry(\"" . $row['ID'] . "\")''>Delete</a></td>
</td></tr>";
                $row = mysqli_fetch_assoc($query);
            }
        }
    } else {
        echo "<tr><td id='border'>No query</td></tr>";
    }
    ?>
    <br>
</table>
<iframe title="Facility" id="ministryIframe" width="100%" height="700px"></iframe>
<button onclick="window.location.href='../../index.php';">Return</button>
</body>
</html>
<script>
    function loadIframe(url) {
        var iframe = document.getElementById('ministryIframe');
        iframe.src = url;
    }
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
    function deleteMinistry(id) {
        if (confirm("Are you sure you want to delete this ministry?")) {
            $.ajax({
                url: '../deleteFacilityRequest.php',
                type: 'post',
                data: {
                    ID: id,
                    isMinistry: true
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