<?php
/**
 * Admin Panel Sidebar Component
 * MukeshSahu Platform
 */

declare(strict_types=1);

$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$ytPendingBadge = 0;
$ordersPendingBadge = 0;
try {
    $ytPendingBadge = (int)get_db()->query("SELECT COUNT(*) FROM youtube_videos WHERE approval_status = 'pending'")->fetchColumn();
    $ordersPendingBadge = (int)get_db()->query("SELECT COUNT(*) FROM course_orders WHERE payment_status = 'pending'")->fetchColumn();
} catch (Throwable $e) {
    $ytPendingBadge = 0;
    $ordersPendingBadge = 0;
}
?>
<aside class="admin-sidebar collapse d-md-block" id="adminSidebarMenu" style="width: 260px; flex-shrink: 0;">
    <div class="px-3 pb-3 mb-3 border-bottom border-secondary border-opacity-25">
        <a class="navbar-brand navbar-brand-logo text-white" href="<?= ADMIN_URL ?>/dashboard">
            <span class="brand-badge">MS</span>
            <span class="brand-name text-white fs-5">Admin Panel</span>
        </a>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= $currentScript === 'dashboard.php' ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/dashboard">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/users/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/users/index">
                <i class="fa-solid fa-users"></i> Users Management
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/jobs/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/jobs/index">
                <i class="fa-solid fa-briefcase"></i> IT Jobs Portal
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= (str_contains($currentUri, '/courses/') && $currentScript !== 'enrollments.php' && $currentScript !== 'orders.php') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/courses/index">
                <i class="fa-solid fa-graduation-cap"></i> Courses & Videos
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= $currentScript === 'enrollments.php' ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/courses/enrollments">
                <i class="fa-solid fa-user-graduate"></i> Course Enrollments
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= $currentScript === 'orders.php' ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/courses/orders">
                <i class="fa-solid fa-qrcode text-success"></i>
                <span class="flex-grow-1">Course Orders</span>
                <?php if ($ordersPendingBadge > 0): ?>
                    <span class="badge bg-info text-dark rounded-pill" style="font-size: 0.7rem;"><?= $ordersPendingBadge ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/youtube/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/youtube/index">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span class="flex-grow-1">YouTube Approvals</span>
                <?php if ($ytPendingBadge > 0): ?>
                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.7rem;"><?= $ytPendingBadge ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/ai-tools/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/ai-tools/index">
                <i class="fa-solid fa-robot"></i> AI Tools Directory
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/blogs/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/blogs/index">
                <i class="fa-solid fa-newspaper"></i> Tech Blogs
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/contacts/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/contacts/index">
                <i class="fa-solid fa-envelope"></i> Contact Messages
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/reports/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/reports/index">
                <i class="fa-solid fa-chart-line"></i> Analytics & Reports
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link <?= str_contains($currentUri, '/settings/') ? 'active' : '' ?>" href="<?= ADMIN_URL ?>/settings/index">
                <i class="fa-solid fa-gears"></i> Website Settings
            </a>
        </li>

        <li class="nav-item mt-4 pt-3 border-top border-secondary border-opacity-25">
            <a class="nav-link text-danger" href="<?= APP_URL ?>/auth/logout">
                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </a>
        </li>
    </ul>
</aside>
