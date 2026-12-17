<?php
if(session_status()!==PHP_SESSION_ACTIVE) session_start();
function current_user(){return $_SESSION['user']??null;}
function require_login(){if(!current_user()){header('Location: login.php');exit;}}
function require_admin(){require_login();if((current_user()['role']??'')!=='admin'){http_response_code(403);exit('ไม่มีสิทธิ์เข้าถึงหน้านี้');}}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function csrf_token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('คำขอไม่ถูกต้อง กรุณาลองใหม่');}}
function status_text($s){return ['pending'=>'รอดำเนินการ','checking'=>'กำลังตรวจสอบ','repairing'=>'กำลังซ่อม','completed'=>'ซ่อมเสร็จแล้ว','cancelled'=>'ยกเลิก'][$s]??$s;}
