<?php

/**
 * talibphp post-install setup script.
 * Runs automatically after: composer create-project bigya/talibphp my-project
 */

$green  = "\033[32m";
$yellow = "\033[33m";
$cyan   = "\033[36m";
$bold   = "\033[1m";
$reset  = "\033[0m";

echo PHP_EOL;
echo $cyan . $bold;
echo '  ████████╗ █████╗ ██╗     ██╗██████╗ ██████╗ ██╗  ██╗██████╗ ' . PHP_EOL;
echo '  ╚══██╔══╝██╔══██╗██║     ██║██╔══██╗██╔══██╗██║  ██║██╔══██╗' . PHP_EOL;
echo '     ██║   ███████║██║     ██║██████╔╝██████╔╝███████║██████╔╝' . PHP_EOL;
echo '     ██║   ██╔══██║██║     ██║██╔══██╗██╔═══╝ ██╔══██║██╔═══╝ ' . PHP_EOL;
echo '     ██║   ██║  ██║███████╗██║██████╔╝██║     ██║  ██║██║     ' . PHP_EOL;
echo '     ╚═╝   ╚═╝  ╚═╝╚══════╝╚═╝╚═════╝ ╚═╝     ╚═╝  ╚═╝╚═╝     ' . PHP_EOL;
echo $reset . PHP_EOL;
echo $bold . "  talibphp — PHP Framework" . $reset . PHP_EOL;
echo "  https://github.com/bigyabajracharya/talibphp" . PHP_EOL;
echo PHP_EOL;

// 1. Create phinx.php from example
if (!file_exists('phinx.php')) {
    if (file_exists('phinx.php.example')) {
        copy('phinx.php.example', 'phinx.php');
        echo $green . "  ✓ Created phinx.php from phinx.php.example" . $reset . PHP_EOL;
    } else {
        echo $yellow . "  ⚠ phinx.php.example not found — please create phinx.php manually." . $reset . PHP_EOL;
    }
} else {
    echo $green . "  ✓ phinx.php already exists — skipping." . $reset . PHP_EOL;
}

// 2. Create empty error.log
if (!file_exists('error.log')) {
    file_put_contents('error.log', '');
    echo $green . "  ✓ Created error.log" . $reset . PHP_EOL;
}

// 3. Create uploads directories
foreach (['uploads', 'uploads/small'] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo $green . "  ✓ Created {$dir}/" . $reset . PHP_EOL;
    }
}

echo PHP_EOL;
echo "  " . $bold . "Before running migrations, make sure you have:" . $reset . PHP_EOL;
echo "    • Updated " . $cyan . "phinx.php" . $reset . " with your database credentials." . PHP_EOL;
echo "    • Created the database in MySQL." . PHP_EOL;
echo PHP_EOL;

// ── Interactive prompt ──────────────────────────────────────────────────────
echo $bold . "  Would you like to run migrations and seed the admin user now? [y/N]: " . $reset;

$handle = fopen('php://stdin', 'r');
$answer = strtolower(trim(fgets($handle)));
fclose($handle);

if ($answer === 'y' || $answer === 'yes') {
    echo PHP_EOL;

    // Run migrations
    echo $cyan . "  Running: vendor/bin/phinx migrate" . $reset . PHP_EOL;
    passthru('vendor/bin/phinx migrate', $migrateCode);

    echo PHP_EOL;

    if ($migrateCode === 0) {
        // Run seeder only if migrations succeeded
        echo $cyan . "  Running: vendor/bin/phinx seed:run -s AdminSeeder" . $reset . PHP_EOL;
        passthru('vendor/bin/phinx seed:run -s AdminSeeder', $seedCode);
        echo PHP_EOL;

        if ($seedCode === 0) {
            echo $green . "  ✓ Migrations and seeder completed successfully!" . $reset . PHP_EOL;
        } else {
            echo $yellow . "  ⚠ Seeder failed. Run it manually when ready:" . $reset . PHP_EOL;
            echo $cyan   . "      vendor/bin/phinx seed:run -s AdminSeeder" . $reset . PHP_EOL;
        }
    } else {
        echo $yellow . "  ⚠ Migrations failed. Check your phinx.php credentials and try again:" . $reset . PHP_EOL;
        echo $cyan   . "      vendor/bin/phinx migrate" . $reset . PHP_EOL;
        echo $cyan   . "      vendor/bin/phinx seed:run -s AdminSeeder" . $reset . PHP_EOL;
    }
} else {
    echo PHP_EOL;
    echo $yellow . "  Skipped. Run these commands manually when ready:" . $reset . PHP_EOL;
    echo PHP_EOL;
    echo "    " . $cyan . "vendor/bin/phinx migrate" . $reset . PHP_EOL;
    echo "    " . $cyan . "vendor/bin/phinx seed:run -s AdminSeeder" . $reset . PHP_EOL;
}

echo PHP_EOL;
echo "  " . $bold . "Next steps:" . $reset . PHP_EOL;
echo "    1. Point Apache DocumentRoot to the " . $cyan . "project root" . $reset . " (not /public)." . PHP_EOL;
echo "    2. Visit your site and log in at " . $cyan . "/admin" . $reset . PHP_EOL;
echo PHP_EOL;
echo "  " . $bold . "Default admin credentials (change after first login!):" . $reset . PHP_EOL;
echo "  Email:    " . $cyan . "admin@example.com" . $reset . PHP_EOL;
echo "  Password: " . $cyan . "TalibPHP2026!" . $reset . PHP_EOL;
echo PHP_EOL;
echo $green . $bold . "  Happy building! 🚀" . $reset . PHP_EOL;
echo PHP_EOL;
