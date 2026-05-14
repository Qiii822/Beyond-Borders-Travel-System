<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight $flight
 * @var array $airlineOptions
 * @var array $airportOptions
 */

$isNew = $flight->isNew();
$pageTitle = $isNew ? 'New Flight' : 'Edit Flight';
$pageSubtitle = $isNew
    ? 'Add a new flight to the system.'
    : 'Update flight details, times, and pricing.';

// Prepare display values
$airlineName = '';
$departureCode = '';
$departureName = '';
$arrivalCode = '';
$arrivalName = '';
$departureTime = '';
$arrivalTime = '';

if (!$flight->isNew() && isset($flight->airline)) {
    $airlineName = $flight->airline->name ?? '';
}
if (!$flight->isNew() && isset($flight->departure_airport)) {
    $departureCode = $flight->departure_airport->code ?? '';
    $departureName = $flight->departure_airport->city ?? '';
}
if (!$flight->isNew() && isset($flight->arrival_airport)) {
    $arrivalCode = $flight->arrival_airport->code ?? '';
    $arrivalName = $flight->arrival_airport->city ?? '';
}
if (!$flight->isNew() && $flight->departure_time) {
    $departureTime = $flight->departure_time->format('d M Y H:i');
}
if (!$flight->isNew() && $flight->arrival_time) {
    $arrivalTime = $flight->arrival_time->format('d M Y H:i');
}
?>

