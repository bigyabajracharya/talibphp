<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../../config/db.php';
require_once __DIR__ . '/../../../config/error_logging.php';

use App\Helpers\AdminAuth;

AdminAuth::requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — My Project</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        :root {
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --accent: #3b82f6;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg-main: #f8fafc;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-main);
            color: var(--text-main);
            margin: 0;
        }
        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            width: 260px;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 12px rgba(0,0,0,0.08);
            z-index: 100;
        }
        .sidebar-brand {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .sidebar-brand .name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.3px;
        }
        .sidebar-brand .badge-fw {
            display: inline-block;
            background: rgba(59,130,246,0.2);
            color: #93c5fd;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 2px 8px;
            border-radius: 99px;
            margin-top: 4px;
        }
        .sidebar nav { flex: 1; padding: 12px 0; }
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }
        .sidebar a i { width: 18px; font-size: 1rem; }
        .sidebar a:hover { color: #fff; background: var(--sidebar-hover); }
        .sidebar a.active { color: #fff; background: rgba(59,130,246,0.12); border-left-color: var(--accent); }
        .sidebar-divider { border: none; border-top: 1px solid rgba(255,255,255,0.06); margin: 8px 0; }
        /* ── Main content ── */
        .main-content { margin-left: 260px; padding: 40px 48px; min-height: 100vh; }
        /* ── Typography ── */
        h1 { font-size: 1.75rem; font-weight: 700; margin-bottom: 6px; }
        h2 { font-size: 1.3rem; font-weight: 600; }
        .text-muted { color: var(--text-muted); }
        .page-header { margin-bottom: 32px; }
        /* ── Cards ── */
        .card {
            background: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 12px rgba(0,0,0,0.04);
            margin-bottom: 24px;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 18px 24px;
            font-weight: 600;
            border-radius: 12px 12px 0 0 !important;
        }
        .card-body { padding: 24px; }
        /* ── Stats grid ── */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-bottom: 32px; }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .stat-icon { font-size: 1.8rem; }
        .stat-label { font-size: 0.8rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; display: block; }
        .stat-value { font-size: 1rem; font-weight: 600; color: var(--text-main); }
        /* ── Info box ── */
        .info-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 22px 26px; }
        .info-box h2 { color: #1d4ed8; margin-bottom: 12px; }
        .info-box ol { margin: 0; padding-left: 20px; color: #1e40af; }
        .info-box li { margin-bottom: 8px; }
        .info-box code { background: #dbeafe; color: #1d4ed8; padding: 2px 6px; border-radius: 4px; font-size: 0.85em; }
        /* ── Buttons ── */
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 18px; transition: all 0.15s; font-size: 0.9rem; }
        .btn-primary { background: var(--accent); border-color: var(--accent); }
        .btn-primary:hover { background: #2563eb; border-color: #2563eb; transform: translateY(-1px); }
        /* ── Table ── */
        .table { border-collapse: separate; border-spacing: 0 8px; }
        .table thead th { border: none; color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; padding-bottom: 8px; }
        .table tbody tr { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .table tbody td { border: none; padding: 14px 18px; vertical-align: middle; }
        .table tbody tr td:first-child { border-radius: 8px 0 0 8px; }
        .table tbody tr td:last-child  { border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="name">My Project</div>
        <span class="badge-fw">talibphp</span>
    </div>
    <nav>
        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fa fa-dashboard"></i> Dashboard
        </a>
        <!-- Add your section links here -->
        <!-- Example:
        <a href="posts.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'posts.php' ? 'active' : ''; ?>">
            <i class="fa fa-file-text"></i> Posts
        </a>
        -->
        <hr class="sidebar-divider">
        <a href="logout.php">
            <i class="fa fa-sign-out"></i> Logout
        </a>
    </nav>
</div>
<div class="main-content">
