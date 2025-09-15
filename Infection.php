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
<h1>Infection</h1>
<a href="AddInfection.php">Add a new Infection</a>
<table>
    <tr>
        <td id="border"><b>ID</td>
        <td id="border"><b>Full Name</td>

    </tr>
    <?php

    $sql = "SELECT p.ID, p.firstName, p.lastName
    FROM `Infection` i, `Person` p
    WHERE  p.ID = i.person_ID
    GROUP BY i.person_ID
    ORDER BY i.person_ID ASC";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        $row = mysqli_fetch_assoc($query);
        if ($row == null) {
            echo "</table><i>There are no Infections";
        } else {
            do {
                echo "
            <tr>
                <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
                <td id=\"border\">" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</td>
                <td><a href='javascript:void(0);' onclick='loadIframe(\"DisplayInfection.php?ID=" . $row['ID'] . "\")'>Display</a></td>
                <td id='border'><a href='javascript:void(0);' onclick='deleteInfection(\"" . $row['ID'] . "\")''>Delete</a></td>
            </tr>";
            } while ($row = mysqli_fetch_assoc($query));
        }
    } else {
        echo 'Failed to Query Infection';
    }
    ?>
</table>
<iframe id="iframe" src="" width="100%" height="500px"></iframe>
<br>
<button onclick="window.location.href='../index.php';">Return</button>
</body>
</html>
<style>
    #border {
        border-right: black solid 1px;
        border-left: black solid 1px;
        text-align: center;
    }
</style>

<!-- JavaScript function to change iframe URL -->
<script>
    function loadIframe(url) {
        console.log(url);
        var iframe = document.getElementById('iframe');
        iframe.src = url;
    }
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    function deleteInfection(id) {
        if (confirm("Are you sure you want to delete this infection?")) {
            $.ajax({
                url: 'DeleteInfection.php',
                type: 'post',
                data: {
                    ID: id
                },
                success: function (response) {
                    if (response === "Success") {
                        alert("Infection deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting infection.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>