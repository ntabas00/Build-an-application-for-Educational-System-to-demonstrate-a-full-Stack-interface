<?php
global $conn;
require_once("../database.php");


$ID = $_POST['personID'];
$InfectionType = $_POST['infectionType'];
$InfectionDate = $_POST['infectionDate'];

//add sequel statement to insert infections
$sql = "INSERT INTO `Infection` (`person_ID`, `infectionType`, `infectionDate`) VALUES ( '$ID', '$InfectionType', '$InfectionDate');";

$query = mysqli_query($conn, $sql);

require_once("EmailInfected.php");
if ($query) {
    if (emailEmployees($conn, $ID)) {
        echo 'successful';
        echo "<script> alert('Successfully added'); window.location.href='Infection.php'</script>";
    }
} else {
    echo 'Inserting into Employee failed';
    echo "<script> alert('Failed to Insert'); window.location.href='AddInfection.php')</script>";
}
?>






