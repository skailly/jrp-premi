@extends('layouts.app')

@section('title', 'Panduan')

@section('content')

<style>
    body{
        background: linear-gradient(135deg,#f4f7fb 0%,#eef3ff 100%);
    }

    .page-title{
        font-size:28px;
        font-weight:800;
        color:#0f172a;
        margin-bottom:4px;
        margin-top: 0px;
    }

    .page-subtitle{
        color:#64748b;
        font-size:14px;
        margin-bottom:0;
    }

    .guide-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 8px 25px rgba(15,23,42,.08);
        transition:all .3s ease;
        height:100%;
    }

    .guide-card:hover{
        transform:translateY(-6px);
        box-shadow:0 15px 35px rgba(37,99,235,.15);
    }

    .guide-header{
        padding:14px;
        text-align:center;
        color:#fff;
        font-size:16px;
        font-weight:700;
    }

    .astor-header{
        background:linear-gradient(135deg,#2563eb,#3b82f6);
    }

    .asdir-header{
        background:linear-gradient(135deg,#ea580c,#f97316);
    }

    .aspri-header{
        background:linear-gradient(135deg,#16a34a,#22c55e);
    }

    .guide-body{
        padding:18px;
    }

    .guide-image{
        width:100%;
        height:150px;
        object-fit:contain;
        /* border-radius:14px; */
        background:#fff;
        /* border:1px solid #e5e7eb; */
        margin-bottom:15px;
    }

    .guide-desc{
        text-align:center;
        color:#64748b;
        font-size:13px;
        line-height:1.6;
        margin-bottom:5px;
        min-height:50px;
    }

    .guide-actions{
        display:grid;
        gap:10px;
    }

    .btn-modern{
        border-radius:10px;
        font-weight:600;
        padding:7px 12px;
        font-size:13px;
    }

    .btn-outline-primary,
    .btn-outline-warning,
    .btn-outline-success{
        border-width:2px;
    }

    .col-lg-4{
        padding-left:25px;
        padding-right:25px;
    }

    @media (max-width:768px){

        .page-title{
            font-size:24px;
        }

        .guide-image{
            height:180px;
        }
    }
</style>

<div class="container py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="page-title">
            <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>
            Panduan Penggunaan
        </h3>

        <p class="page-subtitle">
            Pilih dan unduh panduan perhitungan premi untuk masing-masing produk asuransi.
        </p>
    </div>

    <div class="row gx-5 gy-5">

        {{-- JP-ASTOR --}}
        <div class="col-lg-4 col-md-6">
            <div class="guide-card">

                <div class="guide-header astor-header">
                    🚗 JP-ASTOR
                </div>

                <div class="guide-body">

                    <img src="{{ asset('images/ASTOR.png') }}"
                         alt="JP-ASTOR"
                         class="guide-image">

                    <div class="guide-desc">
                        Panduan lengkap penggunaan dan perhitungan premi
                        produk asuransi kendaraan JP-ASTOR.
                    </div>

                    <div class="guide-actions">

                        <a href="{{ asset('pdfs/panduan-jp-astor.pdf') }}"
                           target="_blank"
                           class="btn btn-outline-primary btn-modern">
                            <i class="bi bi-eye me-1"></i>
                            Buka PDF
                        </a>

                        <a href="{{ asset('pdfs/panduan-jp-astor.pdf') }}"
                           download
                           class="btn btn-primary btn-modern">
                            <i class="bi bi-download me-1"></i>
                            Download
                        </a>

                    </div>

                </div>

            </div>
        </div>

        {{-- JRP-ASDIR --}}
        <div class="col-lg-4 col-md-6">
            <div class="guide-card">

                <div class="guide-header asdir-header">
                    🏫 JRP-ASDIR
                </div>

                <div class="guide-body">

                    <img src="{{ asset('images/ASDIR.png') }}"
                         alt="JRP-ASDIR"
                         class="guide-image">

                    <div class="guide-desc">
                        Panduan lengkap penggunaan dan perhitungan premi
                        produk asuransi diri JRP-ASDIR.
                    </div>

                    <div class="guide-actions">

                        <a href="{{ asset('pdfs/panduan-jp-asdir.pdf') }}"
                           target="_blank"
                           class="btn btn-outline-warning btn-modern">
                            <i class="bi bi-eye me-1"></i>
                            Buka PDF
                        </a>

                        <a href="{{ asset('pdfs/panduan-jp-asdir.pdf') }}"
                           download
                           class="btn btn-warning text-white btn-modern">
                            <i class="bi bi-download me-1"></i>
                            Download
                        </a>

                    </div>

                </div>

            </div>
        </div>

        {{-- JP-ASPRI PLUS --}}
        <div class="col-lg-4 col-md-6">
            <div class="guide-card">

                <div class="guide-header aspri-header">
                    🛡️ JP-ASPRI PLUS
                </div>

                <div class="guide-body">

                    <img src="{{ asset('images/ASPRI-PLUS.png') }}"
                         alt="JP-ASPRI PLUS"
                         class="guide-image">

                    <div class="guide-desc">
                        Panduan lengkap penggunaan dan perhitungan premi
                        produk asuransi JP-ASPRI PLUS.
                    </div>

                    <div class="guide-actions">

                        <a href="{{ asset('pdfs/panduan-jp-aspriplus.pdf') }}"
                           target="_blank"
                           class="btn btn-outline-success btn-modern">
                            <i class="bi bi-eye me-1"></i>
                            Buka PDF
                        </a>

                        <a href="{{ asset('pdfs/panduan-jp-aspriplus.pdf') }}"
                           download
                           class="btn btn-success btn-modern">
                            <i class="bi bi-download me-1"></i>
                            Download
                        </a>

                    </div>

                </div>

            </div>
        </div>

    </div>

</div>

@endsection