<!DOCTYPE html>
<div class="flt-editor">

    <!--  Header / Top Bar  -->
    <div class="flt-topbar">
        <?= $this->Html->link('← Flights', ['action' => 'index'], ['class' => 'flt-back']) ?>
        <div class="flt-title-block">
            <h1 class="flt-h1"><?= h($pageTitle) ?> <?php if (!$isNew): ?><span class="flt-id">#<?= h($flight->id) ?></span><?php endif; ?></h1>
            <p class="flt-sub"><?= h($pageSubtitle) ?></p>
        </div>
        <div class="flt-header-actions">
            <span id="flt-save-status" class="flt-save-status"></span>
            <button type="button" class="flt-btn flt-btn-primary" id="flt-submit-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Changes
            </button>
        </div>
    </div>

    <!--  Main Form  -->
    <?= $this->Form->create($flight, [
        'id' => 'flt-form',
        'url' => $isNew ? ['action' => 'add'] : ['action' => 'edit', $flight->id]
    ]) ?>

    <!--  Two-column layout ─ -->
    <div class="flt-layout">

        <!-- LEFT: Flight Summary Sidebar -->
        <aside class="flt-sidebar">
            <div class="flt-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon">✈</span>
                    <h3 class="flt-card-title">Flight Route</h3>
                </div>
                <div id="flt-route-display" class="flt-route-display">
                    <?php if (!$isNew): ?>
                        <div class="flt-route-box">
                            <div class="flt-route-airport">
                                <span class="flt-route-code"><?= h($departureCode) ?></span>
                                <span class="flt-route-city"><?= h($departureName) ?></span>
                            </div>
                            <div class="flt-route-arrow">→</div>
                            <div class="flt-route-airport">
                                <span class="flt-route-code"><?= h($arrivalCode) ?></span>
                                <span class="flt-route-city"><?= h($arrivalName) ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="flt-route-placeholder">Select airports to view route</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="flt-card flt-summary-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon">📊</span>
                    <h3 class="flt-card-title">Summary</h3>
                </div>
                <dl class="flt-summary-dl">
                    <div class="flt-summary-row">
                        <dt>Airline</dt>
                        <dd id="summ-airline"><?= h($airlineName) ?: '—' ?></dd>
                    </div>
                    <div class="flt-summary-row">
                        <dt>Departure</dt>
                        <dd id="summ-departure"><?= h($departureTime) ?: '—' ?></dd>
                    </div>
                    <div class="flt-summary-row">
                        <dt>Arrival</dt>
                        <dd id="summ-arrival"><?= h($arrivalTime) ?: '—' ?></dd>
                    </div>
                    <div class="flt-summary-row">
                        <dt>Duration</dt>
                        <dd id="summ-duration">—</dd>
                    </div>
                    <div class="flt-summary-row flt-summary-price">
                        <dt>Price</dt>
                        <dd id="summ-price"><?= $flight->price ? '$' . number_format($flight->price, 2) : '—' ?></dd>
                    </div>
                </dl>
            </div>

            <!-- Danger Zone -->
            <?php if (!$isNew): ?>
            <div class="flt-card flt-danger-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon" style="color: var(--red);">⚠</span>
                    <h3 class="flt-card-title" style="color: var(--red);">Danger Zone</h3>
                </div>
                <p style="font-size: 0.8rem; color: var(--muted); margin-bottom: 0.75rem;">
                    Once you delete a flight, there is no going back. Please be certain.
                </p>
                <?= $this->Form->postLink(
                    'Delete This Flight',
                    ['action' => 'delete', $flight->id],
                    ['class' => 'flt-btn flt-btn-danger flt-btn-full', 'confirm' => 'Are you sure?']
                ) ?>
            </div>
            <?php endif; ?>
        </aside>

        <!-- RIGHT: Main Form Content -->
        <main class="flt-main">

            <!-- Basic Information -->
            <div class="flt-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon">✍</span>
                    <h3 class="flt-card-title">Basic Information</h3>
                </div>

                <div class="flt-grid flt-grid-2">
                    <div class="flt-field">
                        <?= $this->Form->control('airline_id', [
                            'label'       => 'Airline',
                            'type'        => 'select',
                            'options'     => $airlineOptions,
                            'empty'       => '-- Select Airline --',
                            'class'       => 'flt-input',
                            'templateVars' => ['tooltip' => 'Select the airline operating this flight'],
                        ]) ?>
                    </div>
                    <div class="flt-field">
                        <?= $this->Form->control('price', [
                            'label'       => 'Price (AUD)',
                            'type'        => 'number',
                            'min'         => 0,
                            'step'        => '0.01',
                            'class'       => 'flt-input',
                            'templateVars' => ['tooltip' => 'Price per passenger in Australian dollars'],
                        ]) ?>
                    </div>
                </div>
            </div>

            <!-- Route Information -->
            <div class="flt-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon">🗺</span>
                    <h3 class="flt-card-title">Route</h3>
                </div>

                <div class="flt-grid flt-grid-2">
                    <div class="flt-field">
                        <?= $this->Form->control('departure_airport_id', [
                            'label'       => 'Departure Airport',
                            'type'        => 'select',
                            'options'     => $airportOptions,
                            'empty'       => '-- Select Airport --',
                            'class'       => 'flt-input',
                            'templateVars' => ['tooltip' => 'Where the flight departs from'],
                        ]) ?>
                    </div>
                    <div class="flt-field">
                        <?= $this->Form->control('arrival_airport_id', [
                            'label'       => 'Arrival Airport',
                            'type'        => 'select',
                            'options'     => $airportOptions,
                            'empty'       => '-- Select Airport --',
                            'class'       => 'flt-input',
                            'templateVars' => ['tooltip' => 'Where the flight arrives'],
                        ]) ?>
                    </div>
                </div>
            </div>

            <!-- Schedule Information -->
            <div class="flt-card">
                <div class="flt-card-head">
                    <span class="flt-card-icon">🕐</span>
                    <h3 class="flt-card-title">Schedule</h3>
                </div>

                <div class="flt-grid flt-grid-2">
                    <div class="flt-field">
                        <?= $this->Form->control('departure_time', [
                            'label'       => 'Departure Time',
                            'type'        => 'datetime-local',
                            'value'       => $flight->departure_time ? $flight->departure_time->format('Y-m-d\TH:i') : '',
                            'class'       => 'flt-input',
                            'id'          => 'departure_time',
                            'templateVars' => ['tooltip' => 'Date and time when flight departs'],
                        ]) ?>
                    </div>
                    <div class="flt-field">
                        <?= $this->Form->control('arrival_time', [
                            'label'       => 'Arrival Time',
                            'type'        => 'datetime-local',
                            'value'       => $flight->arrival_time ? $flight->arrival_time->format('Y-m-d\TH:i') : '',
                            'class'       => 'flt-input',
                            'id'          => 'arrival_time',
                            'templateVars' => ['tooltip' => 'Date and time when flight arrives'],
                        ]) ?>
                    </div>
                </div>

                <div class="flt-info-box">
                    <span class="flt-info-icon">ℹ</span>
                    <span id="flt-duration-info">Select both departure and arrival times to calculate flight duration.</span>
                </div>
            </div>

        </main>
    </div>

    <?= $this->Form->end() ?>
</div>

<!-- Styles -->
<style>
/* Reset & base */
.flt-editor *, .flt-editor *::before, .flt-editor *::after { box-sizing: border-box; }
.flt-editor {
    --navy:        #0d1f3c;
    --navy-mid:    #1a3560;
    --navy-light:  #eef2f9;
    --accent:      #2e6ff1;
    --accent-h:    #1a5ada;
    --green:       #16a34a;
    --red:         #dc2626;
    --border:      #dde3ef;
    --muted:       #64748b;
    --text:        #1e293b;
    --bg:          #f4f6fb;
    --white:       #fff;
    --radius:      10px;
    --shadow:      0 2px 10px rgba(13,31,60,.08);
    font-family: 'Segoe UI', system-ui, sans-serif;
    color: var(--text);
    background: var(--bg);
    min-height: 100vh;
    padding: 1.5rem 1rem 3rem;
}

