<?php
/* ============================================================
   courses.php  —  Courses Page
   Fetches ALL courses from the `courses` table and renders
   them as interactive cards. Includes a simple level filter.
   ============================================================ */

require_once 'db.php';
require_once 'includes/helpers.php';

// ── Filter by level (optional GET param) ────────────────────
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
$filterLevel   = isset($_GET['level']) && in_array($_GET['level'], $allowedLevels)
                 ? $_GET['level']
                 : '';

// ── Build query — use prepared statement for safety ─────────
if ($filterLevel) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE level = ? ORDER BY id');
    $stmt->execute([$filterLevel]);
} else {
    $stmt = $pdo->query('SELECT * FROM courses ORDER BY id');
}
$courses = $stmt->fetchAll();

// ── Count courses per level for the filter badges ───────────
$countStmt  = $pdo->query('SELECT level, COUNT(*) as cnt FROM courses GROUP BY level');
$levelCounts = [];
foreach ($countStmt->fetchAll() as $row) {
    $levelCounts[$row['level']] = $row['cnt'];
}
$totalCount = array_sum($levelCounts);

renderHead('Courses');
renderNav();
?>

<!-- ── PAGE HERO ─────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">
      <span class="eyebrow-dot"></span>
      Our Curriculum
    </span>
    <h1 class="page-hero-title">
      Courses Built for<br /><em>Real Results</em>
    </h1>
    <p class="page-hero-sub">
      Every course is crafted by industry experts, tested by real students,
      and updated to stay current with the demands of the modern job market.
    </p>
  </div>
  <div class="page-hero-wave">
    <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 0 C360 60 1080 60 1440 0 L1440 60 L0 60 Z" fill="#f4f6fb"/>
    </svg>
  </div>
</section>


<!-- ── COURSES LIST ──────────────────────────────────────────── -->
<section class="section-pad bg-soft">
  <div class="container">

    <!-- Filter bar -->
    <div class="filter-bar">
      <span class="filter-label">Filter by level:</span>
      <div class="filter-pills">
        <a href="courses.php"
           class="pill <?= !$filterLevel ? 'pill-active' : '' ?>">
          All <span class="pill-count"><?= $totalCount ?></span>
        </a>
        <?php foreach ($allowedLevels as $lvl): ?>
        <a href="courses.php?level=<?= urlencode($lvl) ?>"
           class="pill <?= $filterLevel === $lvl ? 'pill-active' : '' ?>">
          <?= htmlspecialchars($lvl) ?>
          <span class="pill-count"><?= $levelCounts[$lvl] ?? 0 ?></span>
        </a>
        <?php endforeach; ?>
      </div>
      <!-- Live search field (JS-powered) -->
      <div class="search-wrap">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
          <circle cx="6.5" cy="6.5" r="4.5" stroke="currentColor" stroke-width="1.5"/>
          <path d="M10.5 10.5L14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <input type="text" id="courseSearch" placeholder="Search courses…" />
      </div>
    </div>


    <!-- Results count -->
    <p class="results-count">
      <?php if ($filterLevel): ?>
        Showing <strong><?= count($courses) ?></strong>
        <strong><?= htmlspecialchars($filterLevel) ?></strong> course<?= count($courses) !== 1 ? 's' : '' ?>
      <?php else: ?>
        Showing all <strong><?= count($courses) ?></strong> courses
      <?php endif; ?>
    </p>


    <!-- Course cards grid -->
    <?php if (empty($courses)): ?>
      <div class="empty-state">
        <div class="empty-icon">📭</div>
        <h3>No courses found</h3>
        <p>No <?= htmlspecialchars($filterLevel) ?> courses are available yet. Check back soon!</p>
        <a href="courses.php" class="btn btn-primary">View All Courses</a>
      </div>
    <?php else: ?>
    <div class="courses-grid" id="coursesGrid">
      <?php foreach ($courses as $course): ?>
      <!-- data-name used by the JS search filter -->
      <div class="course-card" data-name="<?= htmlspecialchars(strtolower($course['course_name'])) ?>">
        <div class="cc-icon-wrap"><?= htmlspecialchars($course['icon']) ?></div>
        <div class="cc-body">
          <span class="cc-id">Course #<?= $course['id'] ?></span>
          <h3><?= htmlspecialchars($course['course_name']) ?></h3>
          <p><?= htmlspecialchars($course['description']) ?></p>
          <div class="cc-meta">
            <span class="cc-level cc-level-<?= strtolower($course['level']) ?>">
              <?= htmlspecialchars($course['level']) ?>
            </span>
            <span class="cc-dur">⏱ <?= htmlspecialchars($course['duration']) ?></span>
          </div>
        </div>
        <div class="cc-foot">
          <a href="contact.php" class="btn btn-sm">Enroll Now →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- No search results message (shown by JS) -->
    <div class="empty-state" id="noSearchResults" style="display:none">
      <div class="empty-icon">🔍</div>
      <h3>No matches found</h3>
      <p>Try a different search term.</p>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php renderFooter(); ?>
