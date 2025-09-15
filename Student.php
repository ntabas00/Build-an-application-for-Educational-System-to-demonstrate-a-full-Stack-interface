
<!doctype html>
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
            $displayMessage = "Failed to insert new student.";
            break;
        default:
            $displayMessage = "";
            break;
    }
    echo "<script type='text/javascript'>alertMessage('$displayMessage');
</script>";
}
?>

<html lang="en">
<head>


<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<title>  Students </title>
</head>
<body>

<div class="container">
    <h2>List of Students </h2>
    <br>

    <a href="AddStudent.php" class="btn btn-info btn-lg">
        <span class="glyphicon glyphicon-plus-sign"></span> CREATE
    </a>
     <br>
    <table class="table">
        <thead>
         <tr class = "success">
            <td>     ID           </td>
            <td>     firstName  </td>
            <td>   lastName  </td>
             <td>    Action     </td>

         </tr>
        </thead>
      <?php
        $sql = "SELECT s.ID, p.firstName, p.lastName
        FROM `Person` p, `Student` s
        WHERE p.ID = s.ID
        GROUP BY s.ID";

        $query = mysqli_query($conn, $sql);

        if ($query) {
        $row = mysqli_fetch_assoc($query);
        if ($row == null) {
        echo "</table><i>There are no Students";
        } else {
        do {
        echo "
        <tr>
            <td id=\"border\">" . htmlspecialchars($row['ID']) . "</td>
            <td id=\"border\">" . htmlspecialchars($row['firstName']) . " " . htmlspecialchars($row['lastName']) . "</td>
            <td><a href='javascript:void(0);' onclick='loadIframe(\"DisplayStudent.php?ID=" . $row['ID'] . "\")'>Display</a></td>
            <td><a href='javascript:void(0);' onclick='deleteStudent(\"" . $row['ID'] . "\")'>Delete</a></td>
        </tr>";
        } while ($row = mysqli_fetch_assoc($query));
        }
        } else {
        echo 'Failed to Query Student';
        }
        ?>
    </table>
    <br> <br>
<!--    <a href="../">Back to main page </a>-->
    <iframe id="studentIframe" width="100%" height="300"></iframe>
    <button onclick="window.location.href='../index.php';">Return</button>
  </body>
</html>



<!-- JavaScript function to change iframe URL -->
<script>
    function loadIframe(url) {
        var iframe = document.getElementById('studentIframe');
        iframe.src = url;
    }
</script>


<script>
    function deleteStudent(id) {
        if (confirm("Are you sure you want to delete this Student?")) {
            $.ajax({
                url: 'deleteStudentRequest.php',
                type: 'post',
                data: {ID: id},
                success: function (response) {
                    if (response === "Success") {
                        alert("Student deleted successfully.");
                        location.reload();
                    } else {
                        alert("Error in deleting Student.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
                }

            });
        }
    }
</script>