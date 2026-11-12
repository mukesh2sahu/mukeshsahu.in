<?php
/**
 * Admin AI Tools Management - Edit Tool
 * MukeshSahu Platform
 */

declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth-check.php';

// Enforce admin privileges before any processing or redirect
require_admin();

$toolId = (int)($_GET['id'] ?? 0);
$db = get_db();
$errors = [];

$stmt = $db->prepare("SELECT * FROM ai_tools WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $toolId]);
$tool = $stmt->fetch();

if (!$tool) {
    set_flash('danger', 'AI Tool not found.');
    header('Location: ' . ADMIN_URL . '/ai-tools/index.php');
    exit;
}

$categories = $db->query("SELECT * FROM ai_tool_categories WHERE status = 'active' ORDER BY name ASC")->fetchAll();
$currentFeatures = json_decode($tool['features_json'] ?? '[]', true) ?: [];
$featuresRaw = implode("\n", $currentFeatures);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Security token expired. Please try again.';
    }

    $name = trim(preg_replace('/\s+/', ' ', (string)($_POST['name'] ?? '')));
    $categoryId = (int)($_POST['category_id'] ?? $tool['category_id']);
    $officialUrl = trim(preg_replace('/\s+/', '', (string)($_POST['official_url'] ?? '')));
    $pricingType = $_POST['pricing_type'] ?? 'Freemium';
    $userRating = (float)($_POST['user_rating'] ?? 4.5);
    $featuresRaw = trim($_POST['features'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'] ?? 'active';

    if (empty($name)) $errors[] = 'Tool name is required.';
    if (empty($officialUrl) || !filter_var($officialUrl, FILTER_VALIDATE_URL)) {
        $errors[] = 'A valid official website URL is required.';
    }
    if (empty($description)) $errors[] = 'Description is required.';

    $featureList = array_values(array_filter(array_map('trim', explode("\n", $featuresRaw))));
    $featuresJson = json_encode($featureList);

    if (empty($errors)) {
        $upd = $db->prepare("
            UPDATE ai_tools SET 
                category_id = :cat,
                name = :name,
                description = :desc,
                official_url = :url,
                pricing_type = :pricing,
                features_json = :feats,
                user_rating = :rating,
                is_featured = :feat,
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ");
        $upd->execute([
            ':cat'     => $categoryId,
            ':name'    => $name,
            ':desc'    => $description,
            ':url'     => $officialUrl,
            ':pricing' => $pricingType,
            ':feats'   => $featuresJson,
            ':rating'  => $userRating,
            ':feat'    => $isFeatured,
            ':status'  => $status,
            ':id'      => $toolId
        ]);

        log_activity('Edit AI Tool', 'ai_tools', "Updated AI tool '$name' (#$toolId)");
        set_flash('success', "AI tool '$name' updated successfully.");
        header('Location: ' . ADMIN_URL . '/ai-tools/index.php');
        exit;
    }
}

$pageTitle = 'Edit AI Tool';
$pageHeading = 'Edit Artificial Intelligence Tool';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="custom-card p-4 w-100" style="height: auto;">
    <div class="mb-3 pb-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h4 class="fs-5 fw-bold text-dark mb-0">Edit Tool: <?= e($tool['name']) ?></h4>
            <span class="text-muted small">Update platform details, category, rating, features, and official launch link</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= APP_URL ?>/ai-tool-detail.php?id=<?= $tool['id'] ?>" target="_blank" class="btn btn-outline-info btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Page
            </a>
            <a href="<?= ADMIN_URL ?>/ai-tools/index.php" class="btn btn-outline-secondary btn-sm">
                &larr; Back to AI Directory
            </a>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            <ul class="mb-0 ps-3">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= ADMIN_URL ?>/ai-tools/edit.php?id=<?= $tool['id'] ?>" novalidate>
        <?= csrf_field(); ?>

        <div class="row g-3 mb-3">
            <div class="col-lg-6 col-md-6">
                <label for="name" class="form-label fw-semibold small">Tool Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="<?= e($tool['name']) ?>" required>
            </div>
            <div class="col-lg-6 col-md-6">
                <label for="category_id" class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (int)$tool['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-8 col-md-8">
                <label for="official_url" class="form-label fw-semibold small">Official Website URL <span class="text-danger">*</span></label>
                <input type="url" class="form-control" id="official_url" name="official_url" value="<?= e($tool['official_url']) ?>" required>
            </div>
            <div class="col-lg-4 col-md-4">
                <label for="pricing_type" class="form-label fw-semibold small">Pricing Model</label>
                <select class="form-select" id="pricing_type" name="pricing_type">
                    <option value="Freemium" <?= $tool['pricing_type'] === 'Freemium' ? 'selected' : '' ?>>Freemium</option>
                    <option value="Free" <?= $tool['pricing_type'] === 'Free' ? 'selected' : '' ?>>Free</option>
                    <option value="Paid" <?= $tool['pricing_type'] === 'Paid' ? 'selected' : '' ?>>Paid</option>
                </select>
            </div>

            <div class="col-lg-4 col-md-4">
                <label for="user_rating" class="form-label fw-semibold small">Rating (1.0 to 5.0)</label>
                <input type="number" step="0.1" min="1.0" max="5.0" class="form-control" id="user_rating" name="user_rating" value="<?= e((string)$tool['user_rating']) ?>">
            </div>
            <div class="col-lg-4 col-md-4">
                <label for="status" class="form-label fw-semibold small">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="active" <?= $tool['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $tool['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <div class="col-lg-4 col-md-4 d-flex align-items-center pt-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" <?= $tool['is_featured'] ? 'checked' : '' ?>>
                    <label class="form-check-label fw-semibold small" for="is_featured">
                        <i class="fa-solid fa-star text-warning me-1"></i> Feature on Homepage
                    </label>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <label for="features" class="form-label fw-semibold small">Key Features (One feature per line)</label>
                <textarea class="form-control" id="features" name="features" rows="5" placeholder="Feature 1&#10;Feature 2&#10;Feature 3"><?= e($featuresRaw) ?></textarea>
                <div class="form-text small" style="font-size: 0.72rem;">Each line will appear as an interactive checkmark feature badge on the public listing.</div>
            </div>

            <div class="col-lg-6 col-md-12">
                <label for="description" class="form-label fw-semibold small">Description & Capabilities <span class="text-danger">*</span></label>
                <textarea class="form-control" id="description" name="description" rows="5" placeholder="Detailed description of tool capabilities, integrations, and developer use-cases..." required><?= e($tool['description']) ?></textarea>
                <div class="form-text small" style="font-size: 0.72rem;">Comprehensive explanation shown on the dedicated AI tool detail page.</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 pt-2 border-top">
            <button type="submit" class="btn btn-purple-custom px-4 py-2">
                <i class="fa-solid fa-floppy-disk me-2"></i> Save Changes
            </button>
            <a href="<?= ADMIN_URL ?>/ai-tools/index.php" class="btn btn-outline-secondary px-4 py-2">
                Cancel
            </a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
