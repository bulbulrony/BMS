document.addEventListener('DOMContentLoaded', () => {
    // 1-click demo credential fill on login page
    document.querySelectorAll('[data-demo-email]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput && passwordInput) {
                emailInput.value = btn.getAttribute('data-demo-email') || '';
                passwordInput.value = btn.getAttribute('data-demo-password') || '';
                emailInput.focus();
            }
        });
    });

    // Toggle destination account field on Staff Teller Transaction form
    const opSelect = document.getElementById('teller-operation');
    const destGroup = document.getElementById('teller-destination-group');
    const destInput = document.getElementById('to_account_number');

    if (opSelect && destGroup) {
        const syncDestinationVisibility = () => {
            const isTransfer = opSelect.value === 'transfer';
            destGroup.classList.toggle('d-none', !isTransfer);
            if (destInput) {
                destInput.required = isTransfer;
            }
        };
        opSelect.addEventListener('change', syncDestinationVisibility);
        syncDestinationVisibility();
    }

    // Lightweight table search filter
    document.querySelectorAll('[data-table-filter]').forEach((input) => {
        const targetId = input.getAttribute('data-table-filter');
        const table = document.getElementById(targetId);
        if (!table) return;

        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            table.querySelectorAll('tbody tr').forEach((row) => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    });
});
