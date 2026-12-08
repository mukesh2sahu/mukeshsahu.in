<?php
/**
 * Automated End-to-End Verification Test Script
 * MukeshSahu Platform
 */

$baseUrl = 'http://localhost/mukeshsahu.in';
$cookieFileUser = sys_get_temp_dir() . '/cookie_user.txt';
$cookieFileAdmin = sys_get_temp_dir() . '/cookie_admin.txt';

if (file_exists($cookieFileUser)) unlink($cookieFileUser);
if (file_exists($cookieFileAdmin)) unlink($cookieFileAdmin);

function http_request($url, $method = 'GET', $data = [], $cookieJar = null, $followRedirect = false) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $followRedirect);

    if ($cookieJar) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    }

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $header = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    curl_close($ch);

    return ['code' => $httpCode, 'header' => $header, 'body' => $body];
}

function extract_csrf($body) {
    if (preg_match('/name="csrf_token"\s+value="([^"]+)"/', $body, $matches)) {
        return $matches[1];
    }
    return '';
}

echo "=== STARTING AUTOMATED PLATFORM VERIFICATION ===" . PHP_EOL . PHP_EOL;

$passCount = 0;
$failCount = 0;

function assert_test($description, $condition, $details = '') {
    global $passCount, $failCount;
    if ($condition) {
        echo " [PASS] $description" . PHP_EOL;
        $passCount++;
    } else {
        echo " [FAIL] $description: $details" . PHP_EOL;
        $failCount++;
    }
}

// 1. Public Pages (Guest Access via clean extensionless URLs)
$publicPages = [
    '/index' => 'Welcome to the <span class="gradient-text">Learning Portal</span>',
    '/about' => 'Mukesh Sahu',
    '/playlists' => 'YouTube Playlists',
    '/blogs' => 'Technology & Engineering Insights',
    '/contact' => 'Contact Mukesh Sahu',
    '/blog-detail?slug=building-high-performance-php-applications-pdo' => 'Building High-Performance PHP Applications'
];

foreach ($publicPages as $path => $expectedText) {
    $res = http_request($baseUrl . $path);
    assert_test("Public page $path responds 200 OK", $res['code'] === 200, "Got code {$res['code']}");
    assert_test("Public page $path contains expected text", strpos($res['body'], $expectedText) !== false, "Expected '$expectedText'");
}

// 2. Restricted Pages (Guest Access must be 302 to auth/login)
$restrictedPages = [
    '/jobs',
    '/courses',
    '/ai-tools',
    '/watch?course_id=8',
    '/user/dashboard',
    '/admin/dashboard'
];

foreach ($restrictedPages as $path) {
    $res = http_request($baseUrl . $path, 'GET', [], null, false);
    assert_test("Restricted page $path redirects guest with 302", $res['code'] === 302, "Got code {$res['code']}");
    assert_test("Restricted page $path redirects to auth/login", strpos($res['header'], 'auth/login') !== false && strpos($res['header'], 'auth/login.php') === false, "Header location check");
}

// 3. User Login
$loginPage = http_request($baseUrl . '/auth/login', 'GET', [], $cookieFileUser);
$csrf = extract_csrf($loginPage['body']);
assert_test("Extracted CSRF token from login page", !empty($csrf), "CSRF was empty");

$loginPost = http_request($baseUrl . '/auth/login', 'POST', [
    'email' => 'user@mukeshsahu.in',
    'password' => 'User@12345',
    'csrf_token' => $csrf
], $cookieFileUser, false);

assert_test("User login responds with 302 redirect on success", $loginPost['code'] === 302, "Got code {$loginPost['code']}");

// 4. Test Authenticated User Access to Restricted Portals
$userAccessPages = [
    '/jobs' => 'Explore IT Opportunities',
    '/courses' => 'Technology & Engineering Masterclasses',
    '/ai-tools' => 'Curated AI Tools & Coding Assistants',
    '/user/dashboard' => 'Welcome back',
    '/user/my-courses' => 'My Enrolled Courses',
    '/user/saved-jobs' => 'Saved IT Jobs',
    '/user/saved-tools' => 'Favorite AI Tools',
    '/user/profile' => 'Account & Profile Settings'
];

foreach ($userAccessPages as $path => $expectedText) {
    $res = http_request($baseUrl . $path, 'GET', [], $cookieFileUser);
    assert_test("Authenticated user can access $path (200 OK)", $res['code'] === 200, "Got code {$res['code']}");
    assert_test("Page $path contains expected content for user", strpos($res['body'], $expectedText) !== false, "Expected '$expectedText'");
}

