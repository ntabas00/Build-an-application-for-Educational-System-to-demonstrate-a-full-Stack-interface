<?php
global $conn;
require_once("../database.php");

$sql = "SELECT i.ID,i.person_ID,p.firstName, p.lastName, i.infectionType, i.infectionDate
FROM `Infection` i 
Join `Person` p on i.person_ID = p.ID
WHERE p.id = 12";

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
        <h1>Selected Infection</h1>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>First Name</td>
            <td id='border'>Last Name</td>
            <td id='border'>Infection Type</td>
            <td id='border'>Infection Date</td>
        </tr>
";
    do {
        echo "
            <tr>
                <td id='border'>" . $row['person_ID'] . "</td>
                <td id='border'>" . $row['firstName'] . "</td>
                <td id='border'>" . $row['lastName'] . "</td>
                <td id='border'>" . $row['infectionType'] . "</td>
                <td id='border'>" . $row['infectionDate'] . "</td>
                <td id='border'><a href='EditInfection.php?ID=" . htmlspecialchars($row['ID']) . "'>Edit</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='deleteInfection(\"" . $row['person_ID'] . "\", \"" . $row['ID'] . "\")'>Delete</a></td>
            </tr>
        ";
    } while ($row = mysqli_fetch_assoc($query));

    echo "
        </table>
        </body>
        </html>

    ";
} else {
    echo "Query failed";
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function deleteInfection(id, iID) {
        console.log(iID);
        if (confirm("Are you sure you want to delete this persons vaccination?")) {
            $.ajax({
                url: 'deleteInfection.php',
                type: 'post',
                data: {
                    ID: id,
                    iID: iID
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Infection deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting infection.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>
