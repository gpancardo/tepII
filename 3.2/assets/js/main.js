document.addEventListener('DOMContentLoaded', function () {
    const password = document.querySelector('input[name="password"]');
    const confirm = document.querySelector('input[name="confirm_password"]');
    if (!password || !confirm) return;

    const checkMatch = () => {
        const msg = document.getElementById('password-match');
        if (confirm.value && password.value !== confirm.value) {
            if (!msg) {
                const el = document.createElement('p');
                el.id = 'password-match';
                el.textContent = 'Las contraseñas no coinciden.';
                confirm.parentNode.insertBefore(el, confirm.nextSibling);
            }
        } else if (msg) {
            msg.remove();
        }
    };

    confirm.addEventListener('input', checkMatch);
});