<?php
$isNew    = $package->isNew();
$formUrl  = $isNew
    ? ['action' => 'add']
    : ['action' => 'edit', $package->id];
$pageTitle = $isNew ? 'New Package' : 'Edit Package';
$pageSubtitle = $isNew
    ? 'Build a new package by adding flights, hotels and extras.'
    : 'Update package details, pricing and included content.';
?>

<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 */

// ── Seed existing associations into JS-friendly arrays ─────────────────────
$seedFlights = [];
foreach ($package->package_flights ?? [] as $pf) {
    $f = $pf->flight ?? null;
    if (!$f) continue;
    $seedFlights[] = [
        'id'        => $f->id,
        'airline'   => $f->airline->name ?? '—',
        'from_code' => $f->departure_airport->code ?? '?',
        'from_city' => $f->departure_airport->city ?? '',
        'to_code'   => $f->arrival_airport->code ?? '?',
        'to_city'   => $f->arrival_airport->city ?? '',
        'departs'   => $f->departure_time?->format('d M Y H:i') ?? '',
        'arrives'   => $f->arrival_time?->format('d M Y H:i') ?? '',
        'price'     => (float)$f->price,
    ];
}

$seedHotels = [];
foreach ($package->package_hotels ?? [] as $ph) {
    $h = $ph->hotel ?? null;
    if (!$h) continue;
    $seedHotels[] = [
        'id'              => $h->id,
        'name'            => $h->name,
        'city'            => $h->city,
        'country'         => $h->country->country_name ?? '—',
        'stars'           => $h->star_rating,
        'price_per_night' => (float)$h->price_per_night,
        'nights'          => (int)$ph->nights,
    ];
}

