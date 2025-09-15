<!doctype html>
<html lang="en">
<link rel='stylesheet' type='text/css' href='../style.css'>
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

    $today = new DateTime();

    // If it's after 21:00, consider 'today' as the next day
    if ($today->format('H:i') >= '21:30') {
        $today->modify('+1 day');
        $today->setTime(0, 0, 0, 0); // remove time part
        if (!isset($_GET['date'])) {
            $currentDate = clone $today;
        }
    }

    $fourWeeksFromNow = clone $today;
    $fourWeeksFromNow->modify('+4 weeks');
    echo "<h2 style='margin: 0 '>" . $month . "</h2>";
    echo "<h3 style='margin: 0 '>" . $dayLetter . " " . $dayNumber . "</h3>";
    // Only show "Previous Week" button if subtracting a week is still after today.
    $oneWeekEarlier = clone $currentDate;
    $oneWeekEarlier->modify('-7 days');
    if ($oneWeekEarlier >= $today) {
        echo "<button onclick=\"navigateDate('-7 days')\">Previous Week</button>";
    } else {
        echo "<button onclick=\"navigateDate('-7 days')\" disabled>Previous Week</button>";
    }

    // Only show "Previous Day" button if currentDate is after today.
    if ($currentDate > $today) {
        echo "<button onclick=\"navigateDate('-1 day')\">Previous Day</button>";
    } else {
        echo "<button onclick=\"navigateDate('-1 day')\" disabled>Previous Day</button>";
    }

    // Only show "Next Day" button if adding a day is still within the 4 weeks from now.
    $oneDayLater = clone $currentDate;
    $oneDayLater->modify('+1 day');
    if ($oneDayLater <= $fourWeeksFromNow) {
        echo "<button onclick=\"navigateDate('1 day')\">Next Day</button>";
    } else {
        echo "<button onclick=\"navigateDate('1 day')\" disabled>Next Day</button>";
    }

    // Only show "Next Week" button if adding a week is still within the 4 weeks from now.
    $oneWeekLater = clone $currentDate;
    $oneWeekLater->modify('+7 days');
    if ($oneWeekLater <= $fourWeeksFromNow) {
        echo "<button onclick=\"navigateDate('7 days')\">Next Week</button>";
    } else {
        echo "<button onclick=\"navigateDate('7 days')\" disabled>Next Week</button>";
    }


    $scheduleQuery = "SELECT s.ID, s.employee_ID, scheduleDate, startTime, endTime, s.facility_ID
                    FROM `ScheduleTable` s
                    JOIN `Facility` f on s.facility_ID = f.ID
                    WHERE f.ID = " . $_GET['FID'];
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

                if ($scheduleRow['employee_ID'] == $_GET['ID'])
                    $currentEmployeeEvents[] = ['SID' => $scheduleRow['ID'], 'ID' => $scheduleRow['employee_ID'], 'FID' => $scheduleRow['facility_ID'], 'start' => $startTime, 'end' => $endTime];
                else
                    $otherEmployeesEvents[] = ['SID' => $scheduleRow['ID'], 'ID' => $scheduleRow['employee_ID'], 'FID' => $scheduleRow['facility_ID'], 'start' => $startTime, 'end' => $endTime];
            }
        }
    }

    $scheduleQuery = "SELECT s.ID, s.employee_ID, scheduleDate, startTime, endTime, i.infectionDate
                    FROM `ScheduleTable` s
                    JOIN Facility f on f.ID = s.facility_ID
                    JOIN Infection  i on i.person_ID = s.employee_ID
                    WHERE s.employee_ID = " . $_GET['ID'] . "
                    AND NOT f.ID = " . $_GET['FID'];

    $infectionDate = null;
    $gapTimeFromOtherFacility = [];
    $scheduleResult = mysqli_query($conn, $scheduleQuery);
    while ($scheduleRow = mysqli_fetch_assoc($scheduleResult)) {
        if ($scheduleRow['scheduleDate'] == $currentDate->format('Y-m-d')) {
            $startTime = new DateTime($scheduleRow['startTime']);
            $endTime = new DateTime($scheduleRow['endTime']);

            $startTime30Before = clone $startTime;
            $startTime30Before->modify('-30 minutes');
            $endTime30After = clone $endTime;
            $endTime30After->modify('+30 minutes');

            $gapTimeFromOtherFacility[] = [
                'startTime30Before' => $startTime30Before->format('H:i'),
                'endTime30After' => $endTime30After->format('H:i')
            ];
        }

        if ($infectionDate == null || $infectionDate <= $scheduleRow['infectionDate'])
            $infectionDate = $scheduleRow['infectionDate'];
    }

    for ($i = 8; $i <= 21; $i++) {
        for ($j = 0; $j <= 30; $j += 30) {
            $time = str_pad($i, 2, '0', STR_PAD_LEFT) . ":" . str_pad($j, 2, '0', STR_PAD_LEFT);
            $dateTime = DateTime::createFromFormat('H:i', $time);

            $highlight = '';
            $ID = '';
            $SID = '';
            $FID = '';
            foreach ($currentEmployeeEvents as $event) {
                if ($dateTime >= $event['start'] && $dateTime <= $event['end']) {
                    if ($event['ID'] !== null) {
                        $FID = $event['FID'];
                        $ID = $event['ID'];
                        $SID = $event['SID'];
                    }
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


            $gapTime = '';
            foreach ($gapTimeFromOtherFacility as $timeSlot) {
                $startTime = $timeSlot['startTime30Before'];
                $endTime = $timeSlot['endTime30After'];
                if ($startTime == $time || $endTime == $time) {
                    $gapTime = 'gap';
                    break;
                }
                if ($time > $startTime && $time < $endTime) {
                    $gapTime = 'fromOtherFacility';
                    break;
                }
            }

            if ($gapTime != 'gap')
                foreach ($gapTimeEvent as $event) {
                    if ($dateTime == $event) {
                        $gapTime = 'gap';
                        break;
                    }
                }

            $infectionDateModified = null;
            if ($infectionDate !== null) {
                $infectionDateModified = new DateTime($infectionDate);
                $infectionDateModified->modify('+14 days');
                $infectionDateModified->setTime(0, 0, 0, 0);
            }

            if ($infectionDateModified !== null && $infectionDateModified >= $currentDate) {
                if ($highlight == '' && $class == '') {
                    $gapTime = 'gap';
                }
            }

            echo "<tr>";
            echo "<th>$time$arrow</th>";
            if ($highlight != 'currentHighlight' || $class == 'past')
                echo "<td colspan='1' rowspan='1' id='$time' onclick='selectTimeSlot(this, \"" . $time . "\");' class='$highlight$class $gapTime'>" . $ID . "</td>";
            else if ($SID) {
                echo "<td colspan='1' rowspan='1' id='$time' onclick='selectTimeSlot(this, \"" . $time . "\");' class='$highlight$class $gapTime'>" . $ID .
                    "<div class='button-container'>
        <button class='editBtn' onclick='window.location.replace(\"EditSchedule.php?SID=" . $SID . "&FID=" . $FID . "\")'>Edit</button>
        <button class='deleteBtn' onclick='deleteSchedule(" . $SID . ")'>Delete</button>
    </div></td>";

                echo "</tr>";
            }
        }
    }
    echo "</table><button onclick='submitSchedule(\"" . $_GET['FID'] . "\", \"" . $_GET['ID'] . "\",\"" . $currentDate->format('Y-m-d') . "\")'>Submit</button>";
    echo "<button onclick='window.location.href=\"../DisplayEmployee.php?ID={$_GET['ID']}\"'>Return</button>";
    ?>
    <link rel="stylesheet" type="text/css" href="StyleSchedule.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="Schedule.js"></script>
    <script>
        function navigateDate(change) {
            let currentDate = new Date('<?php echo $currentDate->format("Y-m-d"); ?>');
            let modifiedDate = new Date(currentDate);

            if (change === '1 day') {
                modifiedDate.setDate(currentDate.getDate() + 1);
            } else if (change === '-1 day') {
                modifiedDate.setDate(currentDate.getDate() - 1);
            } else if (change === '7 days') {
                modifiedDate.setDate(currentDate.getDate() + 7);
            } else if (change === '-7 days') {
                modifiedDate.setDate(currentDate.getDate() - 7);
            }
            let currentSearch = window.location.search;
            const dateIndex = currentSearch.indexOf('&date=');

            if (dateIndex !== -1) {
                currentSearch = currentSearch.substring(0, dateIndex);
            }

            const newDate = modifiedDate.toISOString().split('T')[0];
            window.location.href = window.location.pathname + currentSearch + '&date=' + newDate;
        }
    </script>
</body>
</html>
