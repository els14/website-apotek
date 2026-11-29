<div class="col-md-3 col-lg-2 p-0 sidebar bg-white border-end no-print" style="min-height: 100vh;">
    <div class="p-3 border-bottom bg-light">
        <span class="text-uppercase tracking-wider fw-bold text-secondary" style="font-size: 11px; letter-spacing: 0.5px;">Menu Utama</span>
    </div>
    
    <div class="p-2">
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link rounded text-dark px-3 py-2 d-flex align-items-center gap-2 sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-light fw-bold' : ''; ?>" href="index.php" style="font-size: 13px;">
                    <span class="text-secondary" style="width: 20px;"></span> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded text-dark px-3 py-2 d-flex align-items-center gap-2 sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'perusahaan.php' ? 'bg-light fw-bold' : ''; ?>" href="perusahaan.php" style="font-size: 13px;">
                    <span class="text-secondary" style="width: 20px;"></span> Perusahaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded text-dark px-3 py-2 d-flex align-items-center gap-2 sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'customer.php' ? 'bg-light fw-bold' : ''; ?>" href="customer.php" style="font-size: 13px;">
                    <span class="text-secondary" style="width: 20px;"></span> Customer
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded text-dark px-3 py-2 d-flex align-items-center gap-2 sidebar-link <?= basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'bg-light fw-bold' : ''; ?>" href="transaksi.php" style="font-size: 13px;">
                    <span class="text-secondary" style="width: 20px;"></span> Penjualan
                </a>
            </li>
            
        </ul>
    </div>
</div>

<style>
.sidebar-link {
    transition: all 0.2s ease-in-out;
}
.sidebar-link:hover {
    background-color: #f8f9fa !important;
    color: #000 !important;
    font-weight: 500;
}
</style>