/* Topbar */
.flt-topbar {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}
.flt-back {
    color: var(--accent);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    white-space: nowrap;
    margin-top: 0.3rem;
    padding: 0.35rem 0.7rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--white);
    transition: background .15s;
}
.flt-back:hover { background: var(--navy-light); }
.flt-title-block { flex: 1; }
.flt-h1 { font-size: 1.5rem; font-weight: 800; color: var(--navy); margin: 0; }
.flt-id { font-size: 1rem; color: var(--muted); font-weight: 400; }
.flt-sub { font-size: 0.85rem; color: var(--muted); margin: 0.25rem 0 0; }
.flt-header-actions { display: flex; align-items: center; gap: 0.75rem; }
.flt-save-status { font-size: 0.78rem; color: var(--green); font-weight: 600; min-width: 80px; text-align: right; }

/* Layout */
.flt-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 1.25rem;
    align-items: start;
}
@media (max-width: 860px) {
    .flt-layout { grid-template-columns: 1fr; }
}

/* Cards */
.flt-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem;
    box-shadow: var(--shadow);
    margin-bottom: 1rem;
}
.flt-card-head {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid var(--border);
}
.flt-card-icon { font-size: 1.1rem; }
.flt-card-title { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin: 0; }

/* Form elements */
.flt-field { margin-bottom: 1rem; }
.flt-field:last-child { margin-bottom: 0; }
.flt-field label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--navy); margin-bottom: 0.35rem; }
.flt-req { color: var(--red); }
.flt-input {
    width: 100%;
    padding: 0.5rem 0.75rem !important;
    border: 1px solid var(--border) !important;
    border-radius: 7px !important;
    font-size: 0.88rem !important;
    color: var(--text) !important;
    background: #fafcff !important;
    transition: border-color .15s, box-shadow .15s;
    outline: none !important;
}
.flt-input:focus {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(46,111,241,.12) !important;
    background: var(--white) !important;
}

