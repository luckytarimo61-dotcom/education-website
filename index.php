<?php
/* ============================================================
   index.php  —  Home Page
   Displays the hero section, key stats, and a preview of
   the top 3 courses pulled live from the database.
   ============================================================ */

require_once 'db.php';
require_once 'includes/helpers.php';

// ── Fetch top 3 courses for the preview section ─────────────
$stmt = $pdo->query('SELECT * FROM courses ORDER BY id LIMIT 3');
$featuredCourses = $stmt->fetchAll();

// ── Render page ──────────────────────────────────────────────
renderHead('Home');
renderNav();
?>

<!-- ── HERO ─────────────────────────────────────────────────── -->
<section class="hero">
  <!-- Decorative geometric background elements -->
  <div class="hero-geo geo-1"></div>
  <div class="hero-geo geo-2"></div>
  <div class="hero-geo geo-ring"></div>

  <div class="hero-content">
    <div class="hero-text">
      <span class="eyebrow">
        <span class="eyebrow-dot"></span>
        World-Class Education, Anywhere
      </span>

      <h1 class="hero-title">
        Learn Without<br />
        <em>Limits.</em> Grow<br />
        Without Boundaries.
      </h1>

      <p class="hero-desc">
        EduSphere connects ambitious learners with expert instructors
        across technology, design, business, and more — all in one
        beautifully crafted platform built for the modern world.
      </p>

      <div class="hero-actions">
        <a href="courses.php" class="btn btn-primary">
          Browse Courses
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="about.php" class="btn btn-ghost">Our Story</a>
      </div>
    </div>

    <!-- Hero visual card -->
    <div class="hero-visual">
      <div class="hv-card">
        <div class="hv-icon">🎓</div>
        <h3>Start Learning Today</h3>
        <p>Join thousands of students building real skills at their own pace.</p>
        <!-- Progress bar decoration -->
        <div class="hv-progress">
          <div class="hv-prog-row">
            <span>Web Development</span><span>85%</span>
          </div>
          <div class="hv-bar"><div class="hv-fill" data-width="85"></div></div>
          <div class="hv-prog-row" style="margin-top:.7rem">
            <span>Data Science</span><span>62%</span>
          </div>
          <div class="hv-bar"><div class="hv-fill" data-width="62"></div></div>
        </div>
      </div>
      <!-- Floating stat chips -->
      <div class="hv-chip chip-top">⭐ 4.9 Rating</div>
      <div class="hv-chip chip-bottom">🏆 Certified</div>
    </div>
  </div>
</section>


<!-- ── STATS STRIP ───────────────────────────────────────────── -->
<section class="stats-strip">
  <div class="stats-inner">
    <div class="stat-item">
      <strong>15,000+</strong>
      <span>Students Enrolled</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-item">
      <strong>200+</strong>
      <span>Expert Instructors</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-item">
      <strong>50+</strong>
      <span>Courses Available</span>
    </div>
    <div class="stat-sep"></div>
    <div class="stat-item">
      <strong>98%</strong>
      <span>Completion Rate</span>
    </div>
  </div>
</section>


<!-- ── FEATURED COURSES (from database) ─────────────────────── -->
<section class="section-pad bg-soft">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Featured Courses</span>
      <h2 class="section-title">Popular Right Now</h2>
      <p class="section-sub">
        Hand-picked courses that students are loving this month —
        loaded live from our database.
      </p>
    </div>

    <!-- Course cards grid -->
    <div class="courses-grid">
      <?php foreach ($featuredCourses as $course): ?>
      <div class="course-card">
        <div class="cc-icon-wrap"><?= htmlspecialchars($course['icon']) ?></div>
        <div class="cc-body">
          <!-- Course ID badge -->
          <span class="cc-id">Course #<?= $course['id'] ?></span>
          <h3><?= htmlspecialchars($course['course_name']) ?></h3>
          <p><?= htmlspecialchars(mb_substr($course['description'], 0, 130)) ?>…</p>
          <div class="cc-meta">
            <span class="cc-level"><?= htmlspecialchars($course['level']) ?></span>
            <span class="cc-dur">⏱ <?= htmlspecialchars($course['duration']) ?></span>
          </div>
        </div>
        <div class="cc-foot">
          <a href="courses.php" class="btn btn-sm">View Course →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="section-cta">
      <a href="courses.php" class="btn btn-primary">See All Courses</a>
    </div>
  </div>
</section>


<!-- ── WHY CHOOSE US ─────────────────────────────────────────── -->
<section class="section-pad">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Why EduSphere</span>
      <h2 class="section-title">Built for Real Learning</h2>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feat-icon">🧑‍🏫</div>
        <h4>Expert Instructors</h4>
        <p>Every course is crafted and taught by industry professionals with
          years of hands-on experience in their field.</p>
      </div>
      <div class="feature-card">
        <div class="feat-icon">📱</div>
        <h4>Learn Anywhere</h4>
        <p>Our responsive platform works flawlessly on desktop, tablet,
          and mobile — so you can learn on your terms.</p>
      </div>
      <div class="feature-card">
        <div class="feat-icon">🎯</div>
        <h4>Project-Based</h4>
        <p>Skip passive watching. Every course includes real projects that
          build your portfolio and sharpen your skills.</p>
      </div>
      <div class="feature-card">
        <div class="feat-icon">📜</div>
        <h4>Certificates</h4>
        <p>Earn a verifiable certificate upon completion that you can share
          on LinkedIn and add to your CV.</p>
      </div>
    </div>
  </div>
</section>


<!-- ── CTA BANNER ────────────────────────────────────────────── -->
<section class="cta-banner">
  <div class="container">
    <h2>Ready to Start Your Learning Journey?</h2>
    <p>Join over 15,000 students who are already building the skills that matter.</p>
    <div class="cta-actions">
      <a href="courses.php" class="btn btn-primary">Explore Courses</a>
      <a href="contact.php" class="btn btn-outline-white">Get in Touch</a>
    </div>
  </div>
</section>

<?php renderFooter(); ?>
