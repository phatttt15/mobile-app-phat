<?php
/**
 * process_admission.php
 * ตัวรับข้อมูล ตรวจสอบความถูกต้องฝั่ง Server และบันทึกลงฐานข้อมูล MySQL/MariaDB ด้วย PDO
 */

declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
date_default_timezone_set('Asia/Bangkok');

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];
$savedInquiryId = null;
$selectedTrackName = '';

$data = [
    'fullName'   => '',
    'email'      => '',
    'phone'      => '',
    'track'      => '',
    'experience' => '',
    'motivation' => '',
    'consent'    => false,
];

if ($isPost) {
    // 1. รับค่าจาก $_POST และตัดช่องว่างหัว-ท้าย
    $data['fullName']   = trim((string) ($_POST['fullName'] ?? ''));
    $data['email']      = trim((string) ($_POST['email'] ?? ''));
    $data['phone']      = trim((string) ($_POST['phone'] ?? ''));
    $data['track']      = trim((string) ($_POST['track'] ?? ''));
    $rawExperience      = trim((string) ($_POST['experience'] ?? ''));
    $data['motivation'] = trim((string) ($_POST['motivation'] ?? ''));
    $data['consent']    = isset($_POST['consent']);

    // 2. Server-side Validation
    if ($data['fullName'] === '') {
        $errors['fullName'] = 'กรุณากรอกชื่อ-นามสกุล';
    } elseif (mb_strlen($data['fullName'], 'UTF-8') < 3 || mb_strlen($data['fullName'], 'UTF-8') > 150) {
        $errors['fullName'] = 'ชื่อ-นามสกุลต้องมีความยาวระหว่าง 3 ถึง 150 ตัวอักษร';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'กรุณากรอกอีเมลติดต่อ';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($data['email'], 'UTF-8') > 150) {
        $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง (เช่น name@company.com)';
    }

    $phoneDigits = preg_replace('/[\s-]+/', '', $data['phone']) ?? '';
    if ($phoneDigits === '') {
        $errors['phone'] = 'กรุณากรอกเบอร์โทรศัพท์';
    } elseif (!preg_match('/^0\d{8,9}$/', $phoneDigits)) {
        $errors['phone'] = 'กรุณากรอกเบอร์โทรศัพท์ 9-10 หลักขึ้นต้นด้วย 0';
    } else {
        $data['phone'] = $phoneDigits;
    }

    if ($data['track'] === '') {
        $errors['track'] = 'กรุณาเลือกกลุ่มวิชาที่สนใจ';
    }

    $expInt = false;
    if ($rawExperience === '') {
        $errors['experience'] = 'กรุณาระบุจำนวนปีประสบการณ์ทำงาน';
    } else {
        $expInt = filter_var($rawExperience, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 50],
        ]);
        if ($expInt === false) {
            $errors['experience'] = 'กรุณาระบุประสบการณ์ทำงานเป็นตัวเลข 0 ถึง 50 ปี';
        } else {
            $data['experience'] = (string) $expInt;
        }
    }

    if (mb_strlen($data['motivation'], 'UTF-8') > 400) {
        $errors['motivation'] = 'เป้าหมายในการเรียนต่อต้องไม่เกิน 400 ตัวอักษร';
    }

    if (!$data['consent']) {
        $errors['consent'] = 'กรุณายืนยันการยินยอมให้บันทึกข้อมูลลงฐานข้อมูล';
    }

    // 3. ตรวจสอบ track_id จากฐานข้อมูล และบันทึกข้อมูลด้วย Prepared Statements
    if (empty($errors)) {
        try {
            $pdo = getDbConnection();

            // ตรวจสอบว่า track_code มีอยู่จริงและเปิดใช้งานอยู่
            $trackStmt = $pdo->prepare(
                'SELECT track_id, track_name
                 FROM program_tracks
                 WHERE track_code = :track_code AND is_active = 1
                 LIMIT 1'
            );
            $trackStmt->execute([':track_code' => $data['track']]);
            $trackRow = $trackStmt->fetch();

            if (!$trackRow) {
                $errors['track'] = 'ไม่พบกลุ่มวิชาที่เลือกในระบบ';
            } else {
                $selectedTrackName = $trackRow['track_name'];

                $insertStmt = $pdo->prepare(
                    'INSERT INTO admission_inquiries
                        (full_name, email, phone, track_id, experience_years, motivation, consent_accepted, status)
                     VALUES
                        (:full_name, :email, :phone, :track_id, :experience_years, :motivation, :consent_accepted, :status)'
                );

                $insertStmt->execute([
                    ':full_name'        => $data['fullName'],
                    ':email'            => $data['email'],
                    ':phone'            => $data['phone'],
                    ':track_id'         => (int) $trackRow['track_id'],
                    ':experience_years' => (int) $expInt,
                    ':motivation'       => $data['motivation'] !== '' ? $data['motivation'] : null,
                    ':consent_accepted' => 1,
                    ':status'           => 'pending',
                ]);

                $savedInquiryId = (int) $pdo->lastInsertId();
            }
        } catch (PDOException $ex) {
            error_log('Database error in process_admission.php: ' . $ex->getMessage());
            $errors['database'] = 'เกิดข้อผิดพลาดในการเชื่อมต่อหรือบันทึกข้อมูลลงฐานข้อมูล กรุณาลองใหม่อีกครั้ง';
        }
    }
}

$submittedAt = date('d/m/Y H:i:s');
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ผลการบันทึกข้อมูล | PHAT MBA</title>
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

  <header class="site-header scrolled">
    <div class="container header-inner">
      <a href="index.php" class="brand" aria-label="PHAT MBA หน้าแรก">
        <span class="brand-monogram" aria-hidden="true">P</span>
        <span class="brand-text">
          <span class="brand-title">PHAT <em>MBA</em></span>
          <span class="brand-subtitle">School of Executive Leadership</span>
        </span>
      </a>
      <a href="index.php#admission" class="btn btn-sm btn-outline">กลับไปหน้าแบบฟอร์ม</a>
    </div>
  </header>

  <main class="section" style="padding-top: 7.5rem; min-height: 85vh;">
    <div class="container" style="max-width: 760px;">
      <div class="form-card">
        <?php if (!$isPost): ?>
          <div class="validation-preview" style="margin-top: 0;">
            <div class="preview-header">
              <span class="preview-badge">Direct Access (GET)</span>
              <h3>ยังไม่มีข้อมูลที่ส่งมาจากแบบฟอร์ม</h3>
            </div>
            <p class="preview-note">
              กรุณากรอกและส่งข้อมูลผ่านหน้าแบบฟอร์มหลัก เพื่อส่งคำขอแบบ <code>POST</code> มายังหน้านี้
            </p>
            <div class="form-actions" style="margin-top: 1.25rem;">
              <a href="index.php#admission" class="btn btn-primary">ไปที่แบบฟอร์มสมัคร</a>
            </div>
          </div>

        <?php elseif (!empty($errors)): ?>
          <div class="validation-preview" style="margin-top: 0; border-color: #b91c1c;">
            <div class="preview-header">
              <span class="preview-badge" style="background: #b91c1c;">Validation Failed • PHP</span>
              <h3>ไม่สามารถบันทึกข้อมูลได้</h3>
            </div>
            <p class="preview-note">
              กรุณาตรวจสอบรายการด้านล่างแล้วกลับไปแก้ไขข้อมูลให้ครบถ้วนถูกต้อง:
            </p>
            <ul style="margin: 0 0 1.25rem 1.25rem; color: #991b1b; line-height: 1.7;">
              <?php foreach ($errors as $message): ?>
                <li><?= e($message) ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="form-actions">
              <a href="index.php#admission" class="btn btn-primary">กลับไปแก้ไขข้อมูล</a>
            </div>
          </div>

        <?php else: ?>
          <div class="validation-preview" style="margin-top: 0;">
            <div class="preview-header">
              <span class="preview-badge">Saved to MySQL • Inquiry #<?= e((string) $savedInquiryId) ?></span>
              <h3>บันทึกข้อมูลการสมัครเรียบร้อยแล้ว</h3>
            </div>
            <p class="preview-note">
              ข้อมูลทั้งหมดผ่านการตรวจสอบและบันทึกลงฐานข้อมูล <code>phat_mba</code> เมื่อเวลา <?= e($submittedAt) ?> น.
            </p>

            <dl class="preview-summary">
              <div>
                <dt>รหัสอ้างอิง</dt>
                <dd>#<?= e((string) $savedInquiryId) ?></dd>
              </div>
              <div>
                <dt>ชื่อ-นามสกุล</dt>
                <dd><?= e($data['fullName']) ?></dd>
              </div>
              <div>
                <dt>อีเมลติดต่อ</dt>
                <dd><?= e($data['email']) ?></dd>
              </div>
              <div>
                <dt>เบอร์โทรศัพท์</dt>
                <dd><?= e($data['phone']) ?></dd>
              </div>
              <div>
                <dt>กลุ่มวิชาที่สนใจ</dt>
                <dd><?= e($selectedTrackName) ?></dd>
              </div>
              <div>
                <dt>ประสบการณ์ทำงาน</dt>
                <dd><?= e($data['experience']) ?> ปี</dd>
              </div>
              <div>
                <dt>เป้าหมายเพิ่มเติม</dt>
                <dd><?= $data['motivation'] !== '' ? nl2br(e($data['motivation'])) : 'ไม่ได้ระบุ' ?></dd>
              </div>
            </dl>

            <div class="form-actions" style="margin-top: 1.5rem;">
              <a href="index.php#admission" class="btn btn-primary">ส่งข้อมูลอีกครั้ง</a>
              <a href="index.php" class="btn btn-ghost">กลับหน้าหลัก</a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</body>
</html>
