<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Hotel> $hotels
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Site Content', ['controller' => 'Admin', 'action' => 'content'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Hotels</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">View, update and maintain hotels.</p>
            </div>
            <?= $this->Html->link('+ New Hotel', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>

    <fieldset>
        <legend><?= __('Filter Hotels') ?></legend>
        <div class="filter-grid">
            <div>
                <label for="filter-country"><?= __('Country') ?></label>
                <select id="filter-country">
                    <option value=""><?= __('-- All Countries --') ?></option>
                </select>
            </div>
            <div>
                <label for="filter-city"><?= __('City') ?></label>
                <input type="text" id="filter-city" placeholder="<?= __('Search city...') ?>">
            </div>
            <div>
                <label for="filter-star"><?= __('Star Rating') ?></label>
                <select id="filter-star">
                    <option value=""><?= __('-- All Ratings --') ?></option>
                    <option value="1">1 Star</option>
                    <option value="2">2 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="5">5 Stars</option>
                </select>
            </div>
            <div>
                <label for="filter-price"><?= __('Max Price per Night') ?> (AUD <span id="price-label">Any</span>)</label>
                <input type="range" id="filter-price" min="0" max="500" step="10" value="500">
            </div>
        </div>
        <div class="filter-actions">
            <button type="button" id="filter-clear" class="button button-outline"><?= __('Clear Filters') ?></button>
        </div>
    </fieldset>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table id="hotels-table" class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th><?= $this->Paginator->sort('id') ?></th>
                        <th><?= $this->Paginator->sort('country_id', __('Country')) ?></th>
                        <th><?= $this->Paginator->sort('name') ?></th>
                        <th><?= $this->Paginator->sort('city') ?></th>
                        <th><?= $this->Paginator->sort('star_rating', __('Stars')) ?></th>
                        <th><?= $this->Paginator->sort('price_per_night', __('Price/Night')) ?></th>
                        <th><?= $this->Paginator->sort('created') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hotels as $hotel): 
                        $countryName = $hotel->hasValue('country') ? $hotel->country->country_name : '';
                        $countryId = $hotel->hasValue('country') ? $hotel->country->id : '';
                    ?>
                    <tr
                        data-country-id="<?= h($countryId) ?>"
                        data-city="<?= h($hotel->city) ?>"
                        data-star="<?= h($hotel->star_rating) ?>"
                        data-price="<?= h($hotel->price_per_night) ?>"
                    >
                        <td><?= $this->Number->format($hotel->id) ?></td>
                        <td>
                            <?= $hotel->hasValue('country')
                                ? $this->Html->link($countryName, ['controller' => 'Countries', 'action' => 'view', $hotel->country->id])
                                : '-' ?>
                        </td>
                        <td><?= h($hotel->name) ?></td>
                        <td><?= h($hotel->city) ?></td>
                        <td>
                            <?php
                                if ($hotel->star_rating) {
                                    echo str_repeat('★', $hotel->star_rating) . str_repeat('☆', 5 - $hotel->star_rating);
                                } else {
                                    echo '-';
                                }
                            ?>
                        </td>
                        <td><?= $this->Number->currency($hotel->price_per_night, 'AUD') ?></td>
                        <td><?= h($hotel->created ? $hotel->created->format('d M Y') : '-') ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $hotel->id]) ?>
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $hotel->id]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $hotel->id],
                                ['confirm' => __('Are you sure you want to delete hotel #{0}?', $hotel->id)]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p id="no-results" style="display:none;text-align:center"><?= __('No hotels match the current filters.') ?></p>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
        <p style="color: #6b7280; margin: 0;"><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
        <nav>
            <ul class="pagination mb-0">
                <?= $this->Paginator->first('<<') ?>
                <?= $this->Paginator->prev('<') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('>') ?>
                <?= $this->Paginator->last('>>') ?>
            </ul>
        </nav>
    </div>

</div>

<script>
// Hotel filtering logic
const tables = document.getElementById('hotels-table');
const countryFilter = document.getElementById('filter-country');
const cityFilter = document.getElementById('filter-city');
const starFilter = document.getElementById('filter-star');
const priceFilter = document.getElementById('filter-price');
const priceLabel = document.getElementById('price-label');
const clearBtn = document.getElementById('filter-clear');
const noResults = document.getElementById('no-results');

// Populate country filter
const countrySet = new Set();
document.querySelectorAll('#hotels-table tbody tr').forEach(row => {
    const countryId = row.dataset.countryId;
    if (countryId) {
        const countryName = row.querySelector('td:nth-child(2)');
        if (countryName) countrySet.add(countryName.textContent.trim());
    }
});
Array.from(countrySet).sort().forEach(country => {
    const option = document.createElement('option');
    option.value = country;
    option.textContent = country;
    countryFilter.appendChild(option);
});

// Update price label
priceFilter.addEventListener('input', () => {
    priceLabel.textContent = '$' + priceFilter.value;
});

function filterTable() {
    const countryVal = countryFilter.value.toLowerCase();
    const cityVal = cityFilter.value.toLowerCase();
    const starVal = starFilter.value;
    const priceVal = parseFloat(priceFilter.value);
    
    let visibleCount = 0;
    document.querySelectorAll('#hotels-table tbody tr').forEach(row => {
        const city = row.dataset.city.toLowerCase();
        const star = row.dataset.star;
        const price = parseFloat(row.dataset.price);
        const countryText = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        
        const matchCountry = !countryVal || countryText.includes(countryVal);
        const matchCity = !cityVal || city.includes(cityVal);
        const matchStar = !starVal || star == starVal;
        const matchPrice = price <= priceVal;
        
        const show = matchCountry && matchCity && matchStar && matchPrice;
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    
    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
}

function clearFilters() {
    countryFilter.value = '';
    cityFilter.value = '';
    starFilter.value = '';
    priceFilter.value = '500';
    priceLabel.textContent = 'Any';
    filterTable();
}

countryFilter.addEventListener('change', filterTable);
cityFilter.addEventListener('input', filterTable);
starFilter.addEventListener('change', filterTable);
priceFilter.addEventListener('input', filterTable);
clearBtn.addEventListener('click', clearFilters);
</script>

<style>
.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.filter-grid > div {
    display: flex;
    flex-direction: column;
}

.filter-grid label {
    font-weight: 500;
    margin-bottom: 0.5rem;
    color: #333;
}

.filter-grid input,
.filter-grid select {
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.95rem;
}

.filter-actions {
    margin-top: 1rem;
}

.filter-actions button {
    cursor: pointer;
}

.admin-table-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 1.5rem;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
}

.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    text-align: left;
    padding: 1rem;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    padding: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.table .actions {
    white-space: nowrap;
}

.actions a {
    margin-right: 0.5rem;
    text-decoration: none;
    color: #0066cc;
}

.actions a:hover {
    text-decoration: underline;
}

#no-results {
    padding: 2rem;
    color: #999;
}
</style>