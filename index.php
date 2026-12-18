<?php
/**
 * index.php
 * หน้าแรกของ PHAT MBA Portal (ดึงข้อมูลจริงจาก MySQL/MariaDB ผ่าน PDO)
 */

declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$highlights = [];
$categories = [];
$courses = [];
$facultyList = [];
$tracks = [];
$dbError = '';

try {
    $pdo = getDbConnection();

    $highlights = $pdo->query(
        'SELECT highlight_id, icon, title, description
         FROM program_highlights
         WHERE is_active = 1
         ORDER BY sort_order ASC, highlight_id ASC'
    )->fetchAll();

    $categories = $pdo->query(
        'SELECT category_id, slug, label_th
         FROM course_categories
         ORDER BY sort_order ASC, category_id ASC'
    )->fetchAll();

    $courses = $pdo->query(
        'SELECT c.course_id, c.course_slug, c.course_code, c.title, c.summary,
                c.description, c.credits, c.format,
                cc.slug AS category_slug, cc.label_th AS category_label
         FROM courses c
         INNER JOIN course_categories cc ON c.category_id = cc.category_id
         WHERE c.is_active = 1
         ORDER BY c.course_code ASC'
    )->fetchAll();

    $facultyList = $pdo->query(
        'SELECT faculty_id, initials, full_name, role_title, bio
         FROM faculty
         WHERE is_active = 1
         ORDER BY faculty_id ASC'
    )->fetchAll();

    $tracks = $pdo->query(
        'SELECT track_id, track_code, track_name
         FROM program_tracks
         WHERE is_active = 1
         ORDER BY track_id ASC'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Database connection error in index.php: ' . $ex->getMessage());
    $dbError = 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบว่าได้เปิด MySQL ใน XAMPP และนำเข้าไฟล์ schema.sql แล้ว';
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="PHAT MBA — หลักสูตรบริหารธุรกิจมหาบัณฑิตระดับพรีเมียม ผสานวิสัยทัศน์ผู้นำยุคใหม่และนวัตกรรมธุรกิจ" />
  <title>PHAT MBA | Executive &amp; Modern Business Administration</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Noto+Sans+Thai:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet"
  />

  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <div class="ambient-bg" aria-hidden="true">
    <span class="orb orb--platinum"></span>
    <span class="orb orb--charcoal"></span>
    <span class="orb orb--soft"></span>
  </div>

  <a class="skip-link" href="#main-content">ข้ามไปยังเนื้อหาหลัก</a>

  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <a href="#hero" class="brand" aria-label="PHAT MBA หน้าแรก">
        <span class="brand-monogram" aria-hidden="true">P</span>
        <span class="brand-text">
          <span class="brand-title">PHAT <em>MBA</em></span>
          <span class="brand-subtitle">School of Executive Leadership</span>
        </span>
      </a>

      <button
        type="button"
        class="nav-toggle"
        id="nav-toggle"
        aria-expanded="false"
        aria-controls="primary-nav"
        aria-label="เปิดเมนูนำทาง"
      >
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>

      <nav class="primary-nav" id="primary-nav" aria-label="เมนูหลัก">
        <ul class="nav-list">
          <li><a href="#hero" class="nav-link is-active">หน้าแรก</a></li>
          <li><a href="#highlights" class="nav-link">จุดเด่นหลักสูตร</a></li>
          <li><a href="#curriculum" class="nav-link">รายวิชา</a></li>
          <li><a href="#faculty" class="nav-link">คณาจารย์</a></li>
          <li><a href="#admission" class="nav-link nav-link--cta">สมัครเรียน / ติดต่อ</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main-content">
    <?php if ($dbError !== ''): ?>
      <div class="container" style="padding-top: 6.5rem;">
        <div class="notice-banner" role="alert" style="border-color: #b91c1c; color: #991b1b;">
          <strong>แจ้งเตือนการเชื่อมต่อฐานข้อมูล:</strong> <?= e($dbError) ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- 1. Hero Section -->
    <section class="hero section" id="hero">
      <div class="container hero-grid">
        <div class="hero-content reveal">
          <div class="eyebrow">
            <span class="eyebrow-dot" aria-hidden="true"></span>
            <span>Executive &amp; Innovation MBA • Intake 2026</span>
          </div>
          <h1 class="hero-title">
            ยกระดับวิสัยทัศน์ผู้นำ
            <span class="text-gradient">สู่อนาคตธุรกิจระดับสากล</span>
          </h1>
          <p class="hero-lead">
            หลักสูตร <strong>PHAT MBA</strong> ออกแบบมาเพื่อผู้บริหารและผู้ประกอบการยุคใหม่
            ผสานศาสตร์แห่งกลยุทธ์ การเงิน นวัตกรรมดิจิทัล และเครือข่ายผู้นำระดับแนวหน้า
            ภายใต้บรรยากาศการเรียนรู้ที่ประณีตและทันสมัย
          </p>
          <div class="hero-actions">
            <a href="#admission" class="btn btn-primary">
              <span>กรอกแบบฟอร์มสนใจสมัครเรียน</span>
              <span class="btn-arrow" aria-hidden="true">→</span>
            </a>
            <a href="#curriculum" class="btn btn-secondary">สำรวจรายวิชาทั้งหมด</a>
          </div>

          <dl class="hero-metrics" aria-label="ข้อมูลสรุปหลักสูตร">
            <div class="metric-card">
              <dt>ระยะเวลาศึกษา</dt>
              <dd>18 เดือน</dd>
            </div>
            <div class="metric-card">
              <dt>รูปแบบการเรียน</dt>
              <dd>Hybrid Executive</dd>
            </div>
            <div class="metric-card">
              <dt>เครือข่ายศิษย์เก่า</dt>
              <dd>1,200+ ผู้นำ</dd>
            </div>
          </dl>
        </div>

        <aside class="hero-showcase reveal" aria-label="ภาพรวมโปรแกรม PHAT MBA">
          <div class="luxury-card-frame">
            <div class="luxury-badge">Live Database • MySQL + PDO</div>
            <div class="showcase-emblem" aria-hidden="true">
              <div class="emblem-ring"></div>
              <div class="emblem-core">MBA</div>
            </div>
            <h2 class="showcase-title">The Signature Curriculum</h2>
            <p class="showcase-desc">
              เรียนรู้จากกรณีศึกษาจริงระดับโลก พร้อม Executive Coaching แบบตัวต่อตัว
            </p>
            <ul class="showcase-tags">
              <li>Strategic Leadership</li>
              <li>AI &amp; Digital Venture</li>
              <li>Luxury Brand &amp; Finance</li>
            </ul>
            <div class="showcase-footer">
              <span>เปิดรับสมัครรอบถัดไป</span>
              <strong>มิถุนายน 2026</strong>
            </div>
          </div>
        </aside>
      </div>
    </section>

    <!-- 2. Program Highlights (Loaded from MySQL) -->
    <section class="section section--tinted" id="highlights">
      <div class="container">
        <header class="section-header reveal">
          <p class="section-kicker">Why PHAT MBA</p>
          <h2 class="section-title">เอกลักษณ์แห่งการเรียนรู้ระดับผู้บริหาร</h2>
          <p class="section-subtitle">
            ทุกองค์ประกอบของหลักสูตรถูกคัดสรรอย่างพิถีพิถัน เพื่อสร้างผู้นำที่ทั้งเฉียบคมทางกลยุทธ์และเข้าใจบริบทธุรกิจยุคใหม่
          </p>
        </header>

        <div class="highlights-grid" id="highlights-grid">
          <?php foreach ($highlights as $index => $item): ?>
            <article class="luxury-card reveal" style="transition-delay: <?= (int) $index * 60 ?>ms;">
              <div class="card-icon" aria-hidden="true"><?= e($item['icon']) ?></div>
              <h3 class="card-title"><?= e($item['title']) ?></h3>
              <p class="card-text"><?= e($item['description']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 3. Curriculum & Courses (Loaded from MySQL + Filter + Modal) -->
    <section class="section" id="curriculum">
      <div class="container">
        <header class="section-header reveal">
          <p class="section-kicker">Academic Excellence</p>
          <h2 class="section-title">โครงสร้างหลักสูตรและรายวิชาเด่น</h2>
          <p class="section-subtitle">
            เลือกกรองรายวิชาตามกลุ่มทักษะ และคลิกที่การ์ดเพื่อดูรายละเอียดคำอธิบายรายวิชาจากฐานข้อมูล
          </p>
        </header>

        <div class="filter-bar reveal" role="tablist" aria-label="ตัวกรองหมวดหมู่รายวิชา">
          <button type="button" class="filter-chip is-active" data-category="all" role="tab" aria-selected="true">
            ทั้งหมด
          </button>
          <?php foreach ($categories as $cat): ?>
            <button
              type="button"
              class="filter-chip"
              data-category="<?= e($cat['slug']) ?>"
              role="tab"
              aria-selected="false"
            >
              <?= e($cat['label_th']) ?>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="courses-grid" id="courses-grid" aria-live="polite">
          <?php foreach ($courses as $index => $course): ?>
            <article
              class="luxury-card course-card reveal"
              tabindex="0"
              role="button"
              aria-label="ดูรายละเอียดวิชา <?= e($course['title']) ?>"
              style="transition-delay: <?= (int) $index * 55 ?>ms;"
              data-category="<?= e($course['category_slug']) ?>"
              data-category-label="<?= e($course['category_label']) ?>"
              data-code="<?= e($course['course_code']) ?>"
              data-title="<?= e($course['title']) ?>"
              data-description="<?= e($course['description']) ?>"
              data-credits="<?= e((string) $course['credits'] . ' หน่วยกิต') ?>"
              data-format="<?= e($course['format']) ?>"
            >
              <div class="course-top">
                <span class="course-badge"><?= e($course['category_label']) ?></span>
                <span class="course-code"><?= e($course['course_code']) ?></span>
              </div>
              <div>
                <h3 class="card-title"><?= e($course['title']) ?></h3>
                <p class="card-text"><?= e($course['summary']) ?></p>
              </div>
              <div class="course-footer">
                <span><?= e((string) $course['credits']) ?> หน่วยกิต</span>
                <span>ดูรายละเอียด →</span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 4. Faculty & Mentors (Loaded from MySQL) -->
    <section class="section section--tinted" id="faculty">
      <div class="container">
        <header class="section-header reveal">
          <p class="section-kicker">Distinguished Faculty</p>
          <h2 class="section-title">คณาจารย์และผู้ทรงคุณวุฒิ</h2>
          <p class="section-subtitle">
            ถ่ายทอดองค์ความรู้จากทั้งนักวิชาการชั้นนำและผู้บริหารระดับสูงในอุตสาหกรรม
          </p>
        </header>

        <div class="faculty-grid" id="faculty-grid">
          <?php foreach ($facultyList as $index => $member): ?>
            <article class="luxury-card faculty-card reveal" style="transition-delay: <?= (int) $index * 70 ?>ms;">
              <div class="faculty-avatar" aria-hidden="true"><?= e($member['initials']) ?></div>
              <h3 class="card-title"><?= e($member['full_name']) ?></h3>
              <p class="faculty-role"><?= e($member['role_title']) ?></p>
              <p class="card-text"><?= e($member['bio']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 5. Admission & Inquiry Form (Client-side + PHP/MySQL Persistence) -->
    <section class="section" id="admission">
      <div class="container admission-layout">
        <div class="admission-info reveal">
          <p class="section-kicker">Admissions &amp; Inquiry</p>
          <h2 class="section-title">เริ่มต้นเส้นทาง PHAT MBA</h2>
          <p class="admission-desc">
            กรอกข้อมูลด้านล่างเพื่อส่งใบสมัครหรือนัดหมายพูดคุยกับที่ปรึกษาหลักสูตร ข้อมูลจะถูกตรวจสอบและบันทึกเข้าสู่ฐานข้อมูลอย่างปลอดภัย
          </p>

          <div class="notice-banner" role="note">
            <strong>หมายเหตุระบบ (PHP + MySQL PDO):</strong>
            แบบฟอร์มนี้ส่งข้อมูลแบบ <code>POST</code> ไปยัง <code>process_admission.php</code>
            เพื่อตรวจสอบความถูกต้องฝั่ง Server (Server-side Validation) และบันทึกลงฐานข้อมูล <code>phat_mba</code> ด้วย Prepared Statements
          </div>

          <ul class="admission-checklist">
            <li><span aria-hidden="true">✦</span> วุฒิปริญญาตรีขึ้นไป ไม่จำกัดสาขา</li>
            <li><span aria-hidden="true">✦</span> ประสบการณ์ทำงานหรือบริหารธุรกิจอย่างน้อย 2 ปี</li>
            <li><span aria-hidden="true">✦</span> นัดหมายพูดคุยกับที่ปรึกษาหลักสูตรแบบ Private Session</li>
          </ul>
        </div>

        <div class="form-card reveal">
          <form id="admission-form" action="process_admission.php" method="POST" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label for="fullName">ชื่อ-นามสกุล <span class="req">*</span></label>
                <input
                  type="text"
                  id="fullName"
                  name="fullName"
                  placeholder="เช่น นภัสสร วงศ์สุวรรณ"
                  autocomplete="name"
                  required
                />
                <p class="field-error" id="error-fullName" aria-live="polite"></p>
              </div>
            </div>

            <div class="form-row form-row--2">
              <div class="form-group">
                <label for="email">อีเมลติดต่อ <span class="req">*</span></label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  placeholder="name@company.com"
                  autocomplete="email"
                  required
                />
                <p class="field-error" id="error-email" aria-live="polite"></p>
              </div>

              <div class="form-group">
                <label for="phone">เบอร์โทรศัพท์ <span class="req">*</span></label>
                <input
                  type="tel"
                  id="phone"
                  name="phone"
                  placeholder="0812345678"
                  autocomplete="tel"
                  required
                />
                <p class="field-error" id="error-phone" aria-live="polite"></p>
              </div>
            </div>

            <div class="form-row form-row--2">
              <div class="form-group">
                <label for="track">กลุ่มวิชาที่สนใจ <span class="req">*</span></label>
                <select id="track" name="track" required>
                  <option value="">-- กรุณาเลือกกลุ่มวิชา --</option>
                  <?php foreach ($tracks as $track): ?>
                    <option value="<?= e($track['track_code']) ?>">
                      <?= e($track['track_name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <p class="field-error" id="error-track" aria-live="polite"></p>
              </div>

              <div class="form-group">
                <label for="experience">ประสบการณ์ทำงาน (ปี) <span class="req">*</span></label>
                <input
                  type="number"
                  id="experience"
                  name="experience"
                  min="0"
                  max="50"
                  placeholder="เช่น 5"
                  required
                />
                <p class="field-error" id="error-experience" aria-live="polite"></p>
              </div>
            </div>

            <div class="form-group">
              <label for="motivation">เป้าหมายในการเรียนต่อ MBA (ไม่บังคับ)</label>
              <textarea
                id="motivation"
                name="motivation"
                rows="3"
                maxlength="400"
                placeholder="เล่าสั้น ๆ เกี่ยวกับเป้าหมายทางอาชีพหรือธุรกิจของคุณ..."
              ></textarea>
              <div class="char-counter"><span id="char-count">0</span> / 400 ตัวอักษร</div>
            </div>

            <div class="form-group form-group--checkbox">
              <label class="checkbox-label">
                <input type="checkbox" id="consent" name="consent" required />
                <span>
                  ยินยอมให้ระบบตรวจสอบและบันทึกข้อมูลการสมัครเข้าสู่ฐานข้อมูล PHAT MBA
                  <span class="req">*</span>
                </span>
              </label>
              <p class="field-error" id="error-consent" aria-live="polite"></p>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary btn-full">
                ส่งข้อมูลและบันทึกลงฐานข้อมูล
              </button>
              <button type="reset" class="btn btn-ghost" id="reset-form-btn">
                ล้างข้อมูล
              </button>
            </div>
          </form>

          <div class="validation-preview" id="validation-preview" hidden aria-live="polite"></div>
        </div>
      </div>
    </section>
  </main>

  <!-- Course Detail Modal -->
  <div class="modal-backdrop" id="course-modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-dialog">
      <button type="button" class="modal-close" id="modal-close" aria-label="ปิดหน้าต่างรายละเอียด">✕</button>
      <span class="modal-category" id="modal-category"></span>
      <h3 class="modal-title" id="modal-title"></h3>
      <p class="modal-code" id="modal-code"></p>
      <p class="modal-desc" id="modal-desc"></p>
      <div class="modal-meta">
        <div><span>หน่วยกิต</span><strong id="modal-credits"></strong></div>
        <div><span>รูปแบบ</span><strong id="modal-format"></strong></div>
      </div>
      <div class="modal-footer">
        <a href="#admission" class="btn btn-primary btn-full" id="modal-apply-btn">สนใจกลุ่มวิชานี้</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <p class="footer-brand">PHAT <em>MBA</em></p>
        <p class="footer-copy">Executive Business Administration • PHP &amp; MySQL PDO Edition</p>
      </div>
      <p class="footer-note">© 2026 PHAT MBA Portal</p>
    </div>
  </footer>

  <script src="js/app.js"></script>
</body>
</html>
