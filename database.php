<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "wdc353.encs.concordia.ca";
$username = "wdc353_1";
$password = "Trcn1234";
$dbname = "wdc353_1";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    if (date('D') == 'Sun') {
        $startDate = date('d-m-Y');
        $endDate = date('d-m-Y', strtotime('+6 days'));
        $checkEmailQuery = "SELECT COUNT(*) as emailCount FROM LogTable 
                        WHERE emailSubject LIKE '%Monday $startDate to Sunday $endDate%'
                        AND emailDate = CURDATE()";
        $checkEmailResult = mysqli_query($conn, $checkEmailQuery);
        $emailCount = mysqli_fetch_assoc($checkEmailResult)['emailCount'];

        if ($emailCount == 0) {

            $queryEmployees = "SELECT e.ID, p.firstName, p.lastName, p.email, e.facility_ID, f.facilityName, f.address
                       FROM Employee e
                       JOIN Facility f ON e.facility_ID = f.ID
                       JOIN Person p ON e.ID = p.ID";
            $queryEmployeesResult = mysqli_query($conn, $queryEmployees);

            while ($employee = mysqli_fetch_assoc($queryEmployeesResult)) {
                $subject = "{$employee['facilityName']} Schedule for Monday $startDate to Sunday $endDate";

                $body = "Facility: {$employee['facilityName']}\n";
                $body .= "Address: {$employee['address']}\n";
                $body .= "Employee: {$employee['firstName']} {$employee['lastName']}\n";
                $body .= "Email: {$employee['email']}\n\n";

                for ($i = 0; $i <= 6; $i++) {
                    $currentDay = date('l', strtotime("+$i days"));
                    $currentDate = date('Y-m-d', strtotime("+$i days"));
                    $scheduleQuery = "SELECT startTime, endTime FROM ScheduleTable 
                              WHERE employee_ID = {$employee['ID']} 
                              AND scheduleDate = '$currentDate'";
                    $scheduleResult = mysqli_query($conn, $scheduleQuery);
                    $schedule = mysqli_fetch_assoc($scheduleResult);
                    if ($schedule) {
                        $body .= "$currentDay: {$schedule['startTime']} - {$schedule['endTime']}\n";
                    } else {
                        $body .= "$currentDay: No Assignment\n";
                    }
                }

                $date = date('Y-m-d');
                $insertQuery = "INSERT INTO LogTable (sender_ID, receiver_ID, emailSubject, body, emailDate) 
                        VALUES ('{$employee['facility_ID']}', '{$employee['ID']}', '$subject', '$body', '$date')";
                mysqli_query($conn, $insertQuery);
            }
        }
    }


}
?>