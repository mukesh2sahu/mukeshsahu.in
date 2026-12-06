<?php
/**
 * YouTube Channel Playlists Hub (@engineermukeshsahu)
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/youtube-playlists.php';

$allPlaylists = get_youtube_playlists();
$categories = get_youtube_playlist_categories();

$selectedCategory = trim($_GET['category'] ?? '');
$searchQuery = trim($_GET['search'] ?? '');
$requestedListId = trim($_GET['list'] ?? '');
$requestedVideoId = trim($_GET['v'] ?? '');

// Determine active playlist for the embedded theater player
$activePlaylist = $requestedListId !== '' ? get_youtube_playlist_by_id($requestedListId) : null;
if (!$activePlaylist && !empty($allPlaylists)) {
    $activePlaylist = $allPlaylists[0];
}

// Determine active video inside the selected playlist
$activeVideos = $activePlaylist['videos'] ?? [];
$activeVideoIndex = 0;
if ($requestedVideoId !== '' && !empty($activeVideos)) {
    foreach ($activeVideos as $idx => $vid) {
        if ($vid['videoId'] === $requestedVideoId) {
            $activeVideoIndex = $idx;
            break;
        }
    }
}
$activeVideo = $activeVideos[$activeVideoIndex] ?? null;

// Filter playlists for the directory grid
$filteredPlaylists = get_youtube_playlists($selectedCategory, $searchQuery);

// Compute total videos across all playlists
$totalVideosCount = 0;
$categoryCounts = [];
foreach ($allPlaylists as $pl) {
    $totalVideosCount += (int)$pl['video_count'];
    $cat = $pl['category'];
    $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;
}

$youtubeChannelUrl = get_setting('social_youtube', MUKESH_YOUTUBE_CHANNEL_URL);
$pageTitle = $requestedListId !== '' && $activePlaylist
    ? $activePlaylist['title'] . ' – YouTube Playlist'
    : 'YouTube Playlists (@engineermukeshsahu)';
$metaDesc = 'Watch all ' . count($allPlaylists) . ' curated YouTube playlists and ' . $totalVideosCount . '+ engineering, AI, IT job updates, and coding videos by Mukesh Sahu (@engineermukeshsahu).';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-4">
    <!-- Channel Banner -->
    <div class="p-4 p-md-5 rounded-4 mb-4" style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5;">
                    <i class="fa-brands fa-youtube text-danger"></i>
                    <span class="small fw-bold">@engineermukeshsahu &bull; Official Channel</span>
                </div>
                <h1 class="display-6 fw-bold text-white mb-2">YouTube Playlists &amp; Video Library</h1>
                <p class="text-light opacity-75 lead fs-6 mb-0">
                    <?php if (!empty($allPlaylists)): ?>
                        Explore <strong><?= count($allPlaylists) ?> approved playlists</strong> and <strong><?= $totalVideosCount ?> curated videos</strong> from Mukesh Sahu covering AI Lab, Full-Stack Projects, C Programming, IT Jobs, and NIMCET / MCA Guidance.
                    <?php else: ?>
                        Curated YouTube playlists and engineering videos from Mukesh Sahu (@engineermukeshsahu). Videos approved by the administrator appear here.
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <?php if (is_admin()): ?>
                        <a href="<?= ADMIN_URL ?>/youtube/index" class="btn btn-warning fw-semibold">
                            <i class="fa-solid fa-shield-check me-1"></i> Approve Videos
                        </a>
                    <?php endif; ?>
                    <a href="<?= e($youtubeChannelUrl) ?>?sub_confirmation=1" target="_blank" rel="noopener noreferrer" class="yt-subscribe-btn">
                        <i class="fa-brands fa-youtube"></i> Subscribe on YouTube
                    </a>
                    <a href="<?= e($youtubeChannelUrl) ?>/playlists" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light">
                        View Channel <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Playlist Player Section -->
    <?php if ($activePlaylist && $activeVideo): ?>
        <div class="custom-card card-static p-3 p-md-4 mb-5" id="playlist-player" style="height: auto;">
            <div class="row g-4 align-items-start">
                <!-- Embedded 16:9 Player -->
                <div class="col-lg-8">
                    <div class="video-player-container mb-3">
                        <iframe
                            id="yt-playlist-iframe"
                            src="https://www.youtube.com/embed/<?= e($activeVideo['videoId']) ?>?list=<?= e($activePlaylist['id']) ?>&rel=0&modestbranding=1"
                            title="<?= e($activeVideo['title']) ?>"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 pt-1">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="yt-badge-pill">
                                    <i class="fa-solid fa-list-ul"></i> Playlist: <?= e($activePlaylist['title']) ?>
                                </span>
                                <span class="card-tag tag-blue"><?= e($activePlaylist['category']) ?></span>
                                <span class="badge bg-light text-secondary border" id="active-video-counter">
                                    Video <?= $activeVideoIndex + 1 ?> of <?= count($activeVideos) ?>
                                </span>
                            </div>
                            <h2 class="fs-5 fw-bold text-dark mb-1" id="active-video-title"><?= e($activeVideo['title']) ?></h2>
                            <p class="small text-muted mb-0"><?= e($activePlaylist['description']) ?></p>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-prev-playlist-video" <?= count($activeVideos) <= 1 ? 'disabled' : '' ?>>
                                <i class="fa-solid fa-chevron-left"></i> Prev
                            </button>
                            <button type="button" class="btn btn-sm btn-primary-custom" id="btn-next-playlist-video" <?= count($activeVideos) <= 1 ? 'disabled' : '' ?>>
                                Next <i class="fa-solid fa-chevron-right"></i>
                            </button>
                            <a href="<?= e($activePlaylist['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger" title="Open Full Playlist on YouTube">
                                <i class="fa-brands fa-youtube me-1"></i> Open Playlist
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Interactive Playlist Video Queue -->
                <div class="col-lg-4">
                    <div class="border rounded-3 overflow-hidden bg-white">
                        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fs-6 fw-bold text-dark mb-0"><?= e($activePlaylist['title']) ?></h5>
                                <span class="small text-muted"><?= count($activeVideos) ?> videos in playlist</span>
                            </div>
                            <span class="badge bg-danger-subtle text-danger fw-bold">
                                <i class="fa-brands fa-youtube me-1"></i> Queue
                            </span>
                        </div>

                        <div class="list-group list-group-flush playlist-queue-scroll" id="playlist-video-queue">
                            <?php foreach ($activeVideos as $idx => $vid):
                                $isCurrent = $idx === $activeVideoIndex;
                            ?>
                                <button type="button"
                                    class="list-group-item list-group-item-action playlist-queue-item p-2.5 d-flex align-items-center gap-2.5 text-start <?= $isCurrent ? 'active' : '' ?>"
                                    data-index="<?= $idx ?>"
                                    data-video-id="<?= e($vid['videoId']) ?>"
                                    data-video-title="<?= e($vid['title']) ?>">
                                    <span class="small fw-bold text-muted flex-shrink-0" style="width: 20px;"><?= $idx + 1 ?></span>
                                    <img src="<?= e($vid['thumbnail']) ?>" alt="<?= e($vid['title']) ?>" class="playlist-queue-thumb border" loading="lazy">
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="small fw-semibold text-truncate-2 mb-1" style="line-height: 1.3;"><?= e($vid['title']) ?></div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;">
                                                <i class="fa-regular fa-clock me-1"></i><?= e($vid['duration']) ?>
                                            </span>
                                            <?php if ($isCurrent): ?>
                                                <span class="small text-primary fw-bold now-playing-label"><i class="fa-solid fa-volume-high me-1"></i>Playing</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Bar -->
    <div class="custom-card card-static p-3 p-md-4 mb-4" style="height: auto;">
        <form method="GET" action="<?= APP_URL ?>/playlists" class="row g-3 align-items-end">
            <?php if ($requestedListId !== ''): ?>
                <input type="hidden" name="list" value="<?= e($requestedListId) ?>">
            <?php endif; ?>
            <div class="col-lg-6 col-md-6">
                <label for="playlistSearch" class="form-label small fw-semibold text-secondary">Search Playlists or Videos</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control" id="playlistSearch" name="search" value="<?= e($searchQuery) ?>" placeholder="Search by topic, playlist name, or video title (e.g. AI, Power BI, NIMCET, Infosys)...">
                </div>
            </div>

            <div class="col-lg-4 col-md-4">
                <label for="playlistCategory" class="form-label small fw-semibold text-secondary">Playlist Category</label>
                <select class="form-select" id="playlistCategory" name="category">
                    <option value="">All Categories (<?= count($allPlaylists) ?>)</option>
                    <?php foreach ($categories as $catName => $catMeta): ?>
                        <option value="<?= e($catName) ?>" <?= $selectedCategory === $catName ? 'selected' : '' ?>>
                            <?= e($catName) ?> (<?= $categoryCounts[$catName] ?? 0 ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-2 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom w-100 justify-content-center">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
                <?php if ($selectedCategory !== '' || $searchQuery !== ''): ?>
                    <a href="<?= APP_URL ?>/playlists" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Category Pills -->
    <div class="d-flex flex-wrap gap-2 mb-4 pb-2 border-bottom overflow-auto">
        <a href="<?= APP_URL ?>/playlists" class="btn btn-sm <?= $selectedCategory === '' ? 'btn-primary-custom' : 'btn-outline-secondary' ?> rounded-pill">
            All Playlists (<?= count($allPlaylists) ?>)
        </a>
        <?php foreach ($categories as $catName => $catMeta): ?>
            <a href="<?= APP_URL ?>/playlists?category=<?= urlencode($catName) ?>" class="btn btn-sm <?= $selectedCategory === $catName ? 'btn-primary-custom' : 'btn-outline-secondary' ?> rounded-pill">
                <i class="fa-solid <?= e($catMeta['icon']) ?> me-1"></i> <?= e($catName) ?> (<?= $categoryCounts[$catName] ?? 0 ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <!-- All Playlists Grid (4 in a row) -->
    <?php if (!empty($filteredPlaylists)): ?>
        <div class="row g-3 g-xl-4">
            <?php foreach ($filteredPlaylists as $pl):
                $isActiveCard = $activePlaylist && $pl['id'] === $activePlaylist['id'];
                require __DIR__ . '/includes/playlist-card.php';
            endforeach; ?>
        </div>
    <?php else: ?>
        <div class="custom-card card-static text-center py-5 px-3" style="height: auto;">
            <div class="stat-icon-wrapper bg-light text-muted mx-auto mb-3" style="width: 64px; height: 64px;">
                <i class="fa-brands fa-youtube fs-2 text-danger"></i>
            </div>
            <?php if (empty($allPlaylists)): ?>
                <h4 class="fs-5 fw-bold text-dark mb-2">No Approved YouTube Videos Yet</h4>
                <p class="text-muted small mb-4" style="max-width: 500px; margin: 0 auto;">
                    Only YouTube videos approved by an administrator are displayed here. Check back soon or browse the official YouTube channel directly.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <?php if (is_admin()): ?>
                        <a href="<?= ADMIN_URL ?>/youtube/index" class="btn btn-primary-custom">
                            <i class="fa-solid fa-list-check me-1"></i> Go to Admin YouTube Approvals
                        </a>
                    <?php endif; ?>
                    <a href="<?= e($youtubeChannelUrl) ?>/playlists" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger">
                        <i class="fa-brands fa-youtube me-1"></i> Open Channel on YouTube
                    </a>
                </div>
            <?php else: ?>
                <h4 class="fs-5 fw-bold text-dark mb-2">No Matching Playlists Found</h4>
                <p class="text-muted small mb-4">Try clearing your search filter or exploring another playlist category.</p>
                <a href="<?= APP_URL ?>/playlists" class="btn btn-outline-custom mx-auto">
                    <i class="fa-solid fa-rotate-left me-1"></i> Show All Approved Playlists
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const iframe = document.getElementById('yt-playlist-iframe');
    const titleEl = document.getElementById('active-video-title');
    const counterEl = document.getElementById('active-video-counter');
    const queueItems = Array.from(document.querySelectorAll('.playlist-queue-item'));
    const prevBtn = document.getElementById('btn-prev-playlist-video');
    const nextBtn = document.getElementById('btn-next-playlist-video');
    const activePlaylistId = <?= json_encode($activePlaylist['id'] ?? '') ?>;

    if (!iframe || queueItems.length === 0) return;

    let currentIndex = <?= (int)$activeVideoIndex ?>;

    function playVideoAtIndex(idx) {
        if (idx < 0 || idx >= queueItems.length) return;
        currentIndex = idx;
        const item = queueItems[idx];
        const videoId = item.getAttribute('data-video-id');
        const videoTitle = item.getAttribute('data-video-title');

        iframe.src = `https://www.youtube.com/embed/${encodeURIComponent(videoId)}?list=${encodeURIComponent(activePlaylistId)}&autoplay=1&rel=0&modestbranding=1`;
        if (titleEl) titleEl.textContent = videoTitle;
        if (counterEl) counterEl.textContent = `Video ${idx + 1} of ${queueItems.length}`;

        queueItems.forEach((btn, i) => {
            btn.classList.toggle('active', i === idx);
            const oldLabel = btn.querySelector('.now-playing-label');
            if (oldLabel) oldLabel.remove();
            if (i === idx) {
                const metaRow = btn.querySelector('.d-flex.align-items-center.gap-2');
                if (metaRow) {
                    const span = document.createElement('span');
                    span.className = 'small text-primary fw-bold now-playing-label';
                    span.innerHTML = '<i class="fa-solid fa-volume-high me-1"></i>Playing';
                    metaRow.appendChild(span);
                }
            }
        });

        item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    queueItems.forEach((item) => {
        item.addEventListener('click', function () {
            const idx = parseInt(this.getAttribute('data-index'), 10);
            playVideoAtIndex(idx);
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            const prevIdx = (currentIndex - 1 + queueItems.length) % queueItems.length;
            playVideoAtIndex(prevIdx);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            const nextIdx = (currentIndex + 1) % queueItems.length;
            playVideoAtIndex(nextIdx);
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
