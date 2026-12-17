<?php
// Shared file: DB connection (XAMPP defaults), helpers, page header/footer, car drawing
session_start();
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
try{
  $dbHost=getenv('MYSQLHOST') ?: (getenv('DB_HOST') ?: 'localhost');
  $dbPort=getenv('MYSQLPORT') ?: (getenv('DB_PORT') ?: '3306');
  $dbName=getenv('MYSQLDATABASE') ?: (getenv('DB_NAME') ?: 'car_rental');
  $dbUser=getenv('MYSQLUSER') ?: (getenv('DB_USER') ?: 'root');
  $dbPass=getenv('MYSQLPASSWORD') ?: (getenv('DB_PASSWORD') ?: '');
  $pdo=new PDO("mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",$dbUser,$dbPass,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=>false]);
}catch(PDOException $e){die('Database connection failed. Start MySQL in XAMPP and import database.sql. ('.h($e->getMessage()).')');}
function q($sql,$p=[]){global $pdo;$s=$pdo->prepare($sql);$s->execute($p);return $s;}
function me(){return $_SESSION['user']??null;}
function need($admin=false){$u=me();if(!$u){header('Location: login.php');exit;}if($admin&&$u['role']!=='admin'){header('Location: index.php');exit;}}
function flash($m=null){if($m!==null){$_SESSION['f']=$m;return;}$x=$_SESSION['f']??'';unset($_SESSION['f']);return $x;}
function days($a,$b){return max(1,(int)round((strtotime($b)-strtotime($a))/86400));}
function money($n){return '$'.number_format((float)$n,2);}
function opts($list,$sel=''){$o='';foreach($list as $v)$o.='<option '.($v==$sel?'selected':'').'>'.h($v).'</option>';return $o;}
function head($t){
  $u=me();$m=flash();$cur=basename($_SERVER['SCRIPT_NAME']);
  $l=[['index.php','Find a Car']];
  if($u)$l[]=['reservations.php',$u['role']==='admin'?'All Reservations':'My Reservations'];
  if($u&&$u['role']==='admin'){$l[]=['admin_cars.php','Manage Cars'];$l[]=['reports.php','Reports'];}
  if($u)$l[]=['logout.php','Logout ('.h(explode(' ',$u['name'])[0]).')'];
  else{$l[]=['login.php','Login'];$l[]=['register.php','Create Account'];}
  echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#09090a"><link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 64 64%22%3E%3Ccircle cx=%2232%22 cy=%2232%22 r=%2230%22 fill=%22%2309090a%22 stroke=%22%23c8a862%22 stroke-width=%223%22/%3E%3Ctext x=%2232%22 y=%2243%22 font-family=%22Georgia%22 font-size=%2232%22 text-anchor=%22middle%22 fill=%22%23c8a862%22%3ED%3C/text%3E%3C/svg%3E"><title>'.h($t).' - DriveNow</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="../public/css/style.css?v=2"></head><body class="pg-'.h(basename($cur,'.php')).'"><header><div class="hwrap">'.brand_mark().'<input type="checkbox" id="navt" class="navt"><label for="navt" class="burger" aria-label="Toggle menu"><span></span></label><nav>';
  // UI only: same links/labels as before, extra classes for styling
  foreach($l as $x)echo '<a class="'.trim(($cur===$x[0]?'on':'').($x[0]==='register.php'?' cta':'').($x[0]==='logout.php'?' out':'')).'" href="'.$x[0].'">'.$x[1].'</a>';
  echo '</nav></div></header><main>';
  if($m)echo '<div class="msg">'.h($m).'</div>';
}
function brand_mark(){return '<a class="brand" href="index.php"><span class="mark">D</span><span>Drive<em>Now</em><small>Luxury Car Rental</small></span></a>';}
function foot(){
  $u=me();
  echo '</main><footer><div class="fwrap">'.brand_mark().'<nav><a href="index.php">Find a Car</a>';
  if($u)echo '<a href="reservations.php">Reservations</a>';else echo '<a href="login.php">Login</a><a href="register.php">Create Account</a>';
  echo '</nav><span>&copy; '.date('Y').' DriveNow Car Rental &middot; <a href="../public/images/CREDITS.txt" style="color:inherit">Photo credits</a></span></div></footer></body></html>';
}
// UI helper: page title band used by inner pages
function page_title($kicker,$title,$sub='',$aside=''){
  echo '<div class="ptitle"><div><span class="kicker">'.h($kicker).'</span><h1>'.h($title).'</h1>'.($sub!==''?'<p class="lead">'.h($sub).'</p>':'').'</div>'.$aside.'</div>';
}
// UI helper: small photo (or drawn fallback) used in admin tables
function car_thumb($c){
  $im=car_img($c);$svg=car_svg($c);
  return '<span class="thumb">'.($im!==''?'<img src="'.h($im).'" alt="" loading="lazy" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'block\'"><span style="display:none;width:90%">'.$svg.'</span>':$svg).'</span>';
}
function badge($s){return '<b class="st-'.h($s).'">'.h(str_replace('_',' ',$s)).'</b>';}
function car_svg($c){
  $hex=['Red'=>'#d62828','White'=>'#f1f5f9','Black'=>'#1f2937','Silver'=>'#cbd5e1','Blue'=>'#2563eb','Gold'=>'#d4a017','Grey'=>'#6b7280','Yellow'=>'#facc15'];
  $S=['Economy'=>['M14 72 L18 56 Q26 50 60 48 L86 26 Q90 24 100 24 L160 24 Q172 26 178 38 L190 50 Q216 52 226 62 L228 72 Z',['M92 30 L100 28 L122 28 L122 47 L76 47 Z','M128 28 L158 28 Q166 30 170 38 L176 47 L128 47 Z']],
  'Compact'=>['M12 72 L20 58 Q30 52 66 50 L94 28 Q98 25 108 25 L152 25 Q162 26 168 34 L186 50 Q214 52 226 62 L228 72 Z',['M99 31 L108 29 L124 29 L124 48 L84 48 Z','M130 29 L150 29 Q156 30 160 36 L170 48 L130 48 Z']],
  'SUV'=>['M12 74 L14 50 Q16 44 34 42 L70 40 L88 18 Q91 16 100 16 L186 16 Q196 17 202 30 L212 44 Q226 48 228 60 L228 74 Z',['M94 22 L102 20 L128 20 L128 40 L78 40 Z','M134 20 L184 20 Q190 21 194 30 L200 40 L134 40 Z']],
  'Luxury'=>['M10 72 L20 60 Q40 54 82 48 L112 28 Q120 24 136 24 L158 26 Q176 32 190 48 Q218 52 228 62 L230 72 Z',['M116 31 L124 29 L142 29 L142 47 L96 47 Z','M148 29 L158 30 Q168 34 176 47 L148 47 Z']],
  'Van'=>['M10 74 L10 24 Q10 16 22 16 L168 16 L206 46 Q226 50 228 62 L228 74 Z',['M20 24 L60 24 L60 44 L20 44 Z','M68 24 L108 24 L108 44 L68 44 Z','M116 24 L164 24 L194 46 L116 46 Z']]];
  $k=$hex[$c['color']]??'#64748b';$s=$S[$c['category']]??$S['Compact'];
  $o='<svg viewBox="0 0 240 100" width="100%"><ellipse cx="120" cy="91" rx="100" ry="5" fill="rgba(0,0,0,.18)"/><path d="'.$s[0].'" fill="'.$k.'" stroke="rgba(0,0,0,.4)" stroke-width="1.5"/>';
  foreach($s[1] as $d)$o.='<path d="'.$d.'" fill="#bfdbfe" opacity=".9" stroke="rgba(0,0,0,.3)"/>';
  $o.='<path d="M218 58h8v5h-8z" fill="#fde68a"/>';
  foreach([62,182] as $x)$o.='<circle cx="'.$x.'" cy="75" r="15" fill="#111827"/><circle cx="'.$x.'" cy="75" r="7" fill="#9ca3af"/>';
  return $o.'</svg>';
}
function rt($rows){ // generic result table
  if(!$rows){echo '<p>No data</p>';return;}
  echo '<div class="tw"><table><tr>';foreach(array_keys($rows[0]) as $k)echo '<th>'.h($k).'</th>';echo '</tr>';
  foreach($rows as $r){echo '<tr>';foreach($r as $v)echo '<td>'.h($v).'</td>';echo '</tr>';}
  echo '</table></div>';
}
function car_img($c){ // photo lookup: images/cars/<PLATE>.jpg|png|webp, else the image_url column, else ''
  $p=preg_replace('/[^A-Za-z0-9_-]/','',$c['plate_id']);
  foreach(['jpg','jpeg','png','webp'] as $e){$f='../public/images/cars/'.$p.'.'.$e;if(is_file(__DIR__.'/../public/images/cars/'.$p.'.'.$e))return $f.'?v='.filemtime(__DIR__.'/../public/images/cars/'.$p.'.'.$e);}
  return $c['image_url']??'';
}
function car_card($c,$pd,$rd){
  $svg=car_svg($c);$im=car_img($c);
  $pic=$im!==''
    ?'<img src="'.h($im).'" alt="'.h($c['brand'].' '.$c['model']).'" loading="lazy" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'block\'"><div style="display:none">'.$svg.'</div>'
    :$svg;
  $o='<div class="card car"><div class="pic">'.$pic.'<span class="cat">'.h($c['category']).'</span><span class="yr">'.(int)$c['year'].'</span></div><div class="cbody">';
  $o.='<div class="brandline"><h3>'.h($c['brand']).' <span>'.h($c['model']).'</span></h3><span class="loc"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>'.h($c['city']).'</span></div><div>';
  foreach([$c['transmission'],$c['fuel'],$c['seats'].' seats',$c['color']] as $t)$o.='<span class="tag">'.h($t).'</span>';
  $o.='</div><div class="sp"><div><b>'.(int)$c['top_speed'].'</b><small>km/h top speed</small></div><div><b>'.(int)$c['horsepower'].'</b><small>HP</small></div><div><b>'.h($c['accel']).'s</b><small>0-100 km/h</small></div></div>';
  $o.='<div class="bar"><i style="width:'.min(100,$c['top_speed']/260*100).'%"></i></div>';
  $o.='<details><summary>More details</summary><table><tr><th>Engine</th><td>'.h($c['engine']).'</td></tr><tr><th>Doors</th><td>'.(int)$c['doors'].'</td></tr><tr><th>Luggage</th><td>'.(int)$c['luggage'].' L</td></tr><tr><th>Plate</th><td>'.h($c['plate_id']).'</td></tr><tr><th>Features</th><td style="white-space:normal">'.h($c['features']).'</td></tr></table></details>';
  $d=days($pd,$rd);
  $o.='<form method="post" class="row reserve"><input type="hidden" name="car_id" value="'.$c['car_id'].'"><input type="hidden" name="pd" value="'.h($pd).'"><input type="hidden" name="rd" value="'.h($rd).'"><b class="price">'.money($c['price_per_day']).'<small>/day</small></b><span class="total"><small>'.$d.' day'.($d===1?'':'s').' total</small>'.money($d*$c['price_per_day']).'</span><button class="btn s">Reserve</button></form></div></div>';
  return $o;
}
