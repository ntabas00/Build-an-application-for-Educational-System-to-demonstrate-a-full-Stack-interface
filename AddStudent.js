const existingPerson = document.getElementById("existingPerson");
const fullName = document.getElementById("personID");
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