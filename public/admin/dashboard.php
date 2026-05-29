<?php
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/error_logging.php';

use App\Helpers\AdminAuth;

AdminAuth::requireLogin();
$pdo = getPDOConnection();

include 'includes/header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p class="text-muted">Welcome back! Manage your website content from here.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📄</div>
        <div class="stat-info">
            <span class="stat-label">Get Started</span>
            <span class="stat-value">Build something</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🚀</div>
        <div class="stat-info">
            <span class="stat-label">Framework</span>
            <span class="stat-value">talibphp v1.0</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🗄️</div>
        <div class="stat-info">
            <span class="stat-label">Migrations</span>
            <span class="stat-value">vendor/bin/phinx migrate</span>
        </div>
    </div>
</div>

<div class="info-box">
    <h2>Next Steps</h2>
    <ol>
        <li>Create your database migrations: <code>vendor/bin/phinx create CreateMyTable</code></li>
        <li>Add your public pages in <code>public/</code></li>
        <li>Add your admin CRUD pages in <code>public/admin/</code></li>
        <li>Add your classes in <code>src/</code> under the <code>App\</code> namespace</li>
    </ol>
</div>

<?php include 'includes/footer.php'; ?>
