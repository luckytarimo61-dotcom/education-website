<?php
/* ============================================================
   contact.php  —  Contact Us Page
   Handles the contact form submission: validates input,
   saves the message to the `messages` table, and shows
   a feedback message to the user.
   ============================================================ */

require_once 'db.php';
require_once 'includes/helpers.php';

// ── Form state variables ─────────────────────────────────────
$success = false;
$errors  = [];
$values  = ['name' => '', 'email' => '', 'message' => ''];

// ── Process POST submission ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitise & collect raw values
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    // Keep values for repopulating the form on error
    $values = compact('name', 'email', 'message');

    // 2. Validate
    if (empty($name)) {
        $errors['name'] = 'Please enter your full name.';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Name must be at least 2 characters.';
    }

    if (empty($email)) {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (empty($message)) {
        $errors['message'] = 'Please enter a message.';
    } elseif (strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters.';
    }

    // 3. Save to DB if no errors
    if (empty($errors)) {
        try {
            // Prepared statement prevents SQL injection
            $stmt = $pdo->prepare(
                'INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)'
            );
            $stmt->execute([
                ':name'    => $name,
                ':email'   => $email,
                ':message' => $message,
            ]);

            $success = true;

            // Reset values so the form renders empty after success
            $values = ['name' => '', 'email' => '', 'message' => ''];

        } catch (PDOException $e) {
            // Log in production; show generic error to user
            $errors['db'] = 'Sorry, something went wrong. Please try again later.';
        }
    }
}

renderHead('Contact Us');
renderNav();
?>

<!-- ── PAGE HERO ─────────────────────────────────────────────── -->
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">
      <span class="eyebrow-dot"></span>
      Get in Touch
    </span>
    <h1 class="page-hero-title">
      We'd Love to<br /><em>Hear From You</em>
    </h1>
    <p class="page-hero-sub">
      Whether you have a question about a course, need help enrolling,
      or just want to say hello — our team is ready to help.
    </p>
  </div>
  <div class="page-hero-wave">
    <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0 0 C360 60 1080 60 1440 0 L1440 60 L0 60 Z" fill="#f4f6fb"/>
    </svg>
  </div>
</section>


<!-- ── CONTACT GRID ──────────────────────────────────────────── -->
<section class="section-pad bg-soft">
  <div class="container">
    <div class="contact-grid">

      <!-- ── Left: Contact details ─────────────────────────── -->
      <div class="contact-info">
        <h2 class="section-title">Contact <em>Information</em></h2>
        <p class="body-text" style="margin:1rem 0 2rem">
          Reach out through any channel below or fill in the form
          and we will get back to you within 24 hours.
        </p>

        <div class="contact-cards">
          <div class="contact-card">
            <span class="cc-icon-small">📍</span>
            <div>
              <strong>Campus Address</strong>
              <p>42 Knowledge Avenue, Education City, CA 90210</p>
            </div>
          </div>
          <div class="contact-card">
            <span class="cc-icon-small">✉️</span>
            <div>
              <strong>Email</strong>
              <p>tarimo@edusphere.com</p>
            </div>
          </div>
          <div class="contact-card">
            <span class="cc-icon-small">📞</span>
            <div>
              <strong>Phone</strong>
              <p>+255 615-9278-55 EDU</p>
            </div>
          </div>
          <div class="contact-card">
            <span class="cc-icon-small">🕐</span>
            <div>
              <strong>Office Hours</strong>
              <p>Monday – Friday, 9 AM – 5 PM PST</p>
            </div>
          </div>
        </div>
      </div>


      <!-- ── Right: Contact form ───────────────────────────── -->
      <div class="form-card">
        <h3>Send a Message</h3>

        <?php if ($success): ?>
        <!-- ── Success banner ──────────────────────────────── -->
        <div class="alert alert-success">
          <span class="alert-icon">✅</span>
          <div>
            <strong>Message received!</strong>
            <p>Thank you for reaching out. We'll reply within 24 hours.</p>
          </div>
        </div>
        <?php endif; ?>

        <?php if (isset($errors['db'])): ?>
        <!-- ── Database error banner ───────────────────────── -->
        <div class="alert alert-error">
          <span class="alert-icon">⚠️</span>
          <div>
            <strong>Error</strong>
            <p><?= htmlspecialchars($errors['db']) ?></p>
          </div>
        </div>
        <?php endif; ?>

        <!-- Contact form — POST to this same page ─────────── -->
        <form method="POST" action="contact.php" id="contactForm" novalidate>

          <!-- Name -->
          <div class="form-group <?= isset($errors['name']) ? 'has-error' : '' ?>">
            <label for="name">Full Name</label>
            <input
              type="text"
              id="name"
              name="name"
              placeholder="e.g. Alex Johnson"
              value="<?= htmlspecialchars($values['name']) ?>"
              required
            />
            <?php if (isset($errors['name'])): ?>
            <span class="form-error"><?= htmlspecialchars($errors['name']) ?></span>
            <?php endif; ?>
          </div>

          <!-- Email -->
          <div class="form-group <?= isset($errors['email']) ? 'has-error' : '' ?>">
            <label for="email">Email Address</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="alex@example.com"
              value="<?= htmlspecialchars($values['email']) ?>"
              required
            />
            <?php if (isset($errors['email'])): ?>
            <span class="form-error"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
          </div>

          <!-- Subject (optional, no DB column needed) -->
          <div class="form-group">
            <label for="subject">Subject <span class="optional">(optional)</span></label>
            <select id="subject" name="subject">
              <option value="">— Select a topic —</option>
              <option>Course Enquiry</option>
              <option>Enrollment Help</option>
              <option>Technical Support</option>
              <option>Partnership</option>
              <option>Other</option>
            </select>
          </div>

          <!-- Message -->
          <div class="form-group <?= isset($errors['message']) ? 'has-error' : '' ?>">
            <label for="message">Message</label>
            <textarea
              id="message"
              name="message"
              rows="5"
              placeholder="Tell us how we can help…"
              required
            ><?= htmlspecialchars($values['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?>
            <span class="form-error"><?= htmlspecialchars($errors['message']) ?></span>
            <?php endif; ?>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn-primary btn-full" id="submitBtn">
            <span class="btn-text">Send Message</span>
            <span class="btn-arrow">→</span>
          </button>

        </form>
      </div>

    </div>
  </div>
</section>

<?php renderFooter(); ?>