$seedItems = [];
foreach ($package->package_items ?? [] as $pi) {
    $i = $pi->item ?? null;
    if (!$i) continue;
    $seedItems[] = [
        'id'          => $i->id,
        'name'        => $i->name,
        'description' => $i->description ?? '',
        'category'    => $i->category,
        'price'       => (float)$i->price,
        'quantity'    => (int)$pi->quantity,
    ];
}
?>
<!DOCTYPE html>
<!-- This template replaces templates/Packages/edit.php -->
<div class="pkg-editor">

    <!-- ── Header ──────────────────────────────────────────────────────── -->
    <div class="pke-topbar">
        <?= $this->Html->link('← Packages', ['action' => 'index'], ['class' => 'pke-back']) ?>
        <div class="pke-title-block">
            <h1 class="pke-h1">Edit Package <span class="pke-id">#<?= h($package->id) ?></span></h1>
            <p class="pke-sub">Manage flights, hotels, extras and pricing for this package.</p>
        </div>
        <div class="pke-header-actions">
            <span id="pke-save-status" class="pke-save-status"></span>
            <button type="button" class="pke-btn pke-btn-primary" id="pke-submit-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Save Changes
            </button>
        </div>
    </div>

    <!-- ── Hidden form (submitted by JS) ───────────────────────────────── -->
    <?= $this->Form->create($package, [
        'id' => 'pke-form',
        'type' => 'file',
        'url' => $formUrl
    ]) ?>
    <?= $this->Form->hidden('flight_ids',   ['id' => 'input-flight-ids']) ?>
    <?= $this->Form->hidden('hotel_entries', ['id' => 'input-hotel-entries']) ?>
    <?= $this->Form->hidden('item_entries',  ['id' => 'input-item-entries']) ?>

    <!-- ── Two-column layout ───────────────────────────────────────────── -->
    <div class="pke-layout">

        <!-- LEFT: Package details -->
        <aside class="pke-sidebar">
            <div class="pke-card">
                <div class="pke-card-head">
                    <span class="pke-card-icon">📋</span>
                    <h2 class="pke-card-title">Package Details</h2>
                </div>
                <div class="pke-field">
                    <label class="pke-label" for="field-name">Package Name <span class="req">*</span></label>
                    <?= $this->Form->text('name', [
                        'id'       => 'field-name',
                        'class'    => 'pke-input',
                        'required' => true,
                        'placeholder' => 'e.g. Sydney Getaway 5 Nights',
                    ]) ?>
                </div>
                <div class="pke-field">
                    <label class="pke-label" for="field-desc">Description</label>
                    <?= $this->Form->textarea('description', [
                        'id'    => 'field-desc',
                        'class' => 'pke-input pke-textarea',
                        'rows'  => 4,
                        'placeholder' => 'Briefly describe what\'s included…',
                    ]) ?>
                </div>
                <div class="pke-field">
                    <label class="pke-label" for="field-price">Base Price (AUD) <span class="req">*</span></label>
                    <?= $this->Form->number('base_price', [
                        'id'       => 'field-price',
                        'class'    => 'pke-input',
                        'required' => true,
                        'min'      => 0,
                        'step'     => '0.01',
                        'placeholder' => '0.00',
                    ]) ?>
                </div>
            </div>

            <div class="pke-field">
                <label class="pke-label">Package Image</label>

                <?= $this->Form->control('image_path', [
                    'type' => 'file',
                    'label' => false,
                    'accept' => 'image/*',
                    'class' => 'pke-input'
                ]) ?>

                <?php if (!empty($package->image_path)): ?>
                    <img
                        src="<?= $this->Url->build('/' . $package->image_path) ?>"
                        style="max-width:100%; margin-top:10px; border-radius:8px;"
                    >
                <?php endif; ?>
            </div>

            <!-- Summary -->
            <div class="pke-card pke-summary-card">
                <div class="pke-card-head">
                    <span class="pke-card-icon">💰</span>
                    <h2 class="pke-card-title">Package Summary</h2>
                </div>
                <dl class="pke-summary-dl">
                    <div class="pke-summary-row">
                        <dt>✈ Flights</dt>
                        <dd id="summ-flights">0</dd>
                    </div>
                    <div class="pke-summary-row">
                        <dt>🏨 Hotels</dt>
                        <dd id="summ-hotels">0</dd>
                    </div>
                    <div class="pke-summary-row">
                        <dt>🎁 Extras</dt>
                        <dd id="summ-items">0</dd>
                    </div>
                    <div class="pke-summary-row pke-summary-total">
                        <dt>Est. Component Cost</dt>
                        <dd id="summ-cost">$0.00</dd>
                    </div>
                </dl>
            </div>
            <!-- Danger zone -->
            <?php if (!$isNew): ?>
            <div class="pke-card pke-danger-card">
                <div class="pke-card-head">
                    <span class="pke-card-icon">⚠️</span>
                    <h2 class="pke-card-title">Danger Zone</h2>
                </div>
                <?= $this->Form->postLink(
                    'Delete Package',
                    ['action' => 'delete', $package->id],
                    [
                        'confirm' => 'Permanently delete package #' . $package->id . '? This cannot be undone.',
                        'class'   => 'pke-btn pke-btn-danger pke-btn-full',
                    ]
                ) ?>
            </div>
            <?php endif; ?>
        </aside>

        <!-- RIGHT: Tabs -->
        <main class="pke-main">

            <!-- Tab nav -->
            <div class="pke-tabs">
                <button type="button" class="pke-tab pke-tab-active" data-tab="flights">
                    ✈ Flights <span class="pke-tab-badge" id="tab-badge-flights">0</span>
                </button>
                <button type="button" class="pke-tab" data-tab="hotels">
                    🏨 Hotels <span class="pke-tab-badge" id="tab-badge-hotels">0</span>
                </button>
                <button type="button" class="pke-tab" data-tab="items">
                    🎁 Extras <span class="pke-tab-badge" id="tab-badge-items">0</span>
                </button>
            </div>

            <!-- ══ FLIGHTS TAB ══════════════════════════════════════════ -->
            <div class="pke-tab-panel" id="panel-flights">
                <div class="pke-panel-inner">

                    <!-- Search bar -->
                    <div class="pke-search-bar">
                        <div class="pke-search-field">
                            <label class="pke-label">Search</label>
                            <input class="pke-input" type="text" id="fl-search" placeholder="Airline, city or airport code…">
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">From (code)</label>
                            <input class="pke-input" type="text" id="fl-dep" placeholder="SYD" maxlength="4">
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">To (code)</label>
                            <input class="pke-input" type="text" id="fl-arr" placeholder="MEL" maxlength="4">
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">Date</label>
                            <input type="date" class="pke-input" id="fl-date-from">
                        </div>
                        <button type="button" class="pke-btn pke-btn-search" id="fl-search-btn">Search</button>
                    </div>

                    <!-- Split: results | selected -->
                    <div class="pke-split">
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Results</h3>
                            <div class="pke-results" id="fl-results">
                                <p class="pke-results-hint">Search above to find flights.</p>
                            </div>
                        </div>
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Added to Package</h3>
                            <div class="pke-selected" id="fl-selected">
                                <p class="pke-empty" id="fl-empty">No flights added yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ══ HOTELS TAB ═══════════════════════════════════════════ -->
            <div class="pke-tab-panel pke-tab-panel-hidden" id="panel-hotels">
                <div class="pke-panel-inner">

                    <div class="pke-search-bar">
                        <div class="pke-search-field">
                            <label class="pke-label">Search</label>
                            <input class="pke-input" type="text" id="ht-search" placeholder="Hotel name, city or country…">
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">Min Stars</label>
                            <select class="pke-input" id="ht-stars">
                                <option value="">Any</option>
                                <option value="5">★★★★★</option>
                                <option value="4">★★★★</option>
                                <option value="3">★★★</option>
                                <option value="2">★★</option>
                                <option value="1">★</option>
                            </select>
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">Max $/night</label>
                            <input class="pke-input" type="number" id="ht-maxprice" placeholder="500" min="0">
                        </div>
                        <button type="button" class="pke-btn pke-btn-search" id="ht-search-btn">Search</button>
                    </div>

                    <div class="pke-split">
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Results</h3>
                            <div class="pke-results" id="ht-results">
                                <p class="pke-results-hint">Search above to find hotels.</p>
                            </div>
                        </div>
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Added to Package</h3>
                            <div class="pke-selected" id="ht-selected">
                                <p class="pke-empty" id="ht-empty">No hotels added yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ══ ITEMS TAB ════════════════════════════════════════════ -->
            <div class="pke-tab-panel pke-tab-panel-hidden" id="panel-items">
                <div class="pke-panel-inner">

                    <div class="pke-search-bar">
                        <div class="pke-search-field">
                            <label class="pke-label">Search</label>
                            <input class="pke-input" type="text" id="it-search" placeholder="Extras name or description…">
                        </div>
                        <div class="pke-search-field pke-search-field-sm">
                            <label class="pke-label">Category</label>
                            <select class="pke-input" id="it-category">
                                <option value="">All</option>
                                <option value="transfer">Transfer</option>
                                <option value="insurance">Insurance</option>
                                <option value="tour">Tour</option>
                                <option value="accommodation">Accommodation</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <button type="button" class="pke-btn pke-btn-search" id="it-search-btn">Search</button>
                    </div>

                    <div class="pke-split">
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Results</h3>
                            <div class="pke-results" id="it-results">
                                <p class="pke-results-hint">Search above to find extras.</p>
                            </div>
                        </div>
                        <div class="pke-split-col">
                            <h3 class="pke-split-head">Added to Package</h3>
                            <div class="pke-selected" id="it-selected">
                                <p class="pke-empty" id="it-empty">No extras added yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <?= $this->Form->end() ?>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════ -->
