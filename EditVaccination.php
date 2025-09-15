<?php
global $conn;
require_once("../database.php");

    echo "
    <!doctype html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
        <meta http-equiv='X-UA-Compatible' content='ie=edge'>
        <title>Edit Vaccination</title>
    </head>
    <body>
    <h1>Edit Vaccination</h1>
        <table>
            <tr>
                <td class='border'>ID</td>
                <td class='border'>Vaccination Type</td>
                <td class='border'>Vaccination Date</td>
            </tr>";


$sql = "SELECT p.ID, v.ID as vID, v.vaccinationType, v.vaccinationDate
FROM `Person` p, `Vaccination` v
WHERE p.ID = v.person_ID
AND p.ID = " . $_GET['ID'];
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row){
    die();
}

$vaccinationType = ['Pfizer', 'Moderna', 'AstraZeneca', 'Johnson & Johnson', 'Other'];

$vaccinationTypeOptions = "";
foreach ($vaccinationType as $type) {
    if ($type == $row['vaccinationType']) {
        $vaccinationTypeOptions .= "<option value='$type' selected>$type</option>";
    } else {
        $vaccinationTypeOptions .= "<option value='$type'>$type</option>";
    }
}

echo "
        <tr>
            <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
              <td>
                    <select id='vaccinationType' name='vaccinationType' required>
                    $vaccinationTypeOptions
                    </select>
                
            <td><input type='date' id='vaccinationDate' value='" . htmlspecialchars($row['vaccinationDate']) . "'></td>
        ";

echo "
    <td><a href='javascript:void(0);' onclick='updateVaccination(\"" . $row['ID'] . "\", \"" . $row['vID'] . "\")'>Update</a></td>
    </tr>
    </table>
    </body>
    </html>
    ";
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function updateVaccination(ID, vID) {
        const vaccinationType = $('#vaccinationType').val();
        const vaccinationDate = $('#vaccinationDate').val();
        if (confirm("Are you sure you want to edit this vaccine?")) {
            $.ajax({
                url: 'EditVaccinationRequest.php',
                type: 'post',
                data: {
                    vID: vID,
                    vaccinationType: vaccinationType,
                    vaccinationDate: vaccinationDate
                },
                success: function (response) {
                    if (response.includes("Success")) {

                        alert("success");

                        location.replace("DisplayVaccination.php?ID=" + ID);
                    } else {
                        alert("Error in editing vaccine.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown);
                }
            });
        }
    }
</script>