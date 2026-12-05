<div class="game-header">
    <h1><?= htmlspecialchars($game['title']) ?></h1>
    <p class="game-author">
        <?= \App\Core\I18n::t('game_details_author') ?>:
        <a href="/profiles/<?= $game['author_id'] ?>"><?= htmlspecialchars($game['author_nickname']) ?></a>
    </p>
</div>

<?php if (!empty($success)): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<div class="game-main">
    <div class="media-carousel">
        <div class="media-carousel-inner" id="mediaCarousel">
            <?php if (empty($game['media'])): ?>
                <div class="media-carousel-item">
                    <img src="https://via.placeholder.com/800x450?text=No+Media" alt="No media">
                </div>
            <?php else: ?>
                <?php foreach ($game['media'] as $media): ?>
                    <div class="media-carousel-item">
                        <?php if ($media['type'] === 'video'): ?>
                            <video controls preload="metadata" style="max-width: 100%; max-height: 100%;">
                                <source src="<?= htmlspecialchars($media['url']) ?>" type="video/mp4">
                                Ваш браузер не поддерживает видео.
                            </video>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($media['url']) ?>" alt="<?= htmlspecialchars($game['title']) ?>">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (count($game['media'] ?? []) > 1): ?>
            <div class="carousel-controls">
                <button type="button" class="carousel-btn" onclick="scrollCarousel(-1)">‹</button>
                <button type="button" class="carousel-btn" onclick="scrollCarousel(1)">›</button>
            </div>
        <?php endif; ?>
    </div>

    <div class="game-info">
        <h3><?= \App\Core\I18n::t('game_details_about') ?></h3>
        <p><?= htmlspecialchars($game['short_description'] ?? \App\Core\I18n::t('game_details_no_description')) ?></p>

        <p><strong><?= \App\Core\I18n::t('game_details_engine') ?>:</strong> <?= htmlspecialchars($game['engine'] ?? \App\Core\I18n::t('game_details_not_specified')) ?></p>
        <p><strong><?= \App\Core\I18n::t('game_details_genre') ?>:</strong> <?= htmlspecialchars($game['genre'] ?? \App\Core\I18n::t('game_details_not_specified')) ?></p>

        <h4><?= \App\Core\I18n::t('game_details_tags') ?>:</h4>
        <div>
            <?php if (empty($gameTags)): ?>
                <span style="color: var(--text-secondary);"><?= \App\Core\I18n::t('game_details_no_tags') ?></span>
            <?php else: ?>
                <?php foreach ($gameTags as $tag): ?>
                    <a href="/games?tag=<?= $tag['id'] ?>" class="tag"><?= htmlspecialchars($tag['name']) ?></a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (\App\Core\Session::userId() === (int) $game['author_id']): ?>
            <div style="margin-top: 20px;">
                <a href="/games/<?= $game['id'] ?>/edit" class="btn"><?= \App\Core\I18n::t('game_details_edit') ?></a>
                <form method="POST" action="/games/<?= $game['id'] ?>/delete"
                      style="display: inline; margin-left: 10px;"
                      onsubmit="return confirm('<?= \App\Core\I18n::t('game_details_delete_confirm') ?>');">
                    <button type="submit" class="btn btn-danger"><?= \App\Core\I18n::t('game_details_delete') ?></button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="game-description">
    <h2><?= \App\Core\I18n::t('game_details_full_description') ?></h2>
    <p><?= nl2br(htmlspecialchars($game['full_description'] ?? \App\Core\I18n::t('game_details_no_full_description'))) ?></p>
</div>

<div class="card" style="margin-bottom: 24px;">
    <h3><?= \App\Core\I18n::t('game_details_community_rating') ?></h3>
    <p><?= \App\Core\I18n::t('game_details_likes') ?>: <strong><?= (int) $likeCount ?></strong></p>

    <?php if (\App\Core\Session::isLoggedIn()): ?>
        <form method="POST" action="/games/<?= $game['id'] ?>/like" style="display: inline;">
            <button type="submit" class="btn">
                <?= $isLiked ? \App\Core\I18n::t('game_details_unlike_btn') : \App\Core\I18n::t('game_details_like_btn') ?>
            </button>
        </form>
    <?php else: ?>
        <p><a href="/login"><?= \App\Core\I18n::t('game_details_login_to_rate') ?></a><?= \App\Core\I18n::t('game_details_login_to_rate_text') ?></p>
    <?php endif; ?>
</div>

<div class="comments-section">
    <h3><?= \App\Core\I18n::t('game_details_comments') ?> (<?= count($comments) ?>)</h3>

    <?php if (\App\Core\Session::isLoggedIn()): ?>
        <form method="POST" action="/games/<?= $game['id'] ?>/comment" style="margin-bottom: 20px;">
            <textarea name="content" rows="3" required placeholder="<?= \App\Core\I18n::t('game_details_comment_placeholder') ?>"></textarea>
            <br><br>
            <button type="submit" class="btn"><?= \App\Core\I18n::t('game_details_comment_submit') ?></button>
        </form>
    <?php else: ?>
        <p><a href="/login"><?= \App\Core\I18n::t('game_details_login_to_comment') ?></a><?= \App\Core\I18n::t('game_details_login_to_comment_text') ?></p>
    <?php endif; ?>

    <?php if (empty($comments)): ?>
        <p><?= \App\Core\I18n::t('game_details_no_comments') ?></p>
    <?php else: ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <div class="comment-header">
                    <span class="comment-author"><?= htmlspecialchars($comment['author_nickname']) ?></span>
                    <span class="comment-date"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></span>
                </div>
                <p class="comment-content"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>

                <?php if (\App\Core\Session::userId() === (int) $comment['user_id']): ?>
                    <form method="POST" action="/comments/<?= $comment['id'] ?>/delete"
                          style="display: inline; margin-top: 8px;"
                          onsubmit="return confirm('<?= \App\Core\I18n::t('game_details_comment_delete_confirm') ?>');">
                        <button type="submit" style="background: none; border: none; color: var(--error); cursor: pointer;">
                            <?= \App\Core\I18n::t('game_details_comment_delete') ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
    function scrollCarousel(direction) {
        const carousel = document.getElementById('mediaCarousel');
        const scrollAmount = carousel.offsetWidth;
        carousel.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }
</script>