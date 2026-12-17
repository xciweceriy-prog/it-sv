<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
$user = current_user();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM repairs WHERE id=? AND user_id=? LIMIT 1');
$stmt->execute([$id, $user['id']]);
$repair = $stmt->fetch();
if (!$repair) { http_response_code(404); exit('ไม่พบรายการแจ้งซ่อม หรือคุณไม่มีสิทธิ์เข้าถึงรายการนี้'); }

$methods = ['promptpay'=>'พร้อมเพย์','bank_transfer'=>'โอนเงินผ่านธนาคาร','cash'=>'ชำระเงินสดที่ร้าน'];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $method = $_POST['payment_method'] ?? '';
    if (!isset($methods[$method])) $error = 'กรุณาเลือกช่องทางชำระเงิน';
    elseif ((float)$repair['repair_cost'] <= 0) $error = 'ยังไม่มีการกำหนดค่าซ่อม กรุณารอเจ้าหน้าที่แจ้งราคา';
    elseif ($repair['status'] !== 'completed') $error = 'สามารถแจ้งชำระเงินได้เมื่อซ่อมเสร็จแล้วเท่านั้น';
    elseif ($repair['payment_status'] === 'paid') $error = 'รายการนี้ชำระเงินเรียบร้อยแล้ว';
    else {
        $up = $pdo->prepare("UPDATE repairs SET payment_status='submitted', payment_method=?, payment_submitted_at=NOW() WHERE id=? AND user_id=? AND payment_status <> 'paid'");
        $up->execute([$method, $id, $user['id']]);
        header('Location: payment.php?id='.$id.'&submitted=1'); exit;
    }
}
$stmt->execute([$id, $user['id']]); $repair = $stmt->fetch();
$pageTitle = 'ชำระเงิน'; require __DIR__ . '/includes/header.php';
$payLabels = ['unpaid'=>'รอชำระเงิน','submitted'=>'แจ้งชำระแล้ว / รอตรวจสอบ','paid'=>'ชำระเงินแล้ว'];
?>
<main class="form-wrap">
<div class="eyebrow"><span class="dot"></span> PAYMENT CENTER</div>
<h1 class="form-title">ชำระค่าบริการ</h1>
<p class="hero-copy left-copy">ตรวจสอบยอดค่าซ่อมและเลือกช่องทางชำระเงิน</p>
<?php if(isset($_GET['submitted'])): ?><div class="notice success">ส่งแจ้งชำระเงินแล้ว กรุณารอเจ้าหน้าที่ตรวจสอบ</div><?php endif; ?>
<?php if($error): ?><div class="notice error"><?=e($error)?></div><?php endif; ?>
<section class="glass-form payment-summary">
<span class="mini-label">REPAIR PAYMENT</span>
<div class="payment-code"><?=e($repair['repair_code'])?></div>
<p><?=e($repair['device_type'])?> · <?=e($repair['device_brand'] ?: 'ไม่ระบุรุ่น')?></p>
<div class="payment-total"><span>ยอดที่ต้องชำระ</span><strong>฿<?=number_format((float)$repair['repair_cost'],2)?></strong></div>
<div class="payment-meta"><span>สถานะงานซ่อม</span><span class="status-pill status-<?=e($repair['status'])?>"><?=e(status_text($repair['status']))?></span></div>
<div class="payment-meta"><span>สถานะชำระเงิน</span><span class="status-pill <?=$repair['payment_status']==='paid'?'status-completed':''?>"><?=e($payLabels[$repair['payment_status']] ?? $repair['payment_status'])?></span></div>
<?php if($repair['payment_status']==='paid'): ?>
<div class="notice success">รายการนี้ชำระเงินเรียบร้อยแล้ว</div>
<?php elseif($repair['payment_status']==='submitted'): ?>
<div class="notice success">ระบบได้รับการแจ้งชำระเงินแล้ว เจ้าหน้าที่จะตรวจสอบและยืนยันให้</div>
<p class="muted">ช่องทางที่เลือก: <?=e($methods[$repair['payment_method']] ?? '-')?></p>
<?php elseif($repair['status']!=='completed'): ?>
<div class="notice error">ต้องรอให้เจ้าหน้าที่เปลี่ยนสถานะเป็น “ซ่อมเสร็จแล้ว” ก่อนจึงจะแจ้งชำระเงินได้</div>
<?php elseif((float)$repair['repair_cost']<=0): ?>
<div class="notice error">เจ้าหน้าที่ยังไม่ได้กำหนดยอดค่าซ่อม กรุณารอการแจ้งราคา</div>
<?php else: ?>
<form method="post" class="payment-form">
<input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$id?>">
<label>เลือกช่องทางชำระเงิน<select name="payment_method" required><option value="">-- เลือกช่องทาง --</option><?php foreach($methods as $key=>$label): ?><option value="<?=e($key)?>"><?=e($label)?></option><?php endforeach; ?></select></label>
<p class="muted">เมื่อกดยืนยัน ระบบจะส่งคำแจ้งชำระเงินให้เจ้าหน้าที่ตรวจสอบ โปรดชำระเงินจริงตามช่องทางที่ร้านแจ้งไว้</p>
<button class="btn btn-primary full" type="submit">ยืนยันแจ้งชำระเงิน</button>
</form>
<?php endif; ?>
<a class="text-link" href="my_repairs.php">← กลับรายการแจ้งซ่อมของฉัน</a>
</section></main>
<?php require __DIR__ . '/includes/footer.php'; ?>
