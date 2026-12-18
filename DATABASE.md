# เอกสารออกแบบฐานข้อมูล — PHAT MBA Portal

เอกสารฉบับนี้สรุปการวิเคราะห์และออกแบบฐานข้อมูลเชิงสัมพันธ์ (Relational Database) สำหรับระบบ **PHAT MBA** โดยอ้างอิงจากโครงสร้างข้อมูลจริงใน [index.php](index.php), [js/data.js](js/data.js) และ [process_admission.php](process_admission.php)

---

## 1. การวิเคราะห์ข้อมูลที่ระบบจำเป็นต้องจัดเก็บ
จากฟังก์ชันการทำงานของเว็บแอปพลิเคชัน PHAT MBA ข้อมูลที่ระบบต้องจัดเก็บแบ่งออกเป็น 2 กลุ่มหลัก:
1. **ข้อมูลหลักสูตรและเนื้อหาเว็บไซต์ (Master / Catalog Data)** — เดิมถูกเก็บแบบ Hardcode ใน `js/data.js`
   - จุดเด่นของหลักสูตร (`program_highlights`)
   - หมวดหมู่รายวิชา (`course_categories`) สำหรับตัวกรอง (Filter Chips)
   - กลุ่มวิชาที่เปิดให้เลือกในแบบฟอร์ม (`program_tracks`)
   - รายละเอียดรายวิชา (`courses`)
   - ข้อมูลคณาจารย์และที่ปรึกษา (`faculty`)
2. **ข้อมูลการสมัครและสอบถามจากแบบฟอร์ม (Transactional Data)** — รับผ่าน `process_admission.php`
   - ข้อมูลผู้สนใจสมัครเรียน (`admission_inquiries`): ชื่อ-นามสกุล, อีเมล, เบอร์โทรศัพท์, กลุ่มวิชาที่สนใจ, ประสบการณ์ทำงาน, เป้าหมายเพิ่มเติม, การยินยอม และสถานะการติดตาม
   - บันทึกการติดตาม/นัดหมาย Private Session (`inquiry_notes`)

---

## 2. Entity และ Attribute

| Entity | คำอธิบาย | Attributes หลัก |
| :--- | :--- | :--- |
| **program_highlights** | จุดเด่นหลักสูตรบนหน้าแรก | `highlight_id`, `icon`, `title`, `description`, `sort_order`, `is_active` |
| **faculty** | คณาจารย์และที่ปรึกษาหลักสูตร | `faculty_id`, `initials`, `full_name`, `role_title`, `bio`, `email`, `is_active`, `created_at` |
| **course_categories** | หมวดหมู่รายวิชา | `category_id`, `slug`, `label_th`, `sort_order` |
| **program_tracks** | กลุ่มวิชาที่สนใจในแบบฟอร์ม | `track_id`, `track_code`, `track_name`, `description`, `is_active` |
| **courses** | รายวิชาในหลักสูตร | `course_id`, `course_slug`, `course_code`, `category_id`, `lead_faculty_id`, `title`, `summary`, `description`, `credits`, `format`, `is_active` |
| **admission_inquiries** | ข้อมูลผู้สมัครจากแบบฟอร์ม | `inquiry_id`, `full_name`, `email`, `phone`, `track_id`, `experience_years`, `motivation`, `consent_accepted`, `status`, `submitted_at`, `updated_at` |
| **inquiry_notes** | บันทึกการติดตามผลผู้สมัคร | `note_id`, `inquiry_id`, `faculty_id`, `note_text`, `created_at` |

---

## 3. Database Schema & 4. การกำหนด Data Type

ระบบใช้ Character Set `utf8mb4` และ Collation `utf8mb4_unicode_ci` เพื่อรองรับภาษาไทยและไอคอนสัญลักษณ์อย่างสมบูรณ์:

- **`INT UNSIGNED AUTO_INCREMENT`**: ใช้กับ Primary Key ของทุกตาราง
- **`VARCHAR(n)`**: ใช้กับข้อความที่มีความยาวจำกัด เช่น `full_name` (`150`), `email` (`150`), `phone` (`15`), `motivation` (`400` ตรงกับ `maxlength="400"` ในฟอร์ม)
- **`TEXT`**: ใช้กับคำอธิบายยาว เช่น `description`, `bio`, `note_text`
- **`TINYINT UNSIGNED`**: ใช้กับค่าตัวเลขขนาดเล็ก เช่น `credits` (หน่วยกิต), `experience_years` (`0–50` ปี), `sort_order`
- **`TINYINT(1)`**: ใช้แทนค่า Boolean (`0`/`1`) เช่น `is_active`, `consent_accepted`
- **`ENUM(...)`**: ใช้กับ `status` ของ `admission_inquiries` (`pending`, `contacted`, `scheduled`, `enrolled`, `archived`) เพื่อจำกัดค่าให้ถูกต้องตาม Workflow
- **`TIMESTAMP`**: ใช้กับ `submitted_at`, `created_at`, `updated_at`

---

## 5. Primary Key (PK) และ Foreign Key (FK)

