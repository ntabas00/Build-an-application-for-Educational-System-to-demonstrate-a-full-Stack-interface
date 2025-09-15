<?php
global $conn;
require_once("../database.php");


if (!isset($_POST['existingPerson'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $ID = AddPerson($conn, $firstName, $lastName);

    if ($ID !== -1)
        AddStudent($conn, $ID);
} else {
    $ID = $_POST['personID'];
    if ($ID !== -1)
        AddStudent($conn, $ID);
}

//Inserts a new Person and returns ID
function AddPerson($conn, $firstName, $lastName)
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

//Inserts into Students
function  AddStudent($conn, $ID): void
{
    $education_ID = $_POST['education_ID'];
    $schoolLevel = $_POST['schoolLevel'];
    $startDate = date('Y-m-d');
    $endDate = `NULL`;

    $sql_Verification = "SELECT * 
                        FROM `Student` 
                        WHERE `education_ID` = '$education_ID' AND `ID` = '$ID'";
    if (mysqli_num_rows(mysqli_query($conn, $sql_Verification)) > 0) {
        header('Location: ' . 'AddStudent.php?message=FailureDuplication');
        die();
    }

    $sql_StudentInsertion = "INSERT INTO `Student` (`ID`, `education_ID`,`schoolLevel`, `startDate`)
                            VALUES ('$ID', '$education_ID', '$schoolLevel','$startDate')";
    $query = mysqli_query($conn, $sql_StudentInsertion);


    if ($query) {

        echo 'successful';
        header('Location: ' . 'Student.php');

    } else {
        echo 'Inserting into Student failed';
        header('Location: ' . 'AddStudent.php');
    }

}


