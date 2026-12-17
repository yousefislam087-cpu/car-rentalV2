<?php require 'inc.php';
// SCREEN 3: create account
if($_SERVER['REQUEST_METHOD']==='POST'){
  $f=array_map('trim',$_POST);
  if(in_array('',[$f['name']??'',$f['email']??'',$f['password']??'',$f['phone']??'',$f['license']??'',$f['country']??''],true)||!filter_var($f['email'],FILTER_VALIDATE_EMAIL))flash('Please fill all fields with valid data.');
  elseif(q("SELECT COUNT(*) FROM customer WHERE email=?",[$f['email']])->fetchColumn())flash('This email is already registered.');
  else{
    q("INSERT INTO customer(name,email,password,phone,license_no,country,role) VALUES(?,?,SHA2(?,256),?,?,?,'customer')",[$f['name'],$f['email'],$f['password'],$f['phone'],$f['license'],$f['country']]);
    $u=q("SELECT * FROM customer WHERE email=?",[$f['email']])->fetch();unset($u['password']);$_SESSION['user']=$u;
    flash('Account created. You can now reserve a car.');header('Location: index.php');exit;
  }
  header('Location: register.php');exit;
}
head('Create Account');?>
<div class="auth"><div class="side" style="background-image:url('../public/images/auth-register.jpg')"><div><span class="kicker">Join DriveNow</span><h2>Membership, refined.</h2><p>Create your account to reserve any car in our fleet and manage every booking in one place.</p></div></div>
<div class="card narrow"><span class="kicker">New member</span><h2>Create your account</h2>
<form method="post"><div class="cols2">
<?php foreach(['name'=>'Full name','email'=>'Email','password'=>'Password','phone'=>'Phone','license'=>'Driving license no.','country'=>'Country'] as $k=>$l)echo '<div><label>'.$l.'</label><input name="'.$k.'" '.($k==='password'?'type="password"':'').' required></div>';?>
</div><p><button class="btn o">Register</button></p></form>
<p class="switch">Already have an account? <a href="login.php">Login</a></p></div></div>
<?php foot();