| ตาราง | Primary Key | Foreign Key | กฎ Referential Integrity |
| :--- | :--- | :--- | :--- |
| `courses` | `course_id` | `category_id` → `course_categories(category_id)` | `ON UPDATE CASCADE ON DELETE RESTRICT` |
| `courses` | `course_id` | `lead_faculty_id` → `faculty(faculty_id)` | `ON UPDATE CASCADE ON DELETE SET NULL` |
| `admission_inquiries` | `inquiry_id` | `track_id` → `program_tracks(track_id)` | `ON UPDATE CASCADE ON DELETE RESTRICT` |
| `inquiry_notes` | `note_id` | `inquiry_id` → `admission_inquiries(inquiry_id)` | `ON UPDATE CASCADE ON DELETE CASCADE` |
| `inquiry_notes` | `note_id` | `faculty_id` → `faculty(faculty_id)` | `ON UPDATE CASCADE ON DELETE SET NULL` |

---

## 6. ER Diagram

```mermaid
erDiagram
    COURSE_CATEGORIES ||--o{ COURSES : "categorizes"
    FACULTY ||--o{ COURSES : "teaches"
    PROGRAM_TRACKS ||--o{ ADMISSION_INQUIRIES : "selected_in"
    ADMISSION_INQUIRIES ||--o{ INQUIRY_NOTES : "has"
    FACULTY ||--o{ INQUIRY_NOTES : "writes"

    PROGRAM_HIGHLIGHTS {
        int highlight_id PK
        varchar icon
        varchar title
        text description
        tinyint sort_order
        tinyint is_active
    }

    COURSE_CATEGORIES {
        int category_id PK
        varchar slug UK
        varchar label_th
        tinyint sort_order
    }

    PROGRAM_TRACKS {
        int track_id PK
        varchar track_code UK
        varchar track_name
        text description
        tinyint is_active
    }

    FACULTY {
        int faculty_id PK
        varchar initials
        varchar full_name
        varchar role_title
        text bio
        varchar email UK
        tinyint is_active
        timestamp created_at
    }

    COURSES {
        int course_id PK
        varchar course_slug UK
        varchar course_code UK
        int category_id FK
        int lead_faculty_id FK
        varchar title
        varchar summary
        text description
        tinyint credits
        varchar format
        tinyint is_active
    }

    ADMISSION_INQUIRIES {
        int inquiry_id PK
        varchar full_name
        varchar email
        varchar phone
        int track_id FK
        tinyint experience_years
        varchar motivation
        tinyint consent_accepted
        enum status
        timestamp submitted_at
        timestamp updated_at
    }

    INQUIRY_NOTES {
        int note_id PK
        int inquiry_id FK
        int faculty_id FK
        text note_text
        timestamp created_at
    }
```

---

## 7. คำสั่ง SQL และ 8. ข้อมูลจำลอง (Seed Data)
คำสั่งสร้างฐานข้อมูล `phat_mba`, ตารางทั้ง 7 ตาราง และข้อมูลจำลองสำหรับทดสอบทั้งหมดถูกจัดเก็บไว้ในไฟล์ [schema.sql](schema.sql)

---

## 9. การตรวจสอบความสอดคล้องกับ Functional Requirements

| Functional Requirement | ตาราง / คอลัมน์ที่รองรับ | ความสอดคล้อง |
| :--- | :--- | :--- |
| แสดงจุดเด่นหลักสูตร 4 ด้าน | `program_highlights` | ครบทุกฟิลด์ (`icon`, `title`, `description`) |
| แสดงและกรองรายวิชาตามหมวดหมู่ | `course_categories` + `courses` | รองรับ `slug` (`strategy`, `finance`, `innovation`, `leadership`) และ Modal รายละเอียดวิชา |
| แสดงรายชื่อคณาจารย์ | `faculty` | รองรับ `initials`, `full_name`, `role_title`, `bio` |
| รับและตรวจสอบข้อมูลฟอร์มสมัครเรียน | `admission_inquiries` + `program_tracks` | ครบทั้ง 7 ช่องในฟอร์ม พร้อม `CHECK (experience_years BETWEEN 0 AND 50)` และ `VARCHAR(400)` |
| ติดตามสถานะและนัดหมาย Private Session | `admission_inquiries.status` + `inquiry_notes` | รองรับการเปลี่ยนสถานะผู้สมัครและบันทึกการนัดหมายโดยอาจารย์ที่ปรึกษา |

---

## 10. วิธีนำเข้า `schema.sql` ใน XAMPP
1. เปิด **XAMPP Control Panel** แล้วกด **Start** ทั้ง **Apache** และ **MySQL**
2. เข้าหน้า **phpMyAdmin** ที่ `http://localhost/phpmyadmin`
3. ไปที่แท็บ **Import** (นำเข้า)
4. กด **Choose File** แล้วเลือกไฟล์ `C:\xampp\htdocs\phat-mba\schema.sql`
5. กดปุ่ม **Import** (หรือ **Go**) ที่ด้านล่าง — ระบบจะสร้างฐานข้อมูล `phat_mba` พร้อมตารางทั้ง 7 ตารางและข้อมูลจำลองให้โดยอัตโนมัติ
