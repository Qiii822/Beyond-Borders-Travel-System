// webroot/js/flights/information.js
//
// Handles three concerns for the traveller information form:
//   1. Cloudflare Turnstile state → enable/disable the submit button
//   2. Account autofill → populate lead traveller fields from userAccountData
//   3. Passenger validation → ensure partially-filled passenger rows are caught
//      before submission (server validates too; this is a UX convenience)
//
// userAccountData and the Turnstile callbacks are set up in the view via an
// inline <script> block so this file contains no PHP and can be cached freely.

'use strict';

// =============================================================================
// Turnstile
// =============================================================================
// These must be global functions — Cloudflare calls them by name from the
// widget iframe. They cannot be inside a DOMContentLoaded listener.

var turnstileMessageEl = null;
var submitButton       = null;

function turnstileOnSuccess() {
    if (turnstileMessageEl) turnstileMessageEl.textContent = '';
    if (submitButton)       submitButton.removeAttribute('disabled');
}

function turnstileOnError() {
    showTurnstileMessage('Challenge error. Please refresh and try again.');
}

function turnstileOnExpired() {
    showTurnstileMessage('Challenge expired. Please validate again.');
}

function turnstileOnTimeout() {
    showTurnstileMessage('Challenge timed out. Please try again.');
}

function showTurnstileMessage(text) {
    if (turnstileMessageEl) turnstileMessageEl.textContent = text;
    if (submitButton)       submitButton.setAttribute('disabled', true);
}

// =============================================================================
// Boot
// =============================================================================

document.addEventListener('DOMContentLoaded', function () {
    turnstileMessageEl = document.getElementById('turnstile-message');
    submitButton       = document.getElementById('submit-button');

    initAutofill();
    initPassengerValidation();
});

// =============================================================================
// Autofill
// =============================================================================

function initAutofill() {
    var checkbox = document.getElementById('autofill-account');
    if (!checkbox) {
        // Not rendered for guests — nothing to do
        return;
    }

    // Guard against $loggedInUser being null in the PHP json_encode output
    if (!userAccountData) {
        checkbox.closest('.mb-4').style.display = 'none';
        return;
    }

    checkbox.addEventListener('change', function () {
        var fill = this.checked;

        setFieldValue('[name="first_name"]',    fill ? userAccountData.first_name    : '');
        setFieldValue('[name="last_name"]',     fill ? userAccountData.last_name     : '');
        setFieldValue('[name="email"]',         fill ? userAccountData.email         : '');
        // Field name matches the controller: 'phone', not 'phone_number'
        setFieldValue('[name="phone"]',         fill ? userAccountData.phone         : '');
        setFieldValue('[name="date_of_birth"]', fill ? userAccountData.date_of_birth : '');
        setFieldValue('[name="gender"]',        fill ? userAccountData.gender        : '');
    });
}

function setFieldValue(selector, value) {
    var el = document.querySelector(selector);
    if (el) el.value = value || '';
}

// =============================================================================
// Passenger validation
// =============================================================================
// Each additional passenger card has the class `passenger-card` (set in the
// template). We validate that if any field in a card is filled, all must be
// filled. The server enforces the same rule — this is a UX fast-fail only.
//
// The original code used `querySelectorAll('h5:contains(...)')` which is a
// jQuery-only selector and silently returned nothing in vanilla JS. It also
// had a second "fallback" block that duplicated the same logic via regex
// name matching. Both are replaced here with a single, correct approach using
// the `.passenger-card` class.

function initPassengerValidation() {
    var form = document.getElementById('information-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        if (!validatePassengers()) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
}

function validatePassengers() {
    var cards = document.querySelectorAll('.passenger-card');

    for (var i = 0; i < cards.length; i++) {
        var card      = cards[i];
        var firstName = card.querySelector('input[name*="first_name"]');
        var lastName  = card.querySelector('input[name*="last_name"]');
        var dob       = card.querySelector('input[name*="date_of_birth"]');
        var gender    = card.querySelector('select[name*="gender"]');

        if (!firstName || !lastName || !dob || !gender) continue;

        var values = [
            firstName.value.trim(),
            lastName.value.trim(),
            dob.value.trim(),
            gender.value.trim(),
        ];

        var anyFilled = values.some(function (v) { return v !== ''; });
        var allFilled = values.every(function (v) { return v !== ''; });

        if (anyFilled && !allFilled) {
            // Scroll to the offending card so the user can see what is missing
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            alert(
                'Passenger ' + (i + 2) + ': please complete all fields ' +
                '(first name, last name, date of birth, and gender).'
            );
            return false;
        }
    }

    return true;
}