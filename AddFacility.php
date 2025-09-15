<?php
global $conn;
require_once("../database.php");

$displayMessage = "";

if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message'], ENT_QUOTES, 'UTF-8'); // sanitize the input

    switch ($message) {
        case 'FailureDuplication':
            $displayMessage = "Duplicate entry error.";
            break;
        case 'Successful':
            $displayMessage = "Insertion successful.";
            break;
        case 'FailedToInsert':
            $displayMessage = "Failed to insert new students.";
            break;
    }
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>yyyyyyyy</title>
    <script type="text/javascript">
        function alertMessage(message) {
            if(message !== "") {
                alert(message);
            }
        }
    </script>
</head>
<body onload="alertMessage('<?= $displayMessage ?>')">


<h1>Adding Facility</h1>

<form id="facilityForm" method="POST" action="addFacilityRequest.php">
    <input type="hidden" name="mID" value="<?php echo $_GET['mID']; ?>">
    <input type="hidden" name="ID" value="<?php echo $_GET['ID']; ?>">
    <fieldset>
        <legend>Facility</legend>
        <div>
            <label for="facilityName">Facility Name:</label>
            <input type="text" id="facilityName" name="facilityName" required maxlength="50"/>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required maxlength="255"/>

            <label for="postalCode">Postal Code:</label>
            <input type="text" id="postalCode" name="postalCode" required maxlength="10"/>

            <label for="city">City:</label>
            <input type="text" id="city" name="city" required maxlength="50"/>

            <label for="province">Province:</label>
            <input type="text" id="province" name="province" required maxlength="50"/>

            <label for="phoneNumber">Phone:</label>
            <input type="text" id="phoneNumber" name="phoneNumber" required maxlength="12"/>

            <label for="webaddress">Webadress:</label>
            <input type="text" id="webaddress" name="webaddress" required maxlength="255"/>

            <label for="capacity">Capacity:</label>
            <input type="text" id="capacity" name="capacity" required/>
        </div>
    </fieldset>
    <fieldset>
        <legend>President</legend>
        <div>
            <label for="existingPerson">Existing President</label>
            <input type="checkbox" id="existingPerson" name="existingPerson">
        </div>
            <div id="isExistingPerson" style="display: none">
                <label for="ministerID">Select President</label>
                <select id="ministerID" name="ministerID" disabled>
                    <option value="">Select</option>
                    <?php
                    $sql = "SELECT p.ID, p.firstName, p.lastName
                            FROM `Person` p
                            WHERE p.ID NOT IN (SELECT s.ID FROM `Student` s)
                            AND p.ID NOT IN (SELECT m.minister_ID FROM `Ministry` m)
                            AND p.ID NOT IN (SELECT e.ID FROM `Employee` e)";

                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        // output data of each row
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<option value='" . $row["ID"] . "'>" . $row["firstName"] . " " . $row["lastName"] . "</option>";
                        }
                    } else {
                        echo "<option value=''>Empty</option>";
                        echo "0 results";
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
        <legend>Facility Type</legend>
            <label for="facilityType">Facility Type:</label>
            <select id="facilityType" name="facilityType" required>
                <option value="">Select</option>
                <option value="isEducationFacility">Education Facility</option>
                <option value="isManagementFacility">Management Facility</option>
            </select>

            <div id="isEducationFacility" style="display: none">
                <label for="isPrimarySchool">isPrimarySchool:</label>
                <input type="checkbox" id="isPrimarySchool" name="isPrimarySchool">

                <label for="isMiddleSchool">isMiddleSchool:</label>
                <input type="checkbox" id="isMiddleSchool" name="isMiddleSchool">

                <label for="isHighSchool">isHighSchool:</label>
                <input type="checkbox" id="isHighSchool" name="isHighSchool">
            </div>

            <div id="isManagementFacility" style="display: none">
                <label for="managementType">Management Type:</label>
                <select id="managementType" name="managementType">
                    <option value="">Select</option>
                    <option value="HeadOffice">HeadOffice</option>
                    <option value="General">General</option>
                </select>
            </div>

        </div>
    </fieldset>

    <input type="submit" value="Submit">
</form>
<button onclick="window.location.href='Ministry.php';">Return</button>
<style>
    label {
        display: block;
        margin-top: 10px;
    }

    form {
        display: flex;
    }
</style>
<script src="AddFacility.js"></script>
</body>
</html>


