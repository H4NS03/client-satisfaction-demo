<?php require 'db.php';
if(isset($_GET['logout'])){session_destroy();header('Location: index.php');exit;}
$err='';
if($_POST){ $u=q("SELECT * FROM accounts WHERE username=? AND status='Active'",[$_POST['username']])->fetch();
 if($u && password_verify($_POST['password'],$u['password'])){ session_regenerate_id(true); $_SESSION['role']=$u['role']; $_SESSION['id']=$u['id'];
  header('Location: '.($u['role']=='Admin'?'admin.php':'survey.php'));exit;}
 $err='Wrong username or password.'; }
top('Login'); ?>
<body class="login"><form method="post" class="card"><?=token()?>
<h1>USTP Jasaan</h1><p>Client Satisfaction Survey System</p><p class="err"><?=h($err)?></p>
<label>Username<input name="username" required autofocus></label>
<label>Password<input type="password" name="password" required></label>
<button>Log in</button> <button type="reset" class="alt">Reset</button></form>
