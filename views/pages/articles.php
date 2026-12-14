<?php

/** @var array<int,array<string,mixed>> $articles */
/** @var bool $databaseReady */ ?>
<?= component('page-hero', ['eyebrow' => 'From the clinic', 'heading' => 'Articles & insights', 'lead' => 'Helpful information and updates from Swasti Homoeo Clinic.', 'trail' => [['name' => 'Home', 'url' => '/'], ['name' => 'Articles']], 'variant' => 'sand']) ?>
<section class="section">
  <div class="container">
    <div class="article-grid">
      <?php if ($articles === []): ?><div class="panel panel--center">
          <h2 class="panel__title"><?= ($databaseReady ?? true) ? 'Articles are coming soon' : 'Articles are temporarily unavailable' ?></h2>
          <p class="panel__lead"><?= ($databaseReady ?? true) ? 'Please check back for updates from the clinic.' : 'Please check back shortly.' ?></p>
        </div><?php endif; ?>
      <?php foreach ($articles as $article): ?><article class="article-card">
          <a class="article-card__image" href="<?= e(url('/articles/' . $article['slug'])) ?>"><?php if (!empty($article['image_url'])): ?><img src="<?= e($article['image_url']) ?>" alt="" loading="lazy"><?php else: ?><span>Swasti Homoeo Clinic</span><?php endif; ?></a>
          <div class="article-card__body">
            <p class="article-card__date"><?= e(date('F j, Y', strtotime((string) $article['published_at']))) ?></p>
            <h2><a href="<?= e(url('/articles/' . $article['slug'])) ?>"><?= e($article['title']) ?></a></h2>
            <p><?= e($article['excerpt'] ?: truncate(strip_tags((string) $article['content']), 180)) ?></p><a class="article-card__link" href="<?= e(url('/articles/' . $article['slug'])) ?>">Read article →</a>
          </div>
        </article><?php endforeach; ?>
    </div>
  </div>
</section>