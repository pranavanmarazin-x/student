<?php
class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "student_db";
    protected $conn;

    public function connect() {
        $this->conn = mysqli_connect(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if(!$this->conn){
            die("Database Failed");
        }

        return $this->conn;
    }
}
