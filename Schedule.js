let startTime = null;
let startTimeElem = null;
let endTime = null;
let endTimeElem = null;

const timeSlots = Array.from(document.getElementsByTagName('td')); // get all time slots

function selectTimeSlot(elem, time) {
    if (elem.className.includes("Highlight") || elem.className.includes("past") || elem.className.includes("gap") || elem.className.includes("fromOtherFacility"))
        return;
    if (!startTime) {
        startTime = time;
        startTimeElem = elem;
        elem.className += " selected";
    } else if (startTime && !endTime) {
        if (time <= startTime) {
            if (elem === startTimeElem) {
                startTimeElem.classList.remove("selected");
                startTime = null;
                startTimeElem = null;
            } else {
                alert("Select time after start date");
            }
        } else {
            endTime = time;
            endTimeElem = elem;
            if (highlightRange()) {
                elem.className += " selected";
            } else {
                endTimeElem.classList.remove("highlighted");
                endTimeElem.classList.remove("selected");
                startTimeElem.classList.remove("highlighted");
                startTimeElem.classList.remove("selected");
                endTime = null;
                endTimeElem = null;
                startTime = null;
                startTimeElem = null;
            }
        }
    }

    //Clears everything
    else if (startTime && endTime) {
        var selected = document.getElementsByClassName("selected");
        Array.from(selected).forEach(function (elem) {
            elem.classList.remove("selected");
        });

        startTime = time;
        endTime = null;
        elem.className += " selected";
    }
}

function highlightRange() {
    var start = false;
    let timeSlotsList = new Set();
    for (var i = 0; i < timeSlots.length; i++) {
        if (timeSlots[i].id === startTime || timeSlots[i].id === endTime) {
            start = !start;
            if (!start) break;
        }
        if (start) {
            timeSlotsList.add(timeSlots[i]);
            if (timeSlots[i].className.includes("Highlight") || timeSlots[i].className.includes("past") || timeSlots[i].className.includes("gap") || timeSlots[i].className.includes("fromOtherFacility")) {
                timeSlotsList.clear();
                return false;
            }
        }
    }

    for (let timeslot of timeSlotsList) {
        timeslot.classList.add("selected");
    }

    return true;
}

function UpdateSchedule(ID, personID, facilityID, scheduleDate) {

    if (startTime == null || endTime == null) {
        alert("Select startTime and EndTime")
        return;
    }
  
    $.ajax({
        url: 'editScheduleRequest.php',
        type: 'post',
        data: {
            ID: ID,
            startTime: startTime,
            endTime: endTime
        },
        success: function (response) {
            if (response === "Success") {
                alert("Employee scheduled successfully.");
                console.log(window.location.pathname);
                location.replace("ScheduleEmployee.php?ID=" + personID + "&FID=" + facilityID + '&date=' + scheduleDate);
            } else {
                alert("Error in scheduling employee.");
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
        }

    });
}


function submitSchedule(facility_ID, employee_ID, scheduleDate) {
    if (startTime == null || endTime == null) {
        alert("Select startTime and EndTime")
        return;
    }
  
    $.ajax({
        url: 'addScheduleRequest.php',
        type: 'post',
        data: {
            facility_ID: facility_ID,
            employee_ID: employee_ID,
            scheduleDate: scheduleDate,
            startTime: startTime,
            endTime: endTime
        },
        success: function (response) {
            if (response === "Success") {
                alert("Employee scheduled successfully.");
                location.reload();
            } else {
                alert("Error in scheduling employee.");
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
        }

    });
}

function deleteSchedule(ID) {
    console.log(ID);
    $.ajax({
        url: 'deleteScheduleRequest.php',
        type: 'post',
        data: {
            ID: ID
        },
        success: function (response) {
            if (response === "Success") {
                alert("Employee scheduled successfully.");
                location.reload();
            } else {
                alert("Error in scheduling employee.");
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            alert("Ajax request failed: " + textStatus + ", " + errorThrown + ", " + jqXHR.responseText);
        }

    });
}