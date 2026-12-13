<?php
namespace App\Core;
use PDO;
class Db{
 private static ?PDO $pdo=null;
 static function env(){$e=[];$f=__DIR__.'/../../.env';if(is_file($f))foreach(file($f,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $l)if(str_contains($l,'=')){[$k,$v]=explode('=',$l,2);$e[trim($k)]=trim($v);}return $e;}
 static function pdo():PDO{if(!self::$pdo){$e=self::env();self::$pdo=new PDO("mysql:host={$e['DB_HOST']};dbname={$e['DB_NAME']};charset=utf8mb4",$e['DB_USER'],$e['DB_PASS']??'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}return self::$pdo;}
 static function q($s,$p=[]){$st=self::pdo()->prepare($s);$st->execute($p);return $st;}
}
