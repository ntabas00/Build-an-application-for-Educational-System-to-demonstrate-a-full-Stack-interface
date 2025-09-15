<?php
global $conn;
require_once("../database.php");

$sql = "SELECT v.ID, v.person_ID, p.firstName, p.lastName, v.vaccinationType, v.vaccinationDate
        FROM `Vaccination` v
        INNER JOIN `Person` p ON v.person_ID = p.ID
        where v.person_ID = " . $_GET['ID'];

$query = mysqli_query($conn, $sql);

if($query) {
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
        <h1>Selected Vaccination</h1>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>First Name</td>
            <td id='border'>Last Name</td>
            <td id='border'>Vaccination Type</td>
            <td id='border'>Vaccination Date</td>
        </tr>
";
    do {
        echo "
            <tr>
                <td id='border'>" . $row['person_ID'] . "</td>
                <td id='border'>" . $row['firstName'] . "</td>
                <td id='border'>" . $row['lastName'] . "</td>
                <td id='border'>" . $row['vaccinationType'] . "</td>
                <td id='border'>" . $row['vaccinationDate'] . "</td>
                <td id='border'><a href='EditVaccination.php?ID=" . htmlspecialchars($row['person_ID']) . "'>Edit</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='deleteVaccination(\"" . $row['person_ID'] . "\", \"" . $row['ID'] . "\")'>Delete</a></td>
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
    function deleteVaccination(id, vID) {
        console.log(vID);
        if (confirm("Are you sure you want to delete this persons vaccination?")) {
            $.ajax({
                url: 'deleteVaccination.php',
                type: 'post',
                data: {
                    ID: id,
                    vID: vID
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Vaccination deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting vaccination.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>

