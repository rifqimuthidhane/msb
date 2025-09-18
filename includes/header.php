<?php
// koneksi db
include_once __DIR__ . '/config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PT Mulqi Sejahtera Bersama</title>
  <link rel="icon" href="<?= $base_url ?>assets/images/logo/logo.png" type="image/x-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">



  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
  <link rel="stylesheet" href="<?= $base_url ?>assets/css/project-detail.css">
  <link rel="stylesheet" href="<?= $base_url ?>assets/css/projects.css">

</head>

<body>

  <!-- Header / Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container d-flex justify-content-between align-items-center">

      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center" href="<?= $base_url ?>">
        <img src="<?= $base_url ?>assets/images/logo/logo.png" alt="Company Logo" height="50" class="me-2 logo-nav">
        <span class="nama-brand fw-semibold">PT. MULQI SEJAHTERA BERSAMA</span>
      </a>
      <!-- Close Logo -->

      <!-- Burger Menu -->
      <button class="navbar-toggler mx-auto d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- Close Burger Menu -->

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php#project">Project</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php#testimoni">Testimoni</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>index.php#contact">Contact Us</a></li>
        </ul>
      </div>
      <!-- Close Menu -->

    </div>
  </nav>
  <!-- Close Header / Navbar -->