document.addEventListener('DOMContentLoaded', () => {
    const calculators = document.querySelectorAll('.vedarr-ccc');

    calculators.forEach(calc => {
        const calculatorId = calc.getAttribute('data-calculator');
        const data = window[calculatorId];
        const tabs = calc.querySelectorAll('.vedarr-ccc__tab');
        const table = calc.querySelector('.vedarr-ccc__table');

        if (!data || !tabs || !table) return;

        tabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                const tier = tab.getAttribute('data-tier');

                // Update tabs state
                tabs.forEach(t => {
                    t.classList.remove('is-active');
                    t.setAttribute('aria-selected', 'false');
                    t.setAttribute('aria-pressed', 'false');
                });
                tab.classList.add('is-active');
                tab.setAttribute('aria-selected', 'true');
                tab.setAttribute('aria-pressed', 'true');

                // Update table content
                updateTable(table, data[tier]);
            });
        });
    });

    function updateTable(tableElement, tierData) {
        let html = '';

        tierData.items.forEach(item => {
            html += `
                <div class="vedarr-ccc__row">
                    <span class="vedarr-ccc__label">${item.label}</span>
                    <span class="vedarr-ccc__value">${item.formatted}</span>
                </div>
            `;
        });

        html += `
            <div class="vedarr-ccc__total">
                <span class="vedarr-ccc__label">TOTAL</span>
                <span class="vedarr-ccc__value">${tierData.formatted_total}</span>
            </div>
        `;

        tableElement.innerHTML = html;

        // Add a subtle fade-in effect
        tableElement.style.opacity = '0';
        setTimeout(() => {
            tableElement.style.transition = 'opacity 0.3s ease';
            tableElement.style.opacity = '1';
        }, 50);
    }
});
