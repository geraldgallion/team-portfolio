<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="text-center mb-5">
    <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(168, 85, 247, 0.16); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.35);">
        Institution &bull; <?= esc($school['program']) ?>
    </span>
    <h1 class="display-5 fw-bold mb-2"><?= esc($school['name']) ?></h1>
    <p class="text-secondary mb-0"><?= esc($school['location']) ?></p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <h4 class="fw-bold mb-3" style="color: #38bdf8;">Vision</h4>
            <p class="text-secondary mb-0"><?= esc($school['vision']) ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <h4 class="fw-bold mb-3" style="color: #c084fc;">Mission</h4>
            <p class="text-secondary mb-0"><?= esc($school['mission']) ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <h4 class="fw-bold mb-3" style="color: #38bdf8;">Philosophy</h4>
            <p class="text-secondary mb-0"><?= esc($school['philosophy']) ?></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>