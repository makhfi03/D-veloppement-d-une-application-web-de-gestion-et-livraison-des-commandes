<?php
class DatabaseConnection{
public $user = 'root';
public $pass = '';

public $dsn = "mysql:host=localhost;dbname=delivery_app";
public $options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
    PDO::ATTR_EMULATE_PREPARES   => false,                  
];

public function __construct($user, $pass, $dsn, $options){
    $this->user = $user;
    $this->pass = $pass;
    $this->dsn = $dsn;
}


public function getConnection($user, $pass, $dsn, $options){
     global $pdo;
try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
}}