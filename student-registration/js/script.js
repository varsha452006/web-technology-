/**
 * Student Registration Portal
 * Client-side validation & interactions using jQuery
 */

$(document).ready(function () {

    // =========================================
    // Mobile Navigation Toggle
    // =========================================
    $('#navToggle').on('click', function () {
        $('#navMenu').toggleClass('open');
    });

    // =========================================
    // Validation Helpers
    // =========================================
    function showError($el, msg) {
        $el.addClass('invalid').removeClass('valid');
        $el.siblings('.error-msg').text(msg);
    }

    function showSuccess($el) {
        $el.removeClass('invalid').addClass('valid');
        $el.siblings('.error-msg').text('');
    }

    function clearField($el) {
        $el.removeClass('invalid valid');
        $el.siblings('.error-msg').text('');
    }

    // =========================================
    // Individual Validators
    // =========================================
    function validateFullName() {
        const $f = $('#fullName');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Full Name is required.'); return false; }
        if (v.length < 3) { showError($f, 'Name must be at least 3 characters.'); return false; }
        if (!/^[a-zA-Z\s.']+$/.test(v)) { showError($f, 'Name may contain only letters, spaces, dots and apostrophes.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateDOB() {
        const $f = $('#dob');
        const v = $f.val();
        if (v === '') { showError($f, 'Date of Birth is required.'); return false; }

        const dob = new Date(v);
        const today = new Date();
        if (isNaN(dob.getTime())) { showError($f, 'Invalid date.'); return false; }
        if (dob > today) { showError($f, 'Date of Birth cannot be in the future.'); return false; }

        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
        if (age < 15) { showError($f, 'Student must be at least 15 years old.'); return false; }

        showSuccess($f);
        return true;
    }

    function validateGender() {
        const checked = $('input[name="gender"]:checked').length > 0;
        const $err = $('#genderError');
        if (!checked) { $err.text('Please select a gender.'); return false; }
        $err.text('');
        return true;
    }

    function validateEmail() {
        const $f = $('#email');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Email Address is required.'); return false; }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { showError($f, 'Please enter a valid email address.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateMobile() {
        const $f = $('#mobile');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Mobile Number is required.'); return false; }
        if (!/^[0-9]{10}$/.test(v)) { showError($f, 'Mobile number must be exactly 10 digits.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateUSN() {
        const $f = $('#usn');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'USN / Student ID is required.'); return false; }
        if (v.length < 5) { showError($f, 'Please enter a valid USN / Student ID.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateCollege() {
        const $f = $('#college');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'College Name is required.'); return false; }
        if (v.length < 3) { showError($f, 'Please enter a valid college name.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateDepartment() {
        const $f = $('#department');
        if ($f.val() === '') { showError($f, 'Please select a department.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateSemester() {
        const $f = $('#semester');
        if ($f.val() === '') { showError($f, 'Please select current semester.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateCourse() {
        const $f = $('#course');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Course Interested In is required.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateAddress() {
        const $f = $('#address');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Address is required.'); return false; }
        if (v.length < 10) { showError($f, 'Please enter a complete address.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateCity() {
        const $f = $('#city');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'City is required.'); return false; }
        if (!/^[a-zA-Z\s]+$/.test(v)) { showError($f, 'City should contain only letters.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateState() {
        const $f = $('#state');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'State is required.'); return false; }
        if (!/^[a-zA-Z\s]+$/.test(v)) { showError($f, 'State should contain only letters.'); return false; }
        showSuccess($f);
        return true;
    }

    function validatePincode() {
        const $f = $('#pincode');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'PIN Code is required.'); return false; }
        if (!/^[0-9]{6}$/.test(v)) { showError($f, 'PIN Code must be exactly 6 digits.'); return false; }
        showSuccess($f);
        return true;
    }

    function validateReason() {
        const $f = $('#reason');
        const v = $f.val().trim();
        if (v === '') { showError($f, 'Reason for Applying is required.'); return false; }
        if (v.length < 15) { showError($f, 'Please write a more detailed reason (at least 15 characters).'); return false; }
        showSuccess($f);
        return true;
    }

    function validateDeclaration() {
        const checked = $('#declaration').is(':checked');
        const $err = $('#declarationError');
        if (!checked) { $err.text('You must accept the declaration.'); return false; }
        $err.text('');
        return true;
    }

    // =========================================
    // Real-time validation (only on register page)
    // =========================================
    if ($('#registrationForm').length) {

        $('#fullName').on('blur', validateFullName);
        $('#dob').on('change blur', validateDOB);
        $('input[name="gender"]').on('change', validateGender);
        $('#email').on('blur', validateEmail);
        $('#mobile').on('blur', validateMobile);
        $('#usn').on('blur', validateUSN);
        $('#college').on('blur', validateCollege);
        $('#department').on('change', validateDepartment);
        $('#semester').on('change', validateSemester);
        $('#course').on('blur', validateCourse);
        $('#address').on('blur', validateAddress);
        $('#city').on('blur', validateCity);
        $('#state').on('blur', validateState);
        $('#pincode').on('blur', validatePincode);
        $('#reason').on('blur', validateReason);
        $('#declaration').on('change', validateDeclaration);

        // Allow only digits
        $('#mobile, #pincode').on('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // ---------- Submit Handler ----------
        $('#registrationForm').on('submit', function (e) {
            e.preventDefault();

            // Run all validators (bitwise & so every one executes)
            const ok =
                validateFullName() &
                validateDOB() &
                validateGender() &
                validateEmail() &
                validateMobile() &
                validateUSN() &
                validateCollege() &
                validateDepartment() &
                validateSemester() &
                validateCourse() &
                validateAddress() &
                validateCity() &
                validateState() &
                validatePincode() &
                validateReason() &
                validateDeclaration();

            if (!ok) {
                // Scroll to first error
                const $first = $('.invalid, .error-msg:not(:empty)').first();
                if ($first.length) {
                    $('html, body').animate({
                        scrollTop: $first.closest('.form-group, .form-section').offset().top - 90
                    }, 350);
                }
                return false;
            }

            // Confirmation before final submit
            const confirmed = confirm(
                'Please confirm that all the information you have entered is correct.\n\n' +
                'Click OK to submit your registration.'
            );

            if (confirmed) {
                $('#submitBtn').prop('disabled', true).text('Submitting...');
                // Native submit after removing our handler
                $(this).off('submit').submit();
            }
            return false;
        });

        // ---------- Reset with Confirmation ----------
        $('#resetBtn').on('click', function (e) {
            e.preventDefault();
            const sure = confirm('Are you sure you want to reset the form? All entered data will be lost.');
            if (sure) {
                $('#registrationForm')[0].reset();
                $('#registrationForm').find('input, select, textarea').each(function () {
                    clearField($(this));
                });
                $('#genderError, #declarationError').text('');
            }
        });
    }

});
