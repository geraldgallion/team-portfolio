<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
  .team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 22px;
    margin-top: 20px;
  }
  .member-card {
    padding: 24px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
  }
  .member-role {
    color: var(--cyan);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 10px;
  }
  .member-bio {
    color: #cbd5e1;
    font-size: 14px;
    line-height: 1.55;
    margin: 0 0 16px;
    flex-grow: 1;
  }
  .member-skills {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    padding-top: 12px;
    border-top: 1px solid rgba(148, 163, 184, 0.25);
    width: 100%;
  }
</style>

<section class="manga-panel" style="padding: 28px 24px;">
  <div style="text-align: center; margin-bottom: 24px;">
    <span class="panel-stamp">CITY COLLEGE OF CALAPAN • BSIS 3-B • WEB3</span>
    <h2 class="brand-gradient" style="margin: 6px 0 8px;">Meet Our Development Team</h2>
    <p class="subtitle" style="max-width: 640px; margin: 0 auto;">
      A collaborative CodeIgniter 4 web portfolio showcasing our group members, skills, projects, and institution.
    </p>
  </div>

  <?php if (!empty($members) && is_array($members)): ?>
    <div class="team-grid">
      <?php foreach ($members as $member): ?>
        <?php
          $name = is_object($member) && method_exists($member, 'getName') ? $member->getName() : ($member['name'] ?? 'Member');
          $role = is_object($member) && method_exists($member, 'getRole') ? $member->getRole() : ($member['role'] ?? '');
          $bio  = is_object($member) && method_exists($member, 'getBio') ? $member->getBio() : ($member['bio'] ?? '');
          $photo = is_object($member) && method_exists($member, 'getPhoto') ? $member->getPhoto() : ($member['photo'] ?? 'images/picture2.webp');
          $skills = is_object($member) && method_exists($member, 'getSkills') ? $member->getSkills() : ($member['skills'] ?? []);
          $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=0f172a&color=38bdf8&size=128';
        ?>
        <article class="manga-panel member-card">
          <div class="avatar-ring">
            <img
              src="<?= esc(base_url($photo)) ?>"
              alt="<?= esc($name) ?>"
              onerror="this.onerror=null;this.src='<?= esc($fallbackAvatar) ?>';"
            >
          </div>
          <h3 style="margin: 4px 0; font-size: 18px;"><?= esc($name) ?></h3>
          <div class="member-role"><?= esc($role) ?></div>
          <p class="member-bio"><?= esc($bio) ?></p>
          <div class="member-skills">
            <?php foreach ($skills as $skill): ?>
              <span class="skill-pill"><?= esc($skill) ?></span>
            <?php endforeach; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="subtitle" style="text-align: center;">No member profiles found.</p>
  <?php endif; ?>
</section>
<?= $this->endSection() ?>