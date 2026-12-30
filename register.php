<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
if(is_logged_in()) redirect('index.php');
$pageTitle='Create account'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$password=$_POST['password']??'';
if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8){$error='Enter a valid name and email. Password must be at least 8 characters.';}
else{
 $q=$pdo->prepare("SELECT id FROM users WHERE email=?");$q->execute([$email]);
 if($q->fetch()) $error='An account with this email already exists.';
 else{$q=$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?, 'customer')");$q->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);$_SESSION['flash']=['type'=>'success','message'=>'Account created. Please log in.'];redirect('login.php');}
}}
include 'includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><span class="eyebrow">JOIN DRIVEEASE</span><h1>Create your account.</h1><p class="muted">Set up an account to book and manage your rentals.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>Full name<input name="name" required maxlength="100" value="<?= e($_POST['name']??'') ?>"></label><label>Email address<input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></label><label>Phone number<input name="phone" required value="<?= e($_POST['phone']??'') ?>"></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn btn-primary full-btn">Create account</button></form><p class="auth-foot">Already registered? <a href="login.php">Log in</a></p></div></section>
<?php include 'includes/footer.php'; ?>
