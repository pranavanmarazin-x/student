<?php
include_once 'db.php';

class Student extends Database {

    private $table = "students";

    public function __construct() {
        $this->connect();
    }

    public function getById($id) {
        return $this->conn->query(
            "SELECT * FROM $this->table WHERE student_id = '$id'"
        );
    }

    public function update($id, $name, $email, $phone, $address) {
        $sql = "UPDATE $this->table SET 
                name='$name',
                email='$email',
                phone='$phone',
                address='$address'
                WHERE student_id='$id'";
        return $this->conn->query($sql);
    }
}



if (isset($_POST['submit'])) {

    $student = new Student();

    $student->update(
        $_POST['student_id'],
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address']
    );

    header("Location: students.php");
}
?>


