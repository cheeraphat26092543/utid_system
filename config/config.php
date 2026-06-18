<?php
// config/database.php

// กำหนดค่าคงที่สำหรับการเชื่อมต่อฐานข้อมูล
define('DB_HOST', '127.0.0.1'); // แนะนำให้ใช้ IP ดีกว่า 'localhost' เพราะทำงานเร็วกว่าในระบบปฏิบัติการบางตัว
define('DB_NAME', 'utid_system'); // เปลี่ยนเป็นชื่อฐานข้อมูลของคุณ
define('DB_USER', 'root'); // เปลี่ยนเป็น User ของ Database คุณ
define('DB_PASS', ''); // เปลี่ยนเป็น Password ของ Database คุณ
define('DB_CHARSET', 'utf8mb4'); // ใช้ utf8mb4 เพื่อรองรับภาษาไทยและ Emoji ได้สมบูรณ์