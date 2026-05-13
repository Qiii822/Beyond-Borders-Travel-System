/**
 * package-edit.js
 * Manages the flight / hotel / extras picker on the Package edit page.
 *
 * Expects window.pkgEditData to be set by the template:
 * {
 *   selectedFlights : [id, ...],
 *   selectedHotels  : { id: nights, ... },
 *   selectedItems   : { id: quantity, ... }
 * }
 */

(function () {
    'use strict';

    /* ─────────────────────────────────────────────────────────────────────
       State
    ───────────────────────────────────────────────────────────────────── */
    const init = window.pkgEditData || { selectedFlights: [], selectedHotels: {}, selectedItems: {} };

    // flights: Set<string>
    const selectedFlights = new Set(init.selectedFlights.map(String));

    // hotels: Map<string, number>  (id → nights)
    const selectedHotels = new Map(Object.entries(init.selectedHotels).map(([k, v]) => [k, parseInt(v, 10) || 1]));

    // items: Map<string, number>   (id → quantity)
    const selectedItems = new Map(Object.entries(init.selectedItems).map(([k, v]) => [k, parseInt(v, 10) || 1]));

    /* ─────────────────────────────────────────────────────────────────────
       DOM helpers
    ───────────────────────────────────────────────────────────────────── */
    const $ = id => document.getElementById(id);
    const qs = (sel, ctx) => (ctx || document).querySelector(sel);
    const qsa = (sel, ctx) => [...(ctx || document).querySelectorAll(sel)];

    function fmt(num, currency = true) {
        return currency
            ? new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD', maximumFractionDigits: 0 }).format(num)
            : num;
    }

    /* ─────────────────────────────────────────────────────────────────────
       Hidden-input syncing — called before form submit
    ───────────────────────────────────────────────────────────────────── */
    function syncHiddenInputs() {
        const form = document.getElementById('package-edit-form');
        // Remove all previously-generated hidden inputs
        qsa('[data-pkg-hidden]', form).forEach(el => el.remove());

        // Flights
        selectedFlights.forEach(fid => {
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'flight_ids[]'; inp.value = fid;
            inp.dataset.pkgHidden = '1';
            form.appendChild(inp);
        });

        // Hotels
        let hi = 0;
        selectedHotels.forEach((nights, hid) => {
            [['hotel_id', hid], ['nights', nights]].forEach(([field, val]) => {
                const inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = `hotels[${hi}][${field}]`; inp.value = val;
                inp.dataset.pkgHidden = '1';
                form.appendChild(inp);
            });
            hi++;
        });

        // Items
        let ii = 0;
        selectedItems.forEach((quantity, iid) => {
            [['item_id', iid], ['quantity', quantity]].forEach(([field, val]) => {
                const inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = `items[${ii}][${field}]`; inp.value = val;
                inp.dataset.pkgHidden = '1';
                form.appendChild(inp);
            });
            ii++;
        });
    }

    /* ─────────────────────────────────────────────────────────────────────
       Badge helpers
    ───────────────────────────────────────────────────────────────────── */
    function updateBadge(sectionId, count) {
        const badge = qs(`[data-badge="${sectionId}"]`);
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? '' : 'none';
        }
    }

    /* ═══════════════════════════════════════════════════════════════════
       FLIGHTS SECTION
    ═══════════════════════════════════════════════════════════════════ */
    function initFlights() {
        const section     = $('section-flights');
        if (!section) return;
        const searchEl    = $('flight-search');
        const filterAirline = $('flight-filter-airline');
        const filterFrom  = $('flight-filter-from');
        const filterTo    = $('flight-filter-to');
        const filterDate  = $('flight-filter-date');
        const filterPrice = $('flight-filter-price');
        const priceLabel  = $('flight-price-label');
        const clearBtn    = $('flight-clear');
        const rows        = qsa('[data-flight-row]', section);
        const chipsEl     = $('flight-chips');

        // Populate max price for slider
        let maxPrice = 0;
        rows.forEach(r => { const p = parseFloat(r.dataset.price || 0); if (p > maxPrice) maxPrice = p; });
        if (filterPrice) { filterPrice.max = Math.ceil(maxPrice); filterPrice.value = Math.ceil(maxPrice); }
        if (priceLabel) priceLabel.textContent = fmt(maxPrice);

        function renderChips() {
            if (!chipsEl) return;
            chipsEl.innerHTML = '';
            selectedFlights.forEach(fid => {
                const row = qs(`[data-flight-row][data-id="${fid}"]`, section);
                const label = row ? `${row.dataset.airline}: ${row.dataset.from} → ${row.dataset.to}` : `Flight #${fid}`;
                const chip = document.createElement('span');
                chip.className = 'pkg-chip';
                chip.innerHTML = `<span>${label}</span><button type="button" data-remove="${fid}" aria-label="Remove">✕</button>`;
                chipsEl.appendChild(chip);
            });
            updateBadge('flights', selectedFlights.size);
        }

        function applyFilter() {
            const search  = searchEl ? searchEl.value.toLowerCase() : '';
            const airline = filterAirline ? filterAirline.value : '';
            const fromVal = filterFrom ? filterFrom.value.toLowerCase() : '';
            const toVal   = filterTo ? filterTo.value.toLowerCase() : '';
            const date    = filterDate ? filterDate.value : '';
            const maxP    = filterPrice ? parseFloat(filterPrice.value) : Infinity;
            let visible   = 0;

            rows.forEach(row => {
                const matchSearch  = !search  || row.dataset.searchText.includes(search);
                const matchAirline = !airline || row.dataset.airlineId === airline;
                const matchFrom    = !fromVal || row.dataset.from.toLowerCase().includes(fromVal);
                const matchTo      = !toVal   || row.dataset.to.toLowerCase().includes(toVal);
                const matchDate    = !date    || row.dataset.date === date;
                const matchPrice   = parseFloat(row.dataset.price || 0) <= maxP;

                const show = matchSearch && matchAirline && matchFrom && matchTo && matchDate && matchPrice;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            const empty = qs('.pkg-table-empty', section);
            if (empty) empty.style.display = visible === 0 ? '' : 'none';

            if (priceLabel && filterPrice) priceLabel.textContent = fmt(parseFloat(filterPrice.value));
        }

        function toggleFlight(id, btn) {
            if (selectedFlights.has(id)) {
                selectedFlights.delete(id);
                btn.textContent = '+ Add';
                btn.className = 'pkg-add-btn';
            } else {
                selectedFlights.add(id);
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
            }
            renderChips();
        }

        // Set initial button states
        rows.forEach(row => {
            const btn = qs('.pkg-add-btn', row);
            if (!btn) return;
            const id = row.dataset.id;
            if (selectedFlights.has(id)) {
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
            }
            btn.addEventListener('click', () => toggleFlight(id, btn));
        });

        // Chip remove
        chipsEl && chipsEl.addEventListener('click', e => {
            const removeBtn = e.target.closest('[data-remove]');
            if (!removeBtn) return;
            const id  = removeBtn.dataset.remove;
            selectedFlights.delete(id);
            const row = qs(`[data-flight-row][data-id="${id}"]`, section);
            if (row) {
                const btn = qs('.pkg-add-btn', row);
                if (btn) { btn.textContent = '+ Add'; btn.className = 'pkg-add-btn'; }
            }
            renderChips();
        });

        // Filter events
        [searchEl, filterAirline, filterFrom, filterTo, filterDate].forEach(el => {
            el && el.addEventListener('input', applyFilter);
        });
        filterPrice && filterPrice.addEventListener('input', applyFilter);

        clearBtn && clearBtn.addEventListener('click', () => {
            if (searchEl) searchEl.value = '';
            if (filterAirline) filterAirline.value = '';
            if (filterFrom) filterFrom.value = '';
            if (filterTo) filterTo.value = '';
            if (filterDate) filterDate.value = '';
            if (filterPrice) filterPrice.value = filterPrice.max;
            applyFilter();
        });

        renderChips();
    }

    /* ═══════════════════════════════════════════════════════════════════
       HOTELS SECTION
    ═══════════════════════════════════════════════════════════════════ */
    function initHotels() {
        const section    = $('section-hotels');
        if (!section) return;
        const searchEl   = $('hotel-search');
        const filterCtr  = $('hotel-filter-country');
        const filterCity = $('hotel-filter-city');
        const filterStar = $('hotel-filter-star');
        const filterPrice= $('hotel-filter-price');
        const priceLabel = $('hotel-price-label');
        const clearBtn   = $('hotel-clear');
        const rows       = qsa('[data-hotel-row]', section);
        const chipsEl    = $('hotel-chips');

        let maxPrice = 0;
        rows.forEach(r => { const p = parseFloat(r.dataset.price || 0); if (p > maxPrice) maxPrice = p; });
        if (filterPrice) { filterPrice.max = Math.ceil(maxPrice); filterPrice.value = Math.ceil(maxPrice); }
        if (priceLabel) priceLabel.textContent = fmt(maxPrice);

        function renderChips() {
            if (!chipsEl) return;
            chipsEl.innerHTML = '';
            selectedHotels.forEach((nights, hid) => {
                const row = qs(`[data-hotel-row][data-id="${hid}"]`, section);
                const name = row ? row.dataset.name : `Hotel #${hid}`;
                const chip = document.createElement('span');
                chip.className = 'pkg-chip';
                chip.innerHTML = `
                  <span>${name}</span>
                  <span class="pkg-chip-meta">
                    <input type="number" class="pkg-nights-input" data-hotel-id="${hid}"
                           value="${nights}" min="1" max="365" aria-label="Nights">
                    <span style="font-size:0.75rem;color:var(--color-muted)">nights</span>
                  </span>
                  <button type="button" data-remove="${hid}" aria-label="Remove">✕</button>`;
                chipsEl.appendChild(chip);
            });
            // Listen for nights changes in chips
            qsa('.pkg-nights-input', chipsEl).forEach(inp => {
                inp.addEventListener('change', () => {
                    const hid = inp.dataset.hotelId;
                    const v   = Math.max(1, parseInt(inp.value, 10) || 1);
                    selectedHotels.set(hid, v);
                    inp.value = v;
                    // Also sync the row input
                    const rowInp = qs(`[data-hotel-row][data-id="${hid}"] .pkg-nights-row`, section);
                    if (rowInp) rowInp.value = v;
                });
            });
            updateBadge('hotels', selectedHotels.size);
        }

        function applyFilter() {
            const search   = searchEl ? searchEl.value.toLowerCase() : '';
            const country  = filterCtr ? filterCtr.value : '';
            const city     = filterCity ? filterCity.value.toLowerCase() : '';
            const star     = filterStar ? filterStar.value : '';
            const maxP     = filterPrice ? parseFloat(filterPrice.value) : Infinity;
            let visible    = 0;

            rows.forEach(row => {
                const matchSearch  = !search  || row.dataset.searchText.includes(search);
                const matchCountry = !country || row.dataset.countryId === country;
                const matchCity    = !city    || row.dataset.city.toLowerCase().includes(city);
                const matchStar    = !star    || parseInt(row.dataset.star, 10) >= parseInt(star, 10);
                const matchPrice   = parseFloat(row.dataset.price || 0) <= maxP;

                const show = matchSearch && matchCountry && matchCity && matchStar && matchPrice;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            const empty = qs('.pkg-table-empty', section);
            if (empty) empty.style.display = visible === 0 ? '' : 'none';
            if (priceLabel && filterPrice) priceLabel.textContent = fmt(parseFloat(filterPrice.value));
        }

        function toggleHotel(id, btn, rowNightsEl) {
            if (selectedHotels.has(id)) {
                selectedHotels.delete(id);
                btn.textContent = '+ Add';
                btn.className = 'pkg-add-btn';
            } else {
                const nights = Math.max(1, parseInt(rowNightsEl ? rowNightsEl.value : 1, 10) || 1);
                selectedHotels.set(id, nights);
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
            }
            renderChips();
        }

        rows.forEach(row => {
            const btn        = qs('.pkg-add-btn', row);
            const rowNights  = qs('.pkg-nights-row', row);
            if (!btn) return;
            const id = row.dataset.id;

            if (selectedHotels.has(id)) {
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
                if (rowNights) rowNights.value = selectedHotels.get(id);
            }

            btn.addEventListener('click', () => toggleHotel(id, btn, rowNights));

            // If nights changes while already selected, update the map
            rowNights && rowNights.addEventListener('change', () => {
                if (selectedHotels.has(id)) {
                    selectedHotels.set(id, Math.max(1, parseInt(rowNights.value, 10) || 1));
                    renderChips();
                }
            });
        });

        chipsEl && chipsEl.addEventListener('click', e => {
            const removeBtn = e.target.closest('[data-remove]');
            if (!removeBtn) return;
            const id = removeBtn.dataset.remove;
            selectedHotels.delete(id);
            const row = qs(`[data-hotel-row][data-id="${id}"]`, section);
            if (row) {
                const btn = qs('.pkg-add-btn', row);
                if (btn) { btn.textContent = '+ Add'; btn.className = 'pkg-add-btn'; }
            }
            renderChips();
        });

        [searchEl, filterCtr, filterCity, filterStar].forEach(el => {
            el && el.addEventListener('input', applyFilter);
        });
        filterPrice && filterPrice.addEventListener('input', applyFilter);

        clearBtn && clearBtn.addEventListener('click', () => {
            if (searchEl) searchEl.value = '';
            if (filterCtr) filterCtr.value = '';
            if (filterCity) filterCity.value = '';
            if (filterStar) filterStar.value = '';
            if (filterPrice) filterPrice.value = filterPrice.max;
            applyFilter();
        });

        renderChips();
    }

    /* ═══════════════════════════════════════════════════════════════════
       ITEMS / EXTRAS SECTION
    ═══════════════════════════════════════════════════════════════════ */
    function initItems() {
        const section     = $('section-items');
        if (!section) return;
        const searchEl    = $('item-search');
        const filterCat   = $('item-filter-category');
        const filterPrice = $('item-filter-price');
        const priceLabel  = $('item-price-label');
        const clearBtn    = $('item-clear');
        const rows        = qsa('[data-item-row]', section);
        const chipsEl     = $('item-chips');

        let maxPrice = 0;
        rows.forEach(r => { const p = parseFloat(r.dataset.price || 0); if (p > maxPrice) maxPrice = p; });
        if (filterPrice) { filterPrice.max = Math.ceil(maxPrice); filterPrice.value = Math.ceil(maxPrice); }
        if (priceLabel) priceLabel.textContent = fmt(maxPrice);

        function renderChips() {
            if (!chipsEl) return;
            chipsEl.innerHTML = '';
            selectedItems.forEach((qty, iid) => {
                const row = qs(`[data-item-row][data-id="${iid}"]`, section);
                const name = row ? row.dataset.name : `Item #${iid}`;
                const chip = document.createElement('span');
                chip.className = 'pkg-chip';
                chip.innerHTML = `
                  <span>${name}</span>
                  <span class="pkg-chip-meta">
                    <input type="number" class="pkg-qty-input" data-item-id="${iid}"
                           value="${qty}" min="1" max="99" aria-label="Quantity">
                    <span style="font-size:0.75rem;color:var(--color-muted)">qty</span>
                  </span>
                  <button type="button" data-remove="${iid}" aria-label="Remove">✕</button>`;
                chipsEl.appendChild(chip);
            });
            qsa('.pkg-qty-input', chipsEl).forEach(inp => {
                inp.addEventListener('change', () => {
                    const iid = inp.dataset.itemId;
                    const v   = Math.max(1, parseInt(inp.value, 10) || 1);
                    selectedItems.set(iid, v);
                    inp.value = v;
                    const rowInp = qs(`[data-item-row][data-id="${iid}"] .pkg-qty-row`, section);
                    if (rowInp) rowInp.value = v;
                });
            });
            updateBadge('items', selectedItems.size);
        }

        function applyFilter() {
            const search  = searchEl ? searchEl.value.toLowerCase() : '';
            const cat     = filterCat ? filterCat.value : '';
            const maxP    = filterPrice ? parseFloat(filterPrice.value) : Infinity;
            let visible   = 0;

            rows.forEach(row => {
                const matchSearch = !search || row.dataset.searchText.includes(search);
                const matchCat    = !cat    || row.dataset.category === cat;
                const matchPrice  = parseFloat(row.dataset.price || 0) <= maxP;

                const show = matchSearch && matchCat && matchPrice;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            const empty = qs('.pkg-table-empty', section);
            if (empty) empty.style.display = visible === 0 ? '' : 'none';
            if (priceLabel && filterPrice) priceLabel.textContent = fmt(parseFloat(filterPrice.value));
        }

        function toggleItem(id, btn, rowQtyEl) {
            if (selectedItems.has(id)) {
                selectedItems.delete(id);
                btn.textContent = '+ Add';
                btn.className = 'pkg-add-btn';
            } else {
                const qty = Math.max(1, parseInt(rowQtyEl ? rowQtyEl.value : 1, 10) || 1);
                selectedItems.set(id, qty);
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
            }
            renderChips();
        }

        rows.forEach(row => {
            const btn    = qs('.pkg-add-btn', row);
            const rowQty = qs('.pkg-qty-row', row);
            if (!btn) return;
            const id = row.dataset.id;

            if (selectedItems.has(id)) {
                btn.textContent = '✓ Added';
                btn.className = 'pkg-add-btn pkg-add-btn--added';
                if (rowQty) rowQty.value = selectedItems.get(id);
            }

            btn.addEventListener('click', () => toggleItem(id, btn, rowQty));

            rowQty && rowQty.addEventListener('change', () => {
                if (selectedItems.has(id)) {
                    selectedItems.set(id, Math.max(1, parseInt(rowQty.value, 10) || 1));
                    renderChips();
                }
            });
        });

        chipsEl && chipsEl.addEventListener('click', e => {
            const removeBtn = e.target.closest('[data-remove]');
            if (!removeBtn) return;
            const id = removeBtn.dataset.remove;
            selectedItems.delete(id);
            const row = qs(`[data-item-row][data-id="${id}"]`, section);
            if (row) {
                const btn = qs('.pkg-add-btn', row);
                if (btn) { btn.textContent = '+ Add'; btn.className = 'pkg-add-btn'; }
            }
            renderChips();
        });

        [searchEl, filterCat].forEach(el => el && el.addEventListener('input', applyFilter));
        filterPrice && filterPrice.addEventListener('input', applyFilter);

        clearBtn && clearBtn.addEventListener('click', () => {
            if (searchEl) searchEl.value = '';
            if (filterCat) filterCat.value = '';
            if (filterPrice) filterPrice.value = filterPrice.max;
            applyFilter();
        });

        renderChips();
    }

    /* ─────────────────────────────────────────────────────────────────────
       Section collapse toggle
    ───────────────────────────────────────────────────────────────────── */
    function initSectionToggles() {
        qsa('[data-section-toggle]').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.dataset.sectionToggle;
                const body     = $(`${targetId}-body`);
                if (!body) return;
                const isOpen = body.style.display !== 'none';
                body.style.display = isOpen ? 'none' : '';
                btn.querySelector('.section-chevron').style.transform = isOpen ? 'rotate(-90deg)' : '';
            });
        });
    }

    /* ─────────────────────────────────────────────────────────────────────
       Form submit — sync hidden inputs first
    ───────────────────────────────────────────────────────────────────── */
    function initForm() {
        const form = $('package-edit-form');
        if (form) {
            form.addEventListener('submit', syncHiddenInputs);
        }
    }

    /* ─────────────────────────────────────────────────────────────────────
       Boot
    ───────────────────────────────────────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', () => {
        initFlights();
        initHotels();
        initItems();
        initSectionToggles();
        initForm();
    });

})();