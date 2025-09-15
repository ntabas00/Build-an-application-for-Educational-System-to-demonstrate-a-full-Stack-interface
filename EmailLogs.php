<?php
global $conn;
require_once("../database.php");

$ID = $_GET['ID'];

$sql = "SELECT ID, sender_id, receiver_id, emailsubject, body, emaildate
        FROM LogTable
        WHERE sender_ID = $ID
        ORDER BY emailDate ASC;";

$query = mysqli_query($conn, $sql);

if ($query) {
    $row = mysqli_fetch_assoc($query);
    if ($row <= 0) {
        echo "No results to show";
        echo "<br><button onclick='window.history.back()'>Return</button>";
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
        <h1>Email Logs</h1>
        <fieldset>
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>Sender ID</td>
            <td id='border'>Receiver ID</td>
            <td id='border'>Email Subject</td>
            <td id='border'>Body</td>
            <td id='border'>Email Date</td>
        </tr> 
    ";

    do {

        echo "
            <tr>
            <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['sender_id']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['receiver_id']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['emailsubject']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['body']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['emaildate']) . "</td>
            </tr>";
    } while ($row = mysqli_fetch_assoc($query));

    echo "
    </table>
    </fieldset>
    <button onclick='window.history.back()'>Return</button>
    </body>
    </html>
    ";
}