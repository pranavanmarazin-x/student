<?php
include_once 'db.php';

// Course class similar to your Teacher class
class Course extends Database {
    private $table = "courses";

    public function __construct() {
        $this->connect();
    }

    public function insert($course_name, $duration, $teacher_id) {
        $sql = "INSERT INTO $this->table (course_name, duration, teacher_id)
                VALUES ('$course_name', '$duration', '$teacher_id')";
        return $this->conn->query($sql);
    }

    public function getAllCourses() {
        $sql = "SELECT * FROM $this->table";
        return $this->conn->query($sql);
    }
}


include_once 'teacher_class.php';  

$course = new Course();
$teacher = new Teacher();

if (isset($_POST['submit'])) {
    $course->insert(
        $_POST['course_name'],
        $_POST['duration'],
        $_POST['teacher_id']
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='index.php'">Back</button>

<div class="container mt-5">
    <form action="courses.php" method="POST">
        <div class="row">

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="course_name" class="form-label">Course Name</label>
                    <input type="text" class="form-control" id="course_name" name="course_name" required>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="duration" class="form-label">Duration</label>
                    <input type="text" class="form-control" id="duration" name="duration">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="teacher_id" class="form-label">Teacher</label>
                    <select class="form-select" id="teacher_id" name="teacher_id" required>
                        <option value="">Select Teacher</option>
                        <?php
                        $teachers = $teacher->getAllTeachers();
                        while ($row = $teachers->fetch_assoc()) {
                            echo "<option value='" . $row['teacher_id'] . "'>" . htmlspecialchars($row['name']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Add Course</button>
    </form>
</div>

<div class="container mt-5 mb-5">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course ID</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Teacher ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $courses = $course->getAllCourses();
            while ($row = $courses->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['course_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['course_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['duration']) . "</td>";
                echo "<td>" . $row['teacher_id'] . "</td>";
                echo "<td>
                        <button class='btn btn-danger' onclick=\"location.href='delete_course.php?id=" . $row['course_id'] . "'\">Delete</button>
                        <button class='btn btn-primary' onclick=\"location.href='edit_course.php?id=" . $row['course_id'] . "'\">Edit</button>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
