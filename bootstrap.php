<?php
require_once __DIR__.'/db.php';
ini_set('display_errors','0');
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
session_name('college_admission_v3');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>getenv('APP_ENV')==='production'||(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'),'httponly'=>true,'samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');
set_exception_handler(function(Throwable $error){
    error_log('Admission error: '.$error->getMessage());
    http_response_code(503);
    exit('The application service is unavailable. Check the database configuration or contact the college.');
});
function e($v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function stop($message,$code=400): never {http_response_code($code);exit(e($message).' <a href="index.php">Return home</a>');}
function csrf(): string {return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function csrf_field(): string {return '<input type="hidden" name="csrf" value="'.e(csrf()).'">';}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD']!=='POST') stop('POST required.',405);
    if (!is_string($_POST['csrf']??null)||!hash_equals(csrf(),$_POST['csrf'])) stop('Invalid session token. Reload the page.',403);
}
function redirect($url): never {header('Location: '.$url,true,303);exit;}
function record($id): ?array {
    if(!is_string($id)||!preg_match('/^ADM-[a-f0-9]{16}$/D',$id)) return null;
    $q=db()->prepare('SELECT * FROM applications WHERE reference=?');$q->execute([$id]);return $q->fetch()?:null;
}
function current_application(): ?array {return record($_SESSION['application_id']??null);}
function courses(): array {return ['CSE','ISE','ECE','EEE','Civil','Mechanical'];}
