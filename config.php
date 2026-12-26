<?php
declare(strict_types=1);
session_start();
const DB_HOST='127.0.0.1', DB_NAME='hospital_db', DB_USER='root', DB_PASS='';
function db(): PDO {
 static $pdo=null;
 if (!$pdo) $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
 return $pdo;
}
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { if(!isset($_POST['csrf'])||!hash_equals($_SESSION['csrf']??'',(string)$_POST['csrf'])) { http_response_code(419); exit('Invalid request token'); } }
function auth(): void { if(empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; } }
function notice($msg,$type='success'): void { $_SESSION['notice']=[$msg,$type]; }
