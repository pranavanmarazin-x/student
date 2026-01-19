<?php
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM courses WHERE course_id=$id";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($result);
?>









<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

<button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='courses.php'">Back</button>
    <div class="container mt-5">
        <form action="update_course.php" method="POST">
<input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">

            <div class="row">

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="course name" class="form-label"> course name</label>
                        <input type="text" class="form-control" id="course name" name="course_name" required value="<?php echo ($row['course_name']); ?>">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="duration" class="form-label">duration</label>
                        <input type="text" class="form-control" id="duration" name="duration" value="<?php echo ($row['duration']); ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label class="form-label">Teacher</label>
                        <select class="form-select" name="teacher_id" required>

                            <?php
                            $teachers = mysqli_query($connection, "SELECT teacher_id, name FROM teachers");

                            while ($t = mysqli_fetch_assoc($teachers)) {

                                if ($t['teacher_id'] == $row['teacher_id']) {

                                    echo "<option value='{$t['teacher_id']}' selected>{$t['name']}</option>";
                                } else {
                                    echo "<option value='{$t['teacher_id']}'>{$t['name']}</option>";
                                }
                            }
                            ?>

                        </select>

                    </div>
                </div>
            </div>



            <button type="submit" name="submit" class="btn btn-primary ">update</button>


        </form>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>