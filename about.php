<?php
/* ============================================================
   about.php  —  About Us Page
   Static content page explaining the mission, values,
   and team behind EduSphere.
   ============================================================ */

require_once 'includes/helpers.php';

renderHead('About Us');
renderNav();
?>

<!-- ── PAGE HERO ─────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">
      <span class="eyebrow-dot"></span>
      Our Story
    </span>
    <h1 class="page-hero-title">
      Education for<br /><em>Every Mind</em>
    </h1>
    <p class="page-hero-sub">
      We believe that where you grew up should never determine what you
      can learn. EduSphere was built to remove every barrier between
      ambitious people and world-class knowledge.
    </p>
  </div>
  <!-- Decorative wave divider -->
  <div class="page-hero-wave">
    <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 0 C360 60 1080 60 1440 0 L1440 60 L0 60 Z" fill="#f4f6fb"/>
    </svg>
  </div>
</section>


<!-- ── MISSION ───────────────────────────────────────────────── -->
<section class="section-pad">
  <div class="container">
    <div class="two-col">

      <!-- Left: accent card -->
      <div class="accent-card">
        <div class="ac-back"></div>
        <div class="ac-front">
          <div class="ac-stat"><span>12+</span><small>Years of Excellence</small></div>
          <div class="ac-divider"></div>
          <div class="ac-stat"><span>80+</span><small>Countries Reached</small></div>
          <div class="ac-divider"></div>
          <div class="ac-stat"><span>40+</span><small>Industry Partners</small></div>
          <blockquote class="ac-quote">
            "The beautiful thing about learning is that no one can take it away from you."
            <cite>— B.B. King</cite>
          </blockquote>
        </div>
      </div>

      <!-- Right: text -->
      <div class="two-col-text">
        <span class="section-tag">Our Mission</span>
        <h2 class="section-title">We Exist to<br /><em>Unlock Potential</em></h2>
        <p class="lead-text">
          EduSphere was founded in 2012 with a simple but powerful mission:
          make high-quality education accessible to everyone, everywhere —
          regardless of background, location, or budget.
        </p>
        <p class="body-text">
          Over the past decade we have partnered with industry leaders, universities,
          and thousands of independent educators to build a curriculum that is
          practical, up-to-date, and genuinely life-changing. Every course on our
          platform has been reviewed by experts and tested by real students before
          it goes live.
        </p>
        <p class="body-text">
          Today EduSphere serves learners in more than 80 countries, and we are
          just getting started.
        </p>
        <a href="courses.php" class="btn btn-primary" style="margin-top:1.5rem">Explore Our Courses</a>
      </div>
    </div>
  </div>
</section>


<!-- ── VALUES ────────────────────────────────────────────────── -->
<section class="section-pad bg-soft">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">What We Stand For</span>
      <h2 class="section-title">Our Core Values</h2>
    </div>

    <div class="values-grid">
      <div class="value-card">
        <div class="val-icon">🌍</div>
        <h4>Accessibility</h4>
        <p>Learning should never be a privilege. We offer free trials, payment plans,
          and scholarships to ensure nobody is left out.</p>
      </div>
      <div class="value-card">
        <div class="val-icon">🔬</div>
        <h4>Rigour</h4>
        <p>Every course is reviewed quarterly against real industry needs.
          If it is not current, we update it — no exceptions.</p>
      </div>
      <div class="value-card">
        <div class="val-icon">🤝</div>
        <h4>Community</h4>
        <p>Our peer forums, study groups, and mentorship programmes turn
          solo learning into a shared, energising experience.</p>
      </div>
      <div class="value-card">
        <div class="val-icon">💡</div>
        <h4>Innovation</h4>
        <p>We embrace new teaching methods — from interactive coding sandboxes
          to AI-assisted feedback — to make learning stick.</p>
      </div>
    </div>
  </div>
</section>


<!-- ── TEAM ──────────────────────────────────────────────────── -->
<section class="section-pad">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">The People Behind EduSphere</span>
      <h2 class="section-title">Meet the Team</h2>
    </div>

    <div class="team-grid">
      <?php
      // Static team data — in a larger project this would come from the DB
      $team = [
        ['name' => 'Dr. Grace Shayo',  'role' => 'Founder & CEO',          'emoji' => '👩‍💼'],
        ['name' => 'James Kowa',        'role' => 'Head of Curriculum',     'emoji' => '👨‍🏫'],
        ['name' => 'Lucas Mfumbilwa',        'role' => 'Lead UX Designer',       'emoji' => '👨‍💻'],
        ['name' => 'Goodluck Tarimo',       'role' => 'Engineering Director',   'emoji' => '👨‍💻'],
      ];
      foreach ($team as $member): ?>
      <div class="team-card">
        <div class="team-avatar"><?= $member['emoji'] ?></div>
        <h4><?= htmlspecialchars($member['name']) ?></h4>
        <span><?= htmlspecialchars($member['role']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php renderFooter(); ?>
