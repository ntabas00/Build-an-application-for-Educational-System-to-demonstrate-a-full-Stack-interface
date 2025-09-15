<?php
global $conn;
require_once("../database.php");

$ID = $_GET['ID'];

$sql = "SELECT f.ID, f.minister_ID, f.facilityName, f.address, f.city, f.province, f.postalCode, 
       f.phoneNumber, f.webaddress, f.capacity, ef.isPrimarySchool, ef.isMiddleSchool, ef.isHighSchool, mf.managementType
        FROM Facility f
        LEFT JOIN EducationFacility ef ON f.ID = ef.ID
        LEFT JOIN ManagementFacility mf ON f.ID = mf.ID
        WHERE f.ID = $ID
        AND (ef.ID IS NOT NULL OR mf.ID IS NOT NULL)";

$query = mysqli_query($conn, $sql);

if ($query) {
    $row = mysqli_fetch_assoc($query);
    if ($row == null) {
        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header('Location: Ministry/Ministry.php');
        }
        exit;

    } else {
        $isEducationFacility = false;
        if ($row['managementType'] === null) {
            $isEducationFacility = true;
        }

        $facilityName = $row['facilityName'];
        $date = new DateTime();          // Current date
        $date->modify('+2 weeks');       // Add 2 weeks
        $modifiedDate = $date->format('Y-m-d');  // Format the date

        echo '
            <!doctype html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport"
                      content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
                <meta http-equiv="X-UA-Compatible" content="ie=edge">
                <title>' . $facilityName . '</title>
            </head>
            <body>
            <h1>' . $facilityName . '</h1>
           
            <fieldset style="border: black 1px solid">  
            <a href="EmailLogs.php?ID=' . $row['ID'] . '">List Email Logs</a>
            <br>
            <a href="ListAllEmployees.php?ID=' . $row['ID'] . '">List of all employees</a>
            <br>
            <a href="ListTeachers.php?ID=' . $row['ID'] . '">List of all teachers who have been on schedule in the last two weeks</a>
            <br>
            <a href="javascript:void(0);" onclick="displayTeacher(\'' . $row['ID'] . '\')">View Teacher\'s Total Hours Scheduled</a> between
            <input type="date" id="startDate" value="' . htmlspecialchars(date('Y-m-d')) . '">
            and
            <input type="date" id="endDate" value="' . htmlspecialchars($modifiedDate) . '"> (Leave empty to check for one day)
        </fieldset>
            <table>
                <tr>
                    <td id="border">ID</td>
                    <td id="border">Type</td>
                    <td id="border">Address</td>
                    <td id="border">City</td>
                    <td id="border">Province</td>
                    <td id="border">postal Code</td>
                    <td id="border">Phone Number</td>
                    <td id="border">Web address</td>
                    <td id="border">Capacity</td>';

        if ($isEducationFacility) {
            echo '
                    <td id="border">is PrimarySchool</td>
                    <td id="border">is MiddleSchool</td>
                    <td id="border">is HighSchool</td>';
        } else {
            echo '
                    <td id="border">Management Type</td>';
        }

        echo "</tr><tr>
                <td id='border'>" . $row['ID'] . "</td>
                <td id='border'>" . ($isEducationFacility ? 'Education Facility' : 'Management Facility') . "</td>
                <td id='border'>" . $row['address'] . "</td>
                <td id='border'>" . $row['city'] . "</td>
                <td id='border'>" . $row['province'] . "</td>
                <td id='border'>" . $row['postalCode'] . "</td>
                <td id='border'>" . $row['phoneNumber'] . "</td>
                <td id='border'>" . $row['webaddress'] . "</td>
                <td id='border'>" . $row['capacity'] . "</td>";
        if ($isEducationFacility)
            echo "
                <td id='border'>" . ($row['isPrimarySchool'] == 1 ? 'Yes' : 'No') . "</td>
                <td id='border'>" . ($row['isMiddleSchool'] == 1 ? 'Yes' : 'No') . "</td>
                <td id='border'>" . ($row['isHighSchool'] == 1 ? 'Yes' : 'No') . "</td>";
        else {
            echo "
                <td id='border'>" . $row['managementType'] . "</td>
                ";

        }


    }
}
?>
</table>
<button onclick='window.history.back()'>Return</button>
</body>
</html>
<script>
    function displayTeacher(id) {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        window.location.href = "DisplayTeacher.php?ID=" + id + "&startDate=" + startDate + "&endDate=" + endDate;
    }
</script>