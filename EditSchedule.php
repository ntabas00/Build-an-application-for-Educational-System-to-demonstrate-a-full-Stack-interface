<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<table>
    <?php
    require_once("../../database.php");
    global $conn;

    date_default_timezone_set('America/New_York');
    global $currentDate;
    // Check if 'date' parameter is set in the URL.
    if (isset($_GET['date'])) {
        $currentDate = DateTime::createFromFormat('Y-m-d', $_GET['date']);
    } else {
        $currentDate = new DateTime(); // remove time part
    }


    $dayLetter = $currentDate->format('l');
    $dayNumber = $currentDate->format('d');
    $month = $currentDate->format('F');

    echo "<h2 style='margin: 0 '>" . $month . "</h2>";
    echo "<h3 style='margin: 0 '>" . $dayLetter . " " . $dayNumber . "</h3>";

    $today = new DateTime();

    // If it's after 21:00, consider 'today' as the next day
    if ($today->format('H:i') >= '21:30') {
        $today->modify('+1 day');
        $today->setTime(0, 0, 0, 0);
        if (!isset($_GET['date'])) {
            $currentDate = clone $today;
        }
    }

    $scheduleQuery = "SELECT s.ID, s.employee_ID, scheduleDate, facility_ID
                    FROM `ScheduleTable` s
                    JOIN `Facility` f on s.facility_ID = f.ID
                    WHERE s.ID = " . $_GET['SID'];

    $scheduleResult = mysqli_query($conn, $scheduleQuery);
    $scheduleRow = mysqli_fetch_array($scheduleResult);

    echo "<button onclick='UpdateSchedule(\"" . $_GET['SID'] . "\", \"" . $scheduleRow['employee_ID'] . "\", \"" . $scheduleRow['facility_ID'] . "\", \"" . $scheduleRow['scheduleDate'] . "\")'>Submit</button>";


    $scheduleQuery = "SELECT s.ID, s.employee_ID, scheduleDate, startTime, endTime
                    FROM `ScheduleTable` s
                    JOIN `Facility` f on s.facility_ID = f.ID
                    WHERE NOT s.ID = " . $_GET['SID'] . "
                    AND f.ID = " . $_GET['FID'];

    $scheduleResult = mysqli_query($conn, $scheduleQuery);

    $currentEmployeeEvents = [];
    $otherEmployeesEvents = [];
    $gapTimeEvent = [];
    if ($scheduleResult) {
        while ($scheduleRow = mysqli_fetch_assoc($scheduleResult)) {
            if ($scheduleRow['scheduleDate'] == $currentDate->format('Y-m-d')) {
                $startTime = new DateTime($scheduleRow['startTime']);
                $endTime = new DateTime($scheduleRow['endTime']);


                $gapTime = clone $endTime;
                $gapTimeEvent[] = $gapTime->modify('+30 minutes');

                $gapTime = clone $startTime;
                $gapTimeEvent[] = $gapTime->modify('-30 minutes');

                if ($scheduleRow['employee_ID'] == $_GET['SID'])
                    $currentEmployeeEvents[] = ['SID' => $scheduleRow['ID'], 'ID' => $scheduleRow['employee_ID'], 'start' => $startTime, 'end' => $endTime];
                else
                    $otherEmployeesEvents[] = ['SID' => $scheduleRow['ID'], 'ID' => $scheduleRow['employee_ID'], 'start' => $startTime, 'end' => $endTime];
            }
        }
    }

    for ($i = 8; $i <= 21; $i++) {
        for ($j = 0; $j <= 30; $j += 30) {
            $time = str_pad($i, 2, '0', STR_PAD_LEFT) . ":" . str_pad($j, 2, '0', STR_PAD_LEFT);
            $dateTime = DateTime::createFromFormat('H:i', $time);

            $highlight = '';
            $ID = '';
            foreach ($currentEmployeeEvents as $event) {
                if ($dateTime >= $event['start'] && $dateTime <= $event['end']) {
                    if ($event['ID'] !== null)
                        $ID = $event['ID'];
                    $highlight = 'currentHighlight';
                    break;
                }

            }
            foreach ($otherEmployeesEvents as $event) {
                if ($dateTime >= $event['start'] && $dateTime <= $event['end']) {
                    if ($event['ID'] !== null)
                        $ID = $event['ID'];
                    $highlight = 'otherHighlight';
                    break;
                }
            }

            $arrow = '';
            $class = '';
            $gapTime = '';
            if ($currentDate->format('Y-m-d') == $today->format('Y-m-d')) {
                $currentHour = (int)$today->format('H');
                $currentMinute = (int)$today->format('i');

                // Round up the minute to the nearest 30
                if ($currentMinute > 30) {
                    $currentMinute = 0;
                    $currentHour++;
                } else if ($currentMinute > 0) {
                    $currentMinute = 30;
                }

                // Combine the hour and minute back into an 'Hi' format
                $currentHourMinute = $currentHour * 100 + $currentMinute;

                $timeHourMinute = (int)str_replace(':', '', $time);

                if ($currentHourMinute === $timeHourMinute) {
                    $arrow = ' &rarr; ';
                }

                if ($currentHourMinute > $timeHourMinute) {
                    $class = 'past';
                }
            }

            foreach ($gapTimeEvent as $event) {
                if ($dateTime == $event) {
                    $gapTime = 'gap';
                    break;
                }
            }

            echo "<tr>";
            echo "<th>$time$arrow</th>";
            if ($highlight != 'currentHighlight' || $class == 'past')
                echo "<td colspan='1' rowspan='1' id='$time' onclick='selectTimeSlot(this, \"" . $time . "\");' class='$highlight$class $gapTime'>" . $ID . "</td>";
            echo "</tr>";
        }
    }
    ?>
</table>
  
<?php
$scheduleQuery = "SELECT s.ID, s.employee_ID, scheduleDate, facility_ID
                    FROM `ScheduleTable` s
                    JOIN `Facility` f on s.facility_ID = f.ID
                    WHERE s.ID = " . $_GET['SID'];

$scheduleResult = mysqli_query($conn, $scheduleQuery);
$scheduleRow = mysqli_fetch_array($scheduleResult);

echo "<button onclick='UpdateSchedule(\"" . $_GET['SID'] . "\", \"" . $scheduleRow['employee_ID'] . "\", \"" . $scheduleRow['facility_ID'] . "\", \"" . $scheduleRow['scheduleDate'] . "\")'>Submit</button>";

echo "<button onclick='window.location.href=\"ScheduleEmployee.php?ID={$scheduleRow['employee_ID']}&FID={$_GET['FID']}&date={$scheduleRow['scheduleDate']}\"'>Cancel</button>";

?>

<link rel="stylesheet" type="text/css" href="StyleSchedule.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="Schedule.js"></script>
</body>
<link rel='stylesheet' type='text/css' href='../style.css'>

</html>
