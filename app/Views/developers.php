<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$devs = [
    [
        'name'   => 'Van Gerald Gallion',
        'role'   => 'Lead Developer & OOP Architecture',
        'bio'    => 'BSIS 3-B student at City College of Calapan focused on backend/OOP structure, CodeIgniter 4 architecture, and Git workflow.',
        'photo'  => 'images/picture2.webp',
        'skills' => ['PHP', 'CodeIgniter 4', 'MySQL', 'JavaScript', 'Git'],
    ],
    [
        'name'   => 'Ivan George Granil',
        'role'   => 'Frontend & UI Design',
        'bio'    => 'BSIS 3-B student at City College of Calapan working on project showcases, page layout, and visual styling.',
        'photo'  => 'images/picture1.jfif',
        'skills' => ['HTML', 'CSS', 'CodeIgniter 4', 'Bootstrap'],
    ],
    [
        'name'   => 'John Paul Sarmiento',
        'role'   => 'Testing, Docs & Deployment',
        'bio'    => 'BSIS 3-B student at City College of Calapan handling contact validation, documentation, and deployment checks.',
        'photo'  => 'images/picture3.jfif',
        'skills' => ['PHP', 'CodeIgniter 4', 'HTML/CSS', 'Validation', 'Git'],
    ],
];
?>

<section class="card p-4">
  <span class="panel-stamp">TEAM &amp; CONTRIBUTIONS // BSIS 3-B</span>
  <h2>Developer Info</h2>
  <p class="subtitle">Roles, technical focus areas, and collaboration responsibilities across the repository.</p>

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-top: 20px;">
    <?php foreach ($devs as $dev): ?>
      <article class="card p-4" style="text-align: center;">
        <div class="avatar-ring">
          <img
            src="<?= base_url($dev['photo']) ?>"
            alt="<?= esc($dev['name']) ?>"
          >
        </div>
        <h3 style="margin: 6px 0 4px;"><?= esc($dev['name']) ?></h3>
        <div style="color: #22d3ee; font-size: 13px; font-weight: 700; margin-bottom: 10px;">
          <?= esc($dev['role']) ?>
        </div>
        <p class="subtitle" style="margin-bottom: 14px;"><?= esc($dev['bio']) ?></p>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 6px;">
          <?php foreach ($dev['skills'] as $skill): ?>
            <span class="skill-pill"><?= esc($skill) ?></span>
          <?php endforeach; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?= $this->endSection() ?>