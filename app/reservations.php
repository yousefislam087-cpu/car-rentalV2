<?php require 'inc.php';need();
// SCREEN 4: reservations - pick up, return, cancel, payment
$u=me();$adm=$u['role']==='admin';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id=(int)($_POST['id']??0);$a=$_POST['a']??'';
  $r=q("SELECT r.*,(SELECT COALESCE(SUM(amount),0) FROM payment p WHERE p.reservation_id=r.reservation_id) paid FROM reservation r WHERE reservation_id=?",[$id])->fetch();
  if($r&&($adm||$r['customer_id']==$u['customer_id'])){
    if($a==='pickup'&&$r['status']==='reserved'){q("UPDATE reservation SET status='picked_up' WHERE reservation_id=?",[$id]);q("UPDATE car SET status='rented' WHERE car_id=?",[$r['car_id']]);flash('Car picked up.');}
    elseif($a==='return'&&$r['status']==='picked_up'){q("UPDATE reservation SET status='returned' WHERE reservation_id=?",[$id]);q("UPDATE car SET status='active' WHERE car_id=?",[$r['car_id']]);flash('Car returned.');}
    elseif($a==='cancel'&&$r['status']==='reserved'){q("UPDATE reservation SET status='cancelled' WHERE reservation_id=?",[$id]);flash('Reservation cancelled.');}
    elseif($a==='pay'&&$r['status']!=='cancelled'&&$r['total']-$r['paid']>0.009&&in_array($_POST['method']??'',['Cash','Credit Card','Online'])){
      q("INSERT INTO payment(reservation_id,amount,payment_date,method) VALUES(?,?,CURDATE(),?)",[$id,$r['total']-$r['paid'],$_POST['method']]);flash('Payment received.');}
  }
  header('Location: reservations.php');exit;
}
$rows=q("SELECT r.*,c.plate_id,c.brand,c.model,cu.name cname,(SELECT COALESCE(SUM(amount),0) FROM payment p WHERE p.reservation_id=r.reservation_id) paid
 FROM reservation r JOIN car c ON c.car_id=r.car_id JOIN customer cu ON cu.customer_id=r.customer_id ".($adm?'':'WHERE r.customer_id=? ')."ORDER BY r.reservation_id DESC",$adm?[]:[$u['customer_id']])->fetchAll();
head('Reservations');
function f($id,$a,$l,$cls){return '<form method="post" style="display:inline"><input type="hidden" name="id" value="'.$id.'"><button name="a" value="'.$a.'" class="btn s '.$cls.'">'.$l.'</button></form> ';}
?>
<?php page_title($adm?'Administration':'Your account',$adm?'All reservations':'My reservations',$adm?'Pick-ups, returns, cancellations and payments across the fleet.':'Pick up, return, cancel or pay for your bookings.','<span class="chip"><b>'.count($rows).'</b> '.(count($rows)===1?'reservation':'reservations').'</span>');?>
<div class="card"><h2><?=$adm?'All reservations':'My reservations'?></h2><div class="tw rtable"><table>
<tr><th>#</th><?=$adm?'<th>Customer</th>':''?><th>Car</th><th>Plate</th><th>Pick-up</th><th>Return</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th></tr>
<?php foreach($rows as $r){$due=$r['total']-$r['paid'];$act='';
 if($r['status']==='reserved')$act.=f($r['reservation_id'],'pickup','Pick up','o').f($r['reservation_id'],'cancel','Cancel','r');
 if($r['status']==='picked_up')$act.=f($r['reservation_id'],'return','Return','g');
 if($r['status']!=='cancelled'&&$due>0.009)$act.='<form method="post" style="display:inline"><input type="hidden" name="id" value="'.$r['reservation_id'].'"><input type="hidden" name="a" value="pay"><select name="method"><option>Cash</option><option>Credit Card</option><option>Online</option></select> <button class="btn s">Pay '.money($due).'</button></form>';
 echo '<tr><td class="muted" data-label="#">'.$r['reservation_id'].'</td>'.($adm?'<td data-label="Customer">'.h($r['cname']).'</td>':'').'<td data-label="Car"><b style="font-weight:500">'.h($r['brand'].' '.$r['model']).'</b></td><td class="muted" data-label="Plate">'.h($r['plate_id']).'</td><td data-label="Pick-up">'.$r['pickup_date'].'</td><td data-label="Return">'.$r['return_date'].'</td><td class="money" data-label="Total">'.money($r['total']).'</td><td class="money muted" data-label="Paid">'.money($r['paid']).'</td><td data-label="Status">'.badge($r['status']).'</td><td data-label="Actions"><div class="acts">'.($act!==''?$act:'<span class="muted">&mdash;</span>').'</div></td></tr>';}
 if(!$rows)echo '<tr><td colspan="10" class="empty">No reservations yet. <a href="index.php">Find a car</a></td></tr>';?>
</table></div></div>
<?php foot();
