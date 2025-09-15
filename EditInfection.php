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
        <title>Edit Infection</title>
    </head>
    <body>
    <h1>Edit Infection</h1>
        <table>
            <tr>
                <td class='border'>ID</td>
                <td class='border'>Infection Type</td>
                <td class='border'>Infection Date</td>
            </tr>";


$sql = "SELECT p.ID, i.ID as iID, i.infectionType, i.infectionDate
FROM `Person` p, `Infection` i
WHERE p.ID = i.person_ID
AND i.ID = " . $_GET['ID'];
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row){
    die();
}

$infectionType = ['Covid-19', 'SARS-Cov-2 Variant', 'Other'];

$infectionTypeOptions = "";
foreach ($infectionType as $type) {
    if ($type == $row['infectionType']) {
        $infectionTypeOptions .= "<option value='$type' selected>$type</option>";
    } else {
        $infectionTypeOptions .= "<option value='$type'>$type</option>";
    }
}

echo "
        <tr>
            <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
              <td>
                    <select id='infectionType' name='infectionType' required>
                    $infectionTypeOptions
                    </select>
                
            <td><input type='date' id='infectionDate' value='" . htmlspecialchars($row['infectionDate']) . "'></td>
        ";

echo "
    <td><a href='javascript:void(0);' onclick='updateInfection(\"" . $row['ID'] . "\", \"" . $row['iID'] . "\")'>Update</a></td>
    </tr>
    </table>
    </body>
    </html>
    ";
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function updateInfection(ID, iID) {
        const infectionType = $('#infectionType').val();
        const infectionDate = $('#infectionDate').val();
        if (confirm("Are you sure you want to edit this infection?")) {
            $.ajax({
                url: 'EditInfectionRequest.php',
                type: 'post',
                data: {
                    iID: iID,
                    infectionType: infectionType,
                    infectionDate: infectionDate
                },
                success: function (response) {
                    if (response.includes("Success")) {

                        alert("success");

                        location.replace("DisplayInfection.php?ID=" + ID);
                    } else {
                        alert("Error in editing infection.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown);
                }
            });
        }
    }
</script>
