<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="text-center mb-5">
    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(168, 85, 247, 0.16); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.35);">
        Team &amp; Contributions &bull; BSIS 3-B
    </span>
    <h1 class="display-5 fw-bold mb-2">Developer <span class="brand-gradient">Info</span></h1>
    <p class="text-secondary mx-auto" style="max-width: 620px;">
        Roles, technical focus areas, and collaboration responsibilities across the repository.
    </p>
</div>

<div class="row g-4">
    <?php foreach ($developers as $dev): ?>
        <?php $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($dev->getName()) . '&background=0f172a&color=38bdf8&size=256'; ?>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 d-flex flex-column text-center">
                <div class="avatar-ring">
                    <img src="<?= base_url($dev->getPhoto()) ?>"
                         alt="<?= esc($dev->getName()) ?>"
                         onerror="this.onerror=null;this.src='<?= esc($fallbackAvatar) ?>';">
                </div>
                <h4 class="fw-bold text-white mb-1"><?= esc($dev->getName()) ?></h4>
                <p class="small fw-semibold mb-3" style="color: #38bdf8;"><?= esc($dev->getRole()) ?></p>
                <p class="text-secondary small flex-grow-1"><?= esc($dev->getBio()) ?></p>
                <div class="pt-3 border-top border-secondary border-opacity-25">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <?php foreach ($dev->getSkills() as $skill): ?>
                            <span class="skill-pill"><?= esc($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>