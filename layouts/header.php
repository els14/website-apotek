<?php
// Memulai session jika belum aktif untuk keperluan fitur logout
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Faktur Penjualan Apotek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar { background: #f8f9fa; min-height: 85vh; border-right: 1px solid #dee2e6; }
        .footer-panel { background: #e9ecef; text-align: center; padding: 15px; width: 100%; }
        
        /* CSS Khusus Cetak: Menyembunyikan Navbar & Sidebar saat cetak PDF */
        @media print {
            .navbar, .sidebar, .btn, .no-print, .modal {
                display: none !important;
            }
            .col-md-9, .col-lg-10 {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
            body {
                background-color: #fff;
                color: #000;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top no-print">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-success" href="index.php">APOTEK </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-side-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
 
        <li class="nav-item">
          <a class="nav-link text-white" href="laporan.php">Laporan</a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        
        <a href="logout.php" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin keluar sistem?')"> Logout</a>
      </div>
    </div>
  </div>
</nav>