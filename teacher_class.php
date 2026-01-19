<?php
include_once 'db.php';

class Teacher extends Database {

    private $table = "teachers";

    public function __construct() {
        $this->connect();
    }

    public function insert($name, $email, $phone, $qualification) {

        $sql = "INSERT INTO $this->table (name, email, phone, qualifications)
                VALUES ('$name', '$email', '$phone', '$qualification')";

        return $this->conn->query($sql);
    }

    public function getAllTeachers() {
        $sql = "SELECT * FROM $this->table";
        return $this->conn->query($sql);
    }
}
?>