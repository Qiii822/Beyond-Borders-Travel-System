<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Flight> $flights
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Site Content', ['controller' => 'Admin', 'action' => 'content'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Flight Enquiries</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage flight enquiries, passenger details, and booking requests.</p>
            </div>
            <?= $this->Html->link('+ New Flight', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>
    <div class="flights index content">
        <fieldset>
            <legend><?= __('Filter Flights') ?></legend>
            <div class="filter-grid">
                <div>
                    <label for="filter-country"><?= __('Country') ?></label>
                    <select id="filter-country">
                        <option value=""><?= __('-- All Countries --') ?></option>
                    </select>
                </div>
                <div>
                    <label for="filter-airline"><?= __('Airline') ?></label>
                    <select id="filter-airline">
                        <option value=""><?= __('-- All Airlines --') ?></option>
                    </select>
                </div>
                <div>
                    <label for="filter-departure"><?= __('Departure Airport') ?></label>
                    <select id="filter-departure">
                        <option value=""><?= __('-- All --') ?></option>
                    </select>
                </div>
                <div>
                    <label for="filter-arrival"><?= __('Arrival Airport') ?></label>
                    <select id="filter-arrival">
                        <option value=""><?= __('-- All --') ?></option>
                    </select>
                </div>
                <div>
                    <label for="filter-date"><?= __('Departure Date') ?></label>
                    <input type="date" id="filter-date">
                </div>
                <div>
                    <label for="filter-price"><?= __('Max Price') ?> (<span id="price-label">Any</span>)</label>
                    <input type="range" id="filter-price" min="0" max="1" step="1" value="1">
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" id="filter-clear" class="button button-outline"><?= __('Clear Filters') ?></button>
            </div>
        </fieldset>

        <div class="admin-table-page">
            <div class="admin-table-card">
                <table id="flights-table">
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id') ?></th>
                        <th><?= $this->Paginator->sort('airline_id', __('Airline')) ?></th>
                        <th><?= __('Country') ?></th>
                        <th><?= $this->Paginator->sort('departure_airport_id', __('From')) ?></th>
                        <th><?= $this->Paginator->sort('arrival_airport_id', __('To')) ?></th>
                        <th><?= $this->Paginator->sort('departure_time') ?></th>
                        <th><?= $this->Paginator->sort('arrival_time') ?></th>
                        <th><?= $this->Paginator->sort('price') ?></th>
                        <th><?= __('Duration') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($flights as $flight):
                        $deptTs  = $flight->departure_time;
                        $arrvTs  = $flight->arrival_time;
                        $durMins = ($deptTs && $arrvTs)
                            ? (int)(($arrvTs->getTimestamp() - $deptTs->getTimestamp()) / 60)
                            : null;
                        $airlineName  = $flight->hasValue('airline')            ? $flight->airline->name                      : '';
                        $deptCode     = $flight->hasValue('departure_airport')  ? $flight->departure_airport->code            : '';
                        $deptCity     = $flight->hasValue('departure_airport')  ? $flight->departure_airport->city            : '';
                        $arrvCode     = $flight->hasValue('arrival_airport')    ? $flight->arrival_airport->code             : '';
                        $arrvCity     = $flight->hasValue('arrival_airport')    ? $flight->arrival_airport->city             : '';
                        $countryName  = ($flight->hasValue('departure_airport') && $flight->departure_airport->hasValue('country'))
                            ? $flight->departure_airport->country->country_name : '';
                        $countryId    = ($flight->hasValue('departure_airport') && $flight->departure_airport->hasValue('country'))
                            ? $flight->departure_airport->country->id : '';
                        $deptAirportId = $flight->hasValue('departure_airport') ? $flight->departure_airport->id : '';
                        $arrvAirportId = $flight->hasValue('arrival_airport')   ? $flight->arrival_airport->id  : '';
                    ?>
                    <tr
                        data-airline="<?= h($airlineName) ?>"
                        data-country-id="<?= h($countryId) ?>"
                        data-departure-id="<?= h($deptAirportId) ?>"
                        data-arrival-id="<?= h($arrvAirportId) ?>"
                        data-date="<?= $deptTs ? h($deptTs->format('Y-m-d')) : '' ?>"
                        data-price="<?= h($flight->price) ?>"
                    >
                        <td><?= $this->Number->format($flight->id) ?></td>
                        <td>
                            <?= $flight->hasValue('airline')
                                ? $this->Html->link($airlineName, ['controller' => 'Airlines', 'action' => 'view', $flight->airline->id])
                                : '-' ?>
                        </td>
                        <td><?= h($countryName) ?: '-' ?></td>
                        <td>
                            <?= $flight->hasValue('departure_airport')
                                ? $this->Html->link(
                                    h($deptCity . ' (' . $deptCode . ')'),
                                    ['controller' => 'Airports', 'action' => 'view', $flight->departure_airport->id]
                                )
                                : '-' ?>
                        </td>
                        <td>
                            <?= $flight->hasValue('arrival_airport')
                                ? $this->Html->link(
                                    h($arrvCity . ' (' . $arrvCode . ')'),
                                    ['controller' => 'Airports', 'action' => 'view', $flight->arrival_airport->id]
                                )
                                : '-' ?>
                        </td>
                        <td><?= $deptTs ? h($deptTs->format('d M Y H:i')) : '-' ?></td>
                        <td><?= $arrvTs ? h($arrvTs->format('d M Y H:i')) : '-' ?></td>
                        <td><?= $this->Number->currency($flight->price, 'USD') ?></td>
                        <td>
                            <?= $durMins !== null
                                ? h(sprintf('%dh %02dm', intdiv($durMins, 60), $durMins % 60))
                                : '-' ?>
                        </td>
                        <td class="actions">
                            <?= $this->Html->link(__('Edit'),   ['action' => 'edit',   $flight->id]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $flight->id],
                                ['confirm' => __('Are you sure you want to delete flight #{0}?', $flight->id)]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p id="no-results" style="display:none;text-align:center"><?= __('No flights match the current filters.') ?></p>
            </div>
        </div>

        <div class="paginator">
            <ul class="pagination">
                <?= $this->Paginator->first('<< ' . __('first')) ?>
                <?= $this->Paginator->prev('< ' . __('previous')) ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next(__('next') . ' >') ?>
                <?= $this->Paginator->last(__('last') . ' >>') ?>
            </ul>
            <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const rows        = [...document.querySelectorAll('#flights-table tbody tr')];
    const noResults   = document.getElementById('no-results');

    const selCountry  = document.getElementById('filter-country');
    const selAirline  = document.getElementById('filter-airline');
    const selDept     = document.getElementById('filter-departure');
    const selArrv     = document.getElementById('filter-arrival');
    const inpDate     = document.getElementById('filter-date');
    const inpPrice    = document.getElementById('filter-price');
    const lblPrice    = document.getElementById('price-label');

    // ── Build filter dropdowns from row data ──────────────────────────────
    const unique = (key) => [...new Map(
        rows.map(r => [r.dataset[key], r.dataset[key]])
    ).entries()].filter(([v]) => v).sort(([a],[b]) => a.localeCompare(b));

    // Countries: need id + name so read from cells
    const countryMap = new Map();
    rows.forEach(r => {
        const id   = r.dataset.countryId;
        const name = r.cells[2].textContent.trim();
        if (id && name && name !== '-') countryMap.set(id, name);
    });
    [...countryMap.entries()]
        .sort(([,a],[,b]) => a.localeCompare(b))
        .forEach(([id, name]) => selCountry.append(new Option(name, id)));

    unique('airline').forEach(([v]) => selAirline.append(new Option(v, v)));

    // Airports: id → label from cells
    const deptMap = new Map(), arrvMap = new Map();
    rows.forEach(r => {
        const di = r.dataset.departureId, dl = r.cells[3].textContent.trim();
        const ai = r.dataset.arrivalId,   al = r.cells[4].textContent.trim();
        if (di && dl && dl !== '-') deptMap.set(di, dl);
        if (ai && al && al !== '-') arrvMap.set(ai, al);
    });
    const sortedDept = [...deptMap.entries()].sort(([,a],[,b]) => a.localeCompare(b));
    const sortedArrv = [...arrvMap.entries()].sort(([,a],[,b]) => a.localeCompare(b));
    sortedDept.forEach(([id, lbl]) => selDept.append(new Option(lbl, id)));
    sortedArrv.forEach(([id, lbl]) => selArrv.append(new Option(lbl, id)));

    // Price range max
    const prices  = rows.map(r => parseFloat(r.dataset.price) || 0);
    const maxPrice = Math.ceil(Math.max(...prices, 1));
    inpPrice.max   = maxPrice;
    inpPrice.value = maxPrice;
    lblPrice.textContent = 'Any';

    // ── Cascade: country → airports ───────────────────────────────────────
    selCountry.addEventListener('change', () => {
        const cid = selCountry.value;

        // Reset & repopulate departure
        selDept.innerHTML = '<option value="">-- All --</option>';
        selArrv.innerHTML = '<option value="">-- All --</option>';

        const filteredRows = cid ? rows.filter(r => r.dataset.countryId === cid) : rows;
        const fd = new Map(), fa = new Map();
        filteredRows.forEach(r => {
            const di = r.dataset.departureId, dl = r.cells[3].textContent.trim();
            const ai = r.dataset.arrivalId,   al = r.cells[4].textContent.trim();
            if (di && dl && dl !== '-') fd.set(di, dl);
            if (ai && al && al !== '-') fa.set(ai, al);
        });
        [...fd.entries()].sort(([,a],[,b]) => a.localeCompare(b)).forEach(([id,lbl]) => selDept.append(new Option(lbl,id)));
        [...fa.entries()].sort(([,a],[,b]) => a.localeCompare(b)).forEach(([id,lbl]) => selArrv.append(new Option(lbl,id)));

        applyFilters();
    });

    // ── Price label ───────────────────────────────────────────────────────
    inpPrice.addEventListener('input', () => {
        const v = parseFloat(inpPrice.value);
        lblPrice.textContent = v >= maxPrice ? 'Any' : '$' + v.toLocaleString();
    });

    // ── Core filter ───────────────────────────────────────────────────────
    function applyFilters() {
        const country  = selCountry.value;
        const airline  = selAirline.value;
        const dept     = selDept.value;
        const arrv     = selArrv.value;
        const date     = inpDate.value;
        const maxP     = parseFloat(inpPrice.value);

        let visible = 0;
        rows.forEach(r => {
            const show =
                (!country || r.dataset.countryId   === country) &&
                (!airline || r.dataset.airline      === airline) &&
                (!dept    || r.dataset.departureId  === dept)    &&
                (!arrv    || r.dataset.arrivalId    === arrv)    &&
                (!date    || r.dataset.date         === date)    &&
                (maxP >= maxPrice || parseFloat(r.dataset.price) <= maxP);

            r.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        noResults.style.display = visible === 0 ? '' : 'none';
    }

    [selAirline, selDept, selArrv, inpDate, inpPrice].forEach(el =>
        el.addEventListener('change', applyFilters)
    );

    // ── Clear ─────────────────────────────────────────────────────────────
    document.getElementById('filter-clear').addEventListener('click', () => {
        selCountry.value = '';
        selAirline.value = '';
        inpPrice.value   = maxPrice;
        lblPrice.textContent = 'Any';
        // Rebuild full airport lists then clear them
        selCountry.dispatchEvent(new Event('change'));
        selDept.value = '';
        selArrv.value = '';
        inpDate.value = '';
        applyFilters();
    });
});
</script>