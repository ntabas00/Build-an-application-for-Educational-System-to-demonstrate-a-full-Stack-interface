const existingPerson = document.getElementById("existingPerson");
const fullName = document.getElementById("ministerID");
existingPerson.addEventListener('change', () => {
    document.getElementById("isNotExistingPerson").style.display = !existingPerson.checked ? "block" : "none";
    document.getElementById("isExistingPerson").style.display = existingPerson.checked ? "block" : "none";
    if (existingPerson.checked) {
        let inputs = document.querySelectorAll('#isNotExistingPerson input, #isNotExistingPerson select');
        inputs.forEach(input => {
            console.log(input);
            input.setAttribute('disabled', true);
            input.removeAttribute('required');
        });

        fullName.removeAttribute('disabled');
        fullName.setAttribute('required', true);
    } else {
        let inputs = document.querySelectorAll('#isNotExistingPerson input, #isNotExistingPerson select');
        inputs.forEach(input => {
            console.log(input);
            input.removeAttribute('disabled');
            input.setAttribute('required', true);
        });

        fullName.setAttribute('disabled', true);
        fullName.removeAttribute('required');
    }
})

let facilityType = document.getElementById("facilityType");
let managementType = document.getElementById("managementType");
facilityType.addEventListener('change', () => {
    if (facilityType.value === "isEducationFacility") {
        document.getElementById("isEducationFacility").style.display = "block";
        document.getElementById("isManagementFacility").style.display = "none";

        let inputs = document.querySelectorAll('#isEducationalFacility input, #isEducationalFacility select');
        inputs.forEach(input => {
            input.setAttribute('required', true);
            input.removeAttribute('disabled');
        });

        managementType.setAttribute('disabled', true);
        managementType.removeAttribute('required');
    } else if (facilityType.value === "isManagementFacility") {
        document.getElementById("isManagementFacility").style.display = "block";
        document.getElementById("isEducationFacility").style.display = "none";

        let inputs = document.querySelectorAll('#isEducationalFacility input, #isEducationalFacility select');
        inputs.forEach(input => {
            input.setAttribute('disabled', true);
            input.removeAttribute('required');
        });

        managementType.setAttribute('required', true);
        managementType.removeAttribute('disabled');
    } else {
        document.getElementById("isManagementFacility").style.display = "none";
        document.getElementById("isEducationFacility").style.display = "none";

        let inputs = document.querySelectorAll('#isEducationalFacility input, #isEducationalFacility select');
        inputs.forEach(input => {
            input.removeAttribute('required');
        });

        managementType.removeAttribute('required');
    }
})
