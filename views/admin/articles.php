<?php
/** @var array<int,array<string,mixed>> $rows */
$published = array_values(array_filter($rows, static fn(array $row): bool => $row['status'] === 'published'));
$drafts = array_values(array_filter($rows, static fn(array $row): bool => $row['status'] === 'draft'));
?>
<section class="admin-page-head">
  <div><p class="eyebrow">Content studio</p><h1 class="admin-page-title">Articles</h1><p class="admin-page-lead">Write, save as draft, and publish articles for your visitors.</p></div>
  <?php if (!empty($dbReady)): ?><a class="btn btn--primary" href="<?= e(url('/admin/articles/new')) ?>">＋ Write an article</a><?php endif; ?>
</section>
<?php if (empty($dbReady)): ?>
<section class="admin-card article-db-warning" role="status">
  <?php if (!empty($isLocalRequest)): ?>
    <h2 class="admin-card__title">Local articles database needs setup</h2>
    <p>The local app cannot connect to its database. Start local MariaDB and import the local schema before creating articles.</p>
    <ol>
      <li>Run <code>start-local-db.cmd</code> in a CMD window and leave it open.</li>
      <li>In another CMD window, run <code>import-local-db.cmd</code>.</li>
      <li>Refresh this page after the import finishes.</li>
    </ol>
  <?php else: ?>
    <h2 class="admin-card__title">Hostinger articles database needs setup</h2>
    <p>The website is still trying to use the local development database. In the domain’s <code>.env</code> file, set <code>DB_HOST=localhost</code>, <code>DB_PORT=3306</code>, and enter the exact database name, username, and password shown in Hostinger hPanel.</p>
    <ol>
      <li>In phpMyAdmin, select that same Hostinger database and import <code>database/hostinger-complete.sql</code>.</li>
      <li>Save the server’s <code>.env</code> file with the Hostinger database settings.</li>
      <li>Refresh this page. The Write an article button will appear when the connection works.</li>
    </ol>
  <?php endif; ?>
</section>
<?php else: ?>
<div class="admin-stat-grid article-stats">
  <div class="admin-stat"><span class="admin-stat__label">Published</span><strong class="admin-stat__value"><?= count($published) ?></strong></div>
  <div class="admin-stat"><span class="admin-stat__label">Drafts</span><strong class="admin-stat__value"><?= count($drafts) ?></strong></div>
</div>
<?php foreach (['Published' => $published, 'Drafts' => $drafts] as $section => $items): ?>
<section class="admin-card article-admin-section">
  <header class="admin-card__head"><h2 class="admin-card__title"><?= e($section) ?></h2><span class="pill"><?= count($items) ?></span></header>
  <?php if ($items === []): ?><p class="empty-state">No <?= strtolower($section) ?> articles yet.</p><?php else: ?>
  <div class="article-admin-list">
  <?php foreach ($items as $row): ?>
    <article class="article-admin-row">
      <?php if (!empty($row['image_url'])): ?><img class="article-admin-thumb" src="<?= e($row['image_url']) ?>" alt=""><?php else: ?><div class="article-admin-thumb article-admin-thumb--empty">A</div><?php endif; ?>
      <div class="article-admin-row__body"><h3><?= e($row['title']) ?></h3><p><?= e($row['excerpt'] ?: truncate(strip_tags((string) $row['content']), 130)) ?></p><small><?= $row['status'] === 'published' ? 'Published' : 'Last updated' ?> · <?= e(date('M j, Y', strtotime((string) ($row['published_at'] ?: $row['updated_at'])))) ?></small></div>
      <div class="article-admin-row__actions"><a class="btn btn--outline btn--sm" href="<?= e(url('/admin/articles/' . $row['id'] . '/edit')) ?>">Edit</a>
      <?php if ($row['status'] === 'published'): ?><a class="btn btn--ghost btn--sm" href="<?= e(url('/articles/' . $row['slug'])) ?>" target="_blank" rel="noopener">View</a><?php endif; ?>
      <form method="post" action="<?= e(url('/admin/articles/' . $row['id'] . '/delete')) ?>" data-confirm="Delete this article and its cover image?"><?= csrf_field() ?><button class="btn btn--ghost btn--sm" type="submit">Delete</button></form></div>
    </article>
  <?php endforeach; ?>
  </div><?php endif; ?>
</section>
<?php endforeach; ?>
<?php endif; ?>
