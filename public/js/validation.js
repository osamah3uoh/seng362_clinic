(function () {
    function showError(input, message) {
        var field = input.closest('.field');
        var span = field ? field.querySelector('.field-error') : null;
        if (span) {
            span.textContent = message;
        }
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    function isEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function tooLong(value, max) {
        return value.length > max;
    }

    function isValidDate(value) {
        var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
        if (!match) {
            return false;
        }
        var date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
        return date.getFullYear() === Number(match[1]) && date.getMonth() === Number(match[2]) - 1 && date.getDate() === Number(match[3]);
    }

    function isValidTime(value) {
        var match = /^(\d{2}):(\d{2})$/.exec(value);
        return !!match && Number(match[1]) < 24 && Number(match[2]) < 60;
    }

    function checkLogin(form) {
        var ok = true;
        var email = form.elements.email;
        var password = form.elements.password;
        if (!email.value.trim()) {
            showError(email, 'Email is required.');
            ok = false;
        } else if (tooLong(email.value.trim(), 150)) {
            showError(email, 'Email is too long (max 150 characters).');
            ok = false;
        } else if (!isEmail(email.value.trim())) {
            showError(email, 'Enter a valid email.');
            ok = false;
        } else {
            showError(email, '');
        }
        if (!password.value) {
            showError(password, 'Password is required.');
            ok = false;
        } else {
            showError(password, '');
        }
        return ok;
    }

    function checkRegister(form) {
        var ok = true;
        var name = form.elements.name;
        var email = form.elements.email;
        var password = form.elements.password;
        var confirm = form.elements.confirm_password;
        if (!name.value.trim()) {
            showError(name, 'Name is required.');
            ok = false;
        } else if (tooLong(name.value.trim(), 100)) {
            showError(name, 'Name is too long (max 100 characters).');
            ok = false;
        } else {
            showError(name, '');
        }
        if (!email.value.trim()) {
            showError(email, 'Email is required.');
            ok = false;
        } else if (tooLong(email.value.trim(), 150)) {
            showError(email, 'Email is too long (max 150 characters).');
            ok = false;
        } else if (!isEmail(email.value.trim())) {
            showError(email, 'Enter a valid email.');
            ok = false;
        } else {
            showError(email, '');
        }
        if (password.value.length < 6) {
            showError(password, 'Password must be at least 6 characters.');
            ok = false;
        } else {
            showError(password, '');
        }
        if (confirm.value !== password.value || !confirm.value) {
            showError(confirm, 'Passwords do not match.');
            ok = false;
        } else {
            showError(confirm, '');
        }
        return ok;
    }

    function checkAppointment(form) {
        var ok = true;
        var patientName = form.elements.patient_name;
        var patientEmail = form.elements.patient_email;
        var doctor = form.elements.doctor_id;
        var date = form.elements.appointment_date;
        var time = form.elements.appointment_time;
        var reason = form.elements.reason;
        var today = new Date().toISOString().slice(0, 10);

        if (!patientName.value.trim()) {
            showError(patientName, 'Patient name is required.');
            ok = false;
        } else if (tooLong(patientName.value.trim(), 100)) {
            showError(patientName, 'Patient name is too long (max 100 characters).');
            ok = false;
        } else {
            showError(patientName, '');
        }
        if (!patientEmail.value.trim()) {
            showError(patientEmail, 'Enter a valid patient email.');
            ok = false;
        } else if (tooLong(patientEmail.value.trim(), 150)) {
            showError(patientEmail, 'Patient email is too long (max 150 characters).');
            ok = false;
        } else if (!isEmail(patientEmail.value.trim())) {
            showError(patientEmail, 'Enter a valid patient email.');
            ok = false;
        } else {
            showError(patientEmail, '');
        }
        if (!doctor.value || Number(doctor.value) === 0) {
            showError(doctor, 'Choose a doctor.');
            ok = false;
        } else {
            showError(doctor, '');
        }
        if (!date.value) {
            showError(date, 'Appointment date is required.');
            ok = false;
        } else if (!isValidDate(date.value)) {
            showError(date, 'Enter a valid date.');
            ok = false;
        } else if (date.value < today) {
            showError(date, 'Date cannot be in the past.');
            ok = false;
        } else {
            showError(date, '');
        }
        if (!time.value) {
            showError(time, 'Appointment time is required.');
            ok = false;
        } else if (!isValidTime(time.value)) {
            showError(time, 'Enter a valid time.');
            ok = false;
        } else {
            showError(time, '');
        }
        if (!reason.value.trim()) {
            showError(reason, 'Reason is required.');
            ok = false;
        } else if (tooLong(reason.value.trim(), 255)) {
            showError(reason, 'Reason is too long (max 255 characters).');
            ok = false;
        } else {
            showError(reason, '');
        }
        return ok;
    }

    function bind(formId, checker) {
        var form = document.getElementById(formId);
        if (!form) {
            return;
        }
        form.addEventListener('submit', function (event) {
            if (!checker(form)) {
                event.preventDefault();
                var first = form.querySelector('[aria-invalid="true"]');
                if (first) {
                    first.focus();
                }
            }
        });
        var fields = form.querySelectorAll('input, select, textarea');
        for (var i = 0; i < fields.length; i++) {
            fields[i].addEventListener('input', function () {
                showError(this, '');
            });
            fields[i].addEventListener('change', function () {
                showError(this, '');
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        bind('loginForm', checkLogin);
        bind('registerForm', checkRegister);
        bind('appointmentForm', checkAppointment);
    });
})();
