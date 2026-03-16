document.addEventListener('DOMContentLoaded', () => {
    const calculators = document.querySelectorAll('.vedarr-ccc');

    calculators.forEach(calc => {
        const calculatorId = calc.getAttribute('data-calculator');
        const config = window[calculatorId];
        if (!config) return;

        const data = config.data;
        const isRestricted = config.is_restricted;
        let currentArea = config.area || 0;
        let currentTier = 'standard';

        const tabs = calc.querySelectorAll('.vedarr-ccc__tab');
        const table = calc.querySelector('.vedarr-ccc__table');
        const areaInput = calc.querySelector('.vedarr-ccc__area-input');
        const content = calc.querySelector('.vedarr-ccc__content');
        const overlay = calc.querySelector('.vedarr-ccc__overlay');
        const contentWrapper = calc.querySelector('.vedarr-ccc__content-wrapper');

        if (!data || !tabs || !table) return;

        // Disable right-click if restricted
        if (isRestricted) {
            calc.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                showToast("Please be respectful of copyright. Unauthorized use is prohibited.");
            });
        }

        if (areaInput) {
            areaInput.addEventListener('input', (e) => {
                currentArea = parseFloat(e.target.value) || 0;
                recalculate();
                updateTable(table, data[currentTier]);
            });
        }

        function recalculate() {
            Object.keys(data).forEach(tierKey => {
                let tierTotal = 0;
                data[tierKey].items.forEach(item => {
                    item.cost = currentArea * (item.multiplier || 0);
                    item.formatted = formatPrice(item.cost);
                    tierTotal += item.cost;
                });
                data[tierKey].total = tierTotal;
                data[tierKey].formatted_total = formatPrice(tierTotal);
            });
        }

        function formatPrice(amount) {
            const formatted = new Intl.NumberFormat('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(amount);
            return `<span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">${config.currency_symbol}</span>${formatted}</bdi></span>`;
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                const tier = tab.getAttribute('data-tier');
                currentTier = tier;

                // Update tabs state
                tabs.forEach(t => {
                    t.classList.remove('is-active');
                    t.setAttribute('aria-selected', 'false');
                    t.setAttribute('aria-pressed', 'false');
                });
                tab.classList.add('is-active');
                tab.setAttribute('aria-selected', 'true');
                tab.setAttribute('aria-pressed', 'true');

                // Toggle restricted state
                if (isRestricted) {
                    if (content) content.classList.add('is-blurred');
                    if (overlay) overlay.style.display = 'flex';
                } else {
                    if (content) content.classList.remove('is-blurred');
                    if (overlay) overlay.style.display = 'none';
                }

                // Update table content
                updateTable(table, data[tier]);
            });
        });
    });

    function updateTable(tableElement, tierData) {
        if (!tierData) return;

        let html = `
            <div class="vedarr-ccc__header">
                <span class="vedarr-ccc__header-label">Item</span>
                <span class="vedarr-ccc__header-value">Cost</span>
            </div>
        `;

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

    function showToast(message) {
        // Remove existing toast if any
        const existingToast = document.querySelector('.vedarr-ccc__toast');
        if (existingToast) {
            existingToast.remove();
        }

        const toast = document.createElement('div');
        toast.className = 'vedarr-ccc__toast';
        toast.innerHTML = `
            <svg viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.99L19.53 19H4.47L12 5.99zM11 16h2v2h-2zm0-6h2v4h-2z"/></svg>
            <span>${message}</span>
        `;
        document.body.appendChild(toast);

        // Force reflow for animation
        toast.offsetHeight;
        toast.classList.add('is-visible');

        setTimeout(() => {
            toast.classList.remove('is-visible');
            setTimeout(() => {
                toast.remove();
            }, 400); // Wait for transition to complete before removing
        }, 3000); // Show for 3 seconds
    }
});
