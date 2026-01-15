<?php

class Database{
    public $user = 'root';
    public $pass = '';
    public $dsn = "mysql:host=localhost;dbname=systemeBib";

    public function __construct($user, $pass, $dsn)
    {
        $this->user = $user;
        $this->pass = $pass;
        $this->dsn = $dsn;
    }

    public function Connection($dsn, $user, $pass){
        try{
           return $pdo = new PDO($dsn,$user,$pass);
        }
        catch(PDOException $e){
            echo 'error' . $e->getMessage();
        }
    }
}