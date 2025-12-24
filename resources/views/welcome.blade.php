<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .hero-image {
            width: 100%;
            height: 700px;
            object-fit: cover;
            border-radius: 10px;
        }
        .img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            /* border-radius: 10px; */
        }
        footer {
            background: #19222f;
            color: white;
            padding: 15px 0;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- Left Side (Doctor list link) -->
       
         <img src="{{ asset('storage/images/logo.png') }}" class="rounded-circle img me-2" alt="Logo">
         <span class="h5 m-0 text-info fw-bold">City Care Hospital</span>

        <!-- Right Side (Logo + Hospital Name) -->
        <div class="d-flex align-items-center ms-auto">
            <a class="navbar-brand text-info fw-bold" href="/doctors">SEE Doctor</a>
        </div>
        <div class="d-flex align-items-center ms-auto">
            <a class="navbar-brand text-info fw-bold" href="/doctors">Admin-Dash</a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4">
    <div class="row">
        <div class="col-12 text-center">
             <h1 class="mt-3 mb-3 text-success fw-bold">Welcome to Our <span class="text-dark">=></span><span class="text-danger">City Care Hospital</span></h1>

           <img src="{{ asset('storage/images/hospital.jpg') }}" alt="Hospital Image" class="hero-image">

           
            <h4 class="mt-3">Your health is our first priority.</h4>

        </div>
    </div>
</div>

<!-- Footer -->
<footer class="mx-5 bg-dark rounded">
    © 2025 City Care Hospital | All Rights Reserved
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
