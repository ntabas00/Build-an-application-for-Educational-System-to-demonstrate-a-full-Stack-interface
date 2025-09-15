<script>
    function alertMessage(message) {
        alert(message);
    }
</script>

<?php
global $conn;
require_once("../database.php");
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Add a Employee</h1>
<form id="employeeForm" method="POST" action="addEmployeeRequest.php">
    <fieldset>
        <label for="existingPerson">ExistingPerson</label>
        <input type="checkbox" id="existingPerson" name="existingPerson">

        <div id="isExistingPerson" style="display: none">
            <label for="personID">Select Person</label>
            <select id="personID" name="personID" disabled>
                <option value="">Select</option>
                <?php
                $sql = "SELECT p.ID, p.firstName, p.lastName
            FROM `Person` p";

                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    // output data of each row
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row["ID"] . "'>" . $row["firstName"] . " " . $row["lastName"] . "</option>";
                    }
                } else {
                    echo "<option value=''>Empty</option>";
                }
                ?>
            </select>
        </div>
        <div id="isNotExistingPerson">
            <label for="firstName">First Name:</label>
            <input type="text" id="firstName" name="firstName" required maxlength="50">

            <label for="lastName">Last Name:</label>
            <input type="text" id="lastName" name="lastName" required maxlength="50">

            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" required>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required maxlength="255">

            <label for="postalCode">Postal Code:</label>
            <input type="text" id="postalCode" name="postalCode" required maxlength="10">

            <label for="city">City:</label>
            <input type="text" id="city" name="city" required maxlength="50">

            <label for="province">Province:</label>
            <input type="text" id="province" name="province" required maxlength="50">

            <label for="citizenship">Citizenship:</label>
            <input type="text" id="citizenship" name="citizenship" required maxlength="50">

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="">Select</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
            </select>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required maxlength="80">

            <label for="phoneNumber">Phone Number:</label>
            <input type="tel" id="phoneNumber" name="phoneNumber" required maxlength="15">

            <label for="medicareCardNumber">Medicare Card Number:</label>
            <input type="text" id="medicareCardNumber" name="medicareCardNumber" required maxlength="20">

            <label for="medicareExpiry">Medicare Expiry:</label>
            <input type="date" id="medicareExpiry" name="medicareExpiry" required>
        </div>
    </fieldset>
    <fieldset>
        <label for="facility_ID">Facility:</label>
        <select id="facility_ID" name="facility_ID" required>
            <option value="">Select</option>
            <?php

            $sql = "SELECT f.ID, f.facilityName
            FROM `Facility` f
            WHERE f.ID NOT IN (SELECT m.ID FROM `Ministry` m)";
            
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                // output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row["ID"] . "'>" . $row["facilityName"] . "</option>";
                }
            } else {
                echo "<option value=''>Empty</option>";
            }
            ?>
        </select>

        <label for="employeeType">Employee Type:</label>
        <select id="employeeType" name="employeeType" required>
            <option value="">Select</option>
            <option value="SecondaryTeacher">Secondary Teacher</option>
            <option value="ElementaryTeacher">Elementary Teacher</option>
            <option value="AdministartivePersonnel">Administrative Personnel</option>
            <option value="Secretary">Secretary</option>
            <option value="SpecializedPersonnel">Specialized Personnel</option>
            <option value="Other">Other</option>
        </select>

        <div id="isSecondaryTeacher" style="display: none">
            <label for="specializedSubject">Specialized Subject:</label>
            <input type="text" id="specializedSubject" name="specializedSubject" maxlength="30"/>

            <label for="isSchoolAdministrative">School Administrative</label>
            <input type="checkbox" id="isSchoolAdministrative" name="isSchoolAdministrative"/>

            <label for="isProgramDirector">Program Director</label>
            <input type="checkbox" id="isProgramDirector" name="isProgramDirector"/>

            <label for="isCounselor">School Counselor</label>
            <input type="checkbox" id="isCounselor" name="isCounselor"/>
        </div>
    </fieldset>
    <input type="submit" id="hiddenSubmit" style="display: none;">
</form>
<button onclick="document.getElementById('hiddenSubmit').click()" style="background-color: green; color: white;">
    Submit
</button>
<button onclick="window.location.href='Employee.php';" style="background-color: red; color: white;">Return</button>

</body>
</html>

<style>
    label {
        display: block;
        margin-top: 10px;
    }

    form {
        display: flex;
    }


</style>
<script src="AddEmployee.js"></script>

<link rel="stylesheet" type="text/css" href="style.css">