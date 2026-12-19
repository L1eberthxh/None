document.addEventListener('click', function(event) {
    document.querySelectorAll('details').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const contentPanels = document.querySelectorAll('[data-content-panel]');

    typeInputs.forEach((input) => {
        input.addEventListener('change', () => {
            contentPanels.forEach((panel) => {
                panel.hidden = panel.dataset.contentPanel !== input.value;
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const passwordCheckbox = document.querySelector('#passwordProtection');
    const passwordPanel = document.querySelector('[data-password-panel]');
    const passwordInput = document.querySelector('#accessPassword');

    passwordCheckbox.addEventListener('change', () => {
        passwordPanel.hidden = !passwordCheckbox.checked;
        passwordInput.disabled = !passwordCheckbox.checked;

        if (!passwordCheckbox.checked) {
            passwordInput.value = '';
        }
    });
});