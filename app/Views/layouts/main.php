<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'WEB3 Group Portfolio') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, #131b3a 0%, #090d16 45%, #06080f 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }
        .glass-nav {
            background: rgba(10, 15, 29, 0.78);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(56, 189, 248, 0.18);
        }
        .brand-gradient {
            background: linear-gradient(90deg, #38bdf8, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #38bdf8 !important;
        }
        .glass-card {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 1.25rem;
            transition: transform 0.28s ease, border-color 0.28s ease, box-shadow 0.28s ease;
        }
        .glass-card:hover {
            transform: translateY(-6px);
            border-color: rgba(56, 189, 248, 0.55);
            box-shadow: 0 18px 40px rgba(14, 165, 233, 0.16);
        }
        .avatar-ring {
            width: 112px;
            height: 112px;
            padding: 3px;
            border-radius: 50%;
            background: linear-gradient(135deg, #38bdf8, #8b5cf6);
            margin: 0 auto 1rem auto;
            box-shadow: 0 0 24px rgba(56, 189, 248, 0.3);
        }
        .avatar-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            background-color: #0f172a;
        }
        .skill-pill {
            background: rgba(56, 189, 248, 0.12);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.3);
            font-weight: 500;
            font-size: 0.78rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg glass-nav sticky-top">
    <div class="container py-1">
        <a class="navbar-brand fw-bold fs-4 brand-gradient" href="<?= base_url('/') ?>">WEB3 Portfolio</a>
        <div class="navbar-nav ms-auto gap-lg-2">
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