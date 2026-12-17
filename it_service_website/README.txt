IT SERVICE WEBSITE - PHP + MySQL (XAMPP)

ติดตั้ง
1. แตกโฟลเดอร์ it_service_website ไปไว้ที่ C:\xampp\htdocs\
2. เปิด XAMPP แล้ว Start Apache และ MySQL
3. เข้า http://localhost/phpmyadmin แล้ว Import database.sql (ถ้าใช้ฐานข้อมูลเดิม ให้นำเข้า upgrade_database.sql และ upgrade_payment.sql เพื่อเพิ่มระบบชำระเงิน)
4. เปิด http://localhost/it_service_website/

ตั้งค่าฐานข้อมูลที่ includes/db.php (ค่า XAMPP ทั่วไป: root / รหัสผ่านว่าง)

หน้าที่มี
- index.php: หน้าแรก
- register.php / login.php / logout.php: สมัครสมาชิก เข้าสู่ระบบ ออกจากระบบ
- repair_request.php: แจ้งซ่อมและบันทึกลง MySQL (ผูกบัญชีเมื่อเข้าสู่ระบบ)
- my_repairs.php: ประวัติแจ้งซ่อมของสมาชิก
- payment.php: แจ้งชำระค่าซ่อมและตรวจสอบสถานะการชำระเงิน
- admin/repair_detail.php: กำหนดค่าซ่อมและยืนยันการรับชำระเงิน
- track.php: ติดตามสถานะด้วยเลขที่แจ้งซ่อม
- profile.php: แก้ไขชื่อผู้ใช้
- admin/index.php: Admin Dashboard
- admin/repairs.php: รายการแจ้งซ่อมและตัวกรอง
- admin/repair_detail.php: รายละเอียดและอัปเดตสถานะ
- admin/users.php: รายชื่อสมาชิก

สร้างบัญชี Admin
1. สมัครสมาชิกตามปกติผ่าน register.php
2. เปิด phpMyAdmin > it_service > SQL แล้วรันคำสั่ง โดยแก้อีเมลให้ตรงบัญชี:
   UPDATE users SET role='admin' WHERE email='อีเมลของคุณ';
3. ออกจากระบบแล้วเข้าสู่ระบบใหม่ จะเข้าหน้า Admin Dashboard ได้

ระบบใช้ password_hash/password_verify และ CSRF token ในฟอร์มสำคัญ
