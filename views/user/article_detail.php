<section class="article-detail">
    <h1><?= htmlspecialchars($article['title']) ?></h1>
    <p class="date">🗓 <?= date('d/m/Y', strtotime($article['created_at'])) ?></p>
    <?php if (!empty($article['thumbnail'])): ?>
        <img src="<?= BASE_URL ?>/assets/images/<?= $article['thumbnail'] ?>" alt="">
    <?php endif; ?>
    <div class="content"><?= $article['content'] ?? '' ?></div>
    <a href="<?= BASE_URL ?>/user/article.php" class="btn btn-outline">← Quay lại</a>
</section>
