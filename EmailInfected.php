<?php
include_once("../database.php");

function emailEmployees($conn, $ID)
{
    $query = "SELECT ef.principle_ID, p.email, p.firstName, p.lastName, f.facilityName, f.ID
    FROM Employee e, EducationFacility ef, Person p, Facility f
    WHERE e.ID = $ID AND ef.ID = e.facility_ID AND p.ID = ef.principle_ID AND f.ID = ef.ID";

    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $date = date('Y-m-d');
        $sender = $row['ID'];
        $receiver = $row['principle_ID'];
        $emailSubject = "Warning";
        $body = $row['firstName'] . " " . $row['lastName'] . " who teaches in your school has been infected with COVID-19 on " . $date;
        $email_query = "INSERT INTO LogTable(sender_ID, receiver_ID, emailsubject, body, emaildate) VALUES('$sender', '$receiver','$emailSubject' ,'$body', '$date');";

        if (mysqli_query($conn, $email_query)) {
            return true;
        } else {
            return false;
        }

    } else {
        return false;
    }

}

?>