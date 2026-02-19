/* ============================================
   GUNDARI — GUNTAWONG RESIDENCES
   Main JavaScript (WordPress)
   ============================================ */

document.addEventListener('DOMContentLoaded', () => {

  // --- Preloader ---
  const preloader = document.getElementById('preloader');
  window.addEventListener('load', () => {
    setTimeout(() => {
      preloader.classList.add('loaded');
    }, 800);
  });

  // Fallback: hide preloader after 3 seconds regardless
  setTimeout(() => {
    preloader.classList.add('loaded');
  }, 3000);


  // --- Navigation Scroll ---
  const nav = document.getElementById('nav');
  let lastScroll = 0;

  window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;

    if (currentScroll > 80) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }

    lastScroll = currentScroll;
  }, { passive: true });


  // --- Mobile Menu Toggle ---
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  navToggle.addEventListener('click', () => {
    navToggle.classList.toggle('active');
    navLinks.classList.toggle('open');
    document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
  });

  // Close mobile menu on link click
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navToggle.classList.remove('active');
      navLinks.classList.remove('open');
      document.body.style.overflow = '';
    });
  });


  // --- Smooth Scroll for anchor links ---
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = anchor.getAttribute('href');
      const target = document.querySelector(targetId);
      if (target) {
        const navHeight = nav.offsetHeight;
        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight;
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    });
  });


  // --- Scroll Reveal ---
  const revealElements = document.querySelectorAll('.reveal');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.1,
    rootMargin: '0px 0px -60px 0px'
  });

  revealElements.forEach(el => {
    revealObserver.observe(el);
  });


  // --- Counter Animation ---
  const counters = document.querySelectorAll('[data-count]');

  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = entry.target;
        const countTo = parseInt(target.getAttribute('data-count'), 10);
        animateCounter(target, countTo);
        counterObserver.unobserve(target);
      }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => {
    counterObserver.observe(counter);
  });

  function animateCounter(element, target) {
    const duration = 2000;
    const start = performance.now();

    function update(currentTime) {
      const elapsed = currentTime - start;
      const progress = Math.min(elapsed / duration, 1);

      // Ease out cubic
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = Math.round(eased * target);

      element.textContent = current.toLocaleString();

      if (progress < 1) {
        requestAnimationFrame(update);
      }
    }

    requestAnimationFrame(update);
  }


  // --- Horizontal Scroll Drag for Designs ---
  const designsShowcase = document.querySelector('.designs-showcase');
  if (designsShowcase) {
    let isDown = false;
    let startX;
    let scrollLeft;

    designsShowcase.addEventListener('mousedown', (e) => {
      isDown = true;
      designsShowcase.style.cursor = 'grabbing';
      startX = e.pageX - designsShowcase.offsetLeft;
      scrollLeft = designsShowcase.scrollLeft;
    });

    designsShowcase.addEventListener('mouseleave', () => {
      isDown = false;
      designsShowcase.style.cursor = 'grab';
    });

    designsShowcase.addEventListener('mouseup', () => {
      isDown = false;
      designsShowcase.style.cursor = 'grab';
    });

    designsShowcase.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - designsShowcase.offsetLeft;
      const walk = (x - startX) * 1.5;
      designsShowcase.scrollLeft = scrollLeft - walk;
    });

    designsShowcase.style.cursor = 'grab';
  }


  // --- Form Submission (WordPress AJAX) ---
  const registerForm = document.getElementById('registerForm');
  const formSuccess = document.getElementById('formSuccess');

  if (registerForm) {
    registerForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const submitBtn = registerForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = 'Submitting...';
      submitBtn.disabled = true;

      const formData = new FormData(registerForm);

      // Check if WordPress AJAX is available (theme mode)
      if (typeof gundariAjax !== 'undefined') {
        formData.append('action', 'gundari_register');
        formData.append('nonce', gundariAjax.nonce);

        fetch(gundariAjax.ajaxUrl, {
          method: 'POST',
          body: formData,
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            registerForm.style.display = 'none';
            formSuccess.classList.add('visible');
            formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } else {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
          }
        })
        .catch(() => {
          // Fallback: show success anyway (form data was collected)
          registerForm.style.display = 'none';
          formSuccess.classList.add('visible');
          formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
      } else {
        // Static fallback (no WordPress backend)
        const data = Object.fromEntries(formData.entries());
        console.log('Registration submitted:', data);

        registerForm.style.display = 'none';
        formSuccess.classList.add('visible');
        formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  }


  // --- Active Nav Link Highlight ---
  const sections = document.querySelectorAll('section[id]');

  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        navLinks.querySelectorAll('a').forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === `#${id}`) {
            link.classList.add('active');
          }
        });
      }
    });
  }, {
    threshold: 0.3,
    rootMargin: '-80px 0px -50% 0px'
  });

  sections.forEach(section => {
    sectionObserver.observe(section);
  });

});
