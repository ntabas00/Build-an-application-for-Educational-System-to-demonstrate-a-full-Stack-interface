<?php
global $conn;
require_once("../database.php");


$sql = "SELECT s.ID, f.ID as 'facility_ID', f.facilityName, p.firstName, p.lastName, s.schoolLevel, s.startDate, s.endDate
FROM `Person` p

JOIN `Student` s ON p.ID = s.ID
JOIN `Facility`f on f.ID= s.education_ID   
JOIN `EducationFacility` ef ON ef.ID = s.education_ID
WHERE p.ID = " . $_GET['ID'];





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
        
        
        
        
           <h1>Selected Student</h1>
        <table>
        
        
           <tr >
         
            <td id='border'>ID</td>
            <td id='border'>Facility Name</td>
            <td id='border'>First Name</td>
            <td id='border'>Last Name</td>
            <td id='border'>School Level</td>
            <td id='border'>Start Date</td>
            <td id='border'>End Date</td>
           
        </tr>
        
    ";
    do {

        $endDate = $row['endDate'];
        echo "
            <tr>
                <td id=\"border\">" . htmlspecialchars($row['ID']) . htmlspecialchars($row['facility_ID']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['facilityName']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['firstName']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['lastName']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['schoolLevel']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['startDate']) . "</td>
                " . ($row['endDate'] !== null ? "<td id=\"border\">" . htmlspecialchars($row['endDate']) . "</td>" : "<td id=\"border\">NULL</td>") . "
               
                <td><a href='EditStudent.php?ID=" . $row['ID'] . "&FID=" . $row['facility_ID'] . "'>Edit</a></td>
                <td><a href='javascript:void(0);' onclick='deleteStudent(\"" . $row['ID'] . "\", \"" . $row['facility_ID'] . "\")'>Delete</a></td>
                 <td><a href='javascript:void(0);' onclick='DeregisterStudent(\"" . $row['ID'] . "\", \"" . $row['facility_ID'] . "\")'>Cancel Registration</a></td>

            </tr>";
    } while ($row = mysqli_fetch_assoc($query));

    echo "
    </table>
    </body>
    </html>
    ";
} ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function deleteStudent(id, EducationFacilityID) {
        if (confirm("Are you sure you want to delete this employee from this facility?")) {
            $.ajax({
                url: 'deleteStudentRequest.php',
                type: 'post',
                data: {
                    ID: id,
                    EducationFacilityID: EducationFacilityID
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Student deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in Student employee.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
    function DeregisterStudent(id, facility_ID) {
        if (confirm("Are you sure you want to deregister this std from this facility?")) {
            $.ajax({
                url: 'deregisterStudent.php',
                type: 'post',
                data: {
                    ID: id,
                    facility_ID: facility_ID

                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Student deregister successfully.");
                        location.reload();
                    } else {
                        alert("Error!!!.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>

