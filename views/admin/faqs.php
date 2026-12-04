<?php
/**
 * FAQ list with inline edit and delete.
 *
 * @var array<string,mixed> $clinic
 * @var array<int,array<string,mixed>> $rows
 * @var string[] $categories
 */

$rows       = is_array($rows ?? null) ? $rows : [];
$categories = is_array($categories ?? null) ? $categories : [];
$dbReady    = (bool) ($dbReady ?? true);
$highlight  = filter_var($_GET['highlight'] ?? '', FILTER_VALIDATE_INT) ?: 0;

$publishedRows = array_values(array_filter(
    $rows,
    static fn (array $row): bool => (int) ($row['is_published'] ?? 0) === 1
));
$draftRows = array_values(array_filter(
    $rows,
    static fn (array $row): bool => (int) ($row['is_published'] ?? 0) !== 1
));
$categoryCount = count(array_unique(array_map(
    static fn (array $row): string => (string) ($row['category'] ?? 'General'),
    $rows
)));
$sections = [
    'Published FAQs' => $publishedRows,
    'Drafts' => $draftRows,
];
?>

<div class="admin-head">
    <div>
        <h1 class="admin-head__title">FAQs</h1>
        <p class="admin-head__sub">
            <?= e((string) count($rows)) ?> entr<?= count($rows) === 1 ? 'y' : 'ies' ?> across
            <?= e((string) $categoryCount) ?> categor<?= $categoryCount === 1 ? 'y' : 'ies' ?>.
            <?= e((string) count($draftRows)) ?> draft<?= count($draftRows) === 1 ? '' : 's' ?>.
            Published entries appear on the public FAQ page.
        </p>
    </div>
    <div class="admin-head__actions">
        <a class="btn btn--outline btn--sm" href="<?= e(url('/faq')) ?>" target="_blank" rel="noopener">
            <?= icon('eye', 'icon icon--xs', 15) ?> View public page
        </a>
        <a class="btn btn--primary btn--sm" href="<?= e(url('/admin/faqs/new')) ?>">
            <?= icon('plus', 'icon icon--xs', 15) ?> New FAQ
        </a>
    </div>
</div>

<?php if (!$dbReady): ?>
    <div class="flash flash--error" role="alert">
        The FAQ database is not ready, so built-in entries are shown as read-only. Restore the Hostinger database connection and import <code>database/migrations/2026_12_04_create_app_settings.sql</code>; reload this page to make the built-in FAQs editable.
    </div>
<?php endif; ?>

<?php if ($rows === []): ?>
    <div class="admin-card">
        <div class="empty">
            <?= icon('list', 'icon', 28) ?>
            <p class="empty__text">
                There are no FAQ entries in the database. Add an entry to start managing FAQs here.
            </p>
            <a class="btn btn--primary btn--sm" href="<?= e(url('/admin/faqs/new')) ?>"><?= icon('plus', 'icon icon--xs', 15) ?> Add the first FAQ</a>
        </div>
    </div>
<?php else: ?>

<?php foreach ($sections as $sectionTitle => $sectionRows): ?>
    <?php
    $groups = [];
    foreach ($sectionRows as $row) {
        $groups[(string) ($row['category'] ?? 'General')][] = $row;
    }
    ksort($groups);
    ?>
    <section class="admin-card" aria-label="<?= e($sectionTitle) ?>">
        <header class="admin-card__head">
            <h2 class="admin-card__title"><?= e($sectionTitle) ?></h2>
            <span class="muted"><?= e((string) count($sectionRows)) ?> entr<?= count($sectionRows) === 1 ? 'y' : 'ies' ?></span>
        </header>
        <?php if ($sectionRows === []): ?>
            <div class="empty">
                <?= icon('list', 'icon', 24) ?>
                <p class="empty__text">
                    <?= $sectionTitle === 'Drafts'
                        ? 'No draft FAQs yet. Save an FAQ as Hidden to keep it here until it is ready to publish.'
                        : 'No published FAQs yet. Publish a draft when it is ready to appear on the public FAQ page.' ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($groups as $category => $items): ?>
                <div class="faq-admin-category">
                    <header class="admin-card__head">
                        <h3 class="admin-card__title"><?= e($category) ?></h3>
                        <span class="muted"><?= e((string) count($items)) ?> entr<?= count($items) === 1 ? 'y' : 'ies' ?></span>
                    </header>
                    <ul class="faq-admin-list">
                        <?php foreach ($items as $row): ?>
                            <?php
                            $id        = (int) ($row['id'] ?? 0);
                            $bundled   = ($row['source'] ?? '') === 'bundled' || $id < 1;
                            $published = (int) ($row['is_published'] ?? 0) === 1;
                            ?>
                            <li class="faq-admin<?= $id === $highlight ? ' is-highlight' : '' ?>"<?= $id === $highlight ? ' data-highlight' : '' ?>>
                                <div class="faq-admin__body">
                                    <p class="faq-admin__q"><?= e((string) ($row['question'] ?? '')) ?></p>
                                    <p class="faq-admin__a"><?= e(truncate((string) ($row['answer'] ?? ''), 220)) ?></p>
                                    <p class="faq-admin__meta">
                                        <?php if ($bundled): ?>
                                            <span class="badge badge--muted">Built-in · not in database</span>
                                        <?php else: ?>
                                            <span class="<?= $published ? 'badge badge--success' : 'badge badge--muted' ?>">
                                                <?= $published ? 'Published' : 'Draft' ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="cell-meta">
                                            order <?= e((string) ($row['sort_order'] ?? 0)) ?>
                                            <?php if (!$bundled && (string) ($row['updated_at'] ?? $row['created_at'] ?? '') !== ''): ?>
                                                · updated <?= e(time_ago((string) ($row['updated_at'] ?? $row['created_at']))) ?>
                                            <?php endif; ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="faq-admin__actions">
                                    <?php if (!$bundled): ?>
                                        <a class="btn btn--outline btn--xs" href="<?= e(url('/admin/faqs/' . $id . '/edit')) ?>">
                                            <?= icon('edit', 'icon icon--xs', 14) ?> Edit
                                        </a>
                                        <form method="post" action="<?= e(url('/admin/faqs/' . $id . '/delete')) ?>"
                                              data-confirm="Delete this FAQ entry permanently?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="confirm" value="<?= e((string) $id) ?>">
                                            <button class="btn btn--danger btn--xs" type="submit" aria-label="Delete FAQ entry">
                                                <?= icon('trash', 'icon icon--xs', 14) ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="muted">Read-only bundled entry</span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
<?php endforeach; ?>

<p class="muted">
    Entries without a category are grouped under “General”. To change the available categories, edit
    <code>app/Content/FaqData.php</code>.
</p>

<?php endif; ?>

<?php if ($categories !== []): ?>
<details class="admin-help">
    <summary>Categories in use</summary>
    <p><?= e(implode(' · ', $categories)) ?></p>
</details>
<?php endif; ?>