// 4b. Test User Profile Update
$profilePage = http_request($baseUrl . '/user/profile', 'GET', [], $cookieFileUser);
$profileCsrf = extract_csrf($profilePage['body']);
assert_test("Extracted CSRF from profile page", !empty($profileCsrf), "CSRF was empty");

$profilePost = http_request($baseUrl . '/user/profile', 'POST', [
    'csrf_token'    => $profileCsrf,
    'name'          => 'Updated Regular User',
    'mobile'        => '+91 9999988888',
    'headline'      => 'Aspiring Full Stack Engineer',
    'bio'           => 'Learning web development and cloud technologies.',
    'skills'        => 'PHP, MySQL, JavaScript',
    'location'      => 'Mumbai, India',
    'github_url'    => 'https://github.com/regularuser',
    'linkedin_url'  => 'https://linkedin.com/in/regularuser',
    'portfolio_url' => 'https://regularuser.dev'
], $cookieFileUser, false);

assert_test("User profile update responds with 302 redirect", $profilePost['code'] === 302, "Got code {$profilePost['code']}");

$profileResult = http_request($baseUrl . '/user/profile', 'GET', [], $cookieFileUser);
assert_test("Profile page reflects updated name", strpos($profileResult['body'], 'Updated Regular User') !== false, "Name not updated");
assert_test("Profile page shows success flash message", strpos($profileResult['body'], 'Your profile settings have been updated successfully') !== false, "Flash message missing");

// Normal user denied admin access
$adminAccessByNormalUser = http_request($baseUrl . '/admin/dashboard', 'GET', [], $cookieFileUser, false);
assert_test("Normal user denied access to /admin/dashboard (redirects)", $adminAccessByNormalUser['code'] === 302, "Got code {$adminAccessByNormalUser['code']}");

// 5. Admin Login & Access
$adminLoginPage = http_request($baseUrl . '/auth/login', 'GET', [], $cookieFileAdmin);
$csrfAdmin = extract_csrf($adminLoginPage['body']);

$adminLoginPost = http_request($baseUrl . '/auth/login', 'POST', [
    'email' => 'admin@mukeshsahu.in',
    'password' => 'Admin@12345',
    'csrf_token' => $csrfAdmin
], $cookieFileAdmin, false);

assert_test("Admin login responds with 302 redirect on success", $adminLoginPost['code'] === 302, "Got code {$adminLoginPost['code']}");

$adminPages = [
    '/admin/dashboard' => 'Platform Overview &amp; Analytics',
    '/admin/users/index' => 'User Management',
    '/admin/jobs/index' => 'IT Job Openings Management',
    '/admin/courses/index' => 'Course &amp; Video Curriculum Management',
    '/admin/courses/modules?course_id=8' => 'Curriculum &amp; Video Integration',
    '/admin/youtube/index' => 'YouTube Video Approvals',
    '/admin/ai-tools/index' => 'AI Platforms &amp; Tools Directory Management',
    '/admin/blogs/index' => 'Technology Articles &amp; Tutorials Management',
    '/admin/contacts/index' => 'User Inquiries &amp; Messages',
    '/admin/reports/index' => 'Platform Reports &amp; Analytics',
    '/admin/settings/index' => 'General &amp; Personal Brand Configurations'
];

foreach ($adminPages as $path => $expectedText) {
    $res = http_request($baseUrl . $path, 'GET', [], $cookieFileAdmin);
    assert_test("Admin can access $path (200 OK)", $res['code'] === 200, "Got code {$res['code']}");
    assert_test("Admin page $path contains expected module header", strpos($res['body'], $expectedText) !== false, "Expected '$expectedText'");
}

// 6. Test CSV Export functionality
$csvTypes = ['users', 'enrollments', 'jobs', 'contacts'];
foreach ($csvTypes as $t) {
    $csvRes = http_request($baseUrl . '/admin/reports/export?type=' . $t, 'GET', [], $cookieFileAdmin);
    assert_test("Admin can export $t CSV (200 OK)", $csvRes['code'] === 200, "Got code {$csvRes['code']}");
    assert_test("Admin CSV for $t has Content-Type text/csv", strpos($csvRes['header'], 'text/csv') !== false, "Header check");
}

echo PHP_EOL . "=== VERIFICATION SUMMARY ===" . PHP_EOL;
echo "Passed: $passCount" . PHP_EOL;
echo "Failed: $failCount" . PHP_EOL;

if ($failCount === 0) {
    echo "SUCCESS: ALL 62 SYSTEM TESTS PASSED!" . PHP_EOL;
} else {
    echo "WARNING: SOME TESTS FAILED!" . PHP_EOL;
}