<style>
/* ── Reset & base ──────────────────────────────────────────── */
.pkg-editor *, .pkg-editor *::before, .pkg-editor *::after { box-sizing: border-box; }
.pkg-editor {
    --navy:        #0d1f3c;
    --navy-mid:    #1a3560;
    --navy-light:  #eef2f9;
    --accent:      #2e6ff1;
    --accent-h:    #1a5ada;
    --green:       #16a34a;
    --red:         #dc2626;
    --amber:       #d97706;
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

/* ── Topbar ────────────────────────────────────────────────── */
.pke-topbar {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
}
.pke-back {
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
.pke-back:hover { background: var(--navy-light); }
.pke-title-block { flex: 1; }
.pke-h1 { font-size: 1.5rem; font-weight: 800; color: var(--navy); margin: 0; }
.pke-id { font-size: 1rem; color: var(--muted); font-weight: 400; }
.pke-sub { font-size: 0.85rem; color: var(--muted); margin: 0.25rem 0 0; }
.pke-header-actions { display: flex; align-items: center; gap: 0.75rem; }
.pke-save-status { font-size: 0.78rem; color: var(--green); font-weight: 600; min-width: 80px; text-align: right; }

/* ── Layout ────────────────────────────────────────────────── */
.pke-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 1.25rem;
    align-items: start;
}
@media (max-width: 860px) {
    .pke-layout { grid-template-columns: 1fr; }
}

/* ── Cards ─────────────────────────────────────────────────── */
.pke-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.25rem;
    box-shadow: var(--shadow);
    margin-bottom: 1rem;
}
.pke-card-head {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid var(--border);
}
.pke-card-icon { font-size: 1.1rem; }
.pke-card-title { font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin: 0; }

/* ── Form elements ─────────────────────────────────────────── */
.pke-field { margin-bottom: 1rem; }
.pke-field:last-child { margin-bottom: 0; }
.pke-label { display: block; font-size: 0.82rem; font-weight: 600; color: var(--navy); margin-bottom: 0.35rem; }
.pke-label .req { color: var(--red); }
.pke-input {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 7px;
    font-size: 0.88rem;
    color: var(--text);
    background: #fafcff;
    transition: border-color .15s, box-shadow .15s;
    outline: none;
}
.pke-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(46,111,241,.12);
    background: var(--white);
}
.pke-textarea { resize: vertical; min-height: 90px; }

