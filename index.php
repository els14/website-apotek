<?php include 'layouts/header.php'; ?>

<style>
    body { font-family: 'Inter', sans-serif; background-color: #fcfcfc; }
    
    /* Area Konten Utama */
    .dashboard-area { padding: 30px !important; }

    /* Kotak Selamat Datang Modern (Minimalist Square Card) */
    .welcome-card {
        background-color: #ffffff;
        border: 1px solid #eaeaea;
        border-radius: 12px; /* Sudut tumpul yang halus */
        padding: 40px !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.015);
        max-width: 100%;
    }

    /* Penataan Teks di Dalam Kotak */
    .welcome-card h1 {
        font-weight: 700;
        font-size: 28px;
        color: #222222;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
    }
    .welcome-card .sub-title {
        font-size: 15px;
        color: #555555;
        line-height: 1.6;
        margin-bottom: 24px;
    }
    
    /* Garis Pembatas Netral */
    .welcome-card hr {
        border-top: 1px solid #eee;
        margin: 24px 0;
        opacity: 1;
    }

    .welcome-card .instruction-text {
        font-size: 13px;
        color: #888888;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include 'layouts/sidebar.php'; ?>
        
        <div class="col-md-9 col-lg-10 dashboard-area">
            
            <div class="welcome-card">
                <h1>Selamat Datang di Menu Utama</h1>
                <p class="sub-title">
                    Sistem manajemen database relasional faktur penjualan apotek .
                </p>
             
            </div>
            
        </div>
    </div>
</div>

<?php include 'layouts/footer.php'; ?>