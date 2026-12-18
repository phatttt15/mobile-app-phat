1. วิเคราะห์โครงสร้างไฟล์เดิมและโครงสร้างปัจจุบัน
Frontend (HTML / CSS / JS)
index.php — หน้าหลักที่รวมโครงสร้าง HTML ของเว็บและฟอร์มรับสมัคร #admission-form (เดิมคือ index.html)
css/styles.css — ไฟล์ตกแต่งหน้าเว็บและฟอร์ม
js/app.js — จัดการ Navigation, Modal รายวิชา และ Client-side Form Validation
js/data.js — ไฟล์ข้อมูลเดิมฝั่ง Frontend
Backend (PHP + Database)
process_admission.php — ตัวรับข้อมูลจากฟอร์ม (Form Handler), ตรวจสอบข้อมูลฝั่ง Server, บันทึกลงฐานข้อมูล และแสดงผลลัพธ์
config/database.php — ตั้งค่าและสร้างการเชื่อมต่อ PDO ผ่านฟังก์ชัน getDbConnection()
includes/helpers.php — รวมฟังก์ชันช่วย เช่น e() สำหรับป้องกัน XSS
schema.sql — สคีมาสำหรับสร้างฐานข้อมูล phat_mba และตารางข้อมูล
2. ส่วนที่ต้องเปลี่ยน/เชื่อมต่อเป็น PHP
เปลี่ยนไฟล์หน้าหลักเป็น .php (index.php)
เพื่อให้รันคำสั่ง PHP ดึงข้อมูลจากฐานข้อมูล (program_highlights, course_categories, courses, faculty, program_tracks) มาแสดงผลในหน้าเว็บได้โดยตรง
กำหนดปลายทางการส่งฟอร์มใน HTML (index.php)
แท็ก <form> ต้องระบุ action="process_admission.php" และ method="POST" พร้อมตั้ง name ให้ครบทุกช่อง (fullName, email, phone, track, experience, motivation, consent)
ปรับการ Submit ใน JavaScript (js/app.js)
เมื่อ Event submit ทำงาน ให้ตรวจสอบข้อมูลฝั่ง Frontend ก่อน หากไม่ผ่านให้หยุดส่งด้วย e.preventDefault() แต่ถ้าผ่านแล้วให้ปล่อยให้เบราว์เซอร์ส่งข้อมูลแบบ POST ไปยัง process_admission.php ตามปกติ
3. PHP Form Handler

ไฟล์ process_admission.php ทำหน้าที่รับคำขอจากฟอร์ม:

ตรวจสอบว่าเป็นการส่งข้อมูลแบบ POST หรือไม่ ($_SERVER['REQUEST_METHOD'] === 'POST')
โหลดไฟล์เชื่อมต่อฐานข้อมูล config/database.php และฟังก์ชันช่วย includes/helpers.php
รับค่าจาก $_POST พร้อมตัดช่องว่างหัว-ท้ายด้วย trim()
4. การตรวจสอบข้อมูลก่อนประมวลผล (Server-side Validation)

ใน process_admission.php มีการตรวจสอบข้อมูลทุกช่องก่อนบันทึก:

fullName: ห้ามว่าง และความยาว 3–150 ตัวอักษร (mb_strlen)
email: ห้ามว่าง, ตรวจสอบรูปแบบด้วย filter_var(..., FILTER_VALIDATE_EMAIL) และไม่เกิน 150 ตัวอักษร
phone: ลบช่องว่างและขีดกลางออก แล้วตรวจด้วย Regex /^0\d{8,9}$/ (ตัวเลข 9–10 หลัก ขึ้นต้นด้วย 0)
track: ห้ามว่าง และตรวจสอบกับตาราง program_tracks ว่ามี track_code ที่ is_active = 1 อยู่จริง
experience: ตรวจด้วย FILTER_VALIDATE_INT ในช่วง 0 ถึง 50
motivation: ไม่เกิน 400 ตัวอักษร (ถ้าไม่กรอก จะบันทึกเป็น null)
consent: ต้องติ๊กยอมรับ (isset($_POST['consent']))

เมื่อ $errors ว่าง จึงใช้ Prepared Statements ($pdo->prepare(...) และ execute(...)) บันทึกลงตาราง admission_inquiries เพื่อป้องกัน SQL Injection

