<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'WEB3 Group Portfolio') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">WEB3 Portfolio</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="<?= base_url('/') ?>">Home &amp; About</a>
            <a class="nav-link" href="<?= base_url('/projects') ?>">Projects</a>
            <a class="nav-link" href="<?= base_url('/contact') ?>">Contact</a>
            <a class="nav-link" href="<?= base_url('/school') ?>">Our School</a>
            <a class="nav-link" href="<?= base_url('/developers') ?>">Developer Info</a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>