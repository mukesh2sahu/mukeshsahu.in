<?php
/**
 * Admin YouTube Video Approvals Console
 * Controls which @engineermukeshsahu YouTube videos are visible on the frontend
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth-check.php';

// Enforce admin privileges before any HTML output
require_admin();

$db = get_db();
$adminId = current_user_id();

// Preserve current filter query string across redirects
$statusFilter = trim((string)($_REQUEST['status'] ?? 'pending'));
if (!in_array($statusFilter, ['all', 'pending', 'approved', 'rejected'], true)) {
    $statusFilter = 'pending';
}
$playlistFilter = trim((string)($_REQUEST['playlist_id'] ?? ''));
$searchFilter = trim((string)($_REQUEST['search'] ?? ''));

$redirectParams = [];
if ($statusFilter !== '') $redirectParams['status'] = $statusFilter;
if ($playlistFilter !== '') $redirectParams['playlist_id'] = $playlistFilter;
if ($searchFilter !== '') $redirectParams['search'] = $searchFilter;
$redirectUrl = ADMIN_URL . '/youtube/index' . (!empty($redirectParams) ? '?' . http_build_query($redirectParams) : '');

/**
 * Sync approval state to matching course_lectures entries if any exist
 */
function sync_course_lecture_approval(PDO $db, array $videoIds, string $status): void
{
    if (empty($videoIds)) return;
    $placeholders = implode(',', array_fill(0, count($videoIds), '?'));
    $stmt = $db->prepare("UPDATE course_lectures SET approval_status = ?, updated_at = NOW() WHERE youtube_video_id IN ($placeholders)");
    $stmt->execute(array_merge([$status], $videoIds));
}

