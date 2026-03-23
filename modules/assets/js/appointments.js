/**
 * Appointment Booking Module – appointments.js
 * Minimal progressive enhancement; no framework dependencies.
 */

(function () {
    'use strict';

    // Auto-dismiss flash alerts after 5 seconds
    document.querySelectorAll('.c2-alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.4s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 5000);
    });

    // Validate slot form: end_time must be after start_time
    var slotForm = document.querySelector('form[action*="/admin/slots"]');
    if (slotForm) {
        slotForm.addEventListener('submit', function (e) {
            var start = slotForm.querySelector('[name="start_time"]');
            var end   = slotForm.querySelector('[name="end_time"]');
            if (start && end && start.value && end.value && start.value >= end.value) {
                e.preventDefault();
                var msg = slotForm.querySelector('.appt-time-error');
                if (!msg) {
                    msg = document.createElement('p');
                    msg.className = 'c2-alert c2-alert-danger appt-time-error';
                    end.parentNode.insertAdjacentElement('afterend', msg);
                }
                msg.textContent = 'Start time must be before end time.';
                end.focus();
            }
        });
    }

    // Highlight today's date in schedule date picker
    var datePicker = document.querySelector('input[name="date"]');
    if (datePicker && !datePicker.value) {
        var today = new Date().toISOString().slice(0, 10);
        datePicker.value = today;
    }

})();
