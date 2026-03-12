<section class="articles">
    <h2>📰 Bài Viết Mới Nhất</h2>
    <div class="article-grid">
        <?php foreach ($articles as $a): ?>
            <div class="article-card">
                <img src="<?= BASE_URL ?>/assets/images/<?= $a['thumbnail'] ?? 'no-image.jpg' ?>" alt="">
                <div class="article-content">
                    <h3><?= htmlspecialchars($a['title']) ?></h3>
                    <p><?= htmlspecialchars($a['summary'] ?? '') ?></p>
                    <a href="<?= BASE_URL ?>/user/article-detail.php?id=<?= $a['id'] ?>" class="btn btn-outline">Đọc thêm →</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
