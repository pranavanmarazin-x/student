<?php
include_once 'db.php';

class Student extends Database {

    private $table = "students";

    public function __construct() {
        $this->connect();
    }

   public function insert($name, $email, $phone, $address) {

    $sql = "INSERT INTO $this->table (name, email, phone, address)
            VALUES ('$name', '$email', '$phone', '$address')";

    return $this->conn->query($sql);
}


    public function getAllStudents() {
        $sql = "SELECT * FROM $this->table";
        return $this->conn->query($sql);
    }
}




$student = new Student();

if (isset($_POST['submit'])) {
    $student->insert(
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['address']
    );
}

?>











<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='index.php'">Back</button>

    <div class="container mt-5">
        <form action="students.php" method="POST">
            <div class="row">

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="address" class="form-label">address</label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary ">Add Student</button>


        </form>
    </div>

    <div class="container">
        <div class="row mt-5">
            <div class="col-sm-12">
                <h2 class="mb-4">Students List</h2>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th> actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$result = $student->getAllStudents();

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['student_id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['phone'] . "</td>";
    echo "<td>" . $row['address'] . "</td>";
    echo "<td><button class='btn btn-danger' onclick=\"location.href='delete_student.php?id=".$row['student_id']."'\">
            Delete</button></td>";
    echo "<td><button class='btn btn-primary' onclick=\"location.href='edit_student.php?id=".$row['student_id']."'\">
            Edit</button></td>";
    echo "</tr>";
}
?>

                    </tbody>
                </table>
            </div>





        </div>














        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>