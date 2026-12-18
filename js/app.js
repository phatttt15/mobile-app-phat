/**
 * PHAT MBA Frontend Application (Vanilla JavaScript)
 * ครอบคลุม: Navigation, Scroll Animations, Mock Data Rendering, Course Modal, และ Form Validation
 */
(function () {
  'use strict';

  // DOM References
  const header = document.getElementById('site-header');
  const navToggle = document.getElementById('nav-toggle');
  const primaryNav = document.getElementById('primary-nav');
  const navLinks = Array.from(document.querySelectorAll('.nav-link'));

  const courseCards = Array.from(document.querySelectorAll('.course-card'));
  const filterChips = Array.from(document.querySelectorAll('.filter-chip'));

  const modal = document.getElementById('course-modal');
  const modalClose = document.getElementById('modal-close');
  const modalApplyBtn = document.getElementById('modal-apply-btn');

  const form = document.getElementById('admission-form');
  const resetBtn = document.getElementById('reset-form-btn');
  const motivationInput = document.getElementById('motivation');
  const charCountEl = document.getElementById('char-count');
  const previewBox = document.getElementById('validation-preview');
  const previewSummary = document.getElementById('preview-summary');

  /* ========================================================================
     1. Helper: Safe Element Builder & Scroll Reveal Observer
     ======================================================================== */
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
  );

  function observeReveals(root = document) {
    root.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));
  }

  function createEl(tag, className, text) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (text !== undefined) el.textContent = text;
    return el;
  }

  /* ========================================================================
     2. Navigation: Mobile Drawer, Sticky Header & Active Section Tracking
     ======================================================================== */
  function setMenuOpen(isOpen) {
    navToggle.setAttribute('aria-expanded', String(isOpen));
    primaryNav.classList.toggle('is-open', isOpen);
  }

  navToggle.addEventListener('click', () => {
    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
    setMenuOpen(!expanded);
  });

  navLinks.forEach((link) => {
    link.addEventListener('click', () => {
      setMenuOpen(false);
    });
  });

  window.addEventListener('scroll', () => {
    header.classList.toggle('is-scrolled', window.scrollY > 18);
  });

  // Highlight active nav link based on visible section
  const sections = Array.from(document.querySelectorAll('main section[id]'));
  const sectionObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const id = entry.target.getAttribute('id');
        navLinks.forEach((link) => {
          link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
        });
      });
    },
    { rootMargin: '-35% 0px -55% 0px' }
  );
  sections.forEach((sec) => sectionObserver.observe(sec));

  /* ========================================================================
     3. Course Filter & Card Modal Binding (Server-rendered from MySQL)
     ======================================================================== */
  function filterCourses(category = 'all') {
    courseCards.forEach((card) => {
      const matched = category === 'all' || card.dataset.category === category;
      card.hidden = !matched;
    });
  }

  courseCards.forEach((card) => {
    const openHandler = () => {
      openCourseModal({
        categoryLabel: card.dataset.categoryLabel || '',
        title: card.dataset.title || '',
        code: card.dataset.code || '',
        description: card.dataset.description || '',
        credits: card.dataset.credits || '',
        format: card.dataset.format || ''
      });
    };
    card.addEventListener('click', openHandler);
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openHandler();
      }
    });
  });

  // Course Category Filter
  filterChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      filterChips.forEach((btn) => {
        btn.classList.remove('is-active');
        btn.setAttribute('aria-selected', 'false');
      });
      chip.classList.add('is-active');
      chip.setAttribute('aria-selected', 'true');
      filterCourses(chip.dataset.category);
    });
  });

  /* ========================================================================
     4. Course Detail Modal
     ======================================================================== */
  function openCourseModal(course) {
    document.getElementById('modal-category').textContent = course.categoryLabel;
    document.getElementById('modal-title').textContent = course.title;
    document.getElementById('modal-code').textContent = `${course.code} • PHAT MBA Curriculum`;
    document.getElementById('modal-desc').textContent = course.description;
    document.getElementById('modal-credits').textContent = course.credits;
    document.getElementById('modal-format').textContent = course.format;
    modal.hidden = false;
    modalClose.focus();
  }

  function closeCourseModal() {
    modal.hidden = true;
  }

  modalClose.addEventListener('click', closeCourseModal);
  modalApplyBtn.addEventListener('click', closeCourseModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeCourseModal();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.hidden) closeCourseModal();
  });

  /* ========================================================================
     5. Form Validation (Frontend-Only, No Fake Save)
     ======================================================================== */
  const validators = {
    fullName: (value) => {
      const trimmed = value.trim();
      if (!trimmed) return 'กรุณากรอกชื่อ-นามสกุล';
      if (trimmed.length < 3) return 'ชื่อ-นามสกุลต้องมีอย่างน้อย 3 ตัวอักษร';
      return '';
    },
    email: (value) => {
      const trimmed = value.trim();
      if (!trimmed) return 'กรุณากรอกอีเมลติดต่อ';
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(trimmed)) return 'รูปแบบอีเมลไม่ถูกต้อง (เช่น name@company.com)';
      return '';
    },
    phone: (value) => {
      const digits = value.replace(/[\s-]/g, '');
      if (!digits) return 'กรุณากรอกเบอร์โทรศัพท์';
      if (!/^0\d{8,9}$/.test(digits)) return 'กรุณากรอกเบอร์โทรศัพท์ 9-10 หลักขึ้นต้นด้วย 0';
      return '';
    },
    track: (value) => {
      if (!value) return 'กรุณาเลือกกลุ่มวิชาที่สนใจ';
      return '';
    },
    experience: (value) => {
      if (value === '') return 'กรุณาระบุจำนวนปีประสบการณ์ทำงาน';
      const years = Number(value);
      if (Number.isNaN(years) || years < 0 || years > 50) {
        return 'กรุณาระบุตัวเลขระหว่าง 0 ถึง 50 ปี';
      }
      return '';
    },
    consent: (_value, inputEl) => {
      if (!inputEl.checked) return 'กรุณายืนยันการยินยอมส่งข้อมูลไปยังระบบ PHP';
      return '';
    }
  };

  function validateField(fieldName) {
    const input = form.elements[fieldName];
    const errorEl = document.getElementById(`error-${fieldName}`);
    const group = input ? input.closest('.form-group') : null;
    if (!input || !errorEl || !validators[fieldName]) return true;

    const errorMessage = validators[fieldName](input.value, input);
    errorEl.textContent = errorMessage;
    if (group) group.classList.toggle('has-error', Boolean(errorMessage));
    return !errorMessage;
  }

  // Real-time validation on blur/input
  Object.keys(validators).forEach((fieldName) => {
    const input = form.elements[fieldName];
    if (!input) return;
    const eventType = input.type === 'checkbox' || input.tagName === 'SELECT' ? 'change' : 'blur';
    input.addEventListener(eventType, () => validateField(fieldName));
  });

  // Character counter for motivation textarea
  motivationInput.addEventListener('input', () => {
    charCountEl.textContent = String(motivationInput.value.length);
  });

  form.addEventListener('submit', (e) => {
    const fieldNames = Object.keys(validators);
    const allValid = fieldNames.map((name) => validateField(name)).every(Boolean);

    if (!allValid) {
      e.preventDefault();
      previewBox.hidden = true;
      const firstErrorGroup = form.querySelector('.has-error input, .has-error select');
      if (firstErrorGroup) firstErrorGroup.focus();
      return;
    }

    // ผ่านการตรวจสอบฝั่ง Frontend แล้ว -> ปล่อยให้ Browser ส่งข้อมูลแบบ POST ไปยัง process_admission.php
  });

  resetBtn.addEventListener('click', () => {
    previewBox.hidden = true;
    charCountEl.textContent = '0';
    form.querySelectorAll('.has-error').forEach((g) => g.classList.remove('has-error'));
    form.querySelectorAll('.field-error').forEach((el) => {
      el.textContent = '';
    });
  });

  /* ========================================================================
     6. Initialize Page
     ======================================================================== */
  observeReveals(document);
  filterCourses('all');
})();
