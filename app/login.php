<?php require 'inc.php';
// SCREEN 2: login
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=q("SELECT * FROM customer WHERE email=? AND password=SHA2(?,256)",[trim($_POST['email']??''),$_POST['password']??''])->fetch();
  if($u){unset($u['password']);$_SESSION['user']=$u;flash('Welcome '.$u['name']);header('Location: '.($u['role']==='admin'?'reservations.php':'index.php'));exit;}
  flash('Wrong email or password');header('Location: login.php');exit;
}
head('Login');?>
<div class="auth"><div class="side" style="background-image:url('../public/images/auth-login.jpg')"><div><span class="kicker">Welcome back</span><h2>Your next drive awaits.</h2><p>Sign in to reserve, pick up and manage your rentals.</p></div></div>
<div class="card narrow"><span class="kicker">Members</span><h2>Login to your account</h2>
<form method="post"><label>Email</label><input name="email" required autocomplete="email"><label>Password</label><input type="password" name="password" required autocomplete="current-password">
<p><button class="btn">Login</button></p></form>
<div class="demo"><b>Demo access</b>Demo customer: sara@mail.com / 1234<br>Demo admin: admin@drivenow.com / admin123</div>
<p class="switch">New here? <a href="register.php">Create an account</a></p></div></div>
<?php foot();
