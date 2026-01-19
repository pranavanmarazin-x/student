<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students enroll management</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    body {
      background-color: #ffffffff;
    }
    .card{
        background: none;
        border: none;
    }
    
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top mb-5">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Students Enroll Management</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Membership</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>




<section class="hero text-white mt-5 pt-5 position-relative d-flex align-items-center" style="height: 60vh; background-image: url('assets/pexels-safari-consoler-3290243-15490406.jpg');
 background-size: cover; background-position: center;  ">
<div class="hero-overlay"></div>
<div class="container hero-content">
    <h1 class="display-4 fw-bold">THE BEST ONE FOR <br>EDUCATION</h1>
    <a href="#" class="btn btn-warning mt-3">ENROLL NOW</a>

    <div class="row mt-5 p-4">
        <div class="col-md-4">
            <div class="feature-box">
                <h5>BEST TEACHERS</h5>
               
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <h5>LEARN COURSES ONLINE</h5>
               
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <h5>BOOK LIBRARY & STORE</h5>
               
            </div>
        </div>
    </div>
</div>
</section>

<!-- home page cards -->
  <div class="container-fluid mt-5 d-flex justify-content-center align-items-center">
  <div class="row flex-nowrap justify-content-center g-3">

    <div class="col-auto">
      <div class="card" style="width: 12rem;">
        <img src="assets/students.jpg" class="card-img-top" alt="...">
        <div class="card-body p-2">
          <button class="btn btn-primary btn-sm w-100" onclick="location.href='students.php'">Students</button>
        </div>
      </div>
    </div>

    <div class="col-auto">
      <div class="card" style="width: 12rem;">
        <img src="assets/teacher.jpg" class="card-img-top" alt="...">
        <div class="card-body p-2">
          <button class="btn btn-primary btn-sm w-100" onclick="location.href='teachers.php'">Teachers</button>
        </div>
      </div>
    </div>

    <div class="col-auto">
      <div class="card" style="width: 12rem;">
        <img src="assets/courses.jpg" class="card-img-top" alt="...">
        <div class="card-body p-2">
          <button class="btn btn-primary btn-sm w-100" onclick="location.href='courses.php'">Courses</button>
        </div>
      </div>
    </div>

    <div class="col-auto">
      <div class="card" style="width: 12rem;">
        <img src="assets/enroll.jpg" class="card-img-top" alt="...">
        <div class="card-body p-2">
          <button class="btn btn-primary btn-sm w-100" onclick="location.href='enroll.php'">Enroll</button>
        </div>
      </div>
    </div>

  </div>
</div>







<footer>
<footer class="bg-dark text-white pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row">

      <!-- About -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">Students Enroll Management</h5>
        <p class="small">
          A simple platform to manage students, teachers, courses and enrollments easily.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none">Home</a></li>
          <li><a href="#" class="text-white text-decoration-none">Courses</a></li>
          <li><a href="#" class="text-white text-decoration-none">Teachers</a></li>
          <li><a href="#" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold">Contact</h5>
        <p class="small mb-1">📍 Colombo, Sri Lanka</p>
        <p class="small mb-1">📧 info@studentenroll.com</p>
        <p class="small">📞 +94 77 123 4567</p>
      </div>

    </div>

    <hr class="border-secondary">

    <div class="text-center small">
      © 2025 Students Enroll Management System. All Rights Reserved.
    </div>
  </div>
</footer>


</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>
