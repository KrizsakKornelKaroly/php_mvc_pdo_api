<?php

require_once('DotEnv.php');

use DevCoder\DotEnv;

(new DotEnv(__DIR__ . '/.env'))->load();


class Database
{
    private $pdo;

    public function __construct()
    {
        $dbhost = getenv('DBHOST');
        $dbname = getenv('DBNAME');
        $dbuser = getenv('DBUSER');
        $dbpass = getenv('DBPASS');
        $driver = getenv('DBDRIVER');

        try {
            $this->pdo = new PDO("$driver:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND, "SET NAMES utf8");

            return $this->pdo;
        } 
        catch (Exception $e) {
            die("Hiba az adatbázis elérése közben! (Hibakód: " . $e->getCode() . ")");
        }
    }

    public function query($sql)
    {
        return $this->pdo->query($sql);
    }

    public function prepare($sql)
    {
        return $this->pdo->prepare($sql);
    }
}
