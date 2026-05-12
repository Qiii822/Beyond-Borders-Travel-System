document.addEventListener('DOMContentLoaded', () => {
    const guestBtn = document.getElementById('dd-guests-btn');
    const guestPanel = document.getElementById('dd-guests-panel');
    const guestLabel = document.getElementById('dd-guests-label');
    const guestVal = document.getElementById('val-guests');
    const guestHidden = document.getElementById('guests_hidden');
    const incBtn = guestPanel.querySelector('[data-action="inc"]');
    const decBtn = guestPanel.querySelector('[data-action="dec"]');
    const doneBtn = document.getElementById('dd-guests-done');

    let guestCount = 1;

    const updateGuests = () => {
        guestVal.textContent = guestCount;
        guestHidden.value = guestCount;
        guestLabel.textContent = guestCount + ' guest' + (guestCount !== 1 ? 's' : '');
    };

    guestBtn?.addEventListener('click', () => {
        const isOpen = guestPanel.style.display === 'block';
        guestPanel.style.display = isOpen ? 'none' : 'block';
        guestBtn.setAttribute('aria-expanded', String(!isOpen));
    });

    incBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        if (guestCount < 8) guestCount++;
        updateGuests();
    });

    decBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        if (guestCount > 1) guestCount--;
        updateGuests();
    });

    doneBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        guestPanel.style.display = 'none';
        guestBtn.setAttribute('aria-expanded', 'false');
    });

    const checkinInput = document.getElementById('check_in');
    const checkoutInput = document.getElementById('check_out');

    checkinInput?.addEventListener('change', () => {
        if (checkoutInput.value && checkinInput.value >= checkoutInput.value) {
            const nextDay = new Date(checkinInput.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkoutInput.value = nextDay.toISOString().split('T')[0];
        }
    });
});
