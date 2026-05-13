(() => {
    const autocompleteFields = document.querySelectorAll('[data-airport-autocomplete="true"]');
    const priceInputs = document.querySelectorAll('[data-price-output]');

    const parseAirportCode = (value) => {
        const match = value.match(/\(([A-Z]{3})\)\s*$/);
        return match ? match[1] : '';
    };

    const buildUrl = (base, query) => {
        const url = new URL(base, window.location.origin);
        Object.entries(query).forEach(([key, value]) => {
            if (value !== '') {
                url.searchParams.set(key, value);
            }
        });
        return url;
    };

    const loadSuggestions = async (input) => {
        const term = input.value.trim();

        try {
            const url = buildUrl(input.dataset.suggestionsUrl, { q: term, limit: 6 });
            const response = await fetch(url);
            if (!response.ok) {
                return;
            }
            const result = await response.json();
            const list = document.getElementById(input.dataset.datalist);
            if (!list) {
                return;
            }
            list.innerHTML = '';
            input.dataset.suggestions = JSON.stringify(result.suggestions || []);
            (result.suggestions || []).forEach((item) => {
                const option = document.createElement('option');
                option.value = item.label;
                list.appendChild(option);
            });
        } catch (error) {
            console.error('Airport autocomplete failed', error);
        }
    };

    autocompleteFields.forEach((input) => {
        const hiddenInputName = input.dataset.hiddenInput;
        const hiddenInput = hiddenInputName ? document.querySelector(`input[name="${hiddenInputName}"]`) : null;
        let timer = null;

        input.addEventListener('input', () => {
            if (hiddenInput) {
                hiddenInput.value = '';
            }
            if (timer) {
                clearTimeout(timer);
            }
            timer = window.setTimeout(() => loadSuggestions(input), 250);
        });

        input.addEventListener('focus', () => {
            if (input.value.trim().length === 0) {
                loadSuggestions(input);
            }
        });

        input.addEventListener('change', () => {
            const value = input.value.trim();
            if (!value) {
                if (hiddenInput) {
                    hiddenInput.value = '';
                }
                return;
            }

            // First try to find exact match in suggestions
            const suggestions = input.dataset.suggestions ? JSON.parse(input.dataset.suggestions) : [];
            const match = suggestions.find((item) => item.label === value);

            if (match && hiddenInput) {
                hiddenInput.value = match.value;
            } else {
                // If no exact match, try to parse airport code from the input
                const code = parseAirportCode(value);
                if (code && hiddenInput) {
                    hiddenInput.value = code;
                } else if (hiddenInput) {
                    // As last resort, use the trimmed value
                    hiddenInput.value = value;
                }
            }
        });
    });

    // Handle form submission to ensure hidden inputs are populated
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', () => {
            autocompleteFields.forEach((input) => {
                const hiddenInputName = input.dataset.hiddenInput;
                const hiddenInput = hiddenInputName ? document.querySelector(`input[name="${hiddenInputName}"]`) : null;

                if (hiddenInput && !hiddenInput.value) {
                    const value = input.value.trim();
                    const suggestions = input.dataset.suggestions ? JSON.parse(input.dataset.suggestions) : [];
                    const match = suggestions.find((item) => item.label === value);
                    const code = match ? match.value : parseAirportCode(value);
                    if (code) {
                        hiddenInput.value = code;
                    }
                }
            });
        });
    }
})();

