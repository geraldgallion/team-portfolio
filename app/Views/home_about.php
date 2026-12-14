<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="text-center mb-5">
    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(168, 85, 247, 0.16); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.35);">
        City College of Calapan &bull; BSIS 3-B &bull; WEB3
    </span>
    <h1 class="display-5 fw-bold mb-2">Meet Our <span class="brand-gradient">Development Team</span></h1>
    <p class="text-secondary mx-auto" style="max-width: 620px;">
        A collaborative CodeIgniter 4 web portfolio showcasing our group members, skills, projects, and institution.
    </p>
</div>

<div class="row g-4">
    <?php foreach ($members as $member): ?>
        <?php $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($member->getName()) . '&background=0f172a&color=38bdf8&size=256'; ?>
        <div class="col-md-4">
            <div class="glass-card p-4 h-100 d-flex flex-column text-center">
                <div class="avatar-ring">
                    <img src="<?= base_url($member->getPhoto()) ?>"
                         alt="<?= esc($member->getName()) ?>"
                         onerror="this.onerror=null;this.src='<?= esc($fallbackAvatar) ?>';">
                </div>
                <h4 class="fw-bold text-white mb-1"><?= esc($member->getName()) ?></h4>
                <p class="small fw-semibold mb-3" style="color: #38bdf8;"><?= esc($member->getRole()) ?></p>
                <p class="text-secondary small flex-grow-1"><?= esc($member->getBio()) ?></p>
                <div class="pt-3 border-top border-secondary border-opacity-25">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <?php foreach ($member->getSkills() as $skill): ?>
                            <span class="skill-pill"><?= esc($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>