// ---------------------------------------------------------
// POST HANDLERS (Processed before header output)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (!verify_csrf_token($token)) {
        set_flash('danger', 'Security verification failed (Invalid CSRF token).');
        header('Location: ' . $redirectUrl);
        exit;
    }

    // 1. Single video approval status update
    if ($action === 'set_status') {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = $_POST['new_status'] ?? 'pending';
        if ($id > 0 && in_array($newStatus, ['approved', 'pending', 'rejected'], true)) {
            $vStmt = $db->prepare("SELECT video_id, title FROM youtube_videos WHERE id = :id LIMIT 1");
            $vStmt->execute([':id' => $id]);
            $vidRow = $vStmt->fetch();

            if ($vidRow) {
                $upd = $db->prepare("
                    UPDATE youtube_videos
                    SET approval_status = :st,
                        approved_by = :aid,
                        approved_at = IF(:st2 = 'approved', NOW(), NULL)
                    WHERE id = :id
                ");
                $upd->execute([
                    ':st'  => $newStatus,
                    ':aid' => $adminId,
                    ':st2' => $newStatus,
                    ':id'  => $id,
                ]);
                sync_course_lecture_approval($db, [$vidRow['video_id']], $newStatus);
                log_activity('YouTube Video Approval', 'youtube', "Set '{$vidRow['title']}' ({$vidRow['video_id']}) to $newStatus");
                set_flash('success', "Video status updated to " . ucfirst($newStatus) . ".");
            }
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

    // 2. Bulk checkbox action
    if ($action === 'bulk_status') {
        $ids = array_values(array_filter(array_map('intval', (array)($_POST['video_ids'] ?? [])), fn($x) => $x > 0));
        $newStatus = $_POST['bulk_status_target'] ?? '';
        if (!empty($ids) && in_array($newStatus, ['approved', 'pending', 'rejected'], true)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $vidRows = $db->prepare("SELECT video_id FROM youtube_videos WHERE id IN ($placeholders)");
            $vidRows->execute($ids);
            $ytIds = $vidRows->fetchAll(PDO::FETCH_COLUMN);

            $upd = $db->prepare("
                UPDATE youtube_videos
                SET approval_status = ?,
                    approved_by = ?,
                    approved_at = " . ($newStatus === 'approved' ? 'NOW()' : 'NULL') . "
                WHERE id IN ($placeholders)
            ");
            $upd->execute(array_merge([$newStatus, $adminId], $ids));
            sync_course_lecture_approval($db, $ytIds, $newStatus);
            log_activity('Bulk YouTube Approval', 'youtube', "Updated " . count($ids) . " videos to $newStatus");
            set_flash('success', count($ids) . " selected YouTube video(s) marked as " . ucfirst($newStatus) . ".");
        } else {
            set_flash('warning', 'Please select at least one video.');
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

    // 3. Approve or Reject an entire playlist
    if ($action === 'playlist_bulk_status') {
        $targetPlaylist = trim((string)($_POST['target_playlist_id'] ?? ''));
        $newStatus = $_POST['new_status'] ?? '';
        if ($targetPlaylist !== '' && in_array($newStatus, ['approved', 'pending', 'rejected'], true)) {
            $vRows = $db->prepare("SELECT video_id FROM youtube_videos WHERE playlist_id = :pid");
            $vRows->execute([':pid' => $targetPlaylist]);
            $ytIds = $vRows->fetchAll(PDO::FETCH_COLUMN);

            $upd = $db->prepare("
                UPDATE youtube_videos
                SET approval_status = :st,
                    approved_by = :aid,
                    approved_at = " . ($newStatus === 'approved' ? 'NOW()' : 'NULL') . "
                WHERE playlist_id = :pid
            ");
            $upd->execute([':st' => $newStatus, ':aid' => $adminId, ':pid' => $targetPlaylist]);

            // Sync playlist-level homepage approval when approving or rejecting an entire playlist
            $updPl = $db->prepare("UPDATE youtube_playlists SET approval_status = :st WHERE playlist_id = :pid");
            $updPl->execute([':st' => $newStatus, ':pid' => $targetPlaylist]);

            sync_course_lecture_approval($db, $ytIds, $newStatus);
            log_activity('Playlist Bulk Approval', 'youtube', "Set playlist $targetPlaylist (" . count($ytIds) . " videos) to $newStatus");
            set_flash('success', "All " . count($ytIds) . " videos in the playlist and its homepage status marked as " . ucfirst($newStatus) . ".");
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

    // 4. Explicitly approve or hide a playlist on the website homepage
    if ($action === 'set_playlist_approval') {
        $targetPlaylist = trim((string)($_POST['target_playlist_id'] ?? ''));
        $newStatus = $_POST['new_status'] ?? '';
        if ($targetPlaylist !== '' && in_array($newStatus, ['approved', 'pending', 'rejected'], true)) {
            $updPl = $db->prepare("UPDATE youtube_playlists SET approval_status = :st WHERE playlist_id = :pid");
            $updPl->execute([':st' => $newStatus, ':pid' => $targetPlaylist]);
            log_activity('Playlist Homepage Visibility', 'youtube', "Set playlist $targetPlaylist homepage visibility to $newStatus");

            if ($newStatus === 'approved') {
                $cntStmt = $db->prepare("SELECT COUNT(*) FROM youtube_videos WHERE playlist_id = :pid AND approval_status = 'approved'");
                $cntStmt->execute([':pid' => $targetPlaylist]);
                $appCount = (int)$cntStmt->fetchColumn();
                if ($appCount === 0) {
                    set_flash('warning', "Playlist marked Approved for homepage, but it has 0 approved videos yet. Approve at least one video for it to appear on the homepage.");
                } else {
                    set_flash('success', "Playlist approved for the homepage ($appCount approved videos visible).");
                }
            } else {
                set_flash('success', "Playlist hidden from the homepage (" . ucfirst($newStatus) . ").");
            }
        }
        header('Location: ' . $redirectUrl);
        exit;
    }
}

// ---------------------------------------------------------
// DATA FETCH FOR DISPLAY
// ---------------------------------------------------------
$statsRow = $db->query("
    SELECT
        COUNT(*) AS total_count,
        SUM(approval_status = 'pending') AS pending_count,
        SUM(approval_status = 'approved') AS approved_count,
        SUM(approval_status = 'rejected') AS rejected_count
    FROM youtube_videos
")->fetch();

$playlistsList = $db->query("
    SELECT p.playlist_id, p.title, p.category, p.approval_status,
           COUNT(v.id) AS total_videos,
           SUM(v.approval_status = 'approved') AS approved_videos,
           SUM(v.approval_status = 'pending') AS pending_videos
    FROM youtube_playlists p
    LEFT JOIN youtube_videos v ON p.playlist_id = v.playlist_id
    GROUP BY p.playlist_id, p.title, p.category, p.approval_status, p.order_index
    ORDER BY p.order_index ASC
")->fetchAll();

$homepageApprovedPlaylistsCount = 0;
foreach ($playlistsList as $plItem) {
    if (($plItem['approval_status'] ?? 'pending') === 'approved' && (int)$plItem['approved_videos'] > 0) {
        $homepageApprovedPlaylistsCount++;
    }
}

// Build filtered query
$where = [];
$params = [];
if ($statusFilter !== 'all') {
    $where[] = "v.approval_status = :status";
    $params[':status'] = $statusFilter;
}
if ($playlistFilter !== '') {
    $where[] = "v.playlist_id = :pid";
    $params[':pid'] = $playlistFilter;
}
if ($searchFilter !== '') {
    $where[] = "(v.title LIKE :q OR v.video_id LIKE :q OR p.title LIKE :q)";
    $params[':q'] = '%' . $searchFilter . '%';
}

$whereSql = !empty($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

$videosStmt = $db->prepare("
    SELECT v.*, p.title AS playlist_title, p.category AS playlist_category
    FROM youtube_videos v
    JOIN youtube_playlists p ON v.playlist_id = p.playlist_id
    $whereSql
    ORDER BY p.order_index ASC, v.order_index ASC, v.id ASC
");
$videosStmt->execute($params);
$videos = $videosStmt->fetchAll();

$pageTitle = 'YouTube Video Approvals';
$pageHeading = 'YouTube Video Approval Manager';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Stats Overview Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="<?= ADMIN_URL ?>/youtube/index?status=pending<?= $playlistFilter ? '&playlist_id=' . urlencode($playlistFilter) : '' ?>" class="text-decoration-none">
            <div class="stat-card <?= $statusFilter === 'pending' ? 'border-warning border-2' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small fw-semibold text-uppercase">Pending Review</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis"><i class="fa-solid fa-clock"></i></span>
                </div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= (int)($statsRow['pending_count'] ?? 0) ?></h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= ADMIN_URL ?>/youtube/index?status=approved<?= $playlistFilter ? '&playlist_id=' . urlencode($playlistFilter) : '' ?>" class="text-decoration-none">
            <div class="stat-card <?= $statusFilter === 'approved' ? 'border-success border-2' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small fw-semibold text-uppercase">Approved (Live)</span>
                    <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-circle-check"></i></span>
                </div>
                <h3 class="fs-3 fw-bold text-success mb-0"><?= (int)($statsRow['approved_count'] ?? 0) ?></h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= ADMIN_URL ?>/youtube/index?status=rejected<?= $playlistFilter ? '&playlist_id=' . urlencode($playlistFilter) : '' ?>" class="text-decoration-none">
            <div class="stat-card <?= $statusFilter === 'rejected' ? 'border-danger border-2' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small fw-semibold text-uppercase">Rejected / Hidden</span>
                    <span class="badge bg-danger-subtle text-danger"><i class="fa-solid fa-ban"></i></span>
                </div>
                <h3 class="fs-3 fw-bold text-danger mb-0"><?= (int)($statsRow['rejected_count'] ?? 0) ?></h3>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= ADMIN_URL ?>/youtube/index?status=all<?= $playlistFilter ? '&playlist_id=' . urlencode($playlistFilter) : '' ?>" class="text-decoration-none">
            <div class="stat-card <?= $statusFilter === 'all' ? 'border-primary border-2' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-muted small fw-semibold text-uppercase">All Channel Videos</span>
                    <span class="badge bg-primary-subtle text-primary"><i class="fa-brands fa-youtube"></i></span>
                </div>
                <h3 class="fs-3 fw-bold text-dark mb-0"><?= (int)($statsRow['total_count'] ?? 0) ?></h3>
            </div>
        </a>
    </div>
</div>

<!-- Homepage Playlist Visibility Approvals -->
<div class="custom-card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h4 class="fs-5 fw-bold text-dark mb-1">
                <i class="fa-solid fa-layer-group text-primary me-2"></i>Homepage Playlist Approvals
                <span class="badge bg-success-subtle text-success border border-success-subtle ms-2"><?= $homepageApprovedPlaylistsCount ?> Live on Homepage</span>
            </h4>
            <p class="text-muted small mb-0">Only playlists set to <strong>Approved</strong> (with at least 1 approved video) will appear on the website homepage.</p>
        </div>
        <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#homepagePlaylistsCollapse" aria-expanded="false">
            <i class="fa-solid fa-sliders me-1"></i> Manage Playlists (<?= count($playlistsList) ?>)
        </button>
    </div>

    <div class="collapse show" id="homepagePlaylistsCollapse">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Playlist</th>
                        <th>Category</th>
                        <th class="text-center">Approved Videos</th>
                        <th class="text-center">Homepage Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($playlistsList as $pl): ?>
                        <?php
                            $plStatus = $pl['approval_status'] ?? 'pending';
                            $appVids = (int)$pl['approved_videos'];
                            $totVids = (int)$pl['total_videos'];
                            $isLiveOnHome = ($plStatus === 'approved' && $appVids > 0);
                        ?>
                        <tr>
                            <td>
                                <a href="?playlist_id=<?= urlencode($pl['playlist_id']) ?>&status=all" class="fw-semibold text-dark text-decoration-none">
                                    <?= e($pl['title']) ?>
                                </a>
                            </td>
                            <td><span class="badge bg-light text-secondary border"><?= e($pl['category']) ?></span></td>
                            <td class="text-center small">
                                <span class="fw-semibold <?= $appVids > 0 ? 'text-success' : 'text-muted' ?>"><?= $appVids ?></span> / <?= $totVids ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isLiveOnHome): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="fa-solid fa-circle-check me-1"></i>Approved (Homepage)
                                    </span>
                                <?php elseif ($plStatus === 'approved'): ?>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i>Approved (0 Videos)
                                    </span>
                                <?php elseif ($plStatus === 'rejected'): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                        <i class="fa-solid fa-ban me-1"></i>Rejected
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                        <i class="fa-regular fa-eye-slash me-1"></i>Hidden (Pending)
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?php if ($plStatus !== 'approved'): ?>
                                    <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="action" value="set_playlist_approval">
                                        <input type="hidden" name="target_playlist_id" value="<?= e($pl['playlist_id']) ?>">
                                        <input type="hidden" name="new_status" value="approved">
                                        <button type="submit" class="btn btn-outline-success btn-sm" title="Approve playlist for homepage">
                                            <i class="fa-solid fa-check me-1"></i>Approve for Homepage
                                        </button>
                                    </form>
                                    <?php if ($appVids === 0 && $totVids > 0): ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline ms-1" onsubmit="return confirm('Approve this playlist AND all <?= $totVids ?> of its videos for the homepage?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="playlist_bulk_status">
                                            <input type="hidden" name="target_playlist_id" value="<?= e($pl['playlist_id']) ?>">
                                            <input type="hidden" name="new_status" value="approved">
                                            <button type="submit" class="btn btn-success btn-sm" title="Approve playlist and all videos">
                                                <i class="fa-solid fa-check-double me-1"></i>+ All Videos
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="action" value="set_playlist_approval">
                                        <input type="hidden" name="target_playlist_id" value="<?= e($pl['playlist_id']) ?>">
                                        <input type="hidden" name="new_status" value="pending">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm" title="Hide playlist from homepage">
                                            <i class="fa-regular fa-eye-slash me-1"></i>Hide from Homepage
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Main Approvals Card -->
<div class="custom-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom gap-3">
        <div>
            <h4 class="fs-5 fw-bold text-dark mb-1">
                <i class="fa-brands fa-youtube text-danger me-2"></i>@engineermukeshsahu YouTube Videos
            </h4>
            <p class="text-muted small mb-0">Only videos marked as <strong>Approved</strong> will be visible on the frontend website (<a href="<?= APP_URL ?>/playlists" target="_blank">View Playlists Page</a>).</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= APP_URL ?>/playlists" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Frontend Playlists
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="<?= ADMIN_URL ?>/youtube/index" class="row g-2 align-items-end mb-4">
        <div class="col-md-3">
            <label for="filterStatus" class="form-label small fw-semibold text-secondary mb-1">Approval Status</label>
            <select class="form-select form-select-sm" id="filterStatus" name="status">
                <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending Review (<?= (int)$statsRow['pending_count'] ?>)</option>
                <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved / Live (<?= (int)$statsRow['approved_count'] ?>)</option>
                <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected / Hidden (<?= (int)$statsRow['rejected_count'] ?>)</option>
                <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Videos (<?= (int)$statsRow['total_count'] ?>)</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="filterPlaylist" class="form-label small fw-semibold text-secondary mb-1">YouTube Playlist</label>
            <select class="form-select form-select-sm" id="filterPlaylist" name="playlist_id">
                <option value="">All Playlists (<?= count($playlistsList) ?>)</option>
                <?php foreach ($playlistsList as $pl): ?>
                    <option value="<?= e($pl['playlist_id']) ?>" <?= $playlistFilter === $pl['playlist_id'] ? 'selected' : '' ?>>
                        <?= e($pl['title']) ?> (<?= (int)$pl['approved_videos'] ?>/<?= (int)$pl['total_videos'] ?> approved)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label for="filterSearch" class="form-label small fw-semibold text-secondary mb-1">Search Title / ID</label>
            <input type="text" class="form-control form-control-sm" id="filterSearch" name="search" value="<?= e($searchFilter) ?>" placeholder="Search video title or ID...">
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom btn-sm flex-grow-1 justify-content-center">
                <i class="fa-solid fa-filter me-1"></i> Filter
            </button>
            <?php if ($playlistFilter !== '' || $searchFilter !== '' || $statusFilter !== 'pending'): ?>
                <a href="<?= ADMIN_URL ?>/youtube/index" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            <?php endif; ?>
        </div>
    </form>

    <!-- Quick Whole-Playlist Action Bar (when filtering a playlist) -->
    <?php if ($playlistFilter !== ''): ?>
        <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3 mb-3">
            <div class="small fw-semibold text-dark">
                <i class="fa-solid fa-list-ul text-primary me-1"></i> Quick Playlist Actions:
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline" onsubmit="return confirm('Approve ALL videos in this playlist to show on the frontend?');">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="action" value="playlist_bulk_status">
                    <input type="hidden" name="target_playlist_id" value="<?= e($playlistFilter) ?>">
                    <input type="hidden" name="new_status" value="approved">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa-solid fa-check-double me-1"></i> Approve Entire Playlist
                    </button>
                </form>
                <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline" onsubmit="return confirm('Reject/hide ALL videos in this playlist from the frontend?');">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="action" value="playlist_bulk_status">
                    <input type="hidden" name="target_playlist_id" value="<?= e($playlistFilter) ?>">
                    <input type="hidden" name="new_status" value="rejected">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-ban me-1"></i> Reject Entire Playlist
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Videos Table + Bulk Selection Form -->
    <?php if (!empty($videos)): ?>
        <form method="POST" action="<?= e($redirectUrl) ?>" id="bulkVideosForm">
            <?= csrf_field(); ?>
            <input type="hidden" name="action" value="bulk_status">
            <input type="hidden" name="bulk_status_target" id="bulkStatusTarget" value="">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 p-2 bg-light rounded border">
                <div class="form-check ms-1 mb-0">
                    <input class="form-check-input" type="checkbox" id="selectAllVideos">
                    <label class="form-check-label small fw-semibold text-dark" for="selectAllVideos">
                        Select All (<?= count($videos) ?> showing)
                    </label>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-success btn-sm" onclick="submitBulkStatus('approved')">
                        <i class="fa-solid fa-check me-1"></i> Approve Selected
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="submitBulkStatus('rejected')">
                        <i class="fa-solid fa-xmark me-1"></i> Reject Selected
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="submitBulkStatus('pending')">
                        <i class="fa-solid fa-clock me-1"></i> Set Pending
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 36px;"></th>
                        <th>Video</th>
                        <th>Playlist</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th class="text-end">Approve / Reject</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($videos as $v):
                        $st = $v['approval_status'];
                        $badgeCls = $st === 'approved'
                            ? 'bg-success-subtle text-success border-success-subtle'
                            : ($st === 'rejected'
                                ? 'bg-danger-subtle text-danger border-danger-subtle'
                                : 'bg-warning-subtle text-warning-emphasis border-warning-subtle');
                    ?>
                        <tr>
                            <td>
                                <input class="form-check-input video-row-checkbox" type="checkbox" name="video_ids[]" value="<?= (int)$v['id'] ?>" form="bulkVideosForm">
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button" class="btn p-0 border-0 position-relative flex-shrink-0 btn-admin-preview-yt"
                                            data-video-id="<?= e($v['video_id']) ?>"
                                            data-video-title="<?= e($v['title']) ?>"
                                            title="Watch Preview">
                                        <img src="<?= e($v['thumbnail']) ?>" alt="<?= e($v['title']) ?>" class="rounded border" style="width: 86px; height: 48px; object-fit: cover;" loading="lazy">
                                        <span class="position-absolute top-50 start-50 translate-middle bg-dark bg-opacity-75 text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                            <i class="fa-solid fa-play" style="font-size: 0.65rem;"></i>
                                        </span>
                                    </button>
                                    <div>
                                        <div class="fw-semibold text-dark small mb-1"><?= e($v['title']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <code><?= e($v['video_id']) ?></code>
                                            <?php if (!empty($v['published_date'])): ?>
                                                &bull; Published <?= e($v['published_date']) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark"><?= e($v['playlist_title']) ?></div>
                                <span class="badge bg-light text-secondary border" style="font-size: 0.7rem;"><?= e($v['playlist_category']) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border small"><?= e($v['duration'] ?: 'N/A') ?></span>
                            </td>
                            <td>
                                <span class="badge border <?= $badgeCls ?> px-2 py-1">
                                    <?= ucfirst($st) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <?php if ($st !== 'approved'): ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="set_status">
                                            <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                                            <input type="hidden" name="new_status" value="approved">
                                            <button type="submit" class="btn btn-success btn-sm py-1 px-2" title="Approve for Frontend">
                                                <i class="fa-solid fa-check me-1"></i> Approve
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="set_status">
                                            <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                                            <input type="hidden" name="new_status" value="pending">
                                            <button type="submit" class="btn btn-outline-warning btn-sm py-1 px-2" title="Move back to Pending">
                                                <i class="fa-solid fa-clock me-1"></i> Unapprove
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($st !== 'rejected'): ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="action" value="set_status">
                                            <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
                                            <input type="hidden" name="new_status" value="rejected">
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Reject / Hide">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <a href="https://www.youtube.com/watch?v=<?= e($v['video_id']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm py-1 px-2" title="Open on YouTube">
                                        <i class="fa-brands fa-youtube text-danger"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="fa-brands fa-youtube fs-1 text-secondary opacity-50 mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">No Videos Found for This Filter</h5>
            <p class="small mb-3">Try switching the status tab above or resetting your playlist filter.</p>
            <a href="<?= ADMIN_URL ?>/youtube/index?status=all" class="btn btn-outline-primary btn-sm">Show All Videos</a>
        </div>
    <?php endif; ?>
</div>

<!-- Video Preview Modal -->
<div class="modal fade" id="adminYtPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white py-2 px-3">
                <h6 class="modal-title fw-bold mb-0 text-truncate" id="adminYtPreviewTitle">Video Preview</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-black">
                <div class="ratio ratio-16x9">
                    <iframe id="adminYtPreviewIframe" src="" allowfullscreen allow="autoplay; encrypted-media"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function submitBulkStatus(targetStatus) {
    const checked = document.querySelectorAll('.video-row-checkbox:checked');
    if (checked.length === 0) {
        alert('Please select at least one video using the checkboxes.');
        return;
    }
    document.getElementById('bulkStatusTarget').value = targetStatus;
    document.getElementById('bulkVideosForm').submit();
}

document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllVideos');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.video-row-checkbox').forEach(cb => {
                cb.checked = selectAll.checked;
            });
        });
    }

    const previewModalEl = document.getElementById('adminYtPreviewModal');
    const previewIframe = document.getElementById('adminYtPreviewIframe');
    const previewTitle = document.getElementById('adminYtPreviewTitle');
    if (previewModalEl && previewIframe) {
        const modal = new bootstrap.Modal(previewModalEl);
        document.querySelectorAll('.btn-admin-preview-yt').forEach(btn => {
            btn.addEventListener('click', function () {
                const vid = this.getAttribute('data-video-id');
                const title = this.getAttribute('data-video-title');
                if (previewTitle) previewTitle.textContent = title;
                previewIframe.src = 'https://www.youtube.com/embed/' + encodeURIComponent(vid) + '?autoplay=1&rel=0';
                modal.show();
            });
        });
        previewModalEl.addEventListener('hidden.bs.modal', function () {
            previewIframe.src = '';
        });
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
