
<?php
global $conn;
require_once("../database.php");

if (isset($_GET['message'])) {
    $message = $_GET['message'];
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
        default:
            $displayMessage = "";
            break;
    }
    echo "<script type='text/javascript'>alertMessage('$displayMessage');</script>";
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>addStudent</title>
</head>
<body>

<h1>Fill the form for new students</h1>
<form id="addStudentRequest" method="POST" action="addStudentRequest.php">
    <fieldset>
        <label for="existingPerson">ExistingStudent</label>
        <input type="checkbox" id="existingPerson" name="existingPerson"> <br><br>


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
                    echo "0 results";
                }
                ?>
            </select>
        </div>

        <div id="isNotExistingPerson">
        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" required maxlength="50"> <br><br>

        <label for="lastName">Last Name:</label>
        <input type="text" id="lastName" name="lastName" required maxlength="50"> <br><br>

        <div id="isNotExistingPerson">
            <label for="dob">Date of Birth:</label>
            <input type="date" id="dob" name="dob" required><br><br>

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required maxlength="255"><br><br>

            <label for="postalCode">Postal Code:</label>
            <input type="text" id="postalCode" name="postalCode" required maxlength="10"> <br><br>

            <label for="city">City:</label>
            <input type="text" id="city" name="city" required maxlength="50"> <br><br>

            <label for="province">Province:</label>
            <input type="text" id="province" name="province" required maxlength="50"> <br><br>

            <label for="citizenship">Citizenship:</label>
            <input type="text" id="citizenship" name="citizenship" required maxlength="50"> <br><br>

            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="">Select</option>
                <option value="M">Male</option>
                <option value="F">Female</option>
            </select>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required maxlength="80"> <br><br>

            <label for="phoneNumber">Phone Number:</label>
            <input type="tel" id="phoneNumber" name="phoneNumber" required maxlength="15"> <br><br>

            <label for="medicareCardNumber">Medicare Card Number:</label>
            <input type="text" id="medicareCardNumber" name="medicareCardNumber" required maxlength="20"> <br><br>

            <label for="medicareExpiry">Medicare Expiry:</label>
            <input type="date" id="medicareExpiry" name="medicareExpiry" required> <br><br>
        </div>
    </fieldset>
    <fieldset>
        <label for="schoolLevel">schoolLevel</label>
        <input type="text" pattern= "[1-9]"   id="schoolLevel" name="schoolLevel" required maxlength="1"> <br><br>
        <label for="education_ID">educationFacilityName:</label>
        <select id="education_ID" name="education_ID" required>
            <option value="">Select</option>

            <?php
            $sql = "SELECT e.ID, f.facilityName
            FROM `EducationFacility` e
          JOIN `Facility`f on f.ID= e.ID
         ";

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
    </fieldset>

    <input type="submit" value="Submit">
</form>
<button onclick="window.location.href='Student.php';">Return</button>

<br> <br>
<script src="AddStudent.js"></script>
</body>
</html>
