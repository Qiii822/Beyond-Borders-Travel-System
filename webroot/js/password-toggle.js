document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.password-input');

            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                this.innerText = 'Hide';
            } else {
                input.type = 'password';
                this.innerText = 'Show';
            }
        });
    });
});
