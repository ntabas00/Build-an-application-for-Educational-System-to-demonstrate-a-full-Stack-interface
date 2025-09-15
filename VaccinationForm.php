
<?php
global $conn;
require_once("../database.php");

$ID=$_POST['personID'];
$VaccinationType=$_POST['vaccinationType'];
$VaccinationDate=$_POST['vaccinationDate'];

//add sequel statement to insert vaccination
$sql = "INSERT INTO `Vaccination` (`person_ID`, `vaccinationType`, `vaccinationDate`) VALUES ( '$ID', '$VaccinationType', '$VaccinationDate');";

$query = mysqli_query($conn, $sql);

if ($query) {
    echo 'successful';
    echo "<script> alert('Successfully added'); window.location.href='Vaccination.php'</script>";

} else {
    echo 'Inserting into Employee failed';
    echo "<script> alert('Failed to Insert'); window.location.href='AddVaccination.php')</script>";
}
?>