<!doctype html>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function alertMessage(message) {
        alert(message);
    }
</script>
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
            $displayMessage = "Failed to insert new employee.";
            break;
        default:
            $displayMessage = "";
            break;
    }
    echo "<script type='text/javascript'>alertMessage('$displayMessage');</script>";
}
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Employee</title>
</head>
<div id='left'>
    <h1>Employee</h1>
    <a href="AddEmployee.php">Add a new Employee</a>
    <table>
        <tr>
            <td id="border"><b>ID</td>
            <td id="border"><b>Full Name</td>
        </tr>
        <?php

        $sql = "SELECT e.ID, p.firstName, p.lastName, e.employeeType
    FROM `Person` p, `Employee` e
    WHERE p.ID = e.ID
    AND NOT e.employeeType = 'President'
    GROUP BY e.ID";

        $query = mysqli_query($conn, $sql);

        if ($query) {
            $row = mysqli_fetch_assoc($query);
            if ($row == null) {
                echo "</table><i>There are no Employees";
            } else {
                do {
                    echo "
            <tr>
                <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</td>
                <td><a href='javascript:void(0);' onclick='loadIframe(\"DisplayEmployee.php?ID=" . $row['ID'] . "\")'>Display</a></td>
                <td><a href='javascript:void(0);' onclick='deleteEmployee(\"" . $row['ID'] . "\", \"" . $row['employeeType'] . "\")'>Delete</a></td>
            </tr>";
                } while ($row = mysqli_fetch_assoc($query));
            }
        } else {
            echo 'Failed to Query Employees';
        }
        ?>
    </table>
    <button onclick="window.location.href='../index.php';">Return</button>
</div>
<iframe id="employeeIframe" width="100%" height="700px"></iframe>

</body>
</html>

<link rel="stylesheet" type="text/css" href="style.css">

<!-- JavaScript function to change iframe URL -->
<script>
    function loadIframe(url) {
        const iframe = document.getElementById('employeeIframe');
        iframe.src = url;
    }
</script>


<script>
    function deleteEmployee(id, employeeType) {
        console.log(employeeType);
        if (confirm("Are you sure you want to delete this employee?")) {
            $.ajax({
                url: 'deleteEmployeeRequest.php',
                type: 'post',
                data: {
                    ID: id,
                    employeeType: employeeType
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