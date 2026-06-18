<?php
session_start();

// ดึงคลาสเชื่อมต่อ Database ที่เราทำไว้ในตอนที่แล้ว
 require_once __DIR__ . '/../../config/database.php';

// ตั้งค่าให้หน้านี้เป็น JSON API
header('Content-Type: application/json; charset=utf-8');

// ป้องกันคนพิมพ์ URL เข้ามาตรงๆ เช็คว่าส่งผ่าน AJAX POST มาเท่านั้น
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'ไม่อนุญาตให้เข้าถึง']);
    exit;
}

// รับค่าจาก AJAX
$employeeId = isset($_POST['employeeId']) ? trim($_POST['employeeId']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// ตรวจสอบค่าว่างเบื้องต้นอีกครั้งฝั่ง Server (ห้ามไว้ใจ Client เด็ดขาด)
if (empty($employeeId) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วน']);
    exit;
}

try {
    $db = Database::getInstance();

    // 1. ค้นหาผู้ใช้จาก employee_code และต้อง is_active=1 (ป้องกัน SQL Injection)
    $stmt = $db->prepare("SELECT id, firstname_th, lastname_th, role, password_hash FROM employees WHERE employee_code = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$employeeId]);
    $user = $stmt->fetch();

    if ($user) {
        // 2. ตรวจสอบรหัสผ่านที่ถูกเข้ารหัสไว้ ด้วย password_verify()
        if (password_verify($password, $user['password_hash'])) {
            
            // ป้องกันการแฮก Session Fixation (ต้องสั่งให้เปลี่ยน Session ID ทันทีที่ล็อกอินผ่าน)
            session_regenerate_id(true);

            // เซ็ตข้อมูลลง Session (ไม่ควรเก็บรหัสผ่านไว้ใน Session)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['firstname_th'] . ' ' . $user['lastname_th'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;

            // ตอบกลับ AJAX ว่าสำเร็จ และบอกว่าให้พาไปหน้าไหน
            echo json_encode([
                'status' => 'success', 
                'message' => 'เข้าสู่ระบบสำเร็จ กำลังพาท่านไปหน้าหลัก...',
                'redirect' => 'dashboard.php' // URL หน้าที่ต้องการให้ไป
            ]);
            exit;
        }
    }

    // ถ้าไม่พบผู้ใช้ หรือ รหัสผ่านผิด (แจ้งข้อความเหมือนกัน เพื่อไม่ให้ Hacker รู้ว่าเดาอะไรถูก)
    echo json_encode(['status' => 'error', 'message' => 'รหัสพนักงาน หรือ รหัสผ่าน ไม่ถูกต้อง']);

} catch (PDOException $e) {
    // ถ้า DB Error อย่าส่ง Error Code ไปให้ User เห็น ให้เก็บลง Log
    error_log('Login System Error: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาดในการเชื่อมต่อระบบ']);
}
?>

?>