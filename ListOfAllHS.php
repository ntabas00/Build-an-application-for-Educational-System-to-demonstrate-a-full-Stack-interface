<?php
global $conn, $row;
require_once("../database.php");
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
        <h1>Teachers and Students Infected by COVID-19</h1>
    
        <table>
         <tr>
            <td id='border'>ID</td>
            <td id='border'>School Province</td>
            <td id='border'>School Name</td>
            <td id='border'>Capacity</td>
            <td id='border'>Total of Teachers Infected</td>
            <td id='border'>Total of Students Infected</td>
        </tr>";

$sql = "SELECT ef.ID, f.province, f.facilityName AS schoolName, f.capacity,
        COUNT(DISTINCT CASE WHEN teacherInfected.infectionType = 'COVID-19' THEN e.ID ELSE NULL END) AS totalTeachersInfected,
        COUNT(DISTINCT CASE WHEN studentInfected.infectionType = 'COVID-19' THEN s.ID ELSE NULL END) AS totalStudentsInfected
        FROM EducationFacility ef
        JOIN Facility f ON ef.ID = f.ID
        LEFT JOIN Employee e ON ef.ID = e.facility_ID
        AND e.ID IN (SELECT person_ID FROM Infection WHERE infectionType = 'COVID-19' AND infectionDate >= DATE_SUB(CURDATE(), INTERVAL 14 DAY))
        LEFT JOIN SecondaryTeacher st ON e.ID = st.ID
        LEFT JOIN Infection teacherInfected ON e.ID = teacherInfected.person_ID
        LEFT JOIN Student s ON ef.ID = s.education_ID
        AND s.ID IN (SELECT person_ID FROM Infection WHERE infectionType = 'COVID-19' AND infectionDate >= DATE_SUB(CURDATE(), INTERVAL 14 DAY))
        LEFT JOIN Infection studentInfected ON s.ID = studentInfected.person_ID
        WHERE ef.isHighSchool = TRUE 
        GROUP BY ef.ID, f.province, f.facilityName, f.capacity
        ORDER BY f.province ASC, totalTeachersInfected ASC;";
$query = mysqli_query($conn, $sql);


while ($row = mysqli_fetch_assoc($query)) {
    echo "
        <tr>
            <td id='border'>" . $row['ID'] . "</td>
            <td id='border'>" . $row['province'] . "</td>
            <td id='border'>" . $row['schoolName'] . "</td>
            <td id='border'>" . $row['capacity'] . "</td>
            <td id='border'>" . $row['totalTeachersInfected'] . "</td>
            <td id='border'>" . $row['totalStudentsInfected'] . "</td>
        </tr>
    ";
}

echo "
</table>
<button onclick=\"window.location.href='Infection.php'\">Return</button>
</body>
</html>
";

?>


