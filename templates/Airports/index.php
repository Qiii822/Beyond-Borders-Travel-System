<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Airport> $airports
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Site Content', ['controller' => 'Admin', 'action' => 'content'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Airports</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage airport information and codes.</p>
            </div>
            <?= $this->Html->link('+ New Airport', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>
    <div class="airports index content">
        <fieldset>
            <legend><?= __('Filter Airports') ?></legend>
            <div class="filter-grid">
                <div>
                    <label for="filter-search"><?= __('Search') ?></label>
                    <input type="text" id="filter-search" placeholder="Search by name, city, or code...">
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" id="filter-clear" class="button button-outline"><?= __('Clear Filters') ?></button>
            </div>
        </fieldset>

        <div class="admin-table-page">
            <div class="admin-table-card">
                <table id="airports-table">
                    <thead>
                        <tr>
                            <th><?= $this->Paginator->sort('id') ?></th>
                            <th><?= $this->Paginator->sort('name') ?></th>
                            <th><?= $this->Paginator->sort('city') ?></th>
                            <th><?= $this->Paginator->sort('country_id', __('Country')) ?></th>
                            <th><?= $this->Paginator->sort('code') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($airports as $airport): ?>
                        <tr data-name="<?= h($airport->name) ?>" data-city="<?= h($airport->city) ?>" data-code="<?= h($airport->code) ?>">
                            <td><?= $this->Number->format($airport->id) ?></td>
                            <td><?= h($airport->name) ?></td>
                            <td><?= h($airport->city) ?></td>
                            <td><?= $airport->hasValue('country') ? $this->Html->link($airport->country->country_name, ['controller' => 'Countries', 'action' => 'view', $airport->country->id]) : '' ?></td>
                            <td><?= h($airport->code) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['action' => 'view', $airport->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['action' => 'edit', $airport->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['action' => 'delete', $airport->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $airport->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p id="no-results" style="display:none;text-align:center"><?= __('No airports match the current filters.') ?></p>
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
    const rows        = [...document.querySelectorAll('#airports-table tbody tr')];
    const noResults   = document.getElementById('no-results');
    const inpSearch   = document.getElementById('filter-search');

    function applyFilters() {
        const search = inpSearch.value.toLowerCase().trim();

        let visible = 0;
        rows.forEach(r => {
            const name = r.dataset.name.toLowerCase();
            const city = r.dataset.city.toLowerCase();
            const code = r.dataset.code.toLowerCase();
            const show = !search || name.includes(search) || city.includes(search) || code.includes(search);

            r.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        noResults.style.display = visible === 0 ? '' : 'none';
    }

    inpSearch.addEventListener('input', applyFilters);

    document.getElementById('filter-clear').addEventListener('click', () => {
        inpSearch.value = '';
        applyFilters();
    });
});
</script>