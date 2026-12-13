<?php
namespace App\Controllers;
use App\Core\{Db,Sec};
class Admin{
 static function login(){
  if($_SERVER['REQUEST_METHOD']==='POST'){Sec::check();
   if(($_SESSION['fails']??0)>=5&&time()-($_SESSION['fail_t']??0)<300){flash('Terlalu banyak percobaan. Tunggu 5 menit.','danger');redir('admin-login');}
   $u=Db::q("SELECT * FROM users WHERE username=?",[trim($_POST['username']??'')])->fetch();
   if($u&&password_verify($_POST['password']??'',$u['password'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];$_SESSION['uname']=$u['name'];$_SESSION['fails']=0;redir('admin');}
   $_SESSION['fails']=($_SESSION['fails']??0)+1;$_SESSION['fail_t']=time();flash('Username atau password salah.','danger');redir('admin-login');
  }
  view('admin/login');
 }
 static function logout(){$_SESSION=[];session_destroy();redir('admin-login');}
 static function dash(){
  $s=cfg('statuses');
  view('admin/dashboard',['total'=>Db::q("SELECT COUNT(*) FROM orders")->fetchColumn(),'rev'=>Db::q("SELECT COALESCE(SUM(total_price),0) FROM orders")->fetchColumn(),
   'cust'=>Db::q("SELECT COUNT(*) FROM customers")->fetchColumn(),'msgs'=>Db::q("SELECT COUNT(*) FROM contact_messages")->fetchColumn(),
   'by'=>Db::q("SELECT status,COUNT(*) n FROM orders GROUP BY status")->fetchAll(\PDO::FETCH_KEY_PAIR),'statuses'=>$s,
   'latest'=>Db::q("SELECT o.*,c.name cname FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC LIMIT 6")->fetchAll(),
   'notes'=>Db::q("SELECT * FROM notifications ORDER BY id DESC LIMIT 6")->fetchAll()]);
 }
 static function orders(){
  $q=trim($_GET['q']??'');$st=$_GET['st']??'';$pg=max(1,(int)($_GET['pg']??1));$per=10;$w='1';$a=[];
  if($q!==''){$w.=' AND (o.order_code LIKE ? OR c.name LIKE ? OR c.whatsapp LIKE ?)';array_push($a,"%$q%","%$q%","%$q%");}
  if($st!==''){$w.=' AND o.status=?';$a[]=$st;}
  $tot=Db::q("SELECT COUNT(*) FROM orders o JOIN customers c ON c.id=o.customer_id WHERE $w",$a)->fetchColumn();
  $rows=Db::q("SELECT o.*,c.name cname,c.whatsapp FROM orders o JOIN customers c ON c.id=o.customer_id WHERE $w ORDER BY o.id DESC LIMIT $per OFFSET ".(($pg-1)*$per),$a)->fetchAll();
  view('admin/orders',['rows'=>$rows,'q'=>$q,'st'=>$st,'pg'=>$pg,'tot'=>(int)$tot,'pages'=>max(1,(int)ceil($tot/$per)),'statuses'=>cfg('statuses')]);
 }
 static function order(){
  $id=(int)($_GET['id']??0);
  if($_SERVER['REQUEST_METHOD']==='POST'){Sec::check();$a=$_POST['action']??'';
   if($a==='status'&&in_array($_POST['status']??'',cfg('statuses'),true)){
    $est=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_POST['est']??'')?$_POST['est'].' 17:00:00':null;
    Db::q("UPDATE orders SET status=?,estimated_completion=COALESCE(?,estimated_completion),updated_at=NOW() WHERE id=?",[$_POST['status'],$est,$id]);
    Db::q("INSERT INTO notifications(order_id,message,status,created_at) VALUES(?,?,'terkirim',NOW())",[$id,'Status pesanan diperbarui menjadi: '.$_POST['status']]);flash('Status & estimasi diperbarui.');}
   if($a==='pd'){Db::q("UPDATE pickup_delivery SET status=?,pickup_date=?,pickup_time=?,address=? WHERE id=? AND order_id=?",[$_POST['pd_status'],$_POST['pd_date']?:null,$_POST['pd_time']?:null,$_POST['pd_addr']?:null,(int)$_POST['pd_id'],$id]);flash('Data antar-jemput diperbarui.');}
   if($a==='pay'){Db::q("UPDATE payments SET status=?,paid_at=IF(?='Lunas',NOW(),NULL) WHERE order_id=?",[$_POST['pay'],$_POST['pay'],$id]);flash('Pembayaran diperbarui.');}
   if($a==='delete'){Db::q("DELETE FROM orders WHERE id=?",[$id]);flash('Pesanan dihapus.');redir('admin-orders');}
   redir('admin-order&id='.$id);
  }
  $o=Db::q("SELECT o.*,c.name cname,c.whatsapp,c.address,s.name sname FROM orders o JOIN customers c ON c.id=o.customer_id JOIN services s ON s.id=o.service_id WHERE o.id=?",[$id])->fetch();if(!$o)redir('admin-orders');
  view('admin/order',['o'=>$o,'statuses'=>cfg('statuses'),'items'=>Db::q("SELECT sh.* ,oi.quantity,oi.subtotal FROM order_items oi JOIN shoes sh ON sh.id=oi.shoe_id WHERE oi.order_id=?",[$id])->fetchAll(),
   'pd'=>Db::q("SELECT * FROM pickup_delivery WHERE order_id=?",[$id])->fetchAll(),'pay'=>Db::q("SELECT * FROM payments WHERE order_id=?",[$id])->fetch()]);
 }
 static function services(){
  if($_SERVER['REQUEST_METHOD']==='POST'){Sec::check();$a=$_POST['action']??'';$id=(int)($_POST['id']??0);
   $v=[trim($_POST['name']??''),trim($_POST['description']??''),max(0,(float)($_POST['price']??0)),max(1,(int)($_POST['days']??1)),($_POST['status']??'')==='nonaktif'?'nonaktif':'aktif'];
   try{
    if($a==='delete'){Db::q("DELETE FROM services WHERE id=?",[$id]);flash('Layanan dihapus.');}
    elseif($v[0]===''||$v[2]<=0)flash('Nama dan harga wajib valid.','danger');
    elseif($a==='add'){Db::q("INSERT INTO services(name,description,price,estimated_days,status) VALUES(?,?,?,?,?)",$v);flash('Layanan ditambahkan.');}
    elseif($a==='edit'){Db::q("UPDATE services SET name=?,description=?,price=?,estimated_days=?,status=? WHERE id=?",[...$v,$id]);flash('Layanan, harga & estimasi diperbarui.');}
   }catch(\PDOException $x){flash('Layanan tidak dapat dihapus karena sudah dipakai pesanan. Nonaktifkan saja.','danger');}
   redir('admin-services');
  }
  view('admin/services',['rows'=>Db::q("SELECT * FROM services ORDER BY id")->fetchAll()]);
 }
 static function messages(){
  if($_SERVER['REQUEST_METHOD']==='POST'){Sec::check();Db::q("DELETE FROM contact_messages WHERE id=?",[(int)$_POST['id']]);flash('Pesan dihapus.');redir('admin-messages');}
  view('admin/messages',['rows'=>Db::q("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 100")->fetchAll()]);
 }
}
