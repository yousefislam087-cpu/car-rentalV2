<?php require 'inc.php';
// SCREEN 1: search available cars by any spec + reserve
$pd=$_GET['pd']??date('Y-m-d',strtotime('+1 day'));$rd=$_GET['rd']??date('Y-m-d',strtotime('+4 days'));
if($_SERVER['REQUEST_METHOD']==='POST'){
  need();$id=(int)($_POST['car_id']??0);$p=$_POST['pd']??'';$r=$_POST['rd']??'';
  $c=q("SELECT * FROM car WHERE car_id=? AND status<>'out_of_service'",[$id])->fetch();
  if(!$c||!strtotime($p)||!strtotime($r)||$p<date('Y-m-d')||$r<$p)flash('Please choose valid pick-up and return dates.');
  elseif(q("SELECT COUNT(*) FROM reservation WHERE car_id=? AND status<>'cancelled' AND pickup_date<=? AND return_date>=?",[$id,$r,$p])->fetchColumn())flash('Sorry, this car is not available for these dates.');
  else{
    q("INSERT INTO reservation(customer_id,car_id,pickup_date,return_date,status,total) VALUES(?,?,?,?,'reserved',?)",[me()['customer_id'],$id,$p,$r,days($p,$r)*$c['price_per_day']]);
    flash('Reservation created! You can pay from this page.');header('Location: reservations.php');exit;
  }
  header('Location: index.php?pd='.urlencode($p).'&rd='.urlencode($r));exit;
}
$w=["c.status<>'out_of_service'"];$a=[];
if(($v=trim($_GET['q']??''))!==''){$w[]="CONCAT_WS(' ',c.brand,c.model,c.color,c.year,c.plate_id) LIKE ?";$a[]="%$v%";}
foreach(['category'=>'cat','transmission'=>'tr','fuel'=>'fu','office_id'=>'of'] as $col=>$k)if(($_GET[$k]??'')!==''){$w[]="c.$col=?";$a[]=$_GET[$k];}
if(!empty($_GET['se'])){$w[]='c.seats>=?';$a[]=(int)$_GET['se'];}
if(!empty($_GET['yr'])){$w[]='c.year>=?';$a[]=(int)$_GET['yr'];}
if(!empty($_GET['mp'])){$w[]='c.price_per_day<=?';$a[]=(float)$_GET['mp'];}
if(strtotime($pd)&&strtotime($rd)&&$rd>=$pd){
  $w[]="NOT EXISTS (SELECT 1 FROM reservation r WHERE r.car_id=c.car_id AND r.status<>'cancelled' AND r.pickup_date<=? AND r.return_date>=?)";$a[]=$rd;$a[]=$pd;
}
$cars=q("SELECT c.*,o.city FROM car c JOIN office o ON o.office_id=c.office_id WHERE ".implode(' AND ',$w)." ORDER BY c.price_per_day",$a)->fetchAll();
$offices=q("SELECT * FROM office")->fetchAll();
head('Find a Car');
$g=fn($k)=>h($_GET[$k]??'');
?>
<section class="hero"><div class="bg" style="background-image:url('../public/images/hero.jpg')"></div><div class="in">
<span class="kicker">Luxury Car Rental</span>
<h1>Arrive in <em>distinction.</em></h1>
<p class="lead">From refined city cars to flagship SUVs, a curated fleet ready for your dates. Choose your journey and reserve in moments.</p>
<div class="stats"><div><b><?=count($cars)?></b><span>Cars available</span></div><div><b><?=count($offices)?></b><span>Locations</span></div><div><b><?=strtotime($pd)&&strtotime($rd)?h(date('M j',strtotime($pd))).' &ndash; '.h(date('M j',strtotime($rd))):'&mdash;'?></b><span>Your dates</span></div></div>
</div></section>
<div class="card search"><span class="kicker">Reserve</span><h2>Search available cars</h2>
<form method="get"><div class="grid">
<div><label>Pick-up date</label><input type="date" name="pd" value="<?=h($pd)?>"></div>
<div><label>Return date</label><input type="date" name="rd" value="<?=h($rd)?>"></div>
<div><label>Office</label><select name="of"><option value="">Any</option><?php foreach($offices as $o)echo '<option value="'.$o['office_id'].'" '.(($_GET['of']??'')==$o['office_id']?'selected':'').'>'.h($o['city']).'</option>';?></select></div>
<div><label>Keyword (brand, model, color, year)</label><input name="q" value="<?=$g('q')?>"></div>
<div><label>Category</label><select name="cat"><option value="">Any</option><?=opts(['Economy','Compact','SUV','Luxury','Van'],$_GET['cat']??'')?></select></div>
<div><label>Transmission</label><select name="tr"><option value="">Any</option><?=opts(['Automatic','Manual'],$_GET['tr']??'')?></select></div>
<div><label>Fuel</label><select name="fu"><option value="">Any</option><?=opts(['Petrol','Diesel','Hybrid','Electric'],$_GET['fu']??'')?></select></div>
<div><label>Min seats</label><input type="number" name="se" value="<?=$g('se')?>"></div>
<div><label>Min year</label><input type="number" name="yr" value="<?=$g('yr')?>"></div>
<div><label>Max price / day ($)</label><input type="number" name="mp" value="<?=$g('mp')?>"></div>
</div><p class="formactions"><button class="btn">Search</button> <a href="index.php">Reset</a></p></form></div>
<div class="sechead"><div><span class="kicker">The Fleet</span><h2>Available for your dates</h2></div><span class="chip"><b><?=count($cars)?></b> <?=count($cars)===1?'car':'cars'?> &middot; sorted by price</span></div>
<div class="cars"><?php foreach($cars as $c)echo car_card($c,$pd,$rd); if(!$cars)echo '<div class="card empty"><h3>No cars match your search.</h3><p>Try different dates or fewer filters.</p></div>';?></div>
<?php foot();
