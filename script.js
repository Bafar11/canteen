// Wait until the page loads
document.addEventListener('DOMContentLoaded', function () {

    console.log('Campus Canteen website is ready!');

    // Welcome message
    const welcomeButton = document.getElementById('welcomeBtn');

    if (welcomeButton) {
        welcomeButton.addEventListener('click', function () {
            alert('Welcome to Campus Canteen! Order your favourite food.');
        });
    }

    // Confirm logout
    const logoutForms = document.querySelectorAll('.logout-form');

    logoutForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const confirmed = confirm('Are you sure you want to log out?');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

});