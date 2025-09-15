<?php
global $conn;
require_once("../database.php"); ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Infection</title>
</head>
<body>
<h1>Add Infection</h1>
<form id="InfectionForm" method="POST" action="addInfectionRequest.php">
    <fieldset>
        <br>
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

        <div>

            <br>
            <label for="infectionType">Infection Type:</label>
            <select id="infectionType" name="infectionType" required>
                <option value="">Select</option>
                <option value="Covid-19">Covid-19</option>
                <option value="Sars-Cov-2">SARS-Cov-2 Variant</option>
                <option value="Other">Other</option>
            </select>
            <br><br>
            <div
            <label for="infectionDate">Infection Date:</label>
            <input type="date" name="infectionDate" id="infectionDate" value="<?php echo date('Y-m-d') ?>" required>
        </div>

        <button type="submit">Submit</button>
    </fieldset>
</form>
<button onclick="window.location.href='Infection.php';">Return</button>

</body>
</html>
