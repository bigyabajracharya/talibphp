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
echo "  _        _ _ _       _  _ __  " . PHP_EOL;
echo " | |_ __ _| (_) |__  | || '_ \ " . PHP_EOL;
echo " | __/ _\` | | | '_ \ | || |_) |" . PHP_EOL;
echo " | || (_| | | | |_) ||_||  __/ " . PHP_EOL;
echo "  \__\__,_|_|_|_.__/  (_)|_|   " . PHP_EOL;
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
echo $bold . "  Next steps:" . $reset . PHP_EOL;
echo PHP_EOL;
echo "  1. Open " . $cyan . "phinx.php" . $reset . " and update your database credentials." . PHP_EOL;
echo "  2. Run migrations:" . PHP_EOL;
echo $cyan . "       vendor/bin/phinx migrate" . $reset . PHP_EOL;
echo "  3. Seed the admin user:" . PHP_EOL;
echo $cyan . "       vendor/bin/phinx seed:run -s AdminSeeder" . $reset . PHP_EOL;
echo "  4. Set your Apache DocumentRoot to the " . $cyan . "project root" . $reset . " (not /public)." . PHP_EOL;
echo "  5. Visit your site and log in at " . $cyan . "/admin" . $reset . PHP_EOL;
echo PHP_EOL;
echo "  " . $bold . "Default admin credentials (change after first login!):" . $reset . PHP_EOL;
echo "  Email:    " . $cyan . "admin@example.com" . $reset . PHP_EOL;
echo "  Password: " . $cyan . "TalibPHP2026!" . $reset . PHP_EOL;
echo PHP_EOL;
echo $green . $bold . "  Happy building! 🚀" . $reset . PHP_EOL;
echo PHP_EOL;
