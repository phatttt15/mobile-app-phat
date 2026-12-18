# PHAT MBA — Executive & Modern Business Administration

เว็บแอปพลิเคชันสำหรับหลักสูตร **PHAT MBA** พัฒนาด้วย HTML, CSS, JavaScript และเชื่อมต่อกับ **PHP Form Handler** สำหรับรับและตรวจสอบข้อมูลแบบฟอร์มสมัคร/สอบถามข้อมูล

## โครงสร้างโปรเจกต์
- `index.html` — หน้าเว็บหลักและแบบฟอร์ม Admissions & Inquiry
- `process_admission.php` — PHP Form Handler สำหรับตรวจสอบข้อมูลฝั่ง Server (Server-side Validation) และแสดงผลข้อมูลที่ส่งมา
- `css/styles.css` — สไตล์ชีตหลักของเว็บไซต์
- `js/app.js` — การจัดการ Navigation, Modal, Scroll Animation และ Client-side Validation
- `js/data.js` — ข้อมูลจำลองหลักสูตรและคณาจารย์

## วิธีรันและทดสอบด้วย XAMPP
1. เปิด **XAMPP Control Panel** และกด **Start** ที่ **Apache**
2. วางโฟลเดอร์โปรเจกต์ไว้ที่ `C:\xampp\htdocs\phat-mba`
3. เปิดเบราว์เซอร์ไปที่ `http://localhost/phat-mba/index.html`
4. ทดสอบกรอกและส่งแบบฟอร์มในส่วน **Admissions & Inquiry**
