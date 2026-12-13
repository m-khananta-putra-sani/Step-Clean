<?php
declare(strict_types=1);
$auto=__DIR__.'/../vendor/autoload.php';
if(is_file($auto))require $auto;else{require __DIR__.'/../app/Helpers/functions.php';spl_autoload_register(function($c){if(str_starts_with($c,'App\\')){$f=__DIR__.'/../app/'.str_replace('\\','/',substr($c,4)).'.php';if(is_file($f))require $f;}});}
use App\Core\Sec;use App\Controllers\{Web,Admin};
Sec::start();
$p=$_GET['p']??'home';$post=$_SERVER['REQUEST_METHOD']==='POST';
try{
 if(str_starts_with($p,'admin')&&$p!=='admin-login')Sec::admin();
 switch($p){
  case 'home':Web::home();break;
  case 'services':Web::services();break;
  case 'booking':$post?Web::book():Web::booking();break;
  case 'confirm':Web::confirm();break;
  case 'track':Web::track();break;
  case 'contact':$post?Web::contact():Web::contactPage();break;
  case 'admin-login':Admin::login();break;
  case 'admin':Admin::dash();break;
  case 'admin-orders':Admin::orders();break;
  case 'admin-order':Admin::order();break;
  case 'admin-services':Admin::services();break;
  case 'admin-messages':Admin::messages();break;
  case 'admin-logout':Admin::logout();break;
  default:http_response_code(404);view('404');
 }
}catch(\Throwable $t){error_log((string)$t);http_response_code(500);echo 'Terjadi kesalahan server. Periksa konfigurasi database (.env) dan impor SQL.';}
