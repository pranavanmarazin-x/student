<?php
include_once 'db.php';

class Teacher extends Database {

    private $table = "teachers";

    public function __construct() {
        $this->connect();
    }

    public function getById($id) {
        return $this->conn->query(
            "SELECT * FROM $this->table WHERE teacher_id = '$id'"
        );
    }

    public function update($id, $name, $email, $phone, $qualifications) {

        $sql = "UPDATE $this->table SET
                name='$name',
                email='$email',
                phone='$phone',
                qualifications='$qualifications'
                WHERE teacher_id='$id'";

        return $this->conn->query($sql);
    }
}

if (isset($_POST['submit'])) {

    $teacher = new Teacher();

    $teacher->update(
        $_POST['teacher_id'],
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['qualifications']
    );

    header("Location: teachers.php");
    exit();
}
?>
