<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/error_logging.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to my talibphp project.">
    <title>Home | My Project</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <section class="hero">
        <h1>Welcome to talibphp</h1>
        <p>Your project is set up and ready to go.</p>
        <p>Edit <code>public/index.php</code> to get started.</p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
