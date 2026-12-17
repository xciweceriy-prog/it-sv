<?php
require_once __DIR__ . '/includes/db.php';
$repair = null;
$code = trim($_GET['code'] ?? '');
if ($code !== '') {
    $stmt = $pdo->prepare("SELECT * FROM repairs WHERE repair_code = ?");
    $stmt->execute([$code]);
    $repair = $stmt->fetch();
}
$labels = ['pending'=>'รอดำเนินการ','checking'=>'กำลังตรวจสอบ','repairing'=>'กำลังซ่อม','completed'=>'ซ่อมเสร็จแล้ว'];
?>
<!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ติดตามสถานะ | IT Service</title><link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/style.css"></head><body><header class="topbar"><a class="brand" href="index.php"><span class="brand-icon">▣</span> IT Service</a><a class="back-link" href="index.php">← กลับหน้าแรก</a></header><main class="form-wrap"><div class="eyebrow"><span class="dot"></span> REPAIR TRACKING</div><h1 class="form-title">ติดตามสถานะการซ่อม</h1><form class="glass-form search-form" method="get"><label>หมายเลขแจ้งซ่อม<input name="code" value="<?= htmlspecialchars($code) ?>" placeholder="เช่น IT260101ABC123" required></label><button class="btn btn-primary full">ค้นหาสถานะ</button></form>
<?php if ($code && !$repair): ?><div class="notice error">ไม่พบหมายเลขแจ้งซ่อมนี้ กรุณาตรวจสอบอีกครั้ง</div><?php endif; ?>
<?php if ($repair): ?><div class="glass-form result-card"><span class="mini-label">REPAIR RESULT</span><h2><?= htmlspecialchars($repair['repair_code']) ?></h2><p><?= htmlspecialchars($repair['device_type']) ?> · <?= htmlspecialchars($repair['device_brand'] ?? '-') ?></p><p>ผู้แจ้ง: <?= htmlspecialchars($repair['customer_name']) ?></p><div class="status-pill"><?= htmlspecialchars($labels[$repair['status']] ?? $repair['status']) ?></div><p class="muted">รายละเอียด: <?= nl2br(htmlspecialchars($repair['details'] ?? '-')) ?></p></div><?php endif; ?>
</main></body></html>
