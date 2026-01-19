
<?php
include_once 'update_teacher.php';

$id = $_GET['id'];

$teacher = new Teacher();

$data = $teacher->getById($id)->fetch_assoc();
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


    <button type="button" class="btn btn-primary mt-3 ms-3" onclick="location.href='index.php'">Back</button>

    <div class="container mt-5">
        <form action="update_teacher.php" method="POST">
                 <input type="hidden" name="teacher_id" value="<?php echo $data['teacher_id']; ?>">

            <div class="row">

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo($data['name']); ?>" required>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo($data['email']);?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo($data['phone']); ?>">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="qualifications" class="form-label">qualifications</label>
                        <input type="text" class="form-control" id="qualifications" name="qualifications" value="<?php echo($data['qualifications']); ?>">
                    </div>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">update</button>


        </form>
    </div>

















<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>