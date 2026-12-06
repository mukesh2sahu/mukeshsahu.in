<?php
/**
 * Shared YouTube Playlist Card Component
 * Expects: $pl (playlist array), $categories (category metadata map), optional $isActiveCard (bool)
 */
$isActiveCard = $isActiveCard ?? false;
$catColor = $categories[$pl['category']]['color'] ?? 'blue';
?>
<div class="col-lg-3 col-md-6 col-12">
    <div class="custom-card h-100 <?= $isActiveCard ? 'border-primary shadow' : '' ?>">
        <a href="<?= APP_URL ?>/playlists?list=<?= urlencode($pl['id']) ?>#playlist-player" class="course-thumb-wrapper d-block text-decoration-none">
            <img src="<?= e($pl['thumbnail']) ?>" alt="<?= e($pl['title']) ?>" class="course-thumb-img" loading="lazy">
            <div class="playlist-count-badge">
                <span class="fs-5 fw-bold"><?= (int)$pl['video_count'] ?></span>
                <span class="small fw-normal opacity-75"><?= (int)$pl['video_count'] === 1 ? 'Video' : 'Videos' ?></span>
                <i class="fa-solid fa-list-ul mt-1 opacity-75"></i>
            </div>
        </a>
        <div class="course-body">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="card-tag tag-<?= e($catColor) ?>"><?= e($pl['category']) ?></span>
                <?php if ($isActiveCard): ?>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle small">
                        <i class="fa-solid fa-play me-1"></i> Playing
                    </span>
                <?php else: ?>
                    <span class="small text-muted"><i class="fa-brands fa-youtube text-danger me-1"></i>YouTube</span>
                <?php endif; ?>
            </div>
            <h4 class="course-title">
                <a href="<?= APP_URL ?>/playlists?list=<?= urlencode($pl['id']) ?>#playlist-player" class="text-dark hover-primary">
                    <?= e($pl['title']) ?>
                </a>
            </h4>
            <p class="text-muted small flex-grow-1 mb-3">
                <?= e(truncate_text($pl['description'], 95)) ?>
            </p>
            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                <a href="<?= APP_URL ?>/playlists?list=<?= urlencode($pl['id']) ?>#playlist-player" class="btn btn-sm btn-primary-custom flex-grow-1 justify-content-center">
                    <i class="fa-solid fa-play me-1"></i> Watch Playlist
                </a>
                <a href="<?= e($pl['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger" title="Open on YouTube">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>
        </div>
    </div>
</div>
