<?php
global $conn;
require_once("../database.php");

$sql = "SELECT e.ID, e.facility_ID, f.facilityName, p.firstName, p.lastName, e.employeeType, e.startDate, e.endDate
FROM `Person` p 
JOIN `Employee` e ON p.ID = e.ID
JOIN `Facility` f ON e.facility_ID = f.ID
WHERE p.ID = " . $_GET['ID'] . "
AND f.ID = " . $_GET['FID'];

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
        <title>Document</title>
    </head>
    <body>
        <h1>" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</h1>
        <table>
            <tr>
                <td id='border'>ID</td>
                <td id='border'>Facility Name</td>
                <td id='border'>Employee Type</td>
                <td id='border'>Start Date</td>
                <td id='border'>End Date</td>";

    if ($row['employeeType'] == 'SecondaryTeacher') {
        echo "
        <td id='border' class='headerSecondaryTeacher' style='display: table-cell;'>Specialized Subject</td>
        <td id='border' class='headerSecondaryTeacher' style='display: table-cell;'>isSchoolAdministrator</td>
        <td id='border' class='headerSecondaryTeacher' style='display: table-cell;'>isProgramDirector</td>
        <td id='border' class='headerSecondaryTeacher' style='display: table-cell;'>isCounselor</td>";
    } else {
        echo "
        <td id='border' class='headerSecondaryTeacher' style='display: none;'>Specialized Subject</td>
        <td id='border' class='headerSecondaryTeacher' style='display: none;'>isSchoolAdministrator</td>
        <td id='border' class='headerSecondaryTeacher' style='display: none;'>isProgramDirector</td>
        <td id='border' class='headerSecondaryTeacher' style='display: none;'>isCounselor</td>";
    }

    echo "
            </tr>";
    
    $sql = "SELECT f.ID, f.facilityName 
            FROM `Facility` f
            WHERE f.ID NOT IN (SELECT m.ID FROM `Ministry` m)";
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

    $employeeTypes = ['SecondaryTeacher', 'ElementaryTeacher', 'AdministartivePersonnel', 'Secretary', 'SpecializedPersonnel', 'Other'];

    $employeeTypeOptions = "";
    foreach ($employeeTypes as $type) {
        if ($type == $row['employeeType']) {
            $employeeTypeOptions .= "<option value='$type' selected>$type</option>";
        } else {
            $employeeTypeOptions .= "<option value='$type'>$type</option>";
        }
    }

    echo "
        <tr>
            <td id=\"border\">" . htmlspecialchars($row['ID']) . htmlspecialchars($row['facility_ID']) . "</td>
            <td>
                <select id='facility_ID' name='facility_ID' required>
                    <option value=''>Select</option>
                    $options
                </select>
            </td>
            <td>
                <select id='employeeType' name='employeeType' required>
            $employeeTypeOptions
                </select>
            </td>
            <td><input type='date' id='startDate' value='" . htmlspecialchars($row['startDate']) . "'></td>
            " . ($row['endDate'] !== null ? " <td><input type='date' id='endDate' value='" . htmlspecialchars($row['endDate']) . "'></td>" : " <td><input type='date' id='endDate'></td>") . "
            
        
        ";

    if ($row['employeeType'] == 'SecondaryTeacher') {
        $sql_SecondaryTeacher = "SELECT s.ID, s.specializedSubject, s.isCounselor, s.isProgramDirector, s.isSchoolAdministrative
        FROM `SecondaryTeacher` s
        WHERE s.ID = " . $_GET['ID'] . "
        AND s.facility_ID = " . $_GET['FID'];

        $query_SecondaryTeacher = mysqli_query($conn, $sql_SecondaryTeacher);
        $secondaryTeacher = mysqli_fetch_assoc($query_SecondaryTeacher);

        echo "<td class='dataSecondaryTeacher' style='display: table-cell;'><input type='text' id='specializedSubject' name='specializedSubject' value='" . htmlspecialchars($secondaryTeacher['specializedSubject']) . "' required maxlength='30'/></td>
    <td class='dataSecondaryTeacher' style='display: table-cell;'><input type='checkbox' id='isSchoolAdministrative' name='isSchoolAdministrative' value='1'" . ($secondaryTeacher['isSchoolAdministrative'] ? " checked='checked'" : "") . "/></td>
    <td class='dataSecondaryTeacher' style='display: table-cell;'><input type='checkbox' id='isProgramDirector' name='isProgramDirector' value='1'" . ($secondaryTeacher['isProgramDirector'] ? " checked='checked'" : "") . "/></td>
    <td class='dataSecondaryTeacher' style='display: table-cell;'><input type='checkbox' id='isCounselor' name='isCounselor' value='1'" . ($secondaryTeacher['isCounselor'] ? " checked='checked'" : "") . "/></td>";
    } else {
        echo "<td class='dataSecondaryTeacher' style='display: none;'><input type='text' id='specializedSubject' name='specializedSubject' maxlength='30'/></td>
    <td class='dataSecondaryTeacher' style='display: none;'><input type='checkbox' id='isSchoolAdministrative' name='isSchoolAdministrative'/></td>
    <td class='dataSecondaryTeacher' style='display: none;'><input type='checkbox' id='isProgramDirector' name='isProgramDirector'/></td>
    <td class='dataSecondaryTeacher' style='display: none;'><input type='checkbox' id='isCounselor' name='isCounselor'/></td>";
    }

    echo "
    </div>
    <td><a href='javascript:void(0);' onclick='editEmployee(" . $row['ID'] . ")'>Update</a></td>
    </tr>
    </table>
    <button onclick=\"window.location.href='DisplayEmployee.php?ID=" . $row['ID'] . "';\">Return</button>
    </body>
    </html>
    ";
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    let employeeType = document.getElementById('employeeType');
    employeeType.addEventListener('change', () => {
        let specializedSubject = document.getElementById("specializedSubject");
        let headerSecondaryTeachers = document.querySelectorAll(".headerSecondaryTeacher");
        let dataSecondaryTeachers = document.querySelectorAll(".dataSecondaryTeacher");

        if (employeeType.value === "SecondaryTeacher") {
            console.log("SEC");
            headerSecondaryTeachers.forEach(td => td.style.display = "table-cell");
            dataSecondaryTeachers.forEach(td => td.style.display = "table-cell");

            specializedSubject.removeAttribute('disabled');
            specializedSubject.setAttribute('required', true);
        } else {
            console.log("NOT SEC");
            headerSecondaryTeachers.forEach(td => td.style.display = "none");
            dataSecondaryTeachers.forEach(td => td.style.display = "none");

            specializedSubject.setAttribute('disabled', true);
            specializedSubject.removeAttribute('required');
        }
    });


    function editEmployee(eid) {
        const facility_ID = $("#facility_ID").val();
        const employeeType = $("#employeeType").val();
        const startDate = $("#startDate").val();
        const endDate = $("#endDate").val();

        const specializedSubject = $("#specializedSubject").val();


        if (confirm("Are you sure you want to edit this employee?")) {
            $.ajax({
                url: 'editEmployeeRequest.php',
                type: 'post',
                data: {
                    ID: eid,
                    facility_ID: facility_ID,
                    employeeType: employeeType,
                    startDate: startDate,
                    endDate: endDate,
                    specializedSubject: specializedSubject,
                    isSchoolAdministrative: $("#isSchoolAdministrative").is(':checked') ? 1 : 0,
                    isProgramDirector: $("#isProgramDirector").is(':checked') ? 1 : 0,
                    isCounselor: $("#isCounselor").is(':checked') ? 1 : 0
                },
                success: function (response) {
                    if (response.includes("Success")) {
                        let message = "Employee edited successfully";

                        message += response.includes("Deleted") ? " and deleted SecondaryTeacher."
                            : response.includes("Updated") ? " and Updated Secondary Teacher."
                                : response.includes("Created") ? " and Added Secondary Teacher."
                                    : ".";

                        alert(message);

                        location.replace("DisplayEmployee.php?ID=" + eid);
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

<link rel="stylesheet" type="text/css" href="style.css">