/* ── Buttons ───────────────────────────────────────────────── */
.pke-btn {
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
.pke-btn:active { transform: scale(.97); }
.pke-btn-primary { background: var(--accent); color: #fff; }
.pke-btn-primary:hover { background: var(--accent-h); }
.pke-btn-search { background: var(--navy); color: #fff; align-self: flex-end; }
.pke-btn-search:hover { background: var(--navy-mid); }
.pke-btn-danger { background: #fef2f2; color: var(--red); border: 1px solid #fecaca; }
.pke-btn-danger:hover { background: #fee2e2; }
.pke-btn-full { width: 100%; justify-content: center; }
.pke-btn-add {
    font-size: 0.75rem;
    padding: 0.25rem 0.6rem;
    background: var(--navy-light);
    color: var(--accent);
    border: 1px solid var(--border);
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
    white-space: nowrap;
    transition: background .12s;
}
.pke-btn-add:hover { background: #d6e4ff; }
.pke-btn-add.added { background: #dcfce7; color: var(--green); border-color: #bbf7d0; cursor: default; }
.pke-btn-remove {
    font-size: 0.78rem;
    padding: 0.2rem 0.5rem;
    background: #fef2f2;
    color: var(--red);
    border: 1px solid #fecaca;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 600;
    transition: background .12s;
}
.pke-btn-remove:hover { background: #fee2e2; }

/* ── Summary ───────────────────────────────────────────────── */
.pke-summary-dl { margin: 0; }
.pke-summary-row { display: flex; justify-content: space-between; align-items: center; padding: 0.45rem 0; border-bottom: 1px solid var(--border); font-size: 0.85rem; }
.pke-summary-row:last-child { border-bottom: none; }
.pke-summary-row dt { color: var(--muted); }
.pke-summary-row dd { font-weight: 600; color: var(--navy); margin: 0; }
.pke-summary-total dt, .pke-summary-total dd { color: var(--navy); font-weight: 700; }

/* ── Tabs ──────────────────────────────────────────────────── */
.pke-main {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}
.pke-tabs {
    display: flex;
    border-bottom: 2px solid var(--border);
    background: var(--navy-light);
}
.pke-tab {
    flex: 1;
    padding: 0.85rem 1rem;
    background: none;
    border: none;
    border-bottom: 3px solid transparent;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    transition: color .15s, border-color .15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    margin-bottom: -2px;
}
.pke-tab:hover { color: var(--navy); }
.pke-tab-active { color: var(--accent) !important; border-bottom-color: var(--accent) !important; background: var(--white); }
.pke-tab-badge {
    background: var(--accent);
    color: #fff;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 0.1rem 0.42rem;
    border-radius: 99px;
    min-width: 18px;
    text-align: center;
    transition: background .2s;
}
.pke-tab-badge.empty { background: #cbd5e1; }

/* ── Panel ─────────────────────────────────────────────────── */
.pke-tab-panel { display: block; }
.pke-tab-panel-hidden { display: none !important; }
.pke-panel-inner { padding: 1.25rem; }

/* ── Search bar ────────────────────────────────────────────── */
.pke-search-bar {
    display: flex;
    gap: 0.75rem;
    align-items: flex-end;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid var(--border);
}
.pke-search-field { display: flex; flex-direction: column; flex: 1; min-width: 130px; }
.pke-search-field-sm { max-width: 130px; }

/* ── Split columns ─────────────────────────────────────────── */
.pke-split { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
@media (max-width: 700px) { .pke-split { grid-template-columns: 1fr; } }
.pke-split-head {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--muted);
    margin: 0 0 0.6rem;
}
.pke-results, .pke-selected {
    border: 1px solid var(--border);
    border-radius: 8px;
    min-height: 220px;
    max-height: 420px;
    overflow-y: auto;
    background: #fafcff;
}
.pke-results-hint, .pke-empty {
    padding: 1.5rem 1rem;
    text-align: center;
    color: var(--muted);
    font-size: 0.82rem;
    margin: 0;
}

/* ── Result / selected cards ───────────────────────────────── */
.pke-result-item, .pke-sel-item {
    display: flex;
    align-items: flex-start;
    gap: 0.65rem;
    padding: 0.65rem 0.85rem;
    border-bottom: 1px solid var(--border);
    font-size: 0.82rem;
    transition: background .1s;
}
.pke-result-item:last-child, .pke-sel-item:last-child { border-bottom: none; }
.pke-result-item:hover { background: #f0f4ff; }
.pke-sel-item { background: #f8fffe; }
.pke-result-info, .pke-sel-info { flex: 1; min-width: 0; }
.pke-result-name, .pke-sel-name {
    font-weight: 700;
    color: var(--navy);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.pke-result-meta, .pke-sel-meta { color: var(--muted); font-size: 0.76rem; margin-top: 2px; }
.pke-result-price, .pke-sel-price {
    font-weight: 700;
    color: var(--green);
    white-space: nowrap;
    font-size: 0.82rem;
    margin-right: 0.5rem;
}
.pke-loading { padding: 1.2rem; text-align: center; color: var(--muted); font-size: 0.82rem; }
.pke-no-results { padding: 1.2rem; text-align: center; color: var(--muted); font-size: 0.82rem; }
.pke-stars { color: #f59e0b; letter-spacing: -1px; }

/* nights/qty inline edit */
.pke-nights-input {
    width: 52px;
    padding: 0.2rem 0.4rem;
    border: 1px solid var(--border);
    border-radius: 5px;
    font-size: 0.8rem;
    text-align: center;
    color: var(--text);
    background: var(--white);
}
.pke-nights-input:focus { outline: none; border-color: var(--accent); }

/* category pill */
.pke-cat-pill {
    display: inline-block;
    padding: 0.1rem 0.5rem;
    border-radius: 99px;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-left: 4px;
}
.pke-cat-transfer    { background: #dbeafe; color: #1d4ed8; }
.pke-cat-insurance   { background: #fef3c7; color: #92400e; }
.pke-cat-tour        { background: #d1fae5; color: #065f46; }
.pke-cat-accommodation { background: #ede9fe; color: #5b21b6; }
.pke-cat-other       { background: #f1f5f9; color: #475569; }
</style>

<!-- ═══════════════════════════════════════════════════════════════════════ -->
<script>
(function () {
'use strict';

// ── URLs (injected by CakePHP) ──────────────────────────────────────────
const URLS = {
    flights : '<?= $this->Url->build(['action' => 'searchFlights']) ?>',
    hotels  : '<?= $this->Url->build(['action' => 'searchHotels']) ?>',
    items   : '<?= $this->Url->build(['action' => 'searchItems']) ?>',
};

// ── State ───────────────────────────────────────────────────────────────
const state = {
    flights : new Map(),   // id → {id, airline, from_code, from_city, to_code, to_city, departs, arrives, price}
    hotels  : new Map(),   // id → {id, name, city, country, stars, price_per_night, nights}
    items   : new Map(),   // id → {id, name, description, category, price, quantity}
};

// Seed from PHP ─────────────────────────────────────────────────────────
<?php echo 'const SEED_FLIGHTS = ' . json_encode($seedFlights) . ';'; ?>
<?php echo 'const SEED_HOTELS  = ' . json_encode($seedHotels)  . ';'; ?>
<?php echo 'const SEED_ITEMS   = ' . json_encode($seedItems)   . ';'; ?>

SEED_FLIGHTS.forEach(f => state.flights.set(f.id, f));
SEED_HOTELS.forEach(h => state.hotels.set(h.id, { ...h }));
SEED_ITEMS.forEach(i  => state.items.set(i.id,  { ...i }));

// ── Helpers ─────────────────────────────────────────────────────────────
const esc = s => String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
const stars = n => n ? '★'.repeat(n) + '☆'.repeat(5-n) : '—';
const money = n => '$' + Number(n).toLocaleString('en-AU', {minimumFractionDigits:2,maximumFractionDigits:2});

function catPill(cat) {
    return `<span class="pke-cat-pill pke-cat-${esc(cat)}">${esc(cat)}</span>`;
}

// ── Sync hidden inputs ──────────────────────────────────────────────────
function syncInputs() {
    document.getElementById('input-flight-ids').value =
        [...state.flights.keys()].join(',');

    document.getElementById('input-hotel-entries').value =
        JSON.stringify([...state.hotels.values()].map(h => ({ hotel_id: h.id, nights: h.nights ?? 1 })));

    document.getElementById('input-item-entries').value =
        JSON.stringify([...state.items.values()].map(i => ({ item_id: i.id, quantity: i.quantity ?? 1 })));

    updateSummary();
}

// ── Summary sidebar ─────────────────────────────────────────────────────
function updateSummary() {
    document.getElementById('summ-flights').textContent = state.flights.size;
    document.getElementById('summ-hotels').textContent  = state.hotels.size;
    document.getElementById('summ-items').textContent   = state.items.size;

    let cost = 0;
    state.flights.forEach(f => cost += +f.price);
    state.hotels.forEach(h  => cost += (+h.price_per_night) * (+h.nights||1));
    state.items.forEach(i   => cost += (+i.price) * (+i.quantity||1));
    document.getElementById('summ-cost').textContent = money(cost);

    // Badges
    ['flights','hotels','items'].forEach(key => {
        const el = document.getElementById('tab-badge-' + key);
        const n = state[key].size;
        el.textContent = n;
        el.classList.toggle('empty', n === 0);
    });
}

// ─────────────────────────────────────────────────────────────────────────
// ── FLIGHTS ──────────────────────────────────────────────────────────────
// ─────────────────────────────────────────────────────────────────────────
function flightHtml(f, mode) {
    const name = `${esc(f.airline)} · ${esc(f.from_code)}→${esc(f.to_code)}`;
    const meta = `${esc(f.from_city||'')} → ${esc(f.to_city||'')} &nbsp;|&nbsp; ${esc(f.departs)}`;
    const price = money(f.price);

    if (mode === 'result') {
        const added = state.flights.has(f.id);
        return `
        <div class="pke-result-item" data-id="${f.id}">
            <div class="pke-result-info">
                <div class="pke-result-name">${name}</div>
                <div class="pke-result-meta">${meta}</div>
            </div>
            <span class="pke-result-price">${price}</span>
            <button class="pke-btn-add ${added?'added':''}" data-action="add-flight" data-id="${f.id}"
                ${added?'disabled':''}>
                ${added ? '✓ Added' : '+ Add'}
            </button>
        </div>`;
    } else {
        return `
        <div class="pke-sel-item" id="fl-sel-${f.id}">
            <div class="pke-sel-info">
                <div class="pke-sel-name">${name}</div>
                <div class="pke-sel-meta">${meta}</div>
            </div>
            <span class="pke-sel-price">${price}</span>
            <button class="pke-btn-remove" data-action="remove-flight" data-id="${f.id}">✕</button>
        </div>`;
    }
}

function renderFlightSelected() {
    const el = document.getElementById('fl-selected');
    const empty = document.getElementById('fl-empty');
    if (state.flights.size === 0) {
        el.innerHTML = '';
        el.appendChild(empty);
        return;
    }
    el.innerHTML = [...state.flights.values()].map(f => flightHtml(f,'selected')).join('');
}

async function searchFlights() {
    const q   = document.getElementById('fl-search').value.trim();
    const dep = document.getElementById('fl-dep').value.trim();
    const arr = document.getElementById('fl-arr').value.trim();
    const box = document.getElementById('fl-results');
    box.innerHTML = '<p class="pke-loading">Searching…</p>';

    const params = new URLSearchParams({
        q,
        departure: dep,
        arrival: arr,
        date_from: document.getElementById('fl-date-from').value,
    });
    try {
        const res  = await fetch(`${URLS.flights}?${params}`);
        const data = await res.json();
        if (!data.length) { box.innerHTML = '<p class="pke-no-results">No flights found.</p>'; return; }
        box.innerHTML = data.map(f => flightHtml(f,'result')).join('');
    } catch(e) {
        box.innerHTML = '<p class="pke-no-results">Error loading flights.</p>';
    }
}

// ─────────────────────────────────────────────────────────────────────────
// ── HOTELS ───────────────────────────────────────────────────────────────
// ─────────────────────────────────────────────────────────────────────────
function hotelHtml(h, mode) {
    const name  = esc(h.name);
    const meta  = `${esc(h.city)}, ${esc(h.country)}`;
    const starsHtml = `<span class="pke-stars">${stars(h.stars)}</span>`;
    const price = money(h.price_per_night) + '/night';

    if (mode === 'result') {
        const added = state.hotels.has(h.id);
        return `
        <div class="pke-result-item" data-id="${h.id}">
            <div class="pke-result-info">
                <div class="pke-result-name">${name} ${starsHtml}</div>
                <div class="pke-result-meta">${meta}</div>
            </div>
            <span class="pke-result-price">${price}</span>
            <button class="pke-btn-add ${added?'added':''}" data-action="add-hotel" data-id="${h.id}"
                data-name="${esc(h.name)}" data-city="${esc(h.city)}" data-country="${esc(h.country)}"
                data-stars="${h.stars||0}" data-ppn="${h.price_per_night}"
                ${added?'disabled':''}>
                ${added ? '✓ Added' : '+ Add'}
            </button>
        </div>`;
    } else {
        const nights = h.nights ?? 1;
        return `
        <div class="pke-sel-item" id="ht-sel-${h.id}">
            <div class="pke-sel-info">
                <div class="pke-sel-name">${name} ${starsHtml}</div>
                <div class="pke-sel-meta">${meta} &nbsp;·&nbsp; ${money(h.price_per_night)}/night</div>
            </div>
            <label style="font-size:.75rem;color:var(--muted);display:flex;flex-direction:column;align-items:center;gap:2px;">
                nights
                <input class="pke-nights-input" type="number" min="1" value="${nights}"
                    data-action="set-nights" data-id="${h.id}">
            </label>
            <button class="pke-btn-remove" data-action="remove-hotel" data-id="${h.id}">✕</button>
        </div>`;
    }
}

function renderHotelSelected() {
    const el = document.getElementById('ht-selected');
    const empty = document.getElementById('ht-empty');
    if (state.hotels.size === 0) {
        el.innerHTML = '';
        el.appendChild(empty);
        return;
    }
    el.innerHTML = [...state.hotels.values()].map(h => hotelHtml(h,'selected')).join('');
}

async function searchHotels() {
    const q     = document.getElementById('ht-search').value.trim();
    const stars = document.getElementById('ht-stars').value;
    const max   = document.getElementById('ht-maxprice').value;
    const box   = document.getElementById('ht-results');
    box.innerHTML = '<p class="pke-loading">Searching…</p>';

    const params = new URLSearchParams({ q, stars, max_price: max });
    try {
        const res  = await fetch(`${URLS.hotels}?${params}`);
        const data = await res.json();
        if (!data.length) { box.innerHTML = '<p class="pke-no-results">No hotels found.</p>'; return; }
        box.innerHTML = data.map(h => hotelHtml(h,'result')).join('');
    } catch(e) {
        box.innerHTML = '<p class="pke-no-results">Error loading hotels.</p>';
    }
}

// ─────────────────────────────────────────────────────────────────────────
// ── ITEMS ─────────────────────────────────────────────────────────────────
// ─────────────────────────────────────────────────────────────────────────
function itemHtml(i, mode) {
    const name = esc(i.name);
    const price = money(i.price);
    const pill  = catPill(i.category);

    if (mode === 'result') {
        const added = state.items.has(i.id);
        return `
        <div class="pke-result-item" data-id="${i.id}">
            <div class="pke-result-info">
                <div class="pke-result-name">${name}${pill}</div>
                <div class="pke-result-meta">${esc(i.description||'')}</div>
            </div>
            <span class="pke-result-price">${price}</span>
            <button class="pke-btn-add ${added?'added':''}" data-action="add-item" data-id="${i.id}"
                data-name="${esc(i.name)}" data-desc="${esc(i.description||'')}"
                data-cat="${esc(i.category)}" data-price="${i.price}"
                ${added?'disabled':''}>
                ${added ? '✓ Added' : '+ Add'}
            </button>
        </div>`;
    } else {
        const qty = i.quantity ?? 1;
        return `
        <div class="pke-sel-item" id="it-sel-${i.id}">
            <div class="pke-sel-info">
                <div class="pke-sel-name">${name}${pill}</div>
                <div class="pke-sel-meta">${esc(i.description||'')}</div>
            </div>
            <span class="pke-sel-price">${price}</span>
            <label style="font-size:.75rem;color:var(--muted);display:flex;flex-direction:column;align-items:center;gap:2px;">
                qty
                <input class="pke-nights-input" type="number" min="1" value="${qty}"
                    data-action="set-qty" data-id="${i.id}">
            </label>
            <button class="pke-btn-remove" data-action="remove-item" data-id="${i.id}">✕</button>
        </div>`;
    }
}

function renderItemSelected() {
    const el = document.getElementById('it-selected');
    const empty = document.getElementById('it-empty');
    if (state.items.size === 0) {
        el.innerHTML = '';
        el.appendChild(empty);
        return;
    }
    el.innerHTML = [...state.items.values()].map(i => itemHtml(i,'selected')).join('');
}

async function searchItems() {
    const q   = document.getElementById('it-search').value.trim();
    const cat = document.getElementById('it-category').value;
    const box = document.getElementById('it-results');
    box.innerHTML = '<p class="pke-loading">Searching…</p>';

    const params = new URLSearchParams({ q, category: cat });
    try {
        const res  = await fetch(`${URLS.items}?${params}`);
        const data = await res.json();
        if (!data.length) { box.innerHTML = '<p class="pke-no-results">No extras found.</p>'; return; }
        box.innerHTML = data.map(i => itemHtml(i,'result')).join('');
    } catch(e) {
        box.innerHTML = '<p class="pke-no-results">Error loading extras.</p>';
    }
}

// ── Event delegation ──────────────────────────────────────────────────────
document.querySelector('.pkg-editor').addEventListener('click', function(e) {
    const btn = e.target.closest('[data-action]');
    if (!btn) return;
    const action = btn.dataset.action;
    const id = parseInt(btn.dataset.id, 10);

    if (action === 'add-flight') {
        // Find the flight data from the last search results
        const item = document.querySelector(`#fl-results [data-id="${id}"]`);
        if (!item) return;
        const addBtn = item.querySelector('[data-action="add-flight"]');
        // We need to store the flight in state; re-fetch from result list DOM isn't ideal,
        // so we keep a result cache
        if (_flightCache[id]) {
            state.flights.set(id, _flightCache[id]);
            renderFlightSelected();
            // Mark button as added
            addBtn.textContent = '✓ Added';
            addBtn.classList.add('added');
            addBtn.disabled = true;
            syncInputs();
        }
    }

    if (action === 'remove-flight') {
        state.flights.delete(id);
        renderFlightSelected();
        // Un-mark in results if visible
        const btn2 = document.querySelector(`#fl-results [data-action="add-flight"][data-id="${id}"]`);
        if (btn2) { btn2.textContent = '+ Add'; btn2.classList.remove('added'); btn2.disabled = false; }
        syncInputs();
    }

    if (action === 'add-hotel') {
        const hotel = {
            id             : id,
            name           : btn.dataset.name,
            city           : btn.dataset.city,
            country        : btn.dataset.country,
            stars          : parseInt(btn.dataset.stars||0),
            price_per_night: parseFloat(btn.dataset.ppn),
            nights         : 1,
        };
        state.hotels.set(id, hotel);
        renderHotelSelected();
        btn.textContent = '✓ Added'; btn.classList.add('added'); btn.disabled = true;
        syncInputs();
    }

    if (action === 'remove-hotel') {
        state.hotels.delete(id);
        renderHotelSelected();
        const btn2 = document.querySelector(`#ht-results [data-action="add-hotel"][data-id="${id}"]`);
        if (btn2) { btn2.textContent = '+ Add'; btn2.classList.remove('added'); btn2.disabled = false; }
        syncInputs();
    }

    if (action === 'add-item') {
        const itm = {
            id          : id,
            name        : btn.dataset.name,
            description : btn.dataset.desc,
            category    : btn.dataset.cat,
            price       : parseFloat(btn.dataset.price),
            quantity    : 1,
        };
        state.items.set(id, itm);
        renderItemSelected();
        btn.textContent = '✓ Added'; btn.classList.add('added'); btn.disabled = true;
        syncInputs();
    }

    if (action === 'remove-item') {
        state.items.delete(id);
        renderItemSelected();
        const btn2 = document.querySelector(`#it-results [data-action="add-item"][data-id="${id}"]`);
        if (btn2) { btn2.textContent = '+ Add'; btn2.classList.remove('added'); btn2.disabled = false; }
        syncInputs();
    }
});

// nights / qty change
document.querySelector('.pkg-editor').addEventListener('change', function(e) {
    const input = e.target.closest('[data-action]');
    if (!input) return;
    const id  = parseInt(input.dataset.id, 10);
    const val = Math.max(1, parseInt(input.value, 10) || 1);
    input.value = val;

    if (input.dataset.action === 'set-nights' && state.hotels.has(id)) {
        state.hotels.get(id).nights = val;
        syncInputs();
    }
    if (input.dataset.action === 'set-qty' && state.items.has(id)) {
        state.items.get(id).quantity = val;
        syncInputs();
    }
});

// ── Flight result cache (so we can add from results list) ─────────────────
let _flightCache = {};
const _origSearchFlights = searchFlights;
window._searchFlights = async function() {
    const q   = document.getElementById('fl-search').value.trim();
    const dep = document.getElementById('fl-dep').value.trim();
    const arr = document.getElementById('fl-arr').value.trim();
    const box = document.getElementById('fl-results');
    box.innerHTML = '<p class="pke-loading">Searching…</p>';

    const params = new URLSearchParams({
        q,
        departure: dep,
        arrival:   arr,
        date_from: document.getElementById('fl-date-from').value,
    });
    try {
        const res  = await fetch(`${URLS.flights}?${params}`);
        const data = await res.json();
        _flightCache = {};
        data.forEach(f => _flightCache[f.id] = f);
        if (!data.length) { box.innerHTML = '<p class="pke-no-results">No flights found.</p>'; return; }
        box.innerHTML = data.map(f => flightHtml(f,'result')).join('');
    } catch(e) {
        box.innerHTML = '<p class="pke-no-results">Error loading flights.</p>';
    }
};

// ── Tabs ──────────────────────────────────────────────────────────────────
document.querySelectorAll('.pke-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.pke-tab').forEach(t => t.classList.remove('pke-tab-active'));
        document.querySelectorAll('.pke-tab-panel').forEach(p => p.classList.add('pke-tab-panel-hidden'));
        this.classList.add('pke-tab-active');
        document.getElementById('panel-' + this.dataset.tab).classList.remove('pke-tab-panel-hidden');
    });
});

// ── Search button wiring ─────────────────────────────────────────────────
document.getElementById('fl-search-btn').addEventListener('click', window._searchFlights);
document.getElementById('ht-search-btn').addEventListener('click', searchHotels);
document.getElementById('it-search-btn').addEventListener('click', searchItems);

// Enter key in search inputs
[['fl-search','fl-dep','fl-arr'], ['ht-search','ht-stars','ht-maxprice'], ['it-search','it-category']].forEach((ids, i) => {
    const btns = ['fl-search-btn','ht-search-btn','it-search-btn'];
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('keydown', e => { if(e.key==='Enter'){ e.preventDefault(); document.getElementById(btns[i]).click(); } });
    });
});

// ── Submit ───────────────────────────────────────────────────────────────
document.getElementById('pke-submit-btn').addEventListener('click', function() {
    syncInputs();
    const status = document.getElementById('pke-save-status');
    status.textContent = 'Saving…';
    document.getElementById('pke-form').submit();
});

// ── Init ─────────────────────────────────────────────────────────────────
// Seed flight cache from seeded state
SEED_FLIGHTS.forEach(f => _flightCache[f.id] = f);

renderFlightSelected();
renderHotelSelected();
renderItemSelected();
syncInputs();

})();
</script>
