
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



$teacher = new Teacher();

if (isset($_POST['submit'])) {
    $teacher->insert(
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['qualification']
    );
}







?>








<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teacher </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
        <button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='index.php'">Back</button>

    <div class="container mt-5">
        <form action="teachers.php" method="POST">
            <div class="row">

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="email
                        " class="form-label">email</label>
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
                        <label for="qualification" class="form-label">qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification">
                    </div>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Add teacher</button>


        </form>
    </div>
    <div class="container mt-5 mb-5">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Teacher ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Qualifications</th>
                    <th> actions</th>
                </tr>
            </thead>
            <tbody>
             <?php
$result = $teacher->getAllTeachers();

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['teacher_id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['phone'] . "</td>";
    echo "<td>" . $row['qualifications'] . "</td>";
    echo "<td>
        <button class='btn btn-danger' onclick=\"location.href='delete_teacher.php?id=".$row['teacher_id']."'\">
            Delete
        </button>
    </td>";
    echo "<td>
        <button class='btn btn-primary' onclick=\"location.href='edit_teacher.php?id=".$row['teacher_id']."'\">
            Edit
        </button>
    </td>";
    echo "</tr>";
}
?>

            </tbody>
        </table>

    </div>








    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>