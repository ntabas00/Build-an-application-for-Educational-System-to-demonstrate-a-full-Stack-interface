<!DOCTYPE html>
<?php require_once('database.php'); ?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

</head>

<body>
<header class="p1-display-container p1-content p1-center" style="max-width:2000px">
    <div class="text-center" style="background-color: gray; padding-bottom: 1px">

        <div class="p1-display-middle p1-padding-large p1-border p1-wide p1-text-light-grey p1-center">
            <div class="py-5">
                <h1 class="p1-hide-medium p1-hide-small p1-xxxlarge">Education Personnel Status Tracking System
                    (EPSTS) </h1>
            </div>
        </div>

        <nav class="navbar navbar-expand-sm bg-dark navbar-dark justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
                        Facilities
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="Facility/Ministry/Ministry.php">List of Ministries</a>
                        <a class="dropdown-item" href="Facility/ListOfAllFacilities.php">List of Facilities</a>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
                        Employees
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="Employee/Employee.php">List of Employees</a>
                        <a class="dropdown-item" href="Infection/ListOfAllHS.php">List of Teachers and Students
                            infected</a>
                        <a class="dropdown-item" href="Infection/TeachersInfection.php">List of Teachers infected by
                            COVID-19</a>
                        <a class="dropdown-item" href="Facility/CounselorsInfected.php">List of Counselors that has been
                            infected by COVID-19 at least three times</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Student/Student.php">Student</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Vaccination/Vaccination.php">Vaccination</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Infection/Infection.php">Infection</a>
                </li>
            </ul>
        </nav>
</header>

<img class="img-thumbnail" src="p1.png" alt="Me" style="padding: 0">

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


