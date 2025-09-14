<?php 

class Database{
    public $conn;
    public $servername = "localhost";
    public $database = "saloon";
    public $username = "root";
    public $password = "";
    function __construct()
    {
        $this -> conn = mysqli_connect($this->servername,$this->username,$this->password,$this->database);
    }
}

?>