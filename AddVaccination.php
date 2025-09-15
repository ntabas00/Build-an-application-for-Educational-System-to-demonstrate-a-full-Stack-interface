<?php
global $conn;
require_once("../database.php");?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vaccination</title>
</head>
<body>
<h1>Add Vaccination</h1>
<form id="vaccinationForm" method="POST" action="VaccinationForm.php">
    <fieldset>

        <label for="personID">Select Person</label>
        <select id="personID" name="personID">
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
        <label for="vaccinationDate">Vaccination Date:</label>
        <input type="date" id="vaccinationDate" name="vaccinationDate" required>
        <br>   <br>

        </select>

        <label for="vaccinationType">Vaccination Type:</label>
        <select id="vaccinationType" name="vaccinationType" required>
            <option value="Select">Select</option>
            <option value="Pfizer">Pfizer</option>
            <option value="Moderna">Moderna</option>
            <option value="AstraZeneca">AstraZeneca</option>
            <option value="Johnson & Johnson">Johnson & Johnson</option>
            <option value="Other">Other</option>
        </select>
    </fieldset>

    <button type="submit">Submit</button>
</form>

<br> <button onclick="window.location.href = 'Vaccination.php';">Back</button>
</body>
</html>