/* ===================================================================
   script.js  —  EduSphere Education Website
   Features:
     1. Navbar scroll behaviour + active-link highlighting
     2. Mobile hamburger menu
     3. Scroll-reveal animations (IntersectionObserver)
     4. Hero progress-bar animation
     5. Live course search filter (courses.php)
     6. Contact form client-side validation
     7. Smooth anchor scrolling
   =================================================================== */

document.addEventListener('DOMContentLoaded', () => {

  /* ══════════════════════════════════════════════════════════════
     1. NAVBAR — compact on scroll + active link
  ══════════════════════════════════════════════════════════════ */
  const navbar = document.getElementById('navbar');

  function updateNavbar() {
    if (!navbar) return;
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }

  window.addEventListener('scroll', updateNavbar, { passive: true });
  updateNavbar(); // apply on load


  /* ══════════════════════════════════════════════════════════════
     2. MOBILE HAMBURGER MENU
  ══════════════════════════════════════════════════════════════ */
  const hamburger = document.getElementById('hamburger');
  const navLinks  = document.getElementById('navLinks');

  if (hamburger && navLinks) {
    hamburger.addEventListener('click', () => {
      const isOpen = navLinks.classList.toggle('open');
      hamburger.classList.toggle('open', isOpen);
      // Prevent background scroll while menu is open
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    // Close menu when a nav link is clicked
    navLinks.querySelectorAll('.nav-link, .nav-enroll').forEach(link => {
      link.addEventListener('click', () => closeMobileMenu());
    });

    // Close when clicking outside the navbar
    document.addEventListener('click', (e) => {
      if (!navbar.contains(e.target)) closeMobileMenu();
    });
  }

  function closeMobileMenu() {
    navLinks?.classList.remove('open');
    hamburger?.classList.remove('open');
    document.body.style.overflow = '';
  }


  /* ══════════════════════════════════════════════════════════════
     3. SCROLL-REVEAL ANIMATION
     Elements with class 'reveal' fade + slide in on entering
     the viewport (observed once per element).
  ══════════════════════════════════════════════════════════════ */
  const revealElements = document.querySelectorAll(
    '.course-card, .feature-card, .value-card, .team-card, ' +
    '.stat-item, .contact-card, .ap-item, .cc-body, .hv-card'
  );

  if (revealElements.length > 0 && 'IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry, i) => {
          if (entry.isIntersecting) {
            // Stagger sibling cards slightly for a wave effect
            const delay = (i % 4) * 80; // max 4 in a row
            setTimeout(() => {
              entry.target.style.opacity  = '1';
              entry.target.style.transform = 'translateY(0)';
            }, delay);
            revealObserver.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -60px 0px', threshold: 0.08 }
    );

    revealElements.forEach(el => {
      // Set initial hidden state via JS (avoids flash if CSS loads late)
      el.style.opacity   = '0';
      el.style.transform = 'translateY(22px)';
      el.style.transition = 'opacity .55s ease, transform .55s ease';
      revealObserver.observe(el);
    });
  }


  /* ══════════════════════════════════════════════════════════════
     4. HERO PROGRESS BARS
     Animate the .hv-fill bars using their data-width attribute.
  ══════════════════════════════════════════════════════════════ */
  const fills = document.querySelectorAll('.hv-fill[data-width]');

  if (fills.length > 0 && 'IntersectionObserver' in window) {
    const barObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const target = entry.target;
            const pct    = target.getAttribute('data-width') || '0';
            // Small delay so the animation is visible after page paint
            setTimeout(() => { target.style.width = pct + '%'; }, 300);
            barObserver.unobserve(target);
          }
        });
      },
      { threshold: 0.5 }
    );
    fills.forEach(f => barObserver.observe(f));
  }


  /* ══════════════════════════════════════════════════════════════
     5. LIVE COURSE SEARCH FILTER (courses.php only)
     Filters the visible course cards in real-time as the user
     types — no page reload required.
  ══════════════════════════════════════════════════════════════ */
  const searchInput    = document.getElementById('courseSearch');
  const coursesGrid    = document.getElementById('coursesGrid');
  const noResults      = document.getElementById('noSearchResults');

  if (searchInput && coursesGrid) {
    searchInput.addEventListener('input', () => {
      const query = searchInput.value.toLowerCase().trim();
      const cards = coursesGrid.querySelectorAll('.course-card');
      let visibleCount = 0;

      cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        const desc = card.querySelector('p')?.textContent.toLowerCase() || '';
        const matches = name.includes(query) || desc.includes(query);

        card.style.display = matches ? '' : 'none';
        if (matches) visibleCount++;
      });

      // Show / hide the "no results" message
      if (noResults) {
        noResults.style.display = visibleCount === 0 ? '' : 'none';
      }
    });
  }


  /* ══════════════════════════════════════════════════════════════
     6. CONTACT FORM — client-side validation
     Provides instant feedback before the PHP server validates.
     The PHP backend always re-validates for security.
  ══════════════════════════════════════════════════════════════ */
  const contactForm = document.getElementById('contactForm');

  if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
      // Clear previous JS errors
      clearJsErrors();

      let hasError = false;

      const name    = document.getElementById('name');
      const email   = document.getElementById('email');
      const message = document.getElementById('message');

      // Name validation
      if (name && name.value.trim().length < 2) {
        showJsError(name, 'Please enter your full name (at least 2 characters).');
        hasError = true;
      }

      // Email validation
      if (email) {
        const emailVal = email.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailVal) {
          showJsError(email, 'Please enter your email address.');
          hasError = true;
        } else if (!emailRegex.test(emailVal)) {
          showJsError(email, 'Please enter a valid email address.');
          hasError = true;
        }
      }

      // Message validation
      if (message && message.value.trim().length < 10) {
        showJsError(message, 'Please enter a message (at least 10 characters).');
        hasError = true;
      }

      if (hasError) {
        e.preventDefault(); // Stop form submission; let PHP handle valid submissions
        return;
      }

      // Show loading state on submit button
      const btn = document.getElementById('submitBtn');
      if (btn) {
        btn.disabled = true;
        btn.querySelector('.btn-text').textContent = 'Sending…';
      }
    });

    // Clear error styling when user starts correcting a field
    ['name', 'email', 'message'].forEach(id => {
      const field = document.getElementById(id);
      if (field) {
        field.addEventListener('input', () => {
          field.closest('.form-group')?.classList.remove('has-error');
          field.nextElementSibling?.remove();
        });
      }
    });
  }

  /** Attach a JS-generated error to a form field */
  function showJsError(field, msg) {
    const group = field.closest('.form-group');
    if (!group) return;
    group.classList.add('has-error');

    // Remove any previous JS error (avoid duplicates)
    const existing = group.querySelector('.js-error');
    existing?.remove();

    const span = document.createElement('span');
    span.className = 'form-error js-error';
    span.textContent = msg;
    field.insertAdjacentElement('afterend', span);
  }

  /** Remove all JS-generated error messages */
  function clearJsErrors() {
    document.querySelectorAll('.js-error').forEach(el => el.remove());
    document.querySelectorAll('.form-group.has-error').forEach(el => {
      // Only clear if there's no server-side error already present
      if (!el.querySelector('.form-error:not(.js-error)')) {
        el.classList.remove('has-error');
      }
    });
  }


  /* ══════════════════════════════════════════════════════════════
     7. SMOOTH ANCHOR SCROLLING
     Handles any <a href="#..."> that points to an on-page id.
  ══════════════════════════════════════════════════════════════ */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const targetId = anchor.getAttribute('href').slice(1);
      const target   = document.getElementById(targetId);
      if (!target) return;

      e.preventDefault();
      const offset = (navbar?.offsetHeight || 68) + 12;
      const top    = target.getBoundingClientRect().top + window.scrollY - offset;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });

}); // end DOMContentLoaded
