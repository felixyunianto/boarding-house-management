document.addEventListener('DOMContentLoaded', () => {

    const toggles = document.querySelectorAll('.auth-eye');

    toggles.forEach(toggle => {

        toggle.addEventListener('click', () => {

            const inputId = toggle.dataset.toggle;

            const input = document.getElementById(inputId);

            if (!input) return;

            const isPassword =
                input.type === 'password';

            input.type =
                isPassword ? 'text' : 'password';

            toggle.classList.toggle(
                'mdi-eye-outline',
                !isPassword
            );

            toggle.classList.toggle(
                'mdi-eye-off-outline',
                isPassword
            );

        });

    });

});