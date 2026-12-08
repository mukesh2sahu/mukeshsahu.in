<?php
/**
 * Course Checkout Page (UPI QR Code Payment)
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth-check.php';

require_login();

$courseId = (int)($_GET['course_id'] ?? ($_POST['course_id'] ?? 0));
$userId = current_user_id();
$db = get_db();

if ($courseId <= 0) {
    set_flash('danger', 'Please select a valid course to checkout.');
    header('Location: ' . APP_URL . '/courses');
    exit;
}

// 1. Fetch Course & Approved Lecture Count
$courseStmt = $db->prepare("
    SELECT c.*, cat.name AS category_name,
           (SELECT COUNT(*) FROM course_lectures cl WHERE cl.course_id = c.id AND cl.approval_status = 'approved') AS approved_lectures_count,
           (SELECT cl.id FROM course_lectures cl WHERE cl.course_id = c.id AND cl.approval_status = 'approved' ORDER BY cl.order_index ASC LIMIT 1) AS first_lecture_id
    FROM courses c
    JOIN course_categories cat ON c.category_id = cat.id
    WHERE c.id = :id AND c.status = 'published'
    LIMIT 1
");
$courseStmt->execute([':id' => $courseId]);
$course = $courseStmt->fetch();

if (!$course) {
    set_flash('danger', 'Course not found or unavailable.');
    header('Location: ' . APP_URL . '/courses');
    exit;
}

// 2. Check if already enrolled
$enrollChk = $db->prepare("SELECT id, last_lecture_id FROM course_enrollments WHERE user_id = :uid AND course_id = :cid LIMIT 1");
$enrollChk->execute([':uid' => $userId, ':cid' => $courseId]);
$existingEnrollment = $enrollChk->fetch();

if ($existingEnrollment) {
    $targetLec = $existingEnrollment['last_lecture_id'] ?: $course['first_lecture_id'];
    set_flash('info', 'You already own this course! Resuming your learning.');
    if ($targetLec) {
        header('Location: ' . APP_URL . '/watch?course_id=' . $courseId . '&lecture_id=' . $targetLec);
    } else {
        header('Location: ' . APP_URL . '/course-detail?id=' . $courseId);
    }
    exit;
}

// 3. Free course fast-track
$coursePrice = (float)($course['price'] ?? 499.00);
if ($coursePrice <= 0) {
    header('Location: ' . APP_URL . '/modules/courses/enroll?id=' . $courseId);
    exit;
}

$upiId = get_setting('payment_upi_id', 'mukesh2sahu786@okicici');
$payeeName = get_setting('payment_payee_name', 'Mukesh Sahu');
$upiDeepLink = 'upi://pay?' . http_build_query([
    'pa' => $upiId,
    'pn' => $payeeName,
    'am' => number_format($coursePrice, 2, '.', ''),
    'cu' => 'INR',
    'tn' => 'Course #' . $courseId . ' - ' . truncate_text($course['title'], 35),
]);

$errors = [];
$utrNumber = '';
$payerUpi = '';

// 4. Process Payment Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Security verification failed. Please refresh and try again.';
    }

    $utrNumber = strtoupper(trim((string)($_POST['utr_number'] ?? '')));
    $payerUpi = trim((string)($_POST['payer_upi'] ?? ''));

    if (!preg_match('/^[A-Z0-9]{8,40}$/', $utrNumber)) {
        $errors[] = 'Please enter a valid UPI Transaction ID / UTR Number (8-40 alphanumeric characters, e.g. 432198765432).';
    } else {
        // Prevent UTR reuse across orders
        $dupStmt = $db->prepare("SELECT id FROM course_orders WHERE utr_number = :utr LIMIT 1");
        $dupStmt->execute([':utr' => $utrNumber]);
        if ($dupStmt->fetch()) {
            $errors[] = 'This UPI Transaction ID / UTR has already been submitted for another order.';
        }
    }

    $screenshotFile = null;
    if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_image_file($_FILES['payment_screenshot'], 'payments');
        if ($upload['success']) {
            $screenshotFile = $upload['filename'];
        } else {
            $errors[] = $upload['error'];
        }
    }

    if (empty($errors)) {
        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        try {
            $db->beginTransaction();

            $insOrder = $db->prepare("
                INSERT INTO course_orders (order_number, user_id, course_id, amount, upi_id, utr_number, payer_upi, payment_screenshot, payment_status, created_at)
                VALUES (:ord, :uid, :cid, :amt, :upi, :utr, :payer, :shot, 'pending', NOW())
            ");
            $insOrder->execute([
                ':ord'   => $orderNumber,
                ':uid'   => $userId,
                ':cid'   => $courseId,
                ':amt'   => $coursePrice,
                ':upi'   => $upiId,
                ':utr'   => $utrNumber,
                ':payer' => $payerUpi ?: null,
                ':shot'  => $screenshotFile,
            ]);

            $insEnroll = $db->prepare("
                INSERT INTO course_enrollments (user_id, course_id, progress_percentage, last_lecture_id, enrolled_at)
                VALUES (:uid, :cid, 0, :lid, NOW())
                ON DUPLICATE KEY UPDATE last_accessed_at = NOW()
            ");
            $insEnroll->execute([
                ':uid' => $userId,
                ':cid' => $courseId,
                ':lid' => $course['first_lecture_id'] ?: null,
            ]);

            $db->commit();

            set_flash('success', "Course purchased successfully! Order #{$orderNumber} confirmed (UTR: {$utrNumber}). Enjoy learning!");
            if (!empty($course['first_lecture_id'])) {
                header('Location: ' . APP_URL . '/watch?course_id=' . $courseId . '&lecture_id=' . (int)$course['first_lecture_id']);
            } else {
                header('Location: ' . APP_URL . '/course-detail?id=' . $courseId);
            }
            exit;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $errors[] = 'Could not complete checkout. Please try again.';
        }
    }
}

$pageTitle = 'Checkout – ' . $course['title'];
$metaDesc = 'Complete UPI QR payment to buy ' . $course['title'] . ' on MukeshSahu.';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-4">
    <!-- Breadcrumb -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/index">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/courses">Courses</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/course-detail?id=<?= $course['id'] ?>"><?= e($course['title']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </nav>
        <a href="<?= APP_URL ?>/course-detail?id=<?= $course['id'] ?>" class="btn btn-sm btn-outline-secondary fw-semibold">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Course
        </a>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Left Column: Scan QR Code Card -->
        <div class="col-lg-5">
            <div class="custom-card card-static p-4 text-center" style="height: auto;">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold mb-3 mx-auto">
                    <i class="fa-solid fa-qrcode me-1"></i> Step 1: Scan &amp; Pay via UPI
                </span>

                <h2 class="fs-5 fw-bold text-dark mb-1">Pay <?= e(format_course_price($coursePrice)) ?> via Any UPI App</h2>
                <p class="small text-muted mb-3">Scan the QR code below using Google Pay, PhonePe, Paytm, or BHIM UPI.</p>

                <!-- Uploaded QR Image Frame -->
                <div class="p-3 bg-light border rounded-4 d-inline-block mx-auto mb-3 shadow-sm" style="max-width: 310px;">
                    <img src="<?= ASSETS_URL ?>/images/upi-qr-mukesh.jpg?v=<?= APP_VERSION ?>" alt="UPI QR Code - <?= e($payeeName) ?>" class="img-fluid rounded-3" style="max-height: 360px; object-fit: contain;">
                </div>

                <!-- Copyable UPI ID Strip -->
                <div class="p-2.5 px-3 bg-light border rounded-3 d-flex align-items-center justify-content-between gap-2 mb-3 mx-auto" style="max-width: 340px;">
                    <div class="text-start text-truncate">
                        <div class="text-muted" style="font-size: 0.72rem;">Merchant UPI ID</div>
                        <code class="fw-bold text-dark small" id="checkout-upi-id"><?= e($upiId) ?></code>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary flex-shrink-0" onclick="copyUpiId(this)">
                        <i class="fa-regular fa-copy me-1"></i> Copy
                    </button>
                </div>

                <!-- Mobile Deep Link -->
                <div class="d-grid gap-2 mx-auto mb-3" style="max-width: 340px;">
                    <a href="<?= e($upiDeepLink) ?>" class="btn btn-outline-dark btn-sm py-2 fw-semibold">
                        <i class="fa-solid fa-mobile-screen-button me-1 text-primary"></i> Open UPI App Directly (Mobile)
                    </a>
                </div>

                <div class="small text-muted pt-2 border-top d-flex flex-wrap justify-content-center gap-3">
                    <span><i class="fa-solid fa-shield-halved text-success me-1"></i> Instant Access</span>
                    <span><i class="fa-solid fa-indian-rupee-sign text-primary me-1"></i> Zero Convenience Fee</span>
                </div>
            </div>
        </div>

        <!-- Right Column: Course Summary & UTR Submission Form -->
        <div class="col-lg-7">
            <div class="custom-card card-static p-4 p-md-5" style="height: auto;">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-bold mb-3 align-self-start">
                    <i class="fa-solid fa-bag-shopping me-1"></i> Step 2: Confirm Purchase
                </span>

                <!-- Course Summary Box -->
                <div class="p-3 rounded-3 bg-light border mb-4 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <img src="<?= e(get_course_thumbnail_url($course['thumbnail'] ?? null)) ?>" alt="<?= e($course['title']) ?>" class="rounded-3 border flex-shrink-0" style="width: 120px; height: 72px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <span class="card-tag tag-blue mb-1"><?= e($course['category_name']) ?></span>
                        <h4 class="fs-6 fw-bold text-dark mb-1"><?= e($course['title']) ?></h4>
                        <div class="small text-muted">
                            Instructor: <strong><?= e($course['instructor_name']) ?></strong> &bull; <?= (int)$course['approved_lectures_count'] ?> Lectures &bull; <?= e($course['duration']) ?>
                        </div>
                    </div>
                    <div class="text-sm-end flex-shrink-0">
                        <div class="small text-muted">Total Payable</div>
                        <div class="fs-4 fw-bold text-primary"><?= e(format_course_price($coursePrice)) ?></div>
                    </div>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        <ul class="mb-0 ps-3 small">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= APP_URL ?>/checkout?course_id=<?= $courseId ?>" enctype="multipart/form-data" novalidate>
                    <?= csrf_field(); ?>
                    <input type="hidden" name="course_id" value="<?= $courseId ?>">

                    <div class="mb-3">
                        <label for="utr_number" class="form-label fw-semibold small">
                            UPI Transaction ID / UTR Number <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-primary"><i class="fa-solid fa-receipt"></i></span>
                            <input type="text" class="form-control text-uppercase font-monospace" id="utr_number" name="utr_number" value="<?= e($utrNumber) ?>" placeholder="e.g. 432198765432" minlength="8" maxlength="40" required>
                        </div>
                        <div class="form-text small">Find the 12-digit UTR / UPI Ref ID in your Google Pay, PhonePe, or Paytm payment receipt.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="payer_upi" class="form-label fw-semibold small">Your UPI ID / Phone (Optional)</label>
                            <input type="text" class="form-control" id="payer_upi" name="payer_upi" value="<?= e($payerUpi) ?>" placeholder="e.g. name@okaxis or 98XXXXXXXX">
                        </div>

                        <div class="col-md-6">
                            <label for="payment_screenshot" class="form-label fw-semibold small">Payment Screenshot (Optional)</label>
                            <input type="file" class="form-control" id="payment_screenshot" name="payment_screenshot" accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="p-3 rounded-3 bg-light border mb-4 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Course Fee (Lifetime Access)</span>
                            <span class="fw-semibold text-dark"><?= e(format_course_price($coursePrice)) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Platform / Gateway Charges</span>
                            <span class="text-success fw-semibold">₹0 (Direct UPI)</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top fw-bold fs-6 text-dark">
                            <span>Total Amount Paid</span>
                            <span class="text-primary"><?= e(format_course_price($coursePrice)) ?></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom btn-lg w-100 justify-content-center shadow-sm">
                        <i class="fa-solid fa-lock-open me-2"></i> Verify Payment &amp; Buy Course (<?= e(format_course_price($coursePrice)) ?>)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function copyUpiId(btn) {
    var upi = document.getElementById('checkout-upi-id').textContent.trim();
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(upi);
    } else {
        var ta = document.createElement('textarea');
        ta.value = upi;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
    }
    var orig = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Copied';
    setTimeout(function () { btn.innerHTML = orig; }, 1800);
    if (typeof showToast === 'function') {
        showToast('UPI ID copied: ' + upi, 'success');
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
