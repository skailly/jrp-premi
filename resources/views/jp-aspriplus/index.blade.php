@extends('layouts.app')

@section('title', 'JP-ASPRI PLUS')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #f4f7fb 0%, #eef3ff 100%);
    }

    /* ================= HEADER ================= */
    .page-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .page-header h3 {
        font-weight: 800;
        font-size: 42px;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .page-header p {
        color: #64748b;
        font-size: 15px;
        margin-bottom: 0;
    }

    /* ================= CARD ================= */
    .feature-card {
        border: none;
        border-radius: 22px;
        overflow: hidden;
        transition: all 0.3s ease;
        background: #ffffff;
        position: relative;
        height: 100%;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
    }

    .success-card::before {
        background: linear-gradient(90deg, #16a34a, #4ade80);
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(15, 23, 42, 0.10);
    }

    .feature-body {
        padding: 28px 22px;
        text-align: center;
    }

    /* ================= IMAGE ================= */
    .image-wrapper {
        width: 95px;
        height: 95px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .animasi-logo {
        width: 90px;
        height: 90px;
        object-fit: contain;

        /* Menghilangkan background putih */
        mix-blend-mode: multiply;

        animation: floating 3s ease-in-out infinite;
    }

    @keyframes floating {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-6px);
        }
        100% {
            transform: translateY(0px);
        }
    }

    /* ================= TEXT ================= */
    .mini-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 14px;
    }

    .badge-blue {
        background: rgba(37, 99, 235, 0.10);
        color: #2563eb;
    }

    .badge-green {
        background: rgba(22, 163, 74, 0.10);
        color: #16a34a;
    }

    .feature-title {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .feature-desc {
        color: #64748b;
        font-size: 15px;
        line-height: 1.7;
        margin-bottom: 14px; /* diperkecil agar tidak jauh dari tombol */
        min-height: auto;
    }

    /* ================= BUTTON ================= */
    .btn-modern {
        border: none;
        border-radius: 12px;
        padding: 10px 26px;
        font-size: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-modern:hover {
        transform: scale(1.03);
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.20);
    }

    .btn-success-modern {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: white;
        box-shadow: 0 8px 18px rgba(34, 197, 94, 0.20);
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {

        .page-header h3 {
            font-size: 32px;
        }

        .feature-body {
            padding: 24px 18px;
        }
    }
</style>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      
<div class="container py-4">

    <!-- HEADER -->
    <div class="page-header">
        <h3>JP-ASPRI PLUS</h3>
        <p>
            Sistem Perhitungan dan Pengelolaan Premi
            Asuransi Kecelakaan Diri (Personal Accident)
        </p>
    </div>

    <!-- CARD MENU -->
    <div class="row justify-content-center g-4">

        <!-- HITUNG PREMI -->
        <div class="col-lg-5 col-md-6">
            <div class="card feature-card shadow-sm">
                <div class="feature-body">

                    <span class="mini-badge badge-blue">
                        Simulasi Premi
                    </span>

                    <div class="image-wrapper">
                        <img 
                            src="https://st5.depositphotos.com/5532432/65634/v/450/depositphotos_656347906-stock-illustration-calculator-icon-vector-illustration.jpg"
                            alt="hitung premi aspriplus"
                            class="animasi-logo"
                        >
                    </div>

                    <h4 class="feature-title">
                        Hitung Premi
                    </h4>

                    <p class="feature-desc">
                        Lakukan simulasi dan perhitungan premi
                        JP-ASPRI PLUS dengan cepat dan akurat.
                    </p>

                    <a href="{{ route('jp-aspriplus.perhitungan') }}"
                    class="btn btn-modern btn-primary-modern">
                        <i class="bi bi-calculator-fill me-1"></i>
                        Hitung Premi
                    </a>

                </div>
            </div>
        </div>

        <!-- KELOLA PREMI -->
        <div class="col-lg-5 col-md-6">
            <div class="card feature-card success-card shadow-sm">
                <div class="feature-body">

                    <span class="mini-badge badge-green">
                        Data & Monitoring
                    </span>

                    <div class="image-wrapper">
                        <img 
                            src="https://img.freepik.com/premium-vector/edit-information-icon-outline-edit-information-vector-icon-web-design-isolated-white-background-color-flat_96318-85874.jpg?w=360"
                            alt="logo-kelola premi"
                            class="animasi-logo"
                        >
                    </div>

                    <h4 class="feature-title">
                        Kelola Premi
                    </h4>

                    <p class="feature-desc">
                        Kelola dan monitoring seluruh data
                        premi JP-ASPRI PLUS secara terintegrasi.
                    </p>

                    <a href="{{ route('jp-aspriplus.premi.index') }}"
                    class="btn btn-modern btn-success-modern">
                        <i class="bi bi-folder2-open me-1"></i>
                        Kelola Data
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection