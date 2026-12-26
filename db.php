<?php
session_start();
$o=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
$db=new PDO('mysql:host=localhost;charset=utf8mb4','root','',$o); // XAMPP defaults
foreach(array_filter(array_map('trim',explode(';',file_get_contents(__DIR__.'/schema.sql')))) as $s) $db->exec($s);
function q($s,$a=[]){global $db;$t=$db->prepare($s);$t->execute($a);return $t;}
if(!q('SELECT COUNT(*) FROM accounts')->fetchColumn()){ $f=require __DIR__.'/first_admin.php';
 q("INSERT INTO accounts(fullname,username,password,role) VALUES('Administrator',?,?,'Admin')",[$f[0],password_hash($f[1],PASSWORD_DEFAULT)]); }
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES);}
$_SESSION['t']??=bin2hex(random_bytes(16));
if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['t'],$_POST['t']??'')) exit('Session expired. Go back and reload.');
function token(){return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">';}
function need($r){if(($_SESSION['role']??'')!==$r){header('Location: index.php');exit;}}
function top($title){echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.h($title).'</title><link rel="stylesheet" href="style.css">';}
