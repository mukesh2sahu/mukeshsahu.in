<?php
/**
 * Admin Course Orders & UPI QR Payment Verification
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth-check.php';

require_admin();

$db = get_db();
$adminId = current_user_id();

$statusFilter = trim((string)($_REQUEST['status'] ?? 'all'));
if (!in_array($statusFilter, ['all', 'pending', 'verified', 'rejected'], true)) {
    $statusFilter = 'all';
}

$redirectUrl = ADMIN_URL . '/courses/orders' . ($statusFilter !== 'all' ? '?status=' . urlencode($statusFilter) : '');

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';

    if (!verify_csrf_token($token)) {
        set_flash('danger', 'Security token invalid.');
    } elseif ($orderId > 0 && in_array($newStatus, ['verified', 'rejected', 'pending'], true)) {
        $ordStmt = $db->prepare("SELECT * FROM course_orders WHERE id = :id LIMIT 1");
        $ordStmt->execute([':id' => $orderId]);
        $order = $ordStmt->fetch();

        if ($order) {
            $db->beginTransaction();
            $upd = $db->prepare("
                UPDATE course_orders
                SET payment_status = :st,
                    verified_by = :aid,
                    verified_at = NOW()
                WHERE id = :id
            ");
            $upd->execute([
                ':st'  => $newStatus,
                ':aid' => $adminId,
                ':id'  => $orderId,
            ]);

            if ($newStatus === 'rejected') {
                // Revoke course access if payment is rejected
                $delEnroll = $db->prepare("DELETE FROM course_enrollments WHERE user_id = :uid AND course_id = :cid");
                $delEnroll->execute([
                    ':uid' => $order['user_id'],
                    ':cid' => $order['course_id'],
                ]);
            } elseif ($newStatus === 'verified') {
                // Ensure user has active enrollment
                $insEnroll = $db->prepare("
                    INSERT INTO course_enrollments (user_id, course_id, progress_percentage, enrolled_at)
                    VALUES (:uid, :cid, 0, NOW())
                    ON DUPLICATE KEY UPDATE last_accessed_at = NOW()
                ");
                $insEnroll->execute([
                    ':uid' => $order['user_id'],
                    ':cid' => $order['course_id'],
                ]);
            }
            $db->commit();

            log_activity('Course Order Status', 'courses', "Updated order {$order['order_number']} to $newStatus");
            set_flash('success', "Order #{$order['order_number']} marked as " . ucfirst($newStatus) . ".");
        }
    }
    header('Location: ' . $redirectUrl);
    exit;
}

// Fetch Summary Stats
$stats = $db->query("
    SELECT
        COUNT(*) AS total_orders,
        SUM(payment_status = 'pending') AS pending_orders,
        SUM(payment_status = 'verified') AS verified_orders,
        COALESCE(SUM(CASE WHEN payment_status != 'rejected' THEN amount ELSE 0 END), 0) AS total_revenue
    FROM course_orders
")->fetch();

// Fetch Orders
$whereSql = $statusFilter !== 'all' ? 'WHERE o.payment_status = :st' : '';
$stmt = $db->prepare("
    SELECT o.*, u.name AS user_name, u.email AS user_email, c.title AS course_title
    FROM course_orders o
    JOIN users u ON o.user_id = u.id
    JOIN courses c ON o.course_id = c.id
    $whereSql
    ORDER BY o.created_at DESC
");
if ($statusFilter !== 'all') {
    $stmt->execute([':st' => $statusFilter]);
} else {
    $stmt->execute();
}
$orders = $stmt->fetchAll();

$pageTitle = 'Course Orders & UPI Payments';
$pageHeading = 'Course Checkout Orders & UPI Payments';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Order Metrics -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Orders</span>
            <h3 class="fs-3 fw-bold text-dark mb-0"><?= (int)($stats['total_orders'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Pending Audit</span>
            <h3 class="fs-3 fw-bold text-warning mb-0"><?= (int)($stats['pending_orders'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Verified Payments</span>
            <h3 class="fs-3 fw-bold text-success mb-0"><?= (int)($stats['verified_orders'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total UPI Revenue</span>
            <h3 class="fs-3 fw-bold text-primary mb-0"><?= e(format_course_price($stats['total_revenue'] ?? 0)) ?></h3>
        </div>
    </div>
</div>

<div class="custom-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom gap-3">
        <div>
            <h4 class="fs-5 fw-bold text-dark mb-1">UPI QR Checkout Orders</h4>
            <p class="text-muted small mb-0">Verify UTR transaction IDs or revoke access for invalid payments</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= ADMIN_URL ?>/courses/orders?status=all" class="btn btn-sm <?= $statusFilter === 'all' ? 'btn-primary-custom' : 'btn-outline-secondary' ?>">All</a>
            <a href="<?= ADMIN_URL ?>/courses/orders?status=pending" class="btn btn-sm <?= $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-secondary' ?>">Pending</a>
            <a href="<?= ADMIN_URL ?>/courses/orders?status=verified" class="btn btn-sm <?= $statusFilter === 'verified' ? 'btn-success' : 'btn-outline-secondary' ?>">Verified</a>
            <a href="<?= ADMIN_URL ?>/courses/orders?status=rejected" class="btn btn-sm <?= $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-secondary' ?>">Rejected</a>
            <a href="<?= ADMIN_URL ?>/courses/index" class="btn btn-outline-secondary btn-sm">&larr; Back to Courses</a>
        </div>
    </div>

    <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order #</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Amount</th>
                        <th>UTR / UPI Info</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $ord):
                        $st = $ord['payment_status'];
                        $badgeCls = $st === 'verified'
                            ? 'bg-success-subtle text-success border-success-subtle'
                            : ($st === 'rejected'
                                ? 'bg-danger-subtle text-danger border-danger-subtle'
                                : 'bg-warning-subtle text-warning-emphasis border-warning-subtle');
                    ?>
                        <tr>
                            <td class="fw-bold font-monospace small text-dark"><?= e($ord['order_number']) ?></td>
                            <td>
                                <div class="fw-semibold text-dark small"><?= e($ord['user_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= e($ord['user_email']) ?></div>
                            </td>
                            <td class="small fw-semibold text-secondary"><?= e($ord['course_title']) ?></td>
                            <td class="fw-bold text-primary small"><?= e(format_course_price($ord['amount'])) ?></td>
                            <td>
                                <div class="small"><code class="fw-bold"><?= e($ord['utr_number']) ?></code></div>
                                <?php if (!empty($ord['payer_upi'])): ?>
                                    <div class="text-muted" style="font-size: 0.72rem;">From: <?= e($ord['payer_upi']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($ord['payment_screenshot']) && file_exists(APP_ROOT . '/assets/uploads/payments/' . $ord['payment_screenshot'])): ?>
                                    <a href="<?= ASSETS_URL ?>/uploads/payments/<?= e($ord['payment_screenshot']) ?>" target="_blank" class="badge bg-info-subtle text-info border text-decoration-none mt-1">
                                        <i class="fa-regular fa-image me-1"></i> View Receipt
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge border <?= $badgeCls ?>"><?= ucfirst($st) ?></span>
                            </td>
                            <td class="small text-muted"><?= format_date($ord['created_at']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <?php if ($st !== 'verified'): ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                                            <input type="hidden" name="new_status" value="verified">
                                            <button type="submit" class="btn btn-success btn-sm py-1 px-2" title="Verify Payment">
                                                <i class="fa-solid fa-check me-1"></i> Verify
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($st !== 'rejected'): ?>
                                        <form method="POST" action="<?= e($redirectUrl) ?>" class="d-inline" onsubmit="return confirm('Reject this order and revoke student access?');">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                                            <input type="hidden" name="new_status" value="rejected">
                                            <button type="submit" class="btn btn-outline-danger btn-sm py-1 px-2" title="Reject & Revoke Access">
                                                <i class="fa-solid fa-ban"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-receipt fs-1 opacity-50 mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">No Course Orders Yet</h5>
            <p class="small mb-0">When students scan your UPI QR code and buy courses, their orders &amp; UTR IDs appear here.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
