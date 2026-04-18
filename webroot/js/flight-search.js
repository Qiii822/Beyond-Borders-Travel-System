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
            const suggestions = input.dataset.suggestions ? JSON.parse(input.dataset.suggestions) : [];
            const match = suggestions.find((item) => item.label === value);
            const code = match ? match.value : parseAirportCode(value);
            if (hiddenInput) {
                hiddenInput.value = code;
            }
        });
    });

    priceInputs.forEach((input) => {
        const output = document.querySelector(input.dataset.priceOutput);
        if (!output) {
            return;
        }
        const sync = () => {
            output.textContent = input.value;
        };
        input.addEventListener('input', sync);
        sync();
    });
})();
