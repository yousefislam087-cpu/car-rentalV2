<?php require 'inc.php';need(true);
// SCREEN 6: the four required reports (each shows its SQL)
function dt($k,$d){return preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET[$k]??'')?$_GET[$k]:$d;}
function fld($n,$l,$v){return '<div><label>'.$l.'</label><input type="date" name="'.$n.'" value="'.h($v).'"></div>';}
function box($title,$form,$sql,$p,$extra=''){
  $n=explode('. ',$title,2); // UI only: show the report number as a badge
  echo '<div class="card report"><h2>'.(count($n)===2?'<span class="n">0'.h($n[0]).'</span>'.h($n[1]):h($title)).'</h2><form method="get" class="row">'.$form.'<div style="flex:0 0 auto"><button class="btn">Run</button></div></form>'.$extra;
  rt(q($sql,$p)->fetchAll());
  echo '<details><summary>Show SQL query</summary><pre>'.h($sql).'</pre></details></div>';
}
head('Reports');
page_title('Administration','Reports','Live operational reports. Each one shows the exact SQL query behind it.');
$f1=dt('a1',date('Y-m-d',strtotime('-30 days')));$t1=dt('b1',date('Y-m-d',strtotime('+30 days')));
box('1. All reservations within a period (car and customer info)',fld('a1','From',$f1).fld('b1','To',$t1),
"SELECT r.reservation_id AS `Res #`, r.pickup_date AS `Pick-up`, r.return_date AS `Return`, r.status AS `Status`, r.total AS `Total`,
       cu.name AS `Customer`, cu.email AS `Email`, cu.phone AS `Phone`, cu.license_no AS `License`,
       c.plate_id AS `Plate`, CONCAT(c.brand,' ',c.model) AS `Car`, c.year AS `Year`, c.category AS `Category`, o.city AS `Office`
FROM reservation r
JOIN customer cu ON cu.customer_id = r.customer_id
JOIN car c       ON c.car_id       = r.car_id
JOIN office o    ON o.office_id    = c.office_id
WHERE r.pickup_date <= :t AND r.return_date >= :f AND r.status <> 'cancelled'
ORDER BY r.pickup_date",[':t'=>$t1,':f'=>$f1]);
$d2=dt('a2',date('Y-m-d'));
box('2. Status of all cars on a specific day',fld('a2','Day',$d2),
"SELECT c.plate_id AS `Plate`, CONCAT(c.brand,' ',c.model) AS `Car`, o.city AS `Office`,
  CASE WHEN c.status = 'out_of_service' THEN 'Out of service'
       WHEN r.reservation_id IS NULL    THEN 'Available'
       WHEN r.status = 'reserved'       THEN 'Reserved'
       ELSE 'Rented' END AS `Status on day`
FROM car c
JOIN office o ON o.office_id = c.office_id
LEFT JOIN reservation r ON r.car_id = c.car_id AND r.status <> 'cancelled'
     AND :d BETWEEN r.pickup_date AND r.return_date
ORDER BY c.car_id",[':d'=>$d2]);
$cs=q("SELECT customer_id,name FROM customer WHERE role='customer' ORDER BY name")->fetchAll();
$cid=(int)($_GET['a3']??($cs[0]['customer_id']??0));
$sel='<div><label>Customer</label><select name="a3">';foreach($cs as $c)$sel.='<option value="'.$c['customer_id'].'" '.($c['customer_id']==$cid?'selected':'').'>'.h($c['name']).'</option>';$sel.='</select></div>';
$ci=q("SELECT * FROM customer WHERE customer_id=?",[$cid])->fetch();
box('3. All reservations of a specific customer',$sel,
"SELECT cu.name AS `Customer`, cu.email AS `Email`, cu.phone AS `Phone`, cu.license_no AS `License`,
       c.model AS `Car model`, c.plate_id AS `Plate`, r.pickup_date AS `Pick-up`, r.return_date AS `Return`, r.status AS `Status`, r.total AS `Total`
FROM reservation r
JOIN customer cu ON cu.customer_id = r.customer_id
JOIN car c       ON c.car_id       = r.car_id
WHERE cu.customer_id = :id
ORDER BY r.pickup_date",[':id'=>$cid]);
$f4=dt('a4',date('Y-m-d',strtotime('-30 days')));$t4=dt('b4',date('Y-m-d',strtotime('+30 days')));
$tot=q("SELECT COALESCE(SUM(amount),0) FROM payment WHERE payment_date BETWEEN ? AND ?",[$f4,$t4])->fetchColumn();
box('4. Daily payments within a period',fld('a4','From',$f4).fld('b4','To',$t4),
"SELECT payment_date AS `Date`, COUNT(*) AS `No. of payments`, SUM(amount) AS `Total`
FROM payment
WHERE payment_date BETWEEN :f AND :t
GROUP BY payment_date
ORDER BY payment_date",[':f'=>$f4,':t'=>$t4],'<p><b>Grand total: '.money($tot).'</b></p>');
foot();