/* Buttons */
.flt-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.5rem 1.1rem;
    border-radius: 7px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: background .15s, transform .1s;
    text-decoration: none;
    white-space: nowrap;
}
.flt-btn:active { transform: scale(.97); }
.flt-btn-primary { background: var(--accent); color: #fff; }
.flt-btn-primary:hover { background: var(--accent-h); }
.flt-btn-danger { background: #fef2f2; color: var(--red); border: 1px solid #fecaca; }
.flt-btn-danger:hover { background: #fee2e2; }
.flt-btn-full { width: 100%; justify-content: center; }

/* Grid */
.flt-grid { display: grid; gap: 1rem; }
.flt-grid-2 { grid-template-columns: repeat(2, 1fr); }
@media (max-width: 700px) {
    .flt-grid-2 { grid-template-columns: 1fr; }
}

/* Route display */
.flt-route-display {
    padding: 1rem;
    background: var(--navy-light);
    border-radius: 8px;
    margin-top: 0.5rem;
}
.flt-route-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.flt-route-airport {
    flex: 1;
    text-align: center;
}
.flt-route-code {
    display: block;
    font-size: 1.2rem;
    font-weight: 800;
    color: var(--accent);
}
.flt-route-city {
    display: block;
    font-size: 0.75rem;
    color: var(--muted);
    margin-top: 2px;
}
.flt-route-arrow {
    font-size: 1.5rem;
    color: var(--accent);
    margin: 0 0.5rem;
}
.flt-route-placeholder {
    color: var(--muted);
    font-size: 0.85rem;
    text-align: center;
    margin: 0;
}

/* Summary */
.flt-summary-dl { margin: 0; }
.flt-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.45rem 0;
    border-bottom: 1px solid var(--border);
    font-size: 0.85rem;
}
.flt-summary-row:last-child { border-bottom: none; }
.flt-summary-row dt { color: var(--muted); }
.flt-summary-row dd { font-weight: 600; color: var(--navy); margin: 0; }
.flt-summary-price { font-size: 1rem; }
.flt-summary-price dd { color: var(--green); font-size: 1.1rem; }

/* Info box */
.flt-info-box {
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
    padding: 0.75rem 1rem;
    background: #f0f9ff;
    border-left: 3px solid var(--accent);
    border-radius: 5px;
    font-size: 0.82rem;
    color: var(--navy);
    margin-top: 1rem;
}
.flt-info-icon {
    font-weight: 700;
    flex-shrink: 0;
}

/* Danger card */
.flt-danger-card {
    border-left: 3px solid var(--red);
    background: #fef2f2;
}

/* Main content */
.flt-main {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 0;
    overflow: hidden;
}
.flt-main .flt-card {
    border: none;
    box-shadow: none;
    border-bottom: 1px solid var(--border);
    margin-bottom: 0;
    border-radius: 0;
}
.flt-main .flt-card:last-child {
    border-bottom: none;
}
</style>

<!-- Scripts -->
<script>
(function () {
'use strict';

// Calculate and display flight duration
function updateDuration() {
    const depEl = document.getElementById('departure_time');
    const arrEl = document.getElementById('arrival_time');
    
    if (!depEl?.value || !arrEl?.value) {
        document.getElementById('summ-duration').textContent = '—';
        document.getElementById('flt-duration-info').textContent = 'Select both departure and arrival times to calculate flight duration.';
        return;
    }

    const dep = new Date(depEl.value);
    const arr = new Date(arrEl.value);
    
    if (isNaN(dep) || isNaN(arr)) return;

    const diff = arr - dep;
    if (diff < 0) {
        document.getElementById('flt-duration-info').textContent = '⚠ Arrival time is before departure time.';
        return;
    }

    const hours = Math.floor(diff / 3600000);
    const minutes = Math.floor((diff % 3600000) / 60000);
    const durationText = hours > 0 
        ? `${hours}h ${minutes}m`
        : `${minutes}m`;
    
    document.getElementById('summ-duration').textContent = durationText;
    document.getElementById('flt-duration-info').textContent = `Flight duration: ${durationText}`;
}

// Update route display when airports change
function updateRouteDisplay() {
    const depSelect = document.querySelector('[name="departure_airport_id"]');
    const arrSelect = document.querySelector('[name="arrival_airport_id"]');
    
    if (!depSelect?.value || !arrSelect?.value) {
        document.getElementById('flt-route-display').innerHTML = 
            '<p class="flt-route-placeholder">Select airports to view route</p>';
        return;
    }

    const depOption = depSelect.options[depSelect.selectedIndex];
    const arrOption = arrSelect.options[arrSelect.selectedIndex];
    
    if (!depOption.text || !arrOption.text) return;

    // Parse airport options (format: "City — Airport Name (CODE)")
    const parseAirport = (text) => {
        const match = text.match(/^([^—]+)\s*—\s*(.+?)\s*\(([A-Z]{3})\)$/);
        return match ? { city: match[1].trim(), code: match[3] } : null;
    };
    
    const depParts = parseAirport(depOption.text);
    const arrParts = parseAirport(arrOption.text);
    
    if (depParts && arrParts) {
        document.getElementById('flt-route-display').innerHTML = `
            <div class="flt-route-box">
                <div class="flt-route-airport">
                    <span class="flt-route-code">${depParts.code}</span>
                    <span class="flt-route-city">${depParts.city}</span>
                </div>
                <div class="flt-route-arrow">→</div>
                <div class="flt-route-airport">
                    <span class="flt-route-code">${arrParts.code}</span>
                    <span class="flt-route-city">${arrParts.city}</span>
                </div>
            </div>
        `;
    }
}

// Update summary when price changes
function updatePriceSummary() {
    const priceEl = document.querySelector('[name="price"]');
    if (priceEl?.value) {
        const price = parseFloat(priceEl.value);
        document.getElementById('summ-price').textContent = 
            '$' + price.toLocaleString('en-AU', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }
}

// Update summary when airline changes
function updateAirlineSummary() {
    const airlineSelect = document.querySelector('[name="airline_id"]');
    if (airlineSelect) {
        const selectedText = airlineSelect.options[airlineSelect.selectedIndex].text;
        document.getElementById('summ-airline').textContent = selectedText || '—';
    }
}

// Wire up event listeners
document.getElementById('departure_time')?.addEventListener('change', updateDuration);
document.getElementById('arrival_time')?.addEventListener('change', updateDuration);
document.querySelector('[name="departure_airport_id"]')?.addEventListener('change', updateRouteDisplay);
document.querySelector('[name="arrival_airport_id"]')?.addEventListener('change', updateRouteDisplay);
document.querySelector('[name="price"]')?.addEventListener('input', updatePriceSummary);
document.querySelector('[name="airline_id"]')?.addEventListener('change', updateAirlineSummary);

// Submit handler
document.getElementById('flt-submit-btn').addEventListener('click', function() {
    const status = document.getElementById('flt-save-status');
    status.textContent = 'Saving…';
    document.getElementById('flt-form').submit();
});

})();
</script>