5. การแสดงผลข้อมูลที่ผู้ใช้ส่งมา

ส่วนแสดงผล HTML ใน process_admission.php แบ่งเป็น 3 สถานะ:

เข้าหน้าตรงด้วย GET (!$isPost): แสดงข้อความแจ้งเตือนว่ายังไม่มีข้อมูลจากฟอร์ม พร้อมปุ่มกลับไปหน้าแบบฟอร์ม
ข้อมูลไม่ผ่านการตรวจสอบ (!empty($errors)): แสดงรายการข้อผิดพลาดทั้งหมดใน $errors และปุ่มกลับไปแก้ไข
บันทึกสำเร็จ: แสดงรหัสอ้างอิง ($savedInquiryId), เวลาที่บันทึก ($submittedAt) และสรุปข้อมูลที่ผู้ใช้กรอกมาทั้งหมด (ชื่อ-นามสกุล, อีเมล, เบอร์โทร, กลุ่มวิชา, ประสบการณ์ทำงาน, เป้าหมายเพิ่มเติม) โดยผ่านฟังก์ชัน e() เพื่อป้องกัน XSS
6. อธิบายโค้ดสำหรับผู้เริ่มต้น
$_SERVER['REQUEST_METHOD'] === 'POST' — ใช้เช็กว่าผู้ใช้กดปุ่ม Submit ส่งฟอร์มมาจริง ไม่ใช่การพิมพ์ URL เข้ามาดูหน้านี้ตรงๆ
$_POST['fullName'] ?? '' — ดึงค่าจากช่องที่มี name="fullName" ถ้าไม่มีค่านั้นส่งมา ให้ใช้ค่าว่าง '' แทน เพื่อไม่ให้ PHP แจ้งเตือน Undefined key
trim(...) — ตัดช่องว่างที่ผู้ใช้เผลอพิมพ์เกินหน้า-หลังข้อความ
filter_var(..., FILTER_VALIDATE_EMAIL) — ฟังก์ชันมาตรฐานของ PHP สำหรับเช็กรูปแบบอีเมลให้ถูกต้อง
Prepared Statements (prepare + execute) — แยกคำสั่ง SQL ออกจากข้อมูลที่ผู้ใช้กรอก ช่วยป้องกันการแทรกคำสั่ง SQL อันตราย (SQL Injection)
e($value) ใน includes/helpers.php — เรียก htmlspecialchars($value, ENT_QUOTES, 'UTF-8') เพื่อแปลงอักขระพิเศษอย่าง < > เป็นข้อความธรรมดา ป้องกันการฝังสคริปต์ (XSS) ก่อนแสดงผลบนหน้าเว็บ
7. ขั้นตอนทดสอบด้วย XAMPP
เปิด XAMPP Control Panel แล้วกด Start ทั้ง Apache และ MySQL
ตรวจสอบฐานข้อมูล:
เปิด http://localhost/phpmyadmin
สร้างฐานข้อมูลชื่อ phat_mba (หากยังไม่มี) แล้วนำเข้า (Import) ไฟล์ schema.sql
ตรวจสอบค่าเชื่อมต่อใน config/database.php (DB_HOST = '127.0.0.1', DB_PORT = '3306', DB_NAME = 'phat_mba', DB_USER = 'root', DB_PASS = '') ให้ตรงกับเครื่องของคุณ
เปิดเบราว์เซอร์ไปที่ http://localhost/phat-mba/index.php
ทดสอบ 3 กรณีหลัก:
กรอกข้อมูลไม่ครบ/ผิดรูปแบบ: ควรขึ้นข้อความแจ้งเตือนที่หน้าฟอร์ม (Frontend Validation)
กรอกข้อมูลถูกต้องครบถ้วนแล้วกดส่ง: หน้าเว็บจะส่งข้อมูลไปที่ process_admission.php และแสดงผลสรุปพร้อมรหัสอ้างอิง #Inquiry
เข้า http://localhost/phat-mba/process_admission.php โดยตรง: ควรแสดงกล่อง Direct Access (GET) พร้อมปุ่มกลับไปที่แบบฟอร์ม