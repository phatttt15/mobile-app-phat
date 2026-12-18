<?php
/**
 * includes/helpers.php
 * ฟังก์ชันช่วยเหลือที่ใช้ร่วมกันในหน้า PHP
 */

declare(strict_types=1);

/**
 * Escape ข้อความก่อนแสดงผลใน HTML เพื่อป้องกัน XSS (Cross-Site Scripting)
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
