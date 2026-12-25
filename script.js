$(document).ready(function () {
    // Clear individual field error when user starts editing
    $('input, select, textarea').on('input change', function () {
        var name = $(this).attr('name');
        if (name === 'gender') {
            $('#err-gender').text('');
        } else {
            $(this).removeClass('invalid');
            $('#err-' + name).text('');
        }
        $('#formAlert').hide();
    });

    // Clear all errors on Reset
    $('#resetBtn').on('click', function () {
        $('.error-msg').text('');
        $('.invalid').removeClass('invalid');
        $('#formAlert').hide();
    });

    // Client-side validation with jQuery before submitting to PHP
    $('#registrationForm').on('submit', function (e) {
        var isValid = true;
        $('.error-msg').text('');
        $('.invalid').removeClass('invalid');
        $('#formAlert').hide();

        var fullname = $('#fullname').val().trim();
        var email = $('#email').val().trim();
        var dob = $('#dob').val();
        var course = $('#course').val();
        var gender = $('input[name="gender"]:checked').val();
        var address = $('#address').val().trim();

        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (fullname.length < 2) {
            $('#fullname').addClass('invalid');
            $('#err-fullname').text('Please enter your full name.');
            isValid = false;
        }

        if (!emailPattern.test(email)) {
            $('#email').addClass('invalid');
            $('#err-email').text('Please enter a valid email address.');
            isValid = false;
        }

        if (!dob) {
            $('#dob').addClass('invalid');
            $('#err-dob').text('Please select your date of birth.');
            isValid = false;
        }

        if (!course) {
            $('#course').addClass('invalid');
            $('#err-course').text('Please select your course / branch.');
            isValid = false;
        }

        if (!gender) {
            $('#err-gender').text('Please select your gender.');
            isValid = false;
        }

        if (address.length < 5) {
            $('#address').addClass('invalid');
            $('#err-address').text('Please enter your full address.');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            $('#formAlert')
                .text('Please fix the highlighted fields before submitting the form.')
                .slideDown(200);
        }
    });
});
