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
                     <title>Document</title>
        </head>
        <body>
        <h1>Edit Facility</h1>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>Facility Name</td>
            <td id='border'>Address</td>
            <td id='border'>City</td>
            <td id='border'>Province</td>
            <td id='border'>postal Code</td>
            <td id='border'>Phone Number</td>
            <td id='border'>Web address</td>
            <td id='border'>Capacity</td>";

$sql = "SELECT f.ID, m.ID as MID, f.minister_ID, f.facilityName, f.address, f.city, f.province, f.postalCode, f.phoneNumber, f.webaddress, f.capacity, m.minister_ID, mf.managementType, ef.isHighSchool, ef.isMiddleSchool, ef.isPrimarySchool
        FROM `Facility` f
        LEFT JOIN `ManagementFacility` mf ON mf.ID = f.ID
        LEFT JOIN `EducationFacility` ef ON ef.ID = f.ID
        LEFT JOIN `Ministry` m ON m.minister_ID = f.minister_ID
        WHERE f.ID = " . $_GET['ID'];

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die();
}

if ($row['managementType'] !== null) {
    echo "
        <td id='border'>Management Type</td>";
} else {
    echo "
        <td id='border'>is PrimarySchool</td>
        <td id='border'>is MiddleSchool</td>
        <td id='border'>is HighSchool</td>";
}

echo "</tr><tr>
            <td id='border'>" . $row['ID'] . "</td>
            <td><input type='text' id='facilityName' value='" . htmlspecialchars($row['facilityName']) . "'></td>
            <td><input type='text' id='address' value='" . htmlspecialchars($row['address']) . "'></td>
            <td><input type='text' id='city' value='" . htmlspecialchars($row['city']) . "'></td>
            <td><input type='text' id='province' value='" . htmlspecialchars($row['province']) . "'></td>
            <td><input type='text' id='postalCode' value='" . htmlspecialchars($row['postalCode']) . "'></td>
            <td><input type='text' id='phoneNumber' value='" . htmlspecialchars($row['phoneNumber']) . "'></td>
            <td><input type='text' id='webaddress' value='" . htmlspecialchars($row['webaddress']) . "'></td>
            <td><input type='text' id='capacity' value='" . htmlspecialchars($row['capacity']) . "'></td>";


if ($row['managementType'] !== null) {
    $managementTypes = ['HeadOffice', 'General'];

    $managementTypeOption = "";
    foreach ($managementTypes as $type) {
        if ($type == $row['managementType']) {
            $managementTypeOption .= "<option value='$type' selected>$type</option>";
        } else {
            $managementTypeOption .= "<option value='$type'>$type</option>";
        }
    }

    echo " <td>
                <select id='managementType' name='managementType' required>
                    $managementTypeOption
                </select>
            </td>";
} else {
    echo "<td><input type='checkbox' id='isPrimarySchool' name='isPrimarySchool' value='1'" . ($row['isPrimarySchool'] ? " checked='checked'" : "") . "/></td>
        <td><input type='checkbox' id='isMiddleSchool' name='isMiddleSchool' value='1'" . ($row['isMiddleSchool'] ? " checked='checked'" : "") . "/></td>
        <td><input type='checkbox' id='isHighSchool' name='isHighSchool' value='1'" . ($row['isHighSchool'] ? " checked='checked'" : "") . "/></td>";
}

echo "<td><a href='javascript:void(0);' onclick='UpdateFacility(" . $row['ID'] . ", " . $row['minister_ID'] . ", " . $row['MID'] . ");'>Update</a></td>
      <td><a href='Facility.php?mID=" . $row['minister_ID'] . "&ID=" . $row['MID'] . "'>Cancel</a></td>
      </tr>
        
";
?>
</table>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function UpdateFacility(ID, minister_ID, MID) {
        const facilityName = $("#facilityName").val();
        const address = $("#address").val();
        const city = $("#city").val();
        const province = $("#province").val();
        const postalCode = $("#postalCode").val();
        const phoneNumber = $("#phoneNumber").val();
        const webaddress = $("#webaddress").val();
        const capacity = $("#capacity").val();
        const isPrimarySchool = $("#isPrimarySchool").is(':checked') ? 1 : 0;
        const isMiddleSchool = $("#isMiddleSchool").is(':checked') ? 1 : 0;
        const isHighSchool = $("#isHighSchool").is(':checked') ? 1 : 0;
        const managementType = $("#managementType").val();


        if (confirm("Are you sure you want to edit this employee?")) {
            $.ajax({
                url: 'editFacilityRequest.php',
                type: 'post',
                data: {
                    ID: ID,
                    facilityName: facilityName,
                    address: address,
                    city: city,
                    province: province,
                    postalCode: postalCode,
                    phoneNumber: phoneNumber,
                    webaddress: webaddress,
                    capacity: capacity,
                    isPrimarySchool: isPrimarySchool,
                    isMiddleSchool: isMiddleSchool,
                    isHighSchool: isHighSchool,
                    managementType: managementType
                },
                success: function (response) {
                    if (response.includes("Success")) {
                        alert("Successfully edited Ministry");
                        location.replace("Facility.php?mID=" + minister_ID + "&ID=" + MID);
                    } else {
                        alert("Error in editing employee.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown);
                }
            });
        }
    }
</script>
</body>
</html>