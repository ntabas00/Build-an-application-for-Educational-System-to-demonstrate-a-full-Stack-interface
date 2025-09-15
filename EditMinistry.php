<?php
global $conn;
require_once("../../database.php");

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
        <h1>Edit Ministry</h1>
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
            <td id='border'>Capacity</td>
        </tr>";

$sql = "SELECT f.ID, f.facilityName, f.address, f.city, f.province, f.postalCode, f.phoneNumber, f.webaddress, f.capacity, m.minister_ID
        FROM `Facility` f 
        JOIN `Ministry` m ON m.minister_ID = f.minister_ID
        WHERE f.ID = " . $_GET['ID'];

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die();
}

echo "<tr>
            <td id='border'>" . $row['ID'] . "</td>
            <td><input type='text' id='facilityName' value='" . htmlspecialchars($row['facilityName']) . "'></td>
            <td><input type='text' id='address' value='" . htmlspecialchars($row['address']) . "'></td>
            <td><input type='text' id='city' value='" . htmlspecialchars($row['city']) . "'></td>
            <td><input type='text' id='province' value='" . htmlspecialchars($row['province']) . "'></td>
            <td><input type='text' id='postalCode' value='" . htmlspecialchars($row['postalCode']) . "'></td>
            <td><input type='text' id='phoneNumber' value='" . htmlspecialchars($row['phoneNumber']) . "'></td>
            <td><input type='text' id='webaddress' value='" . htmlspecialchars($row['webaddress']) . "'></td>
            <td><input type='text' id='capacity' value='" . htmlspecialchars($row['capacity']) . "'></td>
            <td><a href='javascript:void(0);' onclick='UpdateFacility(" . $row['ID'] . ");'>Update</a></td>
            <td><a href='Ministry.php' '>Cancel</a></td>
        </tr>
        
";
?>
</table>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function UpdateFacility(ID) {
        const facilityName = $("#facilityName").val();
        const address = $("#address").val();
        const city = $("#city").val();
        const province = $("#province").val();
        const postalCode = $("#postalCode").val();
        const phoneNumber = $("#phoneNumber").val();
        const webaddress = $("#webaddress").val();
        const capacity = $("#capacity").val();


        if (confirm("Are you sure you want to edit this employee?")) {
            $.ajax({
                url: '../editFacilityRequest.php',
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
                    capacity: capacity
                },
                success: function (response) {
                    if (response.includes("Success")) {
                        alert("Successfully edited Ministry");
                        location.replace("Ministry.php");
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