(() => {
    // ── Helpers
    const $ = (id) => document.getElementById(id); // <-- THIS WAS MISSING

    const closeAll = (except = null) => {
        document.querySelectorAll('.fs-dropdown').forEach((dd) => {
            if (dd === except) return;
            dd.classList.remove('fs-open');
            const btn = dd.querySelector('.fs-dropdown-btn');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        });
    };

    const toggleDropdown = (dd) => {
        const isOpen = dd.classList.contains('fs-open');
        closeAll(dd);
        dd.classList.toggle('fs-open', !isOpen);
        const btn = dd.querySelector('.fs-dropdown-btn');
        if (btn) btn.setAttribute('aria-expanded', String(!isOpen));
    };

    // Close all when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.fs-dropdown')) closeAll();
    });

    // ── Trip Type
    const ddTrip      = $('dd-trip');
    const tripHidden  = $('trip_type_hidden');
    const tripLabel   = $('dd-trip-label');
    const returnGroup = $('return-date-group');

    if (ddTrip) {
        $('dd-trip-btn').addEventListener('click', () => toggleDropdown(ddTrip));

        ddTrip.querySelectorAll('.fs-dropdown-item').forEach((item) => {
            item.addEventListener('click', () => {
                ddTrip.querySelectorAll('.fs-dropdown-item').forEach((i) => {
                    i.classList.remove('fs-selected');
                    i.setAttribute('aria-selected', 'false');
                });
                item.classList.add('fs-selected');
                item.setAttribute('aria-selected', 'true');

                const val = item.dataset.value;
                tripHidden.value = val;
                tripLabel.textContent = item.textContent;

                if (returnGroup) {
                    returnGroup.style.display = val === 'one-way' ? 'none' : '';
                    const returnInput = $('return-date');
                    if (val === 'one-way' && returnInput) returnInput.value = '';
                }

                closeAll();
            });
        });

        // Reflect pre-selected value from hidden input (mirrors cabin logic)
        const initialTrip = tripHidden ? tripHidden.value : 'return';
        ddTrip.querySelectorAll('.fs-dropdown-item').forEach((item) => {
            const match = item.dataset.value === initialTrip;
            item.classList.toggle('fs-selected', match);
            item.setAttribute('aria-selected', String(match));
            if (match && tripLabel) tripLabel.textContent = item.textContent;
        });
        if (initialTrip === 'one-way' && returnGroup) returnGroup.style.display = 'none';
    }

    // ── Passengers
    const ddPax          = $('dd-pax');
    const paxHidden      = $('passengers_hidden');
    const seniorHidden   = $('senior_hidden');
    const childrenHidden = $('children_hidden');
    const infantsHidden  = $('infants_hidden');
    const paxLabel       = $('dd-pax-label');

    const paxState = {
        adults:   parseInt(paxHidden ? paxHidden.value : '1', 10) || 1,
        senior:   parseInt(seniorHidden ? seniorHidden.value : '0', 10) || 0,
        children: 0,
        infants:  0,
    };

    const paxMin = { adults: 1, senior: 0, children: 0, infants: 0 };
    const paxMax = { adults: 9, senior: 8, children: 8, infants: 1 };

    const updatePaxDisplay = () => {
        if ($('val-adults'))   $('val-adults').textContent   = paxState.adults;
        if ($('val-senior'))   $('val-senior').textContent   = paxState.senior;
        if ($('val-children')) $('val-children').textContent = paxState.children;
        if ($('val-infants'))  $('val-infants').textContent  = paxState.infants;

        const total = paxState.adults + paxState.senior + paxState.children + paxState.infants;
        if (paxLabel) paxLabel.textContent = `${total} passenger${total !== 1 ? 's' : ''}`;

        if (paxHidden)      paxHidden.value      = paxState.adults;
        if (seniorHidden)   seniorHidden.value   = paxState.senior;
        if (childrenHidden) childrenHidden.value = paxState.children;
        if (infantsHidden)  infantsHidden.value  = paxState.infants;

        document.querySelectorAll('.fs-step-btn[data-action="dec"]').forEach((btn) => {
            btn.disabled = paxState[btn.dataset.target] <= paxMin[btn.dataset.target];
        });
        document.querySelectorAll('.fs-step-btn[data-action="inc"]').forEach((btn) => {
            btn.disabled = paxState[btn.dataset.target] >= paxMax[btn.dataset.target];
        });
    };

    if (ddPax) {
        $('dd-pax-btn').addEventListener('click', () => toggleDropdown(ddPax));

        ddPax.querySelectorAll('.fs-step-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const { target, action } = btn.dataset;
                if (action === 'inc' && paxState[target] < paxMax[target]) paxState[target]++;
                if (action === 'dec' && paxState[target] > paxMin[target]) paxState[target]--;
                updatePaxDisplay();
            });
        });

        const doneBtn = $('dd-pax-done');
        if (doneBtn) doneBtn.addEventListener('click', () => closeAll());

        updatePaxDisplay();
    }

    // ── Cabin
    const ddCabin     = $('dd-cabin');
    const cabinHidden = $('seat_type_hidden');
    const cabinLabel  = $('dd-cabin-label');

    if (ddCabin) {
        $('dd-cabin-btn').addEventListener('click', () => toggleDropdown(ddCabin));

        ddCabin.querySelectorAll('.fs-dropdown-item').forEach((item) => {
            item.addEventListener('click', () => {
                ddCabin.querySelectorAll('.fs-dropdown-item').forEach((i) => {
                    i.classList.remove('fs-selected');
                    i.setAttribute('aria-selected', 'false');
                });
                item.classList.add('fs-selected');
                item.setAttribute('aria-selected', 'true');

                cabinHidden.value = item.dataset.value;
                cabinLabel.textContent = item.textContent;
                closeAll();
            });
        });

        const initCabin = cabinHidden ? cabinHidden.value : 'ECONOMY';
        ddCabin.querySelectorAll('.fs-dropdown-item').forEach((item) => {
            const match = item.dataset.value === initCabin;
            item.classList.toggle('fs-selected', match);
            item.setAttribute('aria-selected', String(match));
            if (match && cabinLabel) cabinLabel.textContent = item.textContent;
        });
    }
})();
