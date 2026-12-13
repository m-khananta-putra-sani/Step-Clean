<?php
namespace App\Core;
class Sec{
 static function start(){if(session_status()===PHP_SESSION_NONE){session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);session_start();}$_SESSION['csrf']??=bin2hex(random_bytes(16));}
 static function check(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Sesi kedaluwarsa. Muat ulang halaman.');}}
 static function admin(){if(empty($_SESSION['uid']))redir('admin-login');}
}
