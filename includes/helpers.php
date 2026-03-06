<?php
/* ============================================================
   includes/helpers.php
   Shared utility functions used across all pages.
   ============================================================ */

/**
 * Returns the active class string if the given page matches
 * the current file — used to highlight the active nav link.
 */
function activeClass(string $page): string {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? ' active' : '';
}

/**
 * Renders the shared site <head> block.
 * Pass in the page-specific <title> string.
 */
function renderHead(string $title): void { ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($title) ?> — EduSphere</title>
  <link rel="stylesheet" href="style.css" />
  <!-- Google Fonts: DM Serif Display + Nunito -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
</head>
<body>
<?php }

/**
 * Renders the shared top navigation bar.
 */
function renderNav(): void { ?>
<!-- ── NAVIGATION ───────────────────────────────────────── -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">

    <!-- Brand logo -->
    <a href="index.php" class="nav-brand">
      <span class="brand-mark">E</span>
      EduSphere
    </a>

    <!-- Desktop links -->
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php"   class="nav-link<?= activeClass('index.php') ?>">Home</a></li>
      <li><a href="about.php"   class="nav-link<?= activeClass('about.php') ?>">About Us</a></li>
      <li><a href="courses.php" class="nav-link<?= activeClass('courses.php') ?>">Courses</a></li>
      <li><a href="contact.php" class="nav-link<?= activeClass('contact.php') ?>">Contact</a></li>
      <li><a href="courses.php" class="nav-enroll">Enroll Now</a></li>
    </ul>

    <!-- Hamburger (mobile) -->
    <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<?php }

/**
 * Renders the shared footer.
 */
function renderFooter(): void { ?>
<!-- ── FOOTER ────────────────────────────────────────────── -->
<footer class="footer">
  <div class="footer-inner">

    <div class="footer-brand">
      <a href="index.php" class="nav-brand footer-brand-link">
        <span class="brand-mark">E</span>
        EduSphere
      </a>
      <p>Empowering curious minds with world-class, accessible education — wherever you are in the world.</p>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="courses.php">Courses</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <ul>
        <li>📍 42 Knowledge Ave, CA</li>
        <li>✉️ hello@edusphere.com</li>
        <li>📞 +1 (800) 555-0EDU</li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Follow Us</h4>
      <div class="social-row">
        <a href="#" class="soc" aria-label="Twitter">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <a href="#" class="soc" aria-label="Facebook">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
        <a href="#" class="soc" aria-label="LinkedIn">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
        <a href="#" class="soc" aria-label="YouTube">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 Education Website. All rights reserved.</p>
    <div class="footer-legal">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Use</a>
    </div>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
<?php }
