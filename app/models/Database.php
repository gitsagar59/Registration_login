<?php

require_once __DIR__ . "/../../config/config.php";

class Database {
    private $conn;
    public function connect() {
        if($this->conn==null) {
            $this->conn=new PDO("mysql:host=".HOST.";dbname=".DBNAME,USERNAME,PASSWORD);
        }
        return $this->conn;
    }
}