-- ============================================================================
-- PHAT MBA Database Schema & Seed Data
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (XAMPP)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `phat_mba`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `phat_mba`;

-- ลบตารางเดิมตามลำดับ Foreign Key (กรณีต้องการรันซ้ำเพื่อทดสอบ)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `inquiry_notes`;
DROP TABLE IF EXISTS `admission_inquiries`;
DROP TABLE IF EXISTS `courses`;
DROP TABLE IF EXISTS `course_categories`;
DROP TABLE IF EXISTS `program_tracks`;
DROP TABLE IF EXISTS `faculty`;
DROP TABLE IF EXISTS `program_highlights`;
SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. ตาราง program_highlights (จุดเด่นหลักสูตรบนหน้าแรก)
-- ----------------------------------------------------------------------------
CREATE TABLE `program_highlights` (
  `highlight_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `icon`         VARCHAR(16)  NOT NULL,
  `title`        VARCHAR(100) NOT NULL,
  `description`  TEXT         NOT NULL,
  `sort_order`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`highlight_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. ตาราง faculty (คณาจารย์และที่ปรึกษาหลักสูตร)
-- ----------------------------------------------------------------------------
CREATE TABLE `faculty` (
  `faculty_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `initials`   VARCHAR(16)  NOT NULL,
  `full_name`  VARCHAR(150) NOT NULL,
  `role_title` VARCHAR(180) NOT NULL,
  `bio`        TEXT         NOT NULL,
  `email`      VARCHAR(150) NULL,
  `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`faculty_id`),
  UNIQUE KEY `uq_faculty_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. ตาราง course_categories (หมวดหมู่รายวิชาสำหรับ Filter)
-- ----------------------------------------------------------------------------
CREATE TABLE `course_categories` (
  `category_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`        VARCHAR(50)  NOT NULL,
  `label_th`    VARCHAR(100) NOT NULL,
  `sort_order`  TINYINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_category_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. ตาราง program_tracks (กลุ่มวิชาที่สนใจในฟอร์มสมัครเรียน)
-- ----------------------------------------------------------------------------
CREATE TABLE `program_tracks` (
  `track_id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `track_code`   VARCHAR(60)  NOT NULL,
  `track_name`   VARCHAR(150) NOT NULL,
  `description`  TEXT         NULL,
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`track_id`),
  UNIQUE KEY `uq_track_code` (`track_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. ตาราง courses (รายวิชาในหลักสูตร PHAT MBA)
-- ----------------------------------------------------------------------------
CREATE TABLE `courses` (
  `course_id`       INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `course_slug`     VARCHAR(30)      NOT NULL,
  `course_code`     VARCHAR(20)      NOT NULL,
  `category_id`     INT UNSIGNED     NOT NULL,
  `lead_faculty_id` INT UNSIGNED     NULL,
  `title`           VARCHAR(180)     NOT NULL,
  `summary`         VARCHAR(300)     NOT NULL,
  `description`     TEXT             NOT NULL,
  `credits`         TINYINT UNSIGNED NOT NULL DEFAULT 3,
  `format`          VARCHAR(120)     NOT NULL,
  `is_active`       TINYINT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (`course_id`),
  UNIQUE KEY `uq_course_slug` (`course_slug`),
  UNIQUE KEY `uq_course_code` (`course_code`),
  KEY `idx_courses_category` (`category_id`),
  KEY `idx_courses_faculty` (`lead_faculty_id`),
  CONSTRAINT `fk_courses_category`
    FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`category_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_courses_faculty`
    FOREIGN KEY (`lead_faculty_id`) REFERENCES `faculty` (`faculty_id`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. ตาราง admission_inquiries (ข้อมูลผู้สมัคร/สอบถามจากแบบฟอร์ม PHP)
-- ----------------------------------------------------------------------------
CREATE TABLE `admission_inquiries` (
  `inquiry_id`       INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `full_name`        VARCHAR(150)     NOT NULL,
  `email`            VARCHAR(150)     NOT NULL,
  `phone`            VARCHAR(15)      NOT NULL,
  `track_id`         INT UNSIGNED     NOT NULL,
  `experience_years` TINYINT UNSIGNED NOT NULL,
  `motivation`       VARCHAR(400)     NULL,
  `consent_accepted` TINYINT(1)       NOT NULL DEFAULT 1,
  `status`           ENUM('pending', 'contacted', 'scheduled', 'enrolled', 'archived')
                                      NOT NULL DEFAULT 'pending',
  `submitted_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`inquiry_id`),
  KEY `idx_inquiries_email` (`email`),
  KEY `idx_inquiries_track` (`track_id`),
  KEY `idx_inquiries_status` (`status`),
  CONSTRAINT `fk_inquiries_track`
    FOREIGN KEY (`track_id`) REFERENCES `program_tracks` (`track_id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_experience_range`
    CHECK (`experience_years` BETWEEN 0 AND 50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. ตาราง inquiry_notes (บันทึกการนัดหมาย/ติดตามผลโดยที่ปรึกษาหลักสูตร)
-- ----------------------------------------------------------------------------
CREATE TABLE `inquiry_notes` (
  `note_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `inquiry_id` INT UNSIGNED NOT NULL,
  `faculty_id` INT UNSIGNED NULL,
  `note_text`  TEXT         NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`note_id`),
  KEY `idx_notes_inquiry` (`inquiry_id`),
  KEY `idx_notes_faculty` (`faculty_id`),
  CONSTRAINT `fk_notes_inquiry`
    FOREIGN KEY (`inquiry_id`) REFERENCES `admission_inquiries` (`inquiry_id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_notes_faculty`
    FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed Data (ข้อมูลจำลองสำหรับทดสอบระบบ)
-- ============================================================================

INSERT INTO `program_highlights` (`icon`, `title`, `description`, `sort_order`) VALUES
('✦', 'Executive Strategy', 'เจาะลึกการวางกลยุทธ์องค์กรระดับสูงด้วยกรณีศึกษาจริงจากบริษัทชั้นนำในเอเชียและยุโรป', 1),
('◈', 'AI & Digital Growth', 'ประยุกต์ใช้ AI, Data Analytics และโมเดลธุรกิจดิจิทัลเพื่อสร้างความได้เปรียบทางการแข่งขัน', 2),
('✧', 'Luxury & Brand Equity', 'เรียนรู้ศาสตร์การสร้างแบรนด์มูลค่าสูง ประสบการณ์ลูกค้า และกลยุทธ์ตลาดพรีเมียม', 3),
('❖', 'Private Networking', 'เชื่อมโยงเครือข่ายผู้บริหาร ผู้ก่อตั้งธุรกิจ และ Mentor ระดับ C-Level อย่างใกล้ชิด', 4);

INSERT INTO `faculty` (`initials`, `full_name`, `role_title`, `bio`, `email`) VALUES
('ดร.พ', 'รศ. ดร.ภัทราภรณ์ ศิริวัฒน์', 'ผู้อำนวยการหลักสูตร • Strategic Management', 'ผู้เชี่ยวชาญด้านกลยุทธ์องค์กรและการปรับตัวทางธุรกิจ ประสบการณ์ที่ปรึกษาองค์กรชั้นนำกว่า 15 ปี', 'pattraporn@phat-mba.ac.th'),
('ดร.ณ', 'ผศ. ดร.ณัฐพงศ์ วรางกูร', 'หัวหน้ากลุ่มวิชา • Corporate Finance & M&A', 'อดีตที่ปรึกษาทางการเงินและวาณิชธนกิจ เชี่ยวชาญด้านการประเมินมูลค่ากิจการและตลาดทุน', 'nattapong@phat-mba.ac.th'),
('อ.ป', 'ดร.ปวีณา อัครเดชา', 'ผู้เชี่ยวชาญ • Luxury Brand & Digital AI', 'นักกลยุทธ์แบรนด์ระดับภูมิภาคและผู้บุกเบิกการประยุกต์ใช้ AI ในประสบการณ์ลูกค้าพรีเมียม', 'paweena@phat-mba.ac.th');

INSERT INTO `course_categories` (`slug`, `label_th`, `sort_order`) VALUES
('strategy',   'กลยุทธ์และการจัดการ', 1),
('finance',    'การเงินและการลงทุน', 2),
('innovation', 'นวัตกรรมและดิจิทัล', 3),
('leadership', 'ภาวะผู้นำและแบรนด์', 4);

INSERT INTO `program_tracks` (`track_code`, `track_name`, `description`) VALUES
('Executive Strategy',         'Executive Strategy & Growth',   'มุ่งเน้นการวางกลยุทธ์องค์กรระดับสูงและการขยายธุรกิจ'),
('Digital & AI Venture',       'Digital & AI Venture',          'มุ่งเน้นการใช้ AI และนวัตกรรมดิจิทัลขับเคลื่อนธุรกิจ'),
('Wealth & Corporate Finance', 'Wealth & Corporate Finance',    'มุ่งเน้นการเงินองค์กร การประเมินมูลค่า และการลงทุน'),
('Luxury Brand Leadership',    'Luxury Brand Leadership',       'มุ่งเน้นการสร้างแบรนด์พรีเมียมและภาวะผู้นำ');

INSERT INTO `courses` (`course_slug`, `course_code`, `category_id`, `lead_faculty_id`, `title`, `summary`, `description`, `credits`, `format`) VALUES
('mba-101', 'MBA 701', 1, 1, 'Corporate Strategy & Competitive Advantage', 'วิเคราะห์โครงสร้างอุตสาหกรรมและการตัดสินใจเชิงกลยุทธ์ในสภาวะตลาดผันผวน', 'ศึกษาการออกแบบกลยุทธ์องค์กร การควบรวมกิจการ (M&A) การขยายตลาดสู่ระดับภูมิภาค และการบริหารพอร์ตโฟลิโอธุรกิจอย่างยั่งยืนผ่านกรณีศึกษาจริง', 3, 'Executive Seminar & Case Study'),
('mba-102', 'MBA 714', 2, 2, 'Strategic Corporate Finance & Valuation', 'การประเมินมูลค่ากิจการ โครงสร้างเงินทุน และการบริหารความเสี่ยงทางการเงิน', 'เจาะลึกการวิเคราะห์งบการเงินเชิงบริหาร การประเมินมูลค่าโครงการและกิจการ (DCF & Multiples) รวมถึงการระดมทุนสำหรับธุรกิจเติบโตสูง', 3, 'Workshop & Financial Modeling'),
('mba-103', 'MBA 722', 3, 3, 'AI Transformation & Data-Driven Decision', 'นำเทคโนโลยี AI และข้อมูลเชิงลึกมาขับเคลื่อนการตัดสินใจระดับผู้บริหาร', 'เรียนรู้กรอบการทรานส์ฟอร์มองค์กรด้วย AI การกำกับดูแลข้อมูล (Data Governance) และการประเมินความคุ้มค่าของการลงทุนด้านเทคโนโลยี', 3, 'Applied Lab & Guest Talk'),
('mba-104', 'MBA 730', 4, 3, 'Luxury Brand Management & Experience', 'กลยุทธ์การสร้างแบรนด์หรูหรา การเล่าเรื่อง และประสบการณ์ลูกค้าแบบไร้รอยต่อ', 'ทำความเข้าใจจิตวิทยาผู้บริโภคระดับพรีเมียม การวางตำแหน่งแบรนด์ (Brand Positioning) และการรักษาคุณค่าแบรนด์ในยุค Omni-channel', 3, 'Studio & Brand Critique'),
('mba-105', 'MBA 738', 4, 1, 'Executive Leadership & Negotiation', 'ศิลปะการเจรจาต่อรองระดับสูง การสื่อสารในภาวะวิกฤต และการสร้างวัฒนธรรมองค์กร', 'ฝึกปฏิบัติการเจรจาต่อรองทางธุรกิจ การบริหารความขัดแย้ง และการพัฒนาทักษะผู้นำที่สร้างแรงบันดาลใจให้กับทีมงานข้ามสายงาน', 3, 'Simulation & Coaching'),
('mba-106', 'MBA 745', 2, 2, 'Venture Capital & Sustainable Investing', 'การลงทุนในสตาร์ทอัพ ESG และการบริหารความมั่งคั่งเชิงกลยุทธ์', 'ศึกษาแนวคิดการลงทุนแบบ Venture Capital การประเมินความเสี่ยงด้านความยั่งยืน (ESG) และการจัดพอร์ตการลงทุนเพื่อการเติบโตระยะยาว', 3, 'Pitch Review & Seminar');

INSERT INTO `admission_inquiries` (`full_name`, `email`, `phone`, `track_id`, `experience_years`, `motivation`, `consent_accepted`, `status`) VALUES
('นภัสสร วงศ์สุวรรณ', 'napassorn.w@example.com', '0812345678', 1, 6, 'ต้องการต่อยอดทักษะการวางกลยุทธ์องค์กรเพื่อขยายธุรกิจครอบครัวสู่ตลาดอาเซียน', 1, 'scheduled'),
('ธนกร เจริญกิจ', 'thanakorn.c@example.com', '0898765432', 2, 4, 'สนใจการประยุกต์ใช้ AI กับธุรกิจค้าปลีกและการวิเคราะห์ข้อมูลลูกค้า', 1, 'contacted'),
('ศิริพร รัตนานนท์', 'siriporn.r@example.com', '0823456789', 3, 8, NULL, 1, 'pending');

INSERT INTO `inquiry_notes` (`inquiry_id`, `faculty_id`, `note_text`) VALUES
(1, 1, 'นัดหมาย Private Session ออนไลน์วันศุกร์ เวลา 14:00 น. เพื่อพูดคุยเรื่องทุนการศึกษาและแผนการเรียน'),
(2, 3, 'ส่งรายละเอียดวิชา MBA 722 และเอกสารแนะนำกลุ่มวิชา Digital & AI Venture ให้ผู้สมัครทางอีเมลแล้ว');
