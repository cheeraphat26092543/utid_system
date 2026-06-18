<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบเข้าสู่ระบบบุคลากร (อาจารย์)</title>
    <style>
        /* CSS Reset และตัวแปรสีเพื่อความง่ายในการจัดการ */
        :root {
            --primary-color: #0056b3;
            --primary-hover: #004494;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-muted: #666666;
            --error-color: #d9534f;
            --success-color: #5cb85c;
            --border-color: #dddddd;
            --radius-md: 8px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* กล่องตัวฟอร์ม (Card) */
        .login-wrapper {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 400px;
            border-radius: var(--radius-md);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* ส่วนหัวของฟอร์ม */
        .login-header {
            background-color: var(--primary-color);
            color: #ffffff;
            padding: 25px 20px;
            text-align: center;
        }

        .login-header h2 {
            font-size: 1.4rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .login-header p {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* กล่องเนื้อหาฟอร์ม */
        .login-form {
            padding: 30px 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            outline: none;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(0, 86, 179, 0.1);
        }

        /* ปุ่มกด */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--radius-md);
            font-size: 1.05rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        /* ส่วนแสดงข้อความแจ้งเตือน */
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            font-size: 0.9rem;
            display: none; /* ซ่อนไว้ก่อน */
        }

        .message.error {
            display: block;
            background-color: rgba(217, 83, 79, 0.1);
            color: var(--error-color);
            border: 1px solid var(--error-color);
        }

        .message.success {
            display: block;
            background-color: rgba(92, 184, 92, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-header">
            <h2>ระบบลงเวลา</h2>
            <p>สำหรับบุคลากรและอาจารย์</p>
        </div>
        
        <form class="login-form" id="teacherLoginForm">
            <div class="input-group">
                <label for="employeeId">รหัสพนักงาน (Employee ID)</label>
                <input type="text" id="employeeId" name="employeeId" placeholder="เช่น T1234" required autocomplete="username">
            </div>
            
            <div class="input-group">
                <label for="password">รหัสผ่าน (Password)</label>
                <input type="password" id="password" name="password" placeholder="กรอกรหัสผ่านของคุณ" required autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn-submit">เข้าสู่ระบบ</button>
            
            <!-- จุดแสดงผลข้อความเมื่อล็อกอินผิดหรือถูก -->
            <div id="statusMessage" class="message"></div>
            
            <div class="footer-text">
                <p>หากลืมรหัสผ่าน กรุณาติดต่อแผนก IT Support</p>
            </div>
        </form>
    </div>

    <script>
        // ใช้ DOMContentLoaded เพื่อความปลอดภัย ไม่ให้โค้ด JavaScript โหลดก่อน HTML
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('teacherLoginForm');
    const statusMessage = document.getElementById('statusMessage');
    const submitBtn = loginForm.querySelector('.btn-submit');

    loginForm.addEventListener('submit', function(event) {
        event.preventDefault(); // ป้องกันหน้าเว็บรีเฟรช

        const employeeId = document.getElementById('employeeId').value.trim();
        const password = document.getElementById('password').value;

        // 1. รีเซ็ตข้อความและซ่อน
        statusMessage.className = 'message';
        statusMessage.textContent = '';
        
        // ตรวจสอบเบื้องต้นขำๆ ฝั่ง Client
        if (!employeeId || !password) {
            showStatus('กรุณากรอกข้อมูลให้ครบถ้วน', 'error');
            return;
        }

        // 2. ป้องกันผู้ใช้กดปุ่มซ้ำติดๆ กัน (Optimize Server Load)
        submitBtn.disabled = true;
        submitBtn.textContent = 'กำลังตรวจสอบข้อมูล...';

        // 3. เตรียมข้อมูลส่งไปที่ PHP (ใช้วิธี FormData ทำให้ PHP อ่าน $_POST ได้ตรงๆ)
        const formData = new FormData();
        formData.append('employeeId', employeeId);
        formData.append('password', password);

        // 4. ส่ง AJAX ด้วย Fetch API (สมมติว่าไฟล์รับข้อมูลอยู่ที่โฟลเดอร์ app/Controllers/)
        fetch('app/Controllers/login_action.php', {
            method: 'POST',
            body: formData,
            headers: {
                // แจ้ง Server ว่านี่คือ Request จาก AJAX ป้องกันคนแอบเข้าไฟล์ตรงๆ
                'X-Requested-With': 'XMLHttpRequest' 
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json(); // แปลงข้อความที่ PHP ตอบกลับมาให้เป็น JSON
        })
        .then(data => {
            // 5. เช็คสถานะที่ฝั่ง PHP ส่งกลับมา
            if (data.status === 'success') {
                showStatus(data.message, 'success');
                // หากผ่าน พาผู้ใช้ไปยังหน้า Dashboard หลังผ่านไป 1 วินาที
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                showStatus(data.message, 'error');
                // คืนความสามารถให้ปุ่มกด เผื่อกรอกรหัสผิด
                submitBtn.disabled = false;
                submitBtn.textContent = 'เข้าสู่ระบบ';
                // ล้างช่อง Password ให้กรอกใหม่เพื่อความปลอดภัย
                document.getElementById('password').value = '';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showStatus('เกิดระบบขัดข้องทางเครือข่าย กรุณาลองใหม่', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'เข้าสู่ระบบ';
        });
    });

    // ฟังก์ชันช่วยแสดงข้อความสถานะ
    function showStatus(text, type) {
        statusMessage.textContent = text;
        statusMessage.classList.add(type);
    }
});
    </script>
</body>
</html>