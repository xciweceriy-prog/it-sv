<?php
require_once __DIR__ . '/includes/db.php';
$serviceCount = 4;
$repairCount = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM repairs");
    $repairCount = (int)$stmt->fetchColumn();
} catch (Throwable $e) { /* Database may not be imported yet. */ }
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IT Service | แจ้งซ่อมคอมพิวเตอร์ออนไลน์</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-icon">▣</span><span>IT Service</span></a>
  <button class="menu-btn" id="menuBtn" aria-label="เปิดเมนู"><span></span><span></span><span></span></button>
  <nav class="nav" id="nav">
    <a class="active" href="index.php">หน้าแรก</a>
    <a href="#services">บริการของเรา</a>
    <a href="repair_request.php">แจ้งซ่อม</a>
    <a href="track.php">ติดตามสถานะ</a>
    <a href="login.php" class="nav-login">เข้าสู่ระบบ</a>
  </nav>
</header>

<main>
  <section class="hero">
    <div class="eyebrow"><span class="dot"></span> IT Support พร้อมดูแลคุณ</div>
    <h1>บริการแจ้งซ่อม<br><span>คอมพิวเตอร์ออนไลน์</span></h1>
    <p class="hero-copy">แจ้งปัญหาได้ง่าย สะดวก รวดเร็ว พร้อมติดตามสถานะการซ่อมได้ทุกที่ทุกเวลา</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="repair_request.php">แจ้งซ่อมเลย</a>
      <a class="btn btn-secondary" href="track.php">ติดตามสถานะ</a>
    </div>
    <div class="hero-art" aria-label="ภาพประกอบระบบแจ้งซ่อม">
      <svg viewBox="0 0 340 250" role="img">
        <defs>
          <linearGradient id="screen" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#141c3c"/><stop offset="1" stop-color="#091326"/></linearGradient>
          <linearGradient id="glow" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#4e8cff"/><stop offset="1" stop-color="#9a48ff"/></linearGradient>
          <filter id="blur"><feGaussianBlur stdDeviation="12"/></filter>
        </defs>
        <ellipse cx="170" cy="216" rx="105" ry="12" fill="#11c7e8" opacity=".22" filter="url(#blur)"/>
        <ellipse cx="170" cy="216" rx="105" ry="9" fill="#1bd4ec" opacity=".2"/>
        <rect x="66" y="45" width="210" height="125" rx="13" fill="url(#screen)" stroke="#637bff" stroke-width="2"/>
        <rect x="77" y="56" width="188" height="103" rx="7" fill="#0b1428"/>
        <path d="M91 72h48" stroke="#5b7cff" stroke-width="5" stroke-linecap="round"/>
        <path d="M91 86h28" stroke="#34d6e8" stroke-width="4" stroke-linecap="round"/>
        <circle cx="173" cy="105" r="25" fill="none" stroke="#588cff" stroke-width="3"/>
        <path d="M173 88v18l13 8" fill="none" stroke="#68caff" stroke-width="3" stroke-linecap="round"/>
        <path d="M91 143h157" stroke="#1e3d68" stroke-width="7" stroke-linecap="round"/>
        <path d="M157 171v13h26v-13" fill="#34466b"/>
        <path d="M145 184h50l13 22h-76z" fill="#172b50" stroke="#6484ff" stroke-width="1.5"/>
        <path d="M280 35l18-36" stroke="#38c9ef" stroke-width="9" stroke-linecap="round"/>
        <circle cx="302" cy="18" r="13" fill="none" stroke="#38c9ef" stroke-width="7"/>
        <circle cx="48" cy="75" r="3" fill="#35d8f5"/><circle cx="295" cy="156" r="4" fill="#805dff"/>
        <circle cx="42" cy="173" r="2.5" fill="#8a9cff"/>
      </svg>
    </div>
  </section>

  <section class="services section" id="services">
    <div class="section-heading"><span class="mini-label">OUR SERVICES</span><h2>บริการของเรา</h2><p>ดูแลอุปกรณ์ไอทีของคุณอย่างมืออาชีพ</p></div>
    <div class="service-grid">
      <article class="service-card"><span class="service-icon">▣</span><div><h3>Computer Repair</h3><p>ซ่อมคอมพิวเตอร์ตั้งโต๊ะ</p></div><span class="chevron">›</span></article>
      <article class="service-card"><span class="service-icon">▱</span><div><h3>Laptop Repair</h3><p>ซ่อมโน้ตบุ๊กและอุปกรณ์พกพา</p></div><span class="chevron">›</span></article>
      <article class="service-card"><span class="service-icon">▤</span><div><h3>Printer Repair</h3><p>ตรวจสอบและแก้ไขเครื่องพิมพ์</p></div><span class="chevron">›</span></article>
      <article class="service-card"><span class="service-icon">⌁</span><div><h3>Network Support</h3><p>แก้ไขปัญหาเครือข่ายอินเทอร์เน็ต</p></div><span class="chevron">›</span></article>
    </div>
  </section>

  <section class="steps section">
    <div class="section-heading"><span class="mini-label">HOW IT WORKS</span><h2>แจ้งซ่อมง่ายใน 3 ขั้นตอน</h2></div>
    <div class="step-list">
      <div class="step"><span>01</span><div><h3>แจ้งปัญหา</h3><p>กรอกข้อมูลอุปกรณ์และอาการเสีย</p></div></div>
      <div class="step"><span>02</span><div><h3>เจ้าหน้าที่ตรวจสอบ</h3><p>ทีมงานรับเรื่องและตรวจสอบอุปกรณ์</p></div></div>
      <div class="step"><span>03</span><div><h3>ติดตามผลการซ่อม</h3><p>ตรวจสอบความคืบหน้าได้ผ่านเว็บไซต์</p></div></div>
    </div>
  </section>

  <section class="stats section">
    <div class="stat-card"><strong><?= number_format($repairCount) ?></strong><span>รายการแจ้งซ่อม</span></div>
    <div class="stat-card"><strong>24/7</strong><span>ส่งคำขอออนไลน์</span></div>
  </section>
</main>

<footer class="footer"><a class="brand" href="index.php"><span class="brand-icon">▣</span> IT Service</a><p>ระบบแจ้งซ่อมคอมพิวเตอร์ออนไลน์</p><small>© <?= date('Y') ?> IT Service. All rights reserved.</small></footer>
<script src="assets/app.js"></script>
</body>
</html>
