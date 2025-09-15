<?php
global $conn;
require_once("../database.php");

$sql = "SELECT e.ID, e.facility_ID, f.facilityName, p.firstName, p.lastName, e.employeeType, e.startDate, e.endDate
FROM `Person` p 
JOIN `Employee` e ON p.ID = e.ID
JOIN `Facility` f ON e.facility_ID = f.ID
WHERE p.ID = " . $_GET['ID'] . "
AND NOT e.employeeType = 'President'";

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
        <h1>" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</h1>
        <fieldset style='border: black 1px solid'>  
            <a href='javascript:void(0);' onclick='displaySchedulePeriod(" . $row['ID'] . ")'>View All Schedules</a> between
            <input type='date' id='startDate' value='" . htmlspecialchars(date('Y-m-d')) . "'>
            and
            <input type='date' id='endDate' value='" . null . "'> (Leave empty to check for one day)
        </fieldset>
        <fieldset>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>Facility Name</td>
            <td id='border'>Employee Type</td>
            <td id='border'>Start Date</td>
            <td id='border'>End Date</td>
            <td id='border'>Specialized Subject</td>
            <td id='border'>isSchoolAdministrator</td>
            <td id='border'>isProgramDirector</td>
            <td id='border'>isCounselor</td>
        </tr>
       
        
    ";
    do {
        $sql_SecondaryTeacher = "SELECT s.ID, s.specializedSubject, s.isCounselor, s.isProgramDirector, s.isSchoolAdministrative
        FROM `SecondaryTeacher` s
        WHERE s.ID = " . $_GET['ID'] . "
        AND s.facility_ID = " . $row['facility_ID'];

        $query_SecondaryTeacher = mysqli_query($conn, $sql_SecondaryTeacher);
        $row_SecondaryTeacher = mysqli_fetch_assoc($query_SecondaryTeacher);

        $lastRow = "<td id='border'>N/A</td>
        <td id='border'>N/A</td>
        <td id='border'>N/A</td>
        <td id='border'>N/A</td>";


        if ($row_SecondaryTeacher) {
            $lastRow = "<td id='border'>" . $row_SecondaryTeacher['specializedSubject'] . "</td>
                <td id='border'>" . ($row_SecondaryTeacher['isSchoolAdministrative'] ? 'Yes' : 'No') . "</td>
                <td id='border'>" . ($row_SecondaryTeacher['isProgramDirector'] ? 'Yes' : 'No') . "</td>
                <td id='border'>" . ($row_SecondaryTeacher['isCounselor'] ? 'Yes' : 'No') . "</td>";
        }
        $endDate = $row['endDate'];
        echo "
            <tr>
                <td id=\"border\">" . htmlspecialchars($row['ID']) . htmlspecialchars($row['facility_ID']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['facilityName']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['employeeType']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['startDate']) . "</td>
                " . ($row['endDate'] !== null ? "<td id=\"border\">" . htmlspecialchars($row['endDate']) . "</td>" : "<td id=\"border\">NULL</td>") . "
                " . $lastRow . "
                <td><a href='Schedule/ScheduleEmployee.php?ID=" . $row['ID'] . "&FID=" . $row['facility_ID'] . "'>Schedule</a></td>
                <td><a href='EditEmployee.php?ID=" . $row['ID'] . "&FID=" . $row['facility_ID'] . "'>Edit</a></td>
                <td><a href='javascript:void(0);' onclick='deleteEmployee(\"" . $row['ID'] . "\", \"" . $row['facility_ID'] . "\", \"" . $row['employeeType'] . "\")'>Delete</a></td>
            </tr>";
    } while ($row = mysqli_fetch_assoc($query));

    echo "
    </table>
    </fieldset>
    </body>
    </html>
    ";
} ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function displaySchedulePeriod(id) {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        window.location.href = "Schedule/DisplaySchedulePeriod.php?ID=" + id + "&startDate=" + startDate + "&endDate=" + endDate;
    }

    function deleteEmployee(id, facilityID, isSecondaryTeacher) {
        if (confirm("Are you sure you want to delete this employee from this facility?")) {
            $.ajax({
                url: 'deleteEmployeeRequest.php',
                type: 'post',
                data: {
                    ID: id,
                    facilityID: facilityID,
                    isSecondaryTeacher: (isSecondaryTeacher === 'SecondaryTeacher')
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Employee deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting employee.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>

<link rel="stylesheet" type="text/css" href="style.css">