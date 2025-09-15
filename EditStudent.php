<?php
global $conn;
require_once("../database.php");


$sql = "SELECT s.ID, f.ID as 'facility_ID', f.facilityName, p.firstName, p.lastName, s.schoolLevel, s.startDate, s.endDate
FROM `Person` p

JOIN `Student` s ON p.ID = s.ID
JOIN `Facility`f on f.ID= s.education_ID   
JOIN `EducationFacility` ef ON ef.ID = s.education_ID


WHERE p.ID = " . $_GET['ID'] . "
AND ef.ID = " . $_GET['FID'];

$query = mysqli_query($conn, $sql);


if ($query) {
    $row = mysqli_fetch_assoc($query);
    echo "
        <!doctype html>
        <html lang='en'>
        <head>
        <meta charset='UTF-8'>
                     <meta name='viewport' content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
                                 <meta http-equiv='X-UA-Compatible' content='ie=edge'>
                     <title>Edit Student</title>
        </head>
        <body>
        <h1>Selected Student</h1>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>EducationFacility Name</td>
            <td id='border'>SchoolLevel</td>
            <td id='border'>Start Date</td>
            <td id='border'>End Date</td>
           
        </tr>
       
        
    ";
    $sql = "SELECT f.facilityName,f.ID  FROM `Facility` f WHERE f.ID  IN (SELECT ef.ID FROM `EducationFacility` ef)";

    $result = mysqli_query($conn, $sql);

    $options = "";
    $currentFacilityName = htmlspecialchars($row['facilityName']);
    if (mysqli_num_rows($result) > 0) {
        while ($optionRow = mysqli_fetch_assoc($result)) {
            $selected = ($optionRow["facilityName"] == $currentFacilityName) ? 'selected' : '';
            $options .= "<option value='" . $optionRow["ID"] . "' $selected>" . $optionRow["facilityName"] . "</option>";
        }
    } else {
        $options = "<option value=''>Empty</option>";
    }

    echo "   
            <td id=\"border\">" . htmlspecialchars($row['ID']) . htmlspecialchars($row['facility_ID']) . "</td>
            <td>
                <select id='facility_ID' name='facility_ID' required>
                    <option value=''>Select</option>
                    $options
                </select>
            </td>
             <td>
            <input type='text' id='schoolLevel_" . $row['ID'] . $row['facility_ID'] . "' value='" . htmlspecialchars($row['schoolLevel']) . "'>
            </td>
            <td>
            <input type='date' id='startDate_" . $row['ID'] . $row['facility_ID'] . "' value='" . htmlspecialchars($row['startDate']) . "'>
            </td>
            " . ($row['endDate'] !== null ? " 
            <td>
            <input type='date' id='endDate_" . $row['ID'] . $row['facility_ID'] . "' value='" . htmlspecialchars($row['endDate']) . "'>
            </td>" : " 
            <td>
            <input type='date' id='endDate_" . $row['ID'] . $row['facility_ID'] . "'>
            </td>") . "
            <td><a href='javascript:void(0);' onclick='editStudent(" . $row['ID'] . ", " . $row['facility_ID'] . ")'>Update</a></td>
        </tr>
        ";


    echo "
    </table>
    </body>
    </html>
    ";
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function editStudent(sid, fid) {
        const education_ID = $("#facility_ID").val();
        const schoolLevel = $("#schoolLevel_" + sid + "" + fid).val();
        const startDate = $("#startDate_" + sid + "" + fid).val();
        const endDate = $("#endDate_" + sid + "" + fid).val();

        console.log(education_ID);

        if (confirm("Are you sure you want to edit this student?")) {
            $.ajax({
                url: 'editStudentRequest.php',
                type: 'post',
                data: {
                    ID: sid,
                    education_ID: education_ID,
                    schoolLevel: schoolLevel,
                    startDate: startDate,
                    endDate: endDate
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Student edited successfully.");
                        location.replace("DisplayStudent.php?ID=" + sid); // To refresh the page

                    } else {
                        alert("Error in editing student.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown);
                }
            });
        }
    }
</script>
