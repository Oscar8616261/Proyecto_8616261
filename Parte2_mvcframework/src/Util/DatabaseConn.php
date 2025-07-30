<?php
namespace App\Util;
use Nette\Database\Connection;
class DatabaseConn{
    public static function getConn(){
        $dsn = "mysql:host=127.0.0.1;dbname=db_proy_8616261";
        $user = "root";
        $password ="root";
        $database = new Connection($dsn, $user, $password);
        return $database;
    }
}