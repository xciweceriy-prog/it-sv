<?php
session_start();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $device = trim($_POST['device'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $issue = trim($_POST['issue'] ?? '');
    $details = trim($_POST['details'] ?? '');
    if (!$name || !$phone || !$device || !$issue) {
        $error = 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน';
    } else {
        $code = 'IT' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $stmt = $pdo->prepare("INSERT INTO repairs (user_id, repair_code, customer_name, phone, customer_email, email, device_type, device_brand, issue_type, details, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([current_user()['id'] ?? null, $code, $name, $phone, $email, $email, $device, $brand, $issue, $details]);
        $success = "ส่งคำขอเรียบร้อย เลขที่แจ้งซ่อมของคุณคือ {$code}";
    }
}
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>แจ้งซ่อม | IT Service</title><link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php"><span class="brand-icon">▣</span> IT Service</a><a class="back-link" href="index.php">← กลับหน้าแรก</a></header>
<main class="form-wrap"><div class="eyebrow"><span class="dot"></span> IT SUPPORT REQUEST</div><h1 class="form-title">แจ้งซ่อมคอมพิวเตอร์</h1><p class="hero-copy">กรอกรายละเอียดอุปกรณ์และอาการเสีย เพื่อให้เจ้าหน้าที่ตรวจสอบ</p>
<?php if ($success): ?><div class="notice success"><?= htmlspecialchars($success) ?> · <a href="track.php">ติดตามสถานะ</a></div><?php endif; ?>
<?php if ($error): ?><div class="notice error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form class="glass-form" method="post">
<label>ชื่อ-นามสกุล *<input name="name" required placeholder="กรอกชื่อผู้แจ้ง"></label>
<div class="two-col"><label>เบอร์โทรศัพท์ *<input name="phone" required placeholder="08xxxxxxxx"></label><label>อีเมล<input name="email" type="email" placeholder="name@email.com"></label></div>
<label>ประเภทอุปกรณ์ *<select name="device" required><option value="">เลือกอุปกรณ์</option><option>คอมพิวเตอร์ตั้งโต๊ะ</option><option>โน้ตบุ๊ก</option><option>เครื่องพิมพ์</option><option>อุปกรณ์เครือข่าย</option></select></label>
<label>ยี่ห้อ / รุ่น<input name="brand" placeholder="เช่น ASUS, HP, Lenovo"></label>
<label>อาการเสีย *<select name="issue" required><option value="">เลือกอาการเสีย</option><option>เปิดเครื่องไม่ติด</option><option>เครื่องทำงานช้า</option><option>หน้าจอไม่显示 / จอดำ</option><option>เชื่อมต่ออินเทอร์เน็ตไม่ได้</option><option>ปัญหาอื่น ๆ</option></select></label>
<label>รายละเอียดเพิ่มเติม<textarea name="details" rows="4" placeholder="อธิบายอาการที่พบ..."></textarea></label>
<button class="btn btn-primary full" type="submit">ส่งคำขอแจ้งซ่อม</button>
</form></main><script src="assets/app.js"></script></body></html>
