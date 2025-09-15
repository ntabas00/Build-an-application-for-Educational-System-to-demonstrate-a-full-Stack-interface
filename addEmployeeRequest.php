<?php
global $conn;
require_once("../database.php");


if (!isset($_POST['existingPerson'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $ID = AddPerson($conn, $firstName, $lastName);

    if ($ID !== -1)
        AddEmployee($conn, $ID);
} else {
    $ID = $_POST['personID'];
    if ($ID !== -1)
        AddEmployee($conn, $ID);
}

//Inserts a new Person and returns ID
function AddPerson($conn, $firstName, $lastName): int
{
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $postalCode = $_POST['postalCode'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $citizenship = $_POST['citizenship'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phoneNumber'];
    $medicareCardNumber = $_POST['medicareCardNumber'];
    $medicareExpiry = $_POST['medicareExpiry'];

    $sql_PersonInsertion = "INSERT INTO `Person` (`firstName`, `lastName`, `dob`, `address`, `postalCode`, `city`, `province`, `citizenship`, `gender`, `email`, `phoneNumber`, `medicareCardNumber`, `medicareExpiry`)
VALUES ('$firstName', '$lastName', '$dob', '$address', '$postalCode', '$city', '$province', '$citizenship', '$gender', '$email', '$phoneNumber', '$medicareCardNumber', '$medicareExpiry')";

    $query = mysqli_query($conn, $sql_PersonInsertion);
    if ($query)
        return mysqli_insert_id($conn);
    else {
        echo 'Inserting into Person failed';
        return -1;
    }
}

//Inserts into Employee
function AddEmployee($conn, $ID): void
{
    $facility_ID = $_POST['facility_ID'];
    $employeeType = $_POST['employeeType'];
    $startDate = date('Y-m-d');
    $endDate = `NULL`;

    $sql_Verification = "SELECT * 
                        FROM `Employee` 
                        WHERE `facility_ID` = '$facility_ID' AND `ID` = '$ID'";
    if (mysqli_num_rows(mysqli_query($conn, $sql_Verification)) > 0) {
        echo "<script> alert('Failure due to duplicate'); window.location.href='AddEmployee.php'</script>";
        die();
    }

    $sql_EmployeeInsertion = "INSERT INTO `Employee` (`ID`, `facility_ID`, `employeeType`, `startDate`)
                            VALUES ('$ID', '$facility_ID', '$employeeType', '$startDate')";
    $query = mysqli_query($conn, $sql_EmployeeInsertion);


    if ($query) {
        if ($employeeType === 'SecondaryTeacher') {
            AddSecondaryTeacher($conn, $ID);
        }
        echo 'successful';
        echo "<script> alert('Successfully added'); window.location.href='Employee.php'</script>";

    } else {
        echo 'Inserting into Employee failed';
        echo "<script> alert('Failed to Insert'); window.location.href='AddEmployee.php')</script>";
    }


}

function AddSecondaryTeacher($conn, $ID)
{
    $facility_ID = $_POST['facility_ID'];
    $specializedSubject = $_POST['specializedSubject'];
    $isSchoolAdministrative = (isset($_POST['isSchoolAdministrative']) ? 1 : 0);
    $isProgramDirector = (isset($_POST['isProgramDirector']) ? 1 : 0);
    $isCounselor = (isset($_POST['isCounselor']) ? 1 : 0);

    $sql_TeacherInsertion = "INSERT INTO `SecondaryTeacher` (`ID`, `facility_ID`, `specializedSubject`, `isSchoolAdministrative`, `isProgramDirector`, `isCounselor`)
                            VALUES ('$ID', '$facility_ID', '$specializedSubject', '$isSchoolAdministrative', '$isProgramDirector', '$isCounselor')";
    mysqli_query($conn, $sql_TeacherInsertion);
}
