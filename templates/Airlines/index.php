<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Airline> $airlines
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Site Content', ['controller' => 'Admin', 'action' => 'content'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Airlines</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage airline information and codes.</p>
            </div>
            <?= $this->Html->link('+ New Airline', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>
    <div class="airlines index content">
        <fieldset>
            <legend><?= __('Filter Airlines') ?></legend>
            <div class="filter-grid">
                <div>
                    <label for="filter-search"><?= __('Search') ?></label>
                    <input type="text" id="filter-search" placeholder="Search by name or code...">
                </div>
            </div>
            <div class="filter-actions">
                <button type="button" id="filter-clear" class="button button-outline"><?= __('Clear Filters') ?></button>
            </div>
        </fieldset>

        <div class="admin-table-page">
            <div class="admin-table-card">
                <table id="airlines-table">
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id') ?></th>
                        <th><?= $this->Paginator->sort('name') ?></th>
                        <th><?= $this->Paginator->sort('code') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($airlines as $airline): ?>
                    <tr data-name="<?= h($airline->name) ?>" data-code="<?= h($airline->code) ?>">
                        <td><?= $this->Number->format($airline->id) ?></td>
                        <td><?= h($airline->name) ?></td>
                        <td><?= h($airline->code) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $airline->id]) ?>
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $airline->id]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $airline->id],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete # {0}?', $airline->id),
                                ]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p id="no-results" style="display:none;text-align:center"><?= __('No airlines match the current filters.') ?></p>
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
    const rows        = [...document.querySelectorAll('#airlines-table tbody tr')];
    const noResults   = document.getElementById('no-results');
    const inpSearch   = document.getElementById('filter-search');

    function applyFilters() {
        const search = inpSearch.value.toLowerCase().trim();

        let visible = 0;
        rows.forEach(r => {
            const name = r.dataset.name.toLowerCase();
            const code = r.dataset.code.toLowerCase();
            const show = !search || name.includes(search) || code.includes(search);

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
