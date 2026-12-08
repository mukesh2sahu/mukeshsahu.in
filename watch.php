<?php
/**
 * Course Video Player & Watch Interface (YouTube Integration)
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth-check.php';
require_once __DIR__ . '/includes/lecture-data.php';

require_login();

$courseId = (int)($_GET['course_id'] ?? 0);
$lectureId = (int)($_GET['lecture_id'] ?? 0);
$userId = current_user_id();
$db = get_db();

if ($courseId <= 0) {
    set_flash('danger', 'Please choose a valid course.');
    header('Location: ' . APP_URL . '/courses');
    exit;
}

// 1. Fetch Course
$courseStmt = $db->prepare("
    SELECT c.*, cat.name AS category_name 
    FROM courses c 
    JOIN course_categories cat ON c.category_id = cat.id 
    WHERE c.id = :id AND c.status = 'published' 
    LIMIT 1
");
$courseStmt->execute([':id' => $courseId]);
$course = $courseStmt->fetch();

if (!$course) {
    set_flash('danger', 'Course not found.');
    header('Location: ' . APP_URL . '/courses');
    exit;
}

// 2. Ensure User has Purchased / Enrolled (or is Admin; free courses auto-enroll)
$enrollStmt = $db->prepare("SELECT * FROM course_enrollments WHERE user_id = :uid AND course_id = :cid LIMIT 1");
$enrollStmt->execute([':uid' => $userId, ':cid' => $courseId]);
$enrollment = $enrollStmt->fetch();

$coursePrice = (float)($course['price'] ?? 0);
if (!$enrollment) {
    if ($coursePrice > 0 && !is_admin()) {
        set_flash('warning', 'Please complete UPI checkout to unlock "' . e($course['title']) . '".');
        header('Location: ' . APP_URL . '/checkout?course_id=' . $courseId);
        exit;
    }
    $ins = $db->prepare("INSERT INTO course_enrollments (user_id, course_id, progress_percentage, enrolled_at) VALUES (:uid, :cid, 0, NOW())");
    $ins->execute([':uid' => $userId, ':cid' => $courseId]);
    $progressPercentage = 0.0;
} else {
    $progressPercentage = (float)$enrollment['progress_percentage'];
}

// 3. Fetch All Modules and Lectures
$modulesStmt = $db->prepare("SELECT * FROM course_modules WHERE course_id = :cid ORDER BY order_index ASC");
$modulesStmt->execute([':cid' => $courseId]);
$modules = $modulesStmt->fetchAll();

$allLecturesStmt = $db->prepare("SELECT * FROM course_lectures WHERE course_id = :cid AND approval_status = 'approved' ORDER BY order_index ASC");
$allLecturesStmt->execute([':cid' => $courseId]);
$allLectures = $allLecturesStmt->fetchAll();

if (empty($allLectures)) {
    set_flash('warning', 'No admin-approved lectures are available in this course yet.');
    header('Location: ' . APP_URL . '/course-detail?id=' . $courseId);
    exit;
}

// 4. Select current lecture (or default to specified or first or last accessed)
$currentLecture = null;
if ($lectureId > 0) {
    foreach ($allLectures as $lec) {
        if ((int)$lec['id'] === $lectureId) {
            $currentLecture = $lec;
            break;
        }
    }
}

if (!$currentLecture) {
    $currentLecture = $allLectures[0];
    $lectureId = (int)$currentLecture['id'];
}

// Update last accessed lecture in enrollment
$updLast = $db->prepare("UPDATE course_enrollments SET last_lecture_id = :lid, last_accessed_at = NOW() WHERE user_id = :uid AND course_id = :cid");
$updLast->execute([':lid' => $lectureId, ':uid' => $userId, ':cid' => $courseId]);

// 5. Determine Current Index, Module, Previous and Next Lectures
$prevLecture = null;
$nextLecture = null;
$currentLectureIndex = 1;
$lecCount = count($allLectures);
for ($i = 0; $i < $lecCount; $i++) {
    if ((int)$allLectures[$i]['id'] === $lectureId) {
        $currentLectureIndex = $i + 1;
        if ($i > 0) $prevLecture = $allLectures[$i - 1];
        if ($i < $lecCount - 1) $nextLecture = $allLectures[$i + 1];
        break;
    }
}

$currentModule = null;
foreach ($modules as $mod) {
    if ((int)$mod['id'] === (int)$currentLecture['module_id']) {
        $currentModule = $mod;
        break;
    }
}
$currentModuleName = $currentModule['title'] ?? ('Module ' . ceil($currentLectureIndex / 3));

// 6. Fetch Completed Lecture IDs for user
$progStmt = $db->prepare("SELECT lecture_id FROM lecture_progress WHERE user_id = :uid AND course_id = :cid AND is_completed = 1");
$progStmt->execute([':uid' => $userId, ':cid' => $courseId]);
$completedLectureIds = $progStmt->fetchAll(PDO::FETCH_COLUMN);

$isCurrentCompleted = in_array($lectureId, $completedLectureIds);

// 7. Get Rich Lecture Metadata (objectives, commands, code, resources, faqs)
$lectureData = get_lecture_rich_content($currentLecture, $course, $currentModule);

// Extract clean YouTube ID
$youtubeId = extract_youtube_id($currentLecture['youtube_video_id']);

$pageTitle = $currentLecture['title'] . ' | ' . $course['title'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="container-fluid py-4 px-lg-5">
    <!-- Breadcrumb & Quick Exit -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/courses" class="text-decoration-none">Courses</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/course-detail?id=<?= $course['id'] ?>" class="text-decoration-none"><?= e($course['title']) ?></a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 280px;" aria-current="page"><?= e($currentLecture['title']) ?></li>
            </ol>
        </nav>
        <a href="<?= APP_URL ?>/user/my-courses" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 fw-semibold">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to My Courses</span>
        </a>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Main Video & Lecture Center -->
        <div class="col-lg-8">
            <!-- 16:9 YouTube Video Embed -->
            <div class="video-player-container mb-4 shadow">
                <iframe 
                    id="youtube-player"
                    src="https://www.youtube.com/embed/<?= e($youtubeId) ?>?enablejsapi=1&rel=0&modestbranding=1" 
                    title="<?= e($currentLecture['title']) ?>" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    allowfullscreen>
                </iframe>
            </div>

            <!-- Lecture Actions & Rich Learning Console -->
            <div class="custom-card card-static p-4 mb-4" style="height: auto;">
                <!-- Meta Strip -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="card-tag tag-blue"><?= e($course['category_name']) ?></span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 fw-semibold">
                            <i class="fa-solid fa-layer-group me-1"></i> <?= e($currentModuleName) ?>
                        </span>
                        <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1.5 fw-semibold">
                            <i class="fa-solid fa-graduation-cap me-1"></i> Lecture <?= $currentLectureIndex ?> of <?= $lecCount ?>
                        </span>
                        <span class="badge bg-light text-dark border px-2.5 py-1.5">
                            <i class="fa-regular fa-clock me-1 text-primary"></i> <?= (int)$currentLecture['duration_minutes'] ?> mins
                        </span>
                    </div>

                    <div class="d-flex align-items-center">
                        <span id="current-lecture-status-badge" class="badge <?= $isCurrentCompleted ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' ?> px-2.5 py-1.5 fw-semibold">
                            <i class="fa-solid <?= $isCurrentCompleted ? 'fa-circle-check text-success' : 'fa-hourglass-half' ?> me-1"></i>
                            <span class="status-label"><?= $isCurrentCompleted ? 'Completed' : 'In Progress' ?></span>
                        </span>
                    </div>
                </div>

                <!-- Lecture Title & Unified Action Controls Bar -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                    <div>
                        <h1 class="fs-4 fw-bold text-dark mb-1"><?= e($currentLecture['title']) ?></h1>
                        <p class="text-muted small mb-0"><i class="fa-solid fa-chalkboard-user me-1 text-primary"></i> Instructor: <?= e($course['instructor_name'] ?? 'Mukesh Sahu') ?> &bull; <?= e($course['skill_level'] ?? 'All Levels') ?></p>
                    </div>

                    <!-- Balanced Navigation & Completion Controls -->
                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <?php if ($prevLecture): ?>
                            <a href="<?= APP_URL ?>/watch?course_id=<?= $courseId ?>&lecture_id=<?= $prevLecture['id'] ?>" class="btn btn-outline-secondary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5 fw-semibold" title="Previous Lecture">
                                <i class="fa-solid fa-chevron-left small"></i>
                                <span>Previous</span>
                            </a>
                        <?php else: ?>
                            <button class="btn btn-outline-secondary btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5 fw-semibold opacity-50" disabled>
                                <i class="fa-solid fa-chevron-left small"></i>
                                <span>Previous</span>
                            </button>
                        <?php endif; ?>

                        <!-- Mark as Completed Button -->
                        <button class="btn <?= $isCurrentCompleted ? 'btn-success' : 'btn-outline-success' ?> btn-toggle-progress btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5 fw-semibold flex-shrink-0" 
                                data-course-id="<?= $courseId ?>" 
                                data-lecture-id="<?= $lectureId ?>" 
                                data-csrf="<?= csrf_token() ?>"
                                title="Toggle lecture completion state">
                            <i class="fa-solid <?= $isCurrentCompleted ? 'fa-check-double' : 'fa-circle-check' ?>"></i>
                            <span class="btn-label"><?= $isCurrentCompleted ? 'Completed' : 'Mark as Completed' ?></span>
                        </button>

                        <?php if ($nextLecture): ?>
                            <a href="<?= APP_URL ?>/watch?course_id=<?= $courseId ?>&lecture_id=<?= $nextLecture['id'] ?>" class="btn btn-primary-custom btn-sm px-3 py-2 d-inline-flex align-items-center gap-1.5 fw-semibold" title="Next Lecture">
                                <span>Next</span>
                                <i class="fa-solid fa-chevron-right small"></i>
                            </a>
                        <?php else: ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-trophy me-1 text-warning"></i> Course Complete!
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Modern Interactive Tabs -->
                <ul class="nav nav-pills lecture-nav-pills mb-4 pb-3 gap-2" id="lectureTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active d-flex align-items-center gap-2" id="overview-tab" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button" role="tab" aria-controls="tab-overview" aria-selected="true">
                            <i class="fa-solid fa-book-open"></i>
                            <span>Overview & Notes</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-flex align-items-center gap-2" id="code-tab" data-bs-toggle="tab" data-bs-target="#tab-code" type="button" role="tab" aria-controls="tab-code" aria-selected="false">
                            <i class="fa-solid fa-code"></i>
                            <span>Code & Commands</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-flex align-items-center gap-2" id="resources-tab" data-bs-toggle="tab" data-bs-target="#tab-resources" type="button" role="tab" aria-controls="tab-resources" aria-selected="false">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Resources & Links</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-flex align-items-center gap-2" id="help-tab" data-bs-toggle="tab" data-bs-target="#tab-help" type="button" role="tab" aria-controls="tab-help" aria-selected="false">
                            <i class="fa-solid fa-comments"></i>
                            <span>Discussion & Help</span>
                        </button>
                    </li>
                </ul>

                <!-- Tab Panes Content -->
                <div class="tab-content" id="lectureTabContent">
                    <!-- Tab 1: Overview & Notes -->
                    <div class="tab-pane fade show active" id="tab-overview" role="tabpanel" aria-labelledby="overview-tab">
                        <!-- Summary Highlight Box -->
                        <div class="p-3.5 p-md-4 mb-4 rounded-3 bg-light border-start border-4 border-primary">
                            <h5 class="fs-6 fw-bold text-dark mb-2">
                                <i class="fa-solid fa-lightbulb text-primary me-2"></i> Lecture Overview & Summary
                            </h5>
                            <div class="text-secondary small" style="line-height: 1.8;">
                                <?= nl2br(e($lectureData['summary'])) ?>
                            </div>
                        </div>

                        <!-- Learning Objectives Grid -->
                        <h5 class="fs-6 fw-bold text-dark mb-3">
                            <i class="fa-solid fa-list-check text-success me-2"></i> What You'll Master in this Lecture
                        </h5>
                        <div class="row g-3 mb-4">
                            <?php foreach ($lectureData['objectives'] as $idx => $objective): ?>
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border bg-white h-100 d-flex align-items-start gap-3 hover-elevate">
                                        <div class="flex-shrink-0 bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                            <i class="fa-solid fa-check small"></i>
                                        </div>
                                        <div>
                                            <span class="fw-semibold text-dark small d-block mb-1">Key Takeaway #<?= $idx + 1 ?></span>
                                            <span class="text-secondary small" style="line-height: 1.5;"><?= e($objective) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Key Topics & Tags -->
                        <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top">
                            <span class="small fw-bold text-muted text-uppercase me-1"><i class="fa-solid fa-tags me-1"></i> Key Topics:</span>
                            <?php foreach ($lectureData['tags'] as $tag): ?>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 small fw-semibold">
                                    #<?= e($tag) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Tab 2: Code & Commands -->
                    <div class="tab-pane fade" id="tab-code" role="tabpanel" aria-labelledby="code-tab">
                        <!-- Terminal Commands -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fs-6 fw-bold text-dark mb-0">
                                    <i class="fa-solid fa-terminal text-primary me-2"></i> Quick Terminal Commands
                                </h5>
                                <span class="badge bg-light text-muted border small">Click icon to copy</span>
                            </div>
                            <p class="small text-muted mb-3">Run these commands in your project terminal to verify and execute your code.</p>
                            
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($lectureData['commands'] as $cmd): ?>
                                    <div class="command-box d-flex justify-content-between align-items-center p-2.5 px-3 rounded-3 font-monospace small">
                                        <div class="d-flex align-items-center gap-2 text-truncate pe-2">
                                            <span class="text-success user-select-none fw-bold">$</span>
                                            <span class="text-light text-truncate"><?= e($cmd) ?></span>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 flex-shrink-0" onclick="copyToClipboard('<?= addslashes(e($cmd)) ?>', this)" title="Copy command">
                                            <i class="fa-regular fa-copy"></i>
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Starter / Reference Code Snippet -->
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fs-6 fw-bold text-dark mb-0">
                                    <i class="fa-solid fa-code text-success me-2"></i> Starter & Reference Code
                                </h5>
                            </div>

                            <div class="code-window border shadow-sm">
                                <div class="code-window-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="window-dot dot-red"></span>
                                        <span class="window-dot dot-yellow"></span>
                                        <span class="window-dot dot-green"></span>
                                        <span class="text-secondary small font-monospace ms-2"><?= e($lectureData['code_filename']) ?></span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-light py-1 px-2.5 font-monospace small" onclick="copyCodeBlock('code-snippet-<?= $lectureId ?>', this)">
                                        <i class="fa-regular fa-copy me-1"></i> <span class="copy-label">Copy Code</span>
                                    </button>
                                </div>
                                <pre class="bg-dark text-light p-3 mb-0 font-monospace small overflow-auto" id="code-snippet-<?= $lectureId ?>" style="max-height: 420px; font-size: 0.85rem; line-height: 1.6;"><code><?= e($lectureData['code']) ?></code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: Resources & Links -->
                    <div class="tab-pane fade" id="tab-resources" role="tabpanel" aria-labelledby="resources-tab">
                        <h5 class="fs-6 fw-bold text-dark mb-2">
                            <i class="fa-solid fa-link text-primary me-2"></i> Curated Documentation & Useful References
                        </h5>
                        <p class="small text-muted mb-4">Hand-picked official documentation guides, community repositories, and architecture resources for this lecture.</p>

                        <div class="row g-3">
                            <?php foreach ($lectureData['resources'] as $res): ?>
                                <div class="col-md-6">
                                    <a href="<?= e($res['url']) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                        <div class="p-3 rounded-3 bg-white h-100 resource-card hover-elevate">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="bg-primary-subtle text-primary rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                        <i class="<?= e($res['icon']) ?>"></i>
                                                    </div>
                                                    <h6 class="fs-6 fw-bold text-dark mb-0"><?= e($res['title']) ?></h6>
                                                </div>
                                                <i class="fa-solid fa-arrow-up-right-from-square text-muted small"></i>
                                            </div>
                                            <p class="text-secondary small mb-0" style="line-height: 1.5;"><?= e($res['description']) ?></p>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Tab 4: Discussion & Instructor Help -->
                    <div class="tab-pane fade" id="tab-help" role="tabpanel" aria-labelledby="help-tab">
                        <!-- Instructor Profile Card -->
                        <div class="p-3.5 mb-4 rounded-3 border bg-light d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                            <img src="<?= ASSETS_URL ?>/images/profile-mukesh.jpg?v=<?= APP_VERSION ?>" alt="Mukesh Sahu" class="rounded-circle border border-2 border-primary flex-shrink-0" style="width: 68px; height: 68px; object-fit: cover; object-position: center top;">
                            <div class="flex-grow-1">
                                <h6 class="fs-6 fw-bold text-dark mb-1">Mukesh Sahu</h6>
                                <p class="text-muted small mb-2">Software Engineer & Full Stack Mentor &bull; Lead Instructor</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= APP_URL ?>/contact" class="btn btn-sm btn-primary-custom py-1 px-3">
                                        <i class="fa-solid fa-envelope me-1"></i> Ask a Question
                                    </a>
                                    <a href="<?= e(get_setting('social_youtube', 'https://www.youtube.com/@engineermukeshsahu')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger py-1 px-2.5">
                                        <i class="fa-brands fa-youtube text-danger"></i> YouTube
                                    </a>
                                    <a href="<?= e(get_setting('social_linkedin', 'https://www.linkedin.com/in/mukesh-sahu-48309a163/')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary py-1 px-2.5">
                                        <i class="fa-brands fa-linkedin text-primary"></i> LinkedIn
                                    </a>
                                    <a href="<?= e(get_setting('social_github', 'https://github.com/mukesh2sahu')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary py-1 px-2.5">
                                        <i class="fa-brands fa-github text-dark"></i> GitHub
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Common FAQs for this lecture -->
                        <?php if (!empty($lectureData['faqs'])): ?>
                            <h5 class="fs-6 fw-bold text-dark mb-3">
                                <i class="fa-solid fa-circle-question text-info me-2"></i> Frequently Asked Questions
                            </h5>
                            <div class="accordion mb-2" id="faqAccordion">
                                <?php foreach ($lectureData['faqs'] as $fIdx => $faq): ?>
                                    <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                                        <h2 class="accordion-header" id="faqHead<?= $fIdx ?>">
                                            <button class="accordion-button <?= $fIdx === 0 ? '' : 'collapsed' ?> py-2.5 px-3 bg-light small fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $fIdx ?>" aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
                                                <?= e($faq['q']) ?>
                                            </button>
                                        </h2>
                                        <div id="faqCollapse<?= $fIdx ?>" class="accordion-collapse collapse <?= $fIdx === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body p-3 text-secondary small" style="line-height: 1.7;">
                                                <?= e($faq['a']) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar / Course Playlist & Progress -->
        <div class="col-lg-4">
            <div class="custom-card card-static p-4" style="height: auto;">
                <!-- Progress Header -->
                <div class="mb-4 pb-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fs-6 fw-bold text-dark mb-0">Course Progress</h5>
                        <span class="badge bg-primary fs-6" id="course-progress-text"><?= round($progressPercentage) ?>%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div id="course-progress-bar" class="progress-bar bg-success" role="progressbar" style="width: <?= $progressPercentage ?>%;" aria-valuenow="<?= $progressPercentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="small text-muted mt-2 d-flex justify-content-between">
                        <span><?= count($completedLectureIds) ?> of <?= $lecCount ?> lectures completed</span>
                        <span class="fw-semibold text-primary"><?= (int)$course['duration'] ?> hrs total</span>
                    </div>
                </div>

                <!-- Course Modules & Lectures Playlist -->
                <h6 class="text-muted text-uppercase fw-bold small mb-3">Course Lectures</h6>
                <div class="accordion" id="watchAccordion">
                    <?php 
                    $currModuleIndex = 1;
                    foreach ($modules as $mIdx => $mod): 
                        // Lectures in this module
                        $modLecs = array_filter($allLectures, function ($l) use ($mod) {
                            return (int)$l['module_id'] === (int)$mod['id'];
                        });
                        if (empty($modLecs)) continue;
                        $isOpen = false;
                        foreach ($modLecs as $ml) {
                            if ((int)$ml['id'] === $lectureId) {
                                $isOpen = true;
                                break;
                            }
                        }
                    ?>
                        <div class="accordion-item border mb-2 rounded-3 overflow-hidden">
                            <h2 class="accordion-header" id="watchHeading<?= $mod['id'] ?>">
                                <button class="accordion-button <?= $isOpen ? '' : 'collapsed' ?> fw-semibold py-2 px-3 bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#watchCollapse<?= $mod['id'] ?>" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                                    <span class="small text-truncate"><?= e($mod['title']) ?></span>
                                </button>
                            </h2>
                            <div id="watchCollapse<?= $mod['id'] ?>" class="accordion-collapse collapse <?= $isOpen ? 'show' : '' ?>" data-bs-parent="#watchAccordion">
                                <div class="accordion-body p-0">
                                    <div class="list-group list-group-flush lecture-list-group">
                                        <?php foreach ($modLecs as $lec): 
                                            $isThisLecActive = (int)$lec['id'] === $lectureId;
                                            $isThisLecDone = in_array((int)$lec['id'], $completedLectureIds);
                                        ?>
                                            <a href="<?= APP_URL ?>/watch?course_id=<?= $courseId ?>&lecture_id=<?= $lec['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3 <?= $isThisLecActive ? 'active-lecture' : '' ?>">
                                                <div class="d-flex align-items-center text-truncate pe-2">
                                                    <i id="lecture-icon-<?= $lec['id'] ?>" class="<?= $isThisLecDone ? 'fa-solid fa-circle-check text-success' : ($isThisLecActive ? 'fa-solid fa-play text-primary' : 'fa-regular fa-circle-play text-muted') ?> me-2"></i>
                                                    <span class="small text-truncate"><?= e($lec['title']) ?></span>
                                                </div>
                                                <span class="badge bg-light text-secondary border small flex-shrink-0"><?= (int)$lec['duration_minutes'] ?>m</span>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Playlist link if present -->
                <?php if (!empty($course['playlist_url'])): ?>
                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="<?= e($course['playlist_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fa-brands fa-youtube me-1"></i> Open YouTube Playlist
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text, btnElement) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function() {
            showCopyFeedback(btnElement);
        }).catch(function() {
            fallbackCopy(text, btnElement);
        });
    } else {
        fallbackCopy(text, btnElement);
    }
}

function fallbackCopy(text, btnElement) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.focus();
    ta.select();
    try {
        document.execCommand('copy');
        showCopyFeedback(btnElement);
    } catch (e) {
        console.error('Fallback copy failed', e);
    }
    document.body.removeChild(ta);
}

function showCopyFeedback(btnElement) {
    var origHtml = btnElement.innerHTML;
    btnElement.innerHTML = '<i class="fa-solid fa-check text-success"></i>';
    btnElement.classList.add('border-success');
    setTimeout(function() {
        btnElement.innerHTML = origHtml;
        btnElement.classList.remove('border-success');
    }, 1800);
    if (typeof showToast === 'function') {
        showToast('Copied to clipboard!', 'success');
    }
}

function copyCodeBlock(elementId, btnElement) {
    var codeEl = document.getElementById(elementId);
    if (!codeEl) return;
    var text = codeEl.innerText || codeEl.textContent;
    copyToClipboard(text, btnElement);
    var label = btnElement.querySelector('.copy-label');
    if (label) {
        label.textContent = 'Copied!';
        setTimeout(function() {
            label.textContent = 'Copy Code';
        }, 1800);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.querySelector('.btn-toggle-progress');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            setTimeout(function() {
                var statusBadge = document.getElementById('current-lecture-status-badge');
                if (statusBadge) {
                    var isDone = toggleBtn.classList.contains('btn-success');
                    if (isDone) {
                        statusBadge.className = 'badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-semibold';
                        statusBadge.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> <span class="status-label">Completed</span>';
                    } else {
                        statusBadge.className = 'badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 fw-semibold';
                        statusBadge.innerHTML = '<i class="fa-solid fa-hourglass-half me-1"></i> <span class="status-label">In Progress</span>';
                    }
                }
            }, 300);
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
