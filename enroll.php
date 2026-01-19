<?php
include_once 'db.php';

class Enroll extends Database {

    private $table = "enroll";

    public function __construct() {
        $this->connect();
    }

    public function insert($student_id, $course_id) {
        $sql = "INSERT INTO $this->table (student_id, course_id)
                VALUES ('$student_id', '$course_id')";
        return $this->conn->query($sql);
    }

    public function getAllEnrolls() {
        $sql = "SELECT enroll.enroll_id, students.name, courses.course_name
                FROM enroll
                JOIN students ON enroll.student_id = students.student_id
                JOIN courses ON enroll.course_id = courses.course_id";
        return $this->conn->query($sql);
    }

    public function getStudents() {
        return $this->conn->query("SELECT student_id, name FROM students");
    }

    public function getCourses() {
        return $this->conn->query("SELECT course_id, course_name FROM courses");
    }
}

$enroll = new Enroll();

if (isset($_POST['submit'])) {
    $enroll->insert($_POST['student_id'], $_POST['course_id']);
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enroll</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='index.php'">Back</button>

<div class="container mt-5">
<form method="POST">

<div class="row">
<div class="col-lg-6 mb-3">
<label class="form-label">Student</label>
<select class="form-select" name="student_id" required>
<option value="">Select Student</option>
<?php
$students = $enroll->getStudents();
while($row = $students->fetch_assoc()) {
    echo "<option value='{$row['student_id']}'>{$row['name']}</option>";
}
?>
</select>
</div>
</div>

<div class="row">
<div class="col-lg-6 mb-3">
<label class="form-label">Course</label>
<select class="form-select" name="course_id" required>
<option value="">Select Course</option>
<?php
$courses = $enroll->getCourses();
while($row = $courses->fetch_assoc()) {
    echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
}
?>
</select>
</div>
</div>

<button type="submit" name="submit" class="btn btn-primary">Enroll</button>
</form>
</div>

<div class="container mt-5">
<h3>Enrolled Students</h3>
<table class="table table-bordered">
<thead>
<tr>
<th>ID</th>
<th>Student</th>
<th>Course</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php
$result = $enroll->getAllEnrolls();
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['enroll_id']}</td>";
    echo "<td>{$row['name']}</td>";
    echo "<td>{$row['course_name']}</td>";
    echo "<td>
            <button class='btn btn-danger' onclick=\"location.href='delete_enroll.php?id={$row['enroll_id']}'\">Delete</button>
          </td>";
    echo "</tr>";
}
?>

</tbody>
</table>
</div>

</body>
</html>
