<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(56, 189, 248, 0.14); color: #7dd3fc; border: 1px solid rgba(56, 189, 248, 0.35);">
                Get In Touch &bull; Form Validation Only
            </span>
            <h1 class="display-6 fw-bold">Contact <span class="brand-gradient">Us</span></h1>
            <p class="text-secondary small">Messages are validated in CodeIgniter 4 and are not saved to any database.</p>
        </div>

        <?php if ($submitted): ?>
            <div class="glass-card p-4 mb-4 border-info">
                <h5 class="fw-bold text-info mb-2">Message Validated Successfully</h5>
                <p class="text-secondary small mb-2">Your input passed validation (not persisted to a database):</p>
                <ul class="list-unstyled small mb-0 text-light">
                    <li><strong>Name:</strong> <?= esc($sentData['full_name']) ?></li>
                    <li><strong>Email:</strong> <?= esc($sentData['email']) ?></li>
                    <li><strong>Subject:</strong> <?= esc($sentData['subject']) ?></li>
                    <li><strong>Message:</strong> <?= esc($sentData['message']) ?></li>
                </ul>
            </div>
        <?php endif; ?>

        <div class="glass-card p-4 p-md-5">
            <?php if ($validation->getErrors()): ?>
                <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        <?php foreach ($validation->getErrors() as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('/contact') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="<?= esc(old('full_name')) ?>"
                           class="form-control bg-dark text-light border-secondary <?= $validation->hasError('full_name') ? 'is-invalid' : '' ?>"
                           placeholder="Enter your full name">
                    <?php if ($validation->hasError('full_name')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('full_name')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="<?= esc(old('email')) ?>"
                           class="form-control bg-dark text-light border-secondary <?= $validation->hasError('email') ? 'is-invalid' : '' ?>"
                           placeholder="name@example.com">
                    <?php if ($validation->hasError('email')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('email')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text"
                           id="subject"
                           name="subject"
                           value="<?= esc(old('subject')) ?>"
                           class="form-control bg-dark text-light border-secondary <?= $validation->hasError('subject') ? 'is-invalid' : '' ?>"
                           placeholder="Topic or inquiry subject">
                    <?php if ($validation->hasError('subject')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('subject')) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message"
                              name="message"
                              rows="4"
                              class="form-control bg-dark text-light border-secondary <?= $validation->hasError('message') ? 'is-invalid' : '' ?>"
                              placeholder="Write your message (at least 10 characters)"><?= esc(old('message')) ?></textarea>
                    <?php if ($validation->hasError('message')): ?>
                        <div class="invalid-feedback"><?= esc($validation->getError('message')) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-info fw-semibold px-4 py-2 text-dark">Send Message</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>