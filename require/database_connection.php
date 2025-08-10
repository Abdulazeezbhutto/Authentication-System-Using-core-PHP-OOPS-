<?php

require("database_settings.php");


class Database_connection{
    public $host_name       = "";
    public $user_name       = "";
    public $password        = "";
    public $database_name   = "";
    public $connection      = "";

    public function __construct($host_name,$user_name,$password,$database_name){

        $this->host_name        = $host_name;
        $this->user_name        = $user_name;
        $this->password         = $password;
        $this->database_name    = $database_name;
    }

    public  function connect(){
        $this->connection =  mysqli_connect($this->host_name, $this->user_name, $this->password ,$this->database_name);
        if(!$this->connection){
            return false;
        }else{
         return $this->connection;   
        }
    }




}

$database = new Database_connection($host_name,$user_name,$password,$database_name);












?>