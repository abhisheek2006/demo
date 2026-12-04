/* Admin sign-in helpers. */
(function () {
    'use strict';

    var toggle = document.querySelector('[data-password-toggle]');
    var input = document.getElementById('password');

    if (!toggle || !input) return;

    var showIcon = toggle.querySelector('.password-toggle__show');
    var hideIcon = toggle.querySelector('.password-toggle__hide');

    toggle.hidden = false;
    toggle.addEventListener('click', function () {
        var showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');

        if (showIcon) showIcon.hidden = showPassword;
        if (hideIcon) hideIcon.hidden = !showPassword;
    });
}());
