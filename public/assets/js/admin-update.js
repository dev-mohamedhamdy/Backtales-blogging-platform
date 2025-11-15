// Select the roles dropdown and the ownership alert element
const roles = document.querySelector('.roles');
const ownership_alert = document.querySelector('.ownership-alert');

// Listen for changes on the roles dropdown
roles.addEventListener('change', function() {
    // If the selected role has the value 2 (owner)
    if (this.value == 2) {
        // Show the ownership alert by removing the 'd-none' class
        ownership_alert.classList.remove('d-none');
    } else {
        // Hide the ownership alert by adding the 'd-none' class
        ownership_alert.classList.add('d-none');
    }
});
