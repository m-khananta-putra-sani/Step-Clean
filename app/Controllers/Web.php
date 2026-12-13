<?php
namespace App\Controllers;
use App\Core\{Db,Sec};
class Web{
 static function home(){view('home',['services'=>Db::q("SELECT * FROM services WHERE status='aktif' ORDER BY price")->fetchAll(),'orders'=>Db::q("SELECT COUNT(*) FROM orders")->fetchColumn()]);}
 static function services(){view('services',['services'=>Db::q("SELECT * FROM services WHERE status='aktif' ORDER BY price")->fetchAll()]);}
 static function contactPage(){view('contact');}
 static function booking(){
  $_SESSION['form_token']=bin2hex(random_bytes(16));
  $err=$_SESSION['errors']??[];$d=$_SESSION['draft']??[];unset($_SESSION['errors']);
  view('booking',['services'=>Db::q("SELECT * FROM services WHERE status='aktif' ORDER BY price")->fetchAll(),'err'=>$err,'d'=>$d,'sel'=>(int)($_GET['s']??($d['service_id']??0))]);
 }
 static function book(){
  Sec::check();$tok=$_POST['form_token']??'';
  if(!$tok||!hash_equals($_SESSION['form_token']??'',$tok)){if(!empty($_SESSION['last_order']))redir('confirm&code='.$_SESSION['last_order']);redir('booking');}
  $P=array_map(fn($v)=>is_string($v)?trim($v):$v,$_POST);$err=[];
  $sid=(int)($P['service_id']??0);$qty=(int)($P['qty']??0);$pm=$P['pickup_method']??'';$dm=$P['delivery_method']??'';
  $svc=Db::q("SELECT * FROM services WHERE id=? AND status='aktif'",[$sid])->fetch();
  if(!$svc)$err[]='Pilih layanan yang valid.';
  if(strlen($P['name']??'')<3)$err[]='Nama minimal 3 karakter.';
  $wa=preg_replace('/[\s\-]/','',$P['whatsapp']??'');
  if(!preg_match('/^(\+62|62|0)8[0-9]{7,12}$/',$wa))$err[]='Nomor WhatsApp tidak valid (contoh 081234567890).';
  if(strlen($P['shoe_type']??'')<2)$err[]='Jenis sepatu wajib diisi.';
  if($qty<1||$qty>20)$err[]='Jumlah sepatu 1-20.';
  if(!in_array($pm,['Antar Sendiri','Dijemput'],true))$err[]='Pilih metode pickup.';
  if(!in_array($dm,['Ambil Sendiri','Diantar'],true))$err[]='Pilih metode pengembalian.';
  if(($pm==='Dijemput'||$dm==='Diantar')&&strlen($P['address']??'')<8)$err[]='Alamat wajib diisi untuk penjemputan/pengantaran.';
  if($pm==='Dijemput'&&(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$P['pickup_date']??'')||$P['pickup_date']<date('Y-m-d')))$err[]='Tanggal pickup tidak valid.';
  $photo=null;$f=$_FILES['photo']??null;
  if($f&&$f['error']===UPLOAD_ERR_OK){
   $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
   if(!$ext||$f['size']>cfg('max_upload')||!@getimagesize($f['tmp_name']))$err[]='Foto harus JPG/PNG/WEBP maksimal 3MB.';else $photo=bin2hex(random_bytes(12)).'.'.$ext;
  }elseif($f&&$f['error']!==UPLOAD_ERR_NO_FILE)$err[]='Upload foto gagal.';
  if($err){$_SESSION['errors']=$err;$_SESSION['draft']=$_POST;redir('booking');}
  $total=$svc['price']*$qty+($pm==='Dijemput'?cfg('pickup_fee'):0)+($dm==='Diantar'?cfg('delivery_fee'):0);
  $pdo=Db::pdo();
  try{$pdo->beginTransaction();
   $c=Db::q("SELECT id FROM customers WHERE whatsapp=? LIMIT 1",[$wa])->fetchColumn();
   if($c)Db::q("UPDATE customers SET name=?,address=? WHERE id=?",[$P['name'],$P['address']?:null,$c]);
   else{Db::q("INSERT INTO customers(name,whatsapp,address) VALUES(?,?,?)",[$P['name'],$wa,$P['address']?:null]);$c=$pdo->lastInsertId();}
   Db::q("INSERT INTO shoes(customer_id,type,photo,notes) VALUES(?,?,?,?)",[$c,$P['shoe_type'],$photo,$P['notes']?:null]);$shoe=$pdo->lastInsertId();
   $code='SC-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(2)));
   $est=date('Y-m-d H:i:s',strtotime('+'.$svc['estimated_days'].' days'));
   Db::q("INSERT INTO orders(order_code,customer_id,service_id,shoe_count,order_date,estimated_completion,status,pickup_method,delivery_method,total_price,notes) VALUES(?,?,?,?,NOW(),?,?,?,?,?,?)",[$code,$c,$sid,$qty,$est,cfg('statuses')[0],$pm,$dm,$total,$P['notes']?:null]);$oid=$pdo->lastInsertId();
   Db::q("INSERT INTO order_items(order_id,shoe_id,quantity,subtotal) VALUES(?,?,?,?)",[$oid,$shoe,$qty,$svc['price']*$qty]);
   Db::q("INSERT INTO pickup_delivery(order_id,type,address,pickup_date,pickup_time,cost,status) VALUES(?,?,?,?,?,?,'Menunggu')",[$oid,'pickup',$P['address']?:null,$pm==='Dijemput'?$P['pickup_date']:null,($P['pickup_time']??'')?:null,$pm==='Dijemput'?cfg('pickup_fee'):0]);
   Db::q("INSERT INTO pickup_delivery(order_id,type,address,cost,status) VALUES(?,?,?,?,'Menunggu')",[$oid,'delivery',$P['address']?:null,$dm==='Diantar'?cfg('delivery_fee'):0]);
   Db::q("INSERT INTO payments(order_id,amount,method,status) VALUES(?,?,?,?)",[$oid,$total,'Bayar di Toko','Belum Bayar']);
   Db::q("INSERT INTO notifications(order_id,message,status,created_at) VALUES(?,?,'baru',NOW())",[$oid,"Booking baru $code dari {$P['name']}"]);
   $pdo->commit();
  }catch(\Throwable $t){if($pdo->inTransaction())$pdo->rollBack();error_log($t);$_SESSION['errors']=['Terjadi kesalahan server. Silakan coba lagi.'];$_SESSION['draft']=$_POST;redir('booking');}
  if($photo)move_uploaded_file($f['tmp_name'],__DIR__.'/../../public/uploads/'.$photo);
  unset($_SESSION['form_token'],$_SESSION['draft']);$_SESSION['last_order']=$code;redir('confirm&code='.$code);
 }
 static function confirm(){$o=Db::q("SELECT o.*,s.name sname,c.name cname FROM orders o JOIN services s ON s.id=o.service_id JOIN customers c ON c.id=o.customer_id WHERE order_code=?",[$_GET['code']??''])->fetch();if(!$o)redir('track');view('confirm',['o'=>$o]);}
 static function track(){
  $q=trim($_GET['q']??'');$rows=[];$tried=$q!=='';
  if($tried){$wa=preg_replace('/[\s\-]/','',$q);$rows=Db::q("SELECT o.*,s.name sname FROM orders o JOIN services s ON s.id=o.service_id JOIN customers c ON c.id=o.customer_id WHERE o.order_code=? OR c.whatsapp=? ORDER BY o.id DESC LIMIT 5",[strtoupper($q),$wa])->fetchAll();}
  view('track',['q'=>$q,'rows'=>$rows,'tried'=>$tried]);
 }
 static function contact(){
  Sec::check();$n=trim($_POST['name']??'');$k=trim($_POST['contact']??'');$m=trim($_POST['message']??'');
  if(strlen($n)<2||strlen($k)<5||strlen($m)<5){flash('Lengkapi nama, kontak, dan pesan.','danger');redir('contact');}
  Db::q("INSERT INTO contact_messages(name,contact,message) VALUES(?,?,?)",[$n,$k,$m]);flash('Pesan terkirim. Kami akan menghubungi Anda.');redir('contact');
 }
}
