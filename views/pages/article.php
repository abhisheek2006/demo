<?php

/** @var array<string,mixed> $article */ ?>
<?= component('page-hero', ['eyebrow' => 'From the clinic', 'heading' => $article['title'], 'lead' => $article['excerpt'], 'trail' => [['name' => 'Home', 'url' => '/'], ['name' => 'Articles', 'url' => '/articles'], ['name' => $article['title']],], 'variant' => 'sand']) ?>
<section class="section">
    <div class="container container--narrow">
        <p class="article__meta"><time datetime="<?= e(date('Y-m-d', strtotime((string) $article['published_at']))) ?>"><?= e(date('F j, Y', strtotime((string) $article['published_at']))) ?></time></p>
        <?php if (!empty($article['image_url'])): ?><img class="article-cover" src="<?= e($article['image_url']) ?>" alt="<?= e($article['title']) ?>"><?php endif; ?>
        <article class="article article__body">
            <div><?= nl2br(e((string) $article['content']), false) ?></div>
        </article>
        <?php $gallery = json_decode((string) ($article['gallery_json'] ?? '[]'), true) ?: [];
        if ($gallery !== []): ?><div class="article-gallery" aria-label="Article images"><?php foreach ($gallery as $image): ?><img src="<?= e($image['url'] ?? '') ?>" alt="<?= e($article['title']) ?>" loading="lazy"><?php endforeach; ?></div><?php endif; ?>
        <p class="article-back"><a class="btn btn--outline" href="<?= e(url('/articles')) ?>">← All articles</a></p>
        <p class="article-medical-note">This article is for general information and does not replace advice from a qualified health professional.</p>
    </div>
</section>