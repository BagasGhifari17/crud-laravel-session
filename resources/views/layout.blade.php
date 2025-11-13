<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $title ?? "Sistem CRUD" }}</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>

  <style>
    body { background: #f4f6fb; }
    .card-custom {
      border-radius: 18px;
      transition: 0.3s;
    }
    .card-custom:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 35px rgba(0,0,0,.08);
    }
  </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Sistem CRUD</a>
    <div class="collapse navbar-collapse justify-content-end">
      <a href="{{ route('dashboard') }}" class="nav-link text-white">Dashboard</a>
      <a href="{{ route('crud.index') }}" class="nav-link text-white">CRUD</a>
      <a href="{{ route('logout') }}" class="nav-link text-warning fw-bold">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  {{ $slot }}
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>AOS.init({ duration: 700, once: true });</script>

</body>
</html>
