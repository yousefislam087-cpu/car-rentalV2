<?php require 'inc.php';need(true);
// SCREEN 5: register new car + update car status (admin)
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(isset($_POST['set_status'])){
    if(in_array($_POST['status'],['active','rented','out_of_service']))q("UPDATE car SET status=? WHERE car_id=?",[$_POST['status'],(int)$_POST['car_id']]);
    flash('Car status updated.');
  }elseif(isset($_POST['upload_photo'])){
    $c=q("SELECT plate_id FROM car WHERE car_id=?",[(int)$_POST['car_id']])->fetch();$fi=$_FILES['photo']??null;
    if($c&&$fi&&$fi['error']===0&&$fi['size']<8000000&&($im=@getimagesize($fi['tmp_name']))&&in_array($im[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP])){
      $ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$im[2]];$p=preg_replace('/[^A-Za-z0-9_-]/','',$c['plate_id']);
      $dir=__DIR__.'/../public/images/cars';
      if(!is_dir($dir))mkdir($dir,0775,true);
      foreach(['jpg','jpeg','png','webp'] as $e)@unlink("$dir/$p.$e");
      move_uploaded_file($fi['tmp_name'],"$dir/$p.$ext");flash('Photo uploaded.');
    }else flash('Please choose a JPG, PNG or WEBP image under 8 MB.');
  }else{
    $f=array_map('trim',$_POST);
    try{
      q("INSERT INTO car(plate_id,brand,model,year,category,color,seats,transmission,fuel,price_per_day,top_speed,horsepower,accel,engine,doors,luggage,features,image_url,status,office_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'active',?)",
      [$f['plate_id'],$f['brand'],$f['model'],(int)$f['year'],$f['category'],$f['color'],(int)$f['seats'],$f['transmission'],$f['fuel'],(float)$f['price'],(int)$f['top_speed']?:180,(int)$f['hp']?:120,(float)$f['accel']?:10,$f['engine']?:'N/A',(int)$f['doors']?:4,(int)$f['luggage']?:300,$f['features']?:'A/C',$f['image_url']?:null,(int)$f['office_id']]);
      flash('Car registered.');
    }catch(PDOException $e){flash('Could not add car (plate ID may already exist, or a field is invalid).');}
  }
  header('Location: admin_cars.php');exit;
}
$offices=q("SELECT * FROM office")->fetchAll();
$cars=q("SELECT c.*,o.city FROM car c JOIN office o ON o.office_id=c.office_id ORDER BY c.car_id")->fetchAll();
head('Manage Cars');?>
<?php page_title('Administration','Manage the fleet','Register new cars, update availability and upload photography.','<span class="chip"><b>'.count($cars).'</b> cars in fleet</span>');?>
<div class="card"><h2><span class="n">01</span>Register a new car</h2><form method="post"><div class="formgrid">
<?php foreach(['plate_id'=>'Plate ID','brand'=>'Brand','model'=>'Model','year'=>'Year','color'=>'Color','seats'=>'Seats','price'=>'Price / day','top_speed'=>'Top speed (km/h)','hp'=>'Power (HP)','accel'=>'0-100 km/h (s)','engine'=>'Engine','doors'=>'Doors','luggage'=>'Luggage (L)','features'=>'Features','image_url'=>'Photo URL (optional)'] as $k=>$l)echo '<div><label>'.$l.(in_array($k,['plate_id','brand','model','year','color','seats','price'])?' <span class="gold">*</span>':'').'</label><input name="'.$k.'" '.(in_array($k,['plate_id','brand','model','year','color','seats','price'])?'required':'').'></div>';?>
<div><label>Category</label><select name="category"><?=opts(['Economy','Compact','SUV','Luxury','Van'])?></select></div>
<div><label>Transmission</label><select name="transmission"><?=opts(['Automatic','Manual'])?></select></div>
<div><label>Fuel</label><select name="fuel"><?=opts(['Petrol','Diesel','Hybrid','Electric'])?></select></div>
<div><label>Office</label><select name="office_id"><?php foreach($offices as $o)echo '<option value="'.$o['office_id'].'">'.h($o['city']).'</option>';?></select></div>
</div><p class="formactions"><button class="btn o">Add car</button><span class="muted" style="font-size:12.5px"><span class="gold">*</span> required</span></p></form></div>
<div class="card"><h2><span class="n">02</span>Cars and status</h2><div class="tw"><table><tr><th>ID</th><th>Plate</th><th>Car</th><th>Year</th><th>Category</th><th>Office</th><th>Price/day</th><th>Top speed</th><th>Status (update)</th><th>Photo</th></tr>
<?php foreach($cars as $c){echo '<tr><td class="muted">'.$c['car_id'].'</td><td class="muted">'.h($c['plate_id']).'</td><td><span class="carcell">'.car_thumb($c).'<span><b>'.h($c['brand'].' '.$c['model']).'</b>'.badge($c['status']).'</span></span></td><td>'.$c['year'].'</td><td>'.$c['category'].'</td><td>'.h($c['city']).'</td><td class="money">'.money($c['price_per_day']).'</td><td>'.(int)$c['top_speed'].' km/h</td><td><form method="post" class="acts" style="flex-wrap:nowrap"><input type="hidden" name="set_status" value="1"><input type="hidden" name="car_id" value="'.$c['car_id'].'"><select name="status">';
 foreach(['active','rented','out_of_service'] as $s)echo '<option value="'.$s.'" '.($s===$c['status']?'selected':'').'>'.str_replace('_',' ',$s).'</option>';
 echo '</select><button class="btn s">Save</button></form></td><td><form method="post" enctype="multipart/form-data" class="acts"><input type="hidden" name="upload_photo" value="1"><input type="hidden" name="car_id" value="'.$c['car_id'].'"><input type="file" name="photo" accept="image/*" style="width:190px"><button class="btn s g">Upload</button></form></td></tr>';}?>
</table></div></div>
<?php foot();
