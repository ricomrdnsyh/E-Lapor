@extends('layouts.main')

@section('title', 'Statistik Laporan')

@section('css')
    <style>
        .stat-card-modern {
            border: 1px dashed rgba(0, 0, 0, 0.12);
            border-radius: 1rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .stat-card-modern {
            background: #1e1e2d;
            border-color: rgba(255, 255, 255, 0.1);
        }

        .stat-card-modern:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        .stat-icon-wrapper {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
        }

        #printReportDocument {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm 10mm 12mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                box-sizing: border-box !important;
            }

            html,
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif !important;
                font-size: 10.5px !important;
                line-height: 1.4 !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            #kt_app_sidebar,
            #kt_app_header,
            #kt_app_footer,
            #kt_scrolltop,
            #dataContainer,
            #emptyState,
            .no-print {
                display: none !important;
            }

            #kt_app_root,
            #kt_app_page,
            #kt_app_wrapper,
            #kt_app_main,
            #kt_app_content,
            #kt_app_content_container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                border: none !important;
                background: #ffffff !important;
            }

            #printReportDocument {
                display: block !important;
                width: 100% !important;
                color: #0f172a !important;
            }

            .pr-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                border-bottom: 2.5px solid #0f2744;
                padding-bottom: 10px;
                margin-bottom: 12px;
                gap: 12px;
            }

            .pr-header-left {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .pr-logo {
                width: 46px;
                height: 46px;
                object-fit: contain;
            }

            .pr-inst {
                font-size: 10px;
                font-weight: 700;
                color: #1d4ed8;
                text-transform: uppercase;
                letter-spacing: 0.6px;
            }

            .pr-title {
                font-size: 14px;
                font-weight: 800;
                color: #0f172a;
                letter-spacing: -0.2px;
                margin: 1px 0;
            }

            .pr-subtitle {
                font-size: 10px;
                color: #475569;
                font-weight: 500;
            }

            .pr-meta-box {
                border: 1px solid #cbd5e1;
                background: #f8fafc;
                border-radius: 6px;
                padding: 6px 10px;
                text-align: right;
                min-width: 215px;
            }

            .pr-meta-row {
                font-size: 9.5px;
                color: #334155;
                line-height: 1.45;
            }

            .pr-section-title {
                font-size: 11px;
                font-weight: 800;
                color: #0f2744;
                text-transform: uppercase;
                letter-spacing: 0.4px;
                margin: 10px 0 6px 0;
                padding-left: 8px;
                border-left: 3px solid #1d4ed8;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .pr-kpi-grid {
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                gap: 8px;
                margin-bottom: 8px;
            }

            .pr-kpi-card {
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 8px 10px;
                background: #ffffff;
            }

            .pr-kpi-label {
                font-size: 9.5px;
                font-weight: 700;
                color: #475569;
                text-transform: uppercase;
                margin-bottom: 3px;
            }

            .pr-kpi-val {
                font-size: 17px;
                font-weight: 800;
                line-height: 1.15;
                color: #0f172a;
            }

            .pr-kpi-sub {
                font-size: 8.5px;
                color: #64748b;
                margin-top: 2px;
            }

            .pr-aging-bar {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
                margin-bottom: 10px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 6px 10px;
                background: #f8fafc;
            }

            .pr-aging-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-right: 8px;
                border-right: 1px dashed #cbd5e1;
            }

            .pr-aging-item:last-child {
                border-right: none;
                padding-right: 0;
            }

            .pr-donut-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
                margin-bottom: 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pr-box {
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 8px 10px;
                background: #ffffff;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pr-box-title {
                font-size: 10.5px;
                font-weight: 800;
                color: #0f172a;
                margin-bottom: 1px;
                break-after: avoid;
                page-break-after: avoid;
            }

            .pr-box-sub {
                font-size: 8.5px;
                color: #64748b;
                margin-bottom: 6px;
                break-after: avoid;
                page-break-after: avoid;
            }

            .pr-donut-img-wrap {
                position: relative;
                width: 110px;
                height: 110px;
                margin: 2px auto 6px auto;
            }

            .pr-donut-img-wrap img {
                width: 110px;
                height: 110px;
                object-fit: contain;
                display: block;
            }

            .pr-donut-center {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                text-align: center;
                pointer-events: none;
            }

            .pr-mini-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9px;
            }

            .pr-mini-table td {
                padding: 2.5px 4px;
                border-bottom: 1px dashed #e2e8f0;
            }

            .pr-mini-table tr:last-child td {
                border-bottom: none;
            }

            .pr-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9.5px;
                margin-bottom: 10px;
            }

            .pr-table th {
                background: #f1f5f9 !important;
                color: #0f172a !important;
                font-weight: 800;
                text-transform: uppercase;
                font-size: 8.5px;
                letter-spacing: 0.3px;
                padding: 5px 7px;
                border: 1px solid #cbd5e1;
            }

            .pr-table td {
                padding: 4.5px 7px;
                border: 1px solid #cbd5e1;
                color: #1e293b;
                vertical-align: middle;
            }

            .pr-table tfoot td {
                background: #f8fafc !important;
                font-weight: 800;
                border-top: 1.5px solid #94a3b8;
            }

            .pr-table tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pr-page-break {
                page-break-before: always;
                break-before: page;
            }

            .pr-chart-full {
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                padding: 8px 12px;
                margin-bottom: 10px;
                background: #ffffff;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pr-chart-full img {
                width: 100%;
                max-height: 225mm;
                height: auto;
                object-fit: contain;
                display: block;
            }

            .pr-chart-grid-2 {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-bottom: 10px;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pr-chart-grid-2 .pr-box img {
                width: 100%;
                max-height: 110mm;
                height: auto;
                object-fit: contain;
                display: block;
            }

            .pr-dot {
                display: inline-block;
                width: 7px;
                height: 7px;
                border-radius: 50%;
                margin-right: 4px;
            }

            .pr-badge {
                display: inline-block;
                padding: 1px 6px;
                border-radius: 4px;
                font-weight: 700;
                font-size: 8.5px;
                border: 1px solid #cbd5e1;
            }
        }
    </style>
@endsection

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_content" class="app-content flex-column-fluid mt-7">
                <div id="kt_app_content_container" class="app-container container-fluid">

                    {{-- HEADER --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4 mb-5 no-print">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge badge-light-primary fw-bold px-3 py-2">
                                    <i class="fa-solid fa-chart-pie text-primary me-1"></i> Pusat Analitik E-Lapor
                                </span>
                            </div>
                            <h1 class="text-gray-900 fw-bolder fs-1 mb-1 mt-2">Statistik & Evaluasi Penanganan Laporan</h1>
                            <span class="text-gray-600 fw-semibold fs-6">
                                Pantau distribusi status, tren laporan, SLA kecepatan penanganan unit, hingga titik lokasi fasilitas.
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2 no-print d-none" id="exportToolbar">
                            <button type="button" class="btn btn-sm btn-light-success fw-bold" id="btnExportCsv">
                                <i class="fa-solid fa-file-csv me-2"></i>Ekspor CSV Rekap Unit
                            </button>
                            <button type="button" class="btn btn-sm btn-primary fw-bold" onclick="printStatistikLaporan()">
                                <i class="fa-solid fa-print me-2"></i>Cetak / PDF
                            </button>
                        </div>
                    </div>

                    {{-- FILTER ANALITIK CARD --}}
                    <div class="card shadow-sm border border-dashed border-primary mb-7 no-print"
                        style="border-radius: 1.25rem;">
                        <div class="card-body p-6">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                                <h5 class="text-primary fw-bolder mb-0 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-filter text-primary"></i> Filter Rentang Waktu Statistik
                                </h5>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="text-gray-500 fs-8 fw-bold me-1">Pilih Cepat:</span>
                                    <button type="button" class="btn btn-sm btn-light fw-bold preset-date py-1 px-3" data-preset="month">Bulan Ini</button>
                                    <button type="button" class="btn btn-sm btn-light fw-bold preset-date py-1 px-3" data-preset="30days">30 Hari Terakhir</button>
                                    <button type="button" class="btn btn-sm btn-light fw-bold preset-date py-1 px-3" data-preset="year">Tahun Ini</button>
                                    <button type="button" class="btn btn-link btn-color-muted btn-active-color-primary p-0 fs-7 fw-bold ms-3" id="btnResetDate">
                                        <i class="fa-solid fa-arrows-rotate fs-8 me-1"></i> Reset Filter
                                    </button>
                                </div>
                            </div>

                            <form id="filterForm">
                                <div class="row align-items-end g-4">
                                    <div class="col-md-5">
                                        <label class="form-label text-gray-700 fw-bold fs-7">Dari Tanggal: <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="ki-duotone ki-calendar-8 fs-2 position-absolute top-50 translate-middle-y ms-4">
                                                <span class="path1"></span><span class="path2"></span><span
                                                    class="path3"></span><span class="path4"></span><span
                                                    class="path5"></span><span class="path6"></span>
                                            </i>
                                            <input type="text" id="startDate" class="form-control form-control-sm ps-12"
                                                placeholder="Pilih Tanggal Mulai" autocomplete="off" required />
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label text-gray-700 fw-bold fs-7">Sampai Tanggal: <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="ki-duotone ki-calendar-8 fs-2 position-absolute top-50 translate-middle-y ms-4">
                                                <span class="path1"></span><span class="path2"></span><span
                                                    class="path3"></span><span class="path4"></span><span
                                                    class="path5"></span><span class="path6"></span>
                                            </i>
                                            <input type="text" id="endDate" class="form-control form-control-sm ps-12"
                                                placeholder="Pilih Tanggal Selesai" autocomplete="off" required />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" id="btnFilter" class="btn btn-sm btn-primary fw-bold w-100 py-3">
                                            <span class="indicator-label">
                                                <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                                            </span>
                                            <span class="indicator-progress">
                                                Memproses... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- EMPTY STATE SEBELUM FILTER DITERAPKAN --}}
                    <div id="emptyState"
                        class="card text-center py-20 my-6 rounded-4 border border-dashed border-dark shadow-sm d-flex flex-column justify-content-center align-items-center"
                        style="min-height: 350px;">
                        <i class="fa-solid fa-chart-pie text-muted mb-6" style="font-size: 5rem;"></i>
                        <h3 class="text-gray-900 fw-bolder fs-1 mb-3">Pilih Filter untuk Menampilkan Statistik</h3>
                        <p class="text-gray-500 fs-5 mb-0">
                            Silakan tentukan <strong>Tanggal Mulai</strong> dan <strong>Tanggal Selesai</strong> di atas lalu klik
                            <strong>Terapkan Filter</strong> untuk memuat seluruh data analitik dan grafik laporan.
                        </p>
                    </div>

                    {{-- DATA CONTAINER (TAMPIL SETELAH TERAPKAN FILTER) --}}
                    <div id="dataContainer" class="d-none">

                        {{-- 5 SUMMARY KPI CARDS --}}
                        <div class="row g-4 g-xl-5 mb-6 print-grid-5">
                            <div class="col-xl col-md-4 col-sm-6">
                                <div class="card stat-card-modern p-5 h-100 border-primary bg-light-primary">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-gray-700 fw-bold fs-7">Total Laporan</span>
                                        <div class="stat-icon-wrapper bg-white shadow-sm text-primary">
                                            <i class="fa-solid fa-clipboard-list fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                                        <div class="text-gray-900 fw-bolder fs-2x" id="kpiTotal">0</div>
                                        <span class="badge badge-primary fw-bold" id="kpiRateBadge">0% Selesai</span>
                                    </div>
                                    <div class="text-gray-600 fs-8 mt-1">Total laporan pada periode terpilih</div>
                                </div>
                            </div>

                            <div class="col-xl col-md-4 col-sm-6">
                                <div class="card stat-card-modern p-5 h-100 border-warning bg-light-warning">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-gray-700 fw-bold fs-7">Menunggu Respons</span>
                                        <div class="stat-icon-wrapper bg-white shadow-sm text-warning">
                                            <i class="fa-solid fa-hourglass-half fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="text-gray-900 fw-bolder fs-2x" id="kpiMenunggu">0</div>
                                    <div class="text-gray-600 fs-8 mt-1">Belum ditindaklanjuti unit</div>
                                </div>
                            </div>

                            <div class="col-xl col-md-4 col-sm-6">
                                <div class="card stat-card-modern p-5 h-100 border-info bg-light-info">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-gray-700 fw-bold fs-7">Sedang Diproses</span>
                                        <div class="stat-icon-wrapper bg-white shadow-sm text-info">
                                            <i class="fa-solid fa-gears fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="text-gray-900 fw-bolder fs-2x" id="kpiProses">0</div>
                                    <div class="text-gray-600 fs-8 mt-1">Dalam penanganan unit kerja</div>
                                </div>
                            </div>

                            <div class="col-xl col-md-6 col-sm-6">
                                <div class="card stat-card-modern p-5 h-100 border-success bg-light-success">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-gray-700 fw-bold fs-7">Selesai Ditangani</span>
                                        <div class="stat-icon-wrapper bg-white shadow-sm text-success">
                                            <i class="fa-solid fa-circle-check fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                                        <div class="text-gray-900 fw-bolder fs-2x" id="kpiSelesai">0</div>
                                        <span class="badge badge-light-success fw-bold" id="kpiAvgSla">SLA: -</span>
                                    </div>
                                    <div class="text-gray-600 fs-8 mt-1">Tuntas beserta rata-rata durasi SLA</div>
                                </div>
                            </div>

                            <div class="col-xl col-md-6 col-sm-12">
                                <div class="card stat-card-modern p-5 h-100 border-danger bg-light-danger">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-gray-700 fw-bold fs-7">Laporan Ditolak</span>
                                        <div class="stat-icon-wrapper bg-white shadow-sm text-danger">
                                            <i class="fa-solid fa-circle-xmark fs-3"></i>
                                        </div>
                                    </div>
                                    <div class="text-gray-900 fw-bolder fs-2x" id="kpiDitolak">0</div>
                                    <div class="text-gray-600 fs-8 mt-1">Tidak memenuhi syarat / di luar cakupan</div>
                                </div>
                            </div>
                        </div>

                        {{-- ROW: DISTRIBUSI STATUS, TIPE PELAPOR, & PRIVASI (DIPINDAHKAN DARI DASHBOARD ADMIN) --}}
                        <div class="row g-5 g-xl-8 mb-6 print-grid-3">
                            <div class="col-xl-4">
                                <div class="card card-flush border border-dashed border-gray-400 h-100">
                                    <div class="card-header pt-6 pb-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">Distribusi Status Laporan</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Proporsi status penanganan laporan</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2 d-flex flex-column justify-content-between">
                                        <div class="position-relative mx-auto my-2 donut-chart-box" style="width: 210px; height: 210px;">
                                            <canvas id="statusDonutChart"></canvas>
                                            <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events: none;">
                                                <div class="text-muted fw-bold fs-8 text-uppercase">Total</div>
                                                <div class="text-gray-900 fw-bolder fs-2" id="statusDonutCenter">0</div>
                                            </div>
                                        </div>
                                        <div id="statusDonutLegend" class="d-flex flex-column gap-2 mt-3"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="card card-flush border border-dashed border-gray-400 h-100">
                                    <div class="card-header pt-6 pb-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">Profil Tipe Pelapor</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Kelompok sivitas & umum (Non-Anonim)</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2 d-flex flex-column justify-content-between">
                                        <div class="position-relative mx-auto my-2 donut-chart-box" style="width: 210px; height: 210px;">
                                            <canvas id="tipePelaporChart"></canvas>
                                            <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events: none;">
                                                <div class="text-muted fw-bold fs-8 text-uppercase">Terdata</div>
                                                <div class="text-gray-900 fw-bolder fs-2" id="tipeDonutCenter">0</div>
                                            </div>
                                        </div>
                                        <div id="tipePelaporLegend" class="d-flex flex-column gap-2 mt-3"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-4">
                                <div class="card card-flush border border-dashed border-gray-400 h-100">
                                    <div class="card-header pt-6 pb-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">Privasi & Bukti Lampiran</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Rahasia vs Anonim & kelengkapan bukti</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2 d-flex flex-column justify-content-between">
                                        <div class="position-relative mx-auto my-2 donut-chart-box" style="width: 210px; height: 210px;">
                                            <canvas id="privasiChart"></canvas>
                                            <div class="position-absolute top-50 start-50 translate-middle text-center" style="pointer-events: none;">
                                                <div class="text-muted fw-bold fs-8 text-uppercase">Total</div>
                                                <div class="text-gray-900 fw-bolder fs-2" id="privasiDonutCenter">0</div>
                                            </div>
                                        </div>
                                        <div id="privasiLegend" class="d-flex flex-column gap-2 mt-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ROW: AGING BACKLOG LAPORAN TERTUNDA & TOP 5 HOTSPOT RUANGAN --}}
                        <div class="row g-5 g-xl-8 mb-6 print-grid-5-7">
                            <div class="col-xl-5">
                                <div class="card card-flush border border-dashed border-gray-400 h-100">
                                    <div class="card-header pt-6 pb-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">
                                                <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Aging Report (Laporan Belum Selesai)
                                            </span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Durasi mengendap untuk laporan berstatus Menunggu & Diproses</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-4 d-flex flex-column justify-content-between">
                                        <div class="d-flex flex-column gap-4">
                                            <div class="d-flex align-items-center justify-content-between p-4 rounded-3 bg-light-success border border-dashed border-success">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="symbol symbol-35px">
                                                        <span class="symbol-label bg-success text-white fw-bold">
                                                            <i class="fa-solid fa-clock text-white"></i>
                                                        </span>
                                                    </span>
                                                    <div>
                                                        <div class="fw-bolder text-gray-900 fs-6">&lt; 3 Hari (Normal)</div>
                                                        <div class="text-gray-600 fs-8">Laporan baru dalam batas SLA wajar</div>
                                                    </div>
                                                </div>
                                                <span class="badge badge-success fs-5 fw-bolder px-4 py-2" id="agingUnder3">0</span>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between p-4 rounded-3 bg-light-warning border border-dashed border-warning">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="symbol symbol-35px">
                                                        <span class="symbol-label bg-warning text-white fw-bold">
                                                            <i class="fa-solid fa-hourglass-half text-white"></i>
                                                        </span>
                                                    </span>
                                                    <div>
                                                        <div class="fw-bolder text-gray-900 fs-6">3 &ndash; 7 Hari (Perlu Atensi)</div>
                                                        <div class="text-gray-600 fs-8">Segera ingatkan unit kerja terkait</div>
                                                    </div>
                                                </div>
                                                <span class="badge badge-warning fs-5 fw-bolder px-4 py-2" id="aging3To7">0</span>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between p-4 rounded-3 bg-light-danger border border-dashed border-danger">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="symbol symbol-35px">
                                                        <span class="symbol-label bg-danger text-white fw-bold">
                                                            <i class="fa-solid fa-bell text-white"></i>
                                                        </span>
                                                    </span>
                                                    <div>
                                                        <div class="fw-bolder text-gray-900 fs-6">&gt; 7 Hari (Overdue / Kritis)</div>
                                                        <div class="text-gray-600 fs-8">Laporan tertunda lebih dari seminggu</div>
                                                    </div>
                                                </div>
                                                <span class="badge badge-danger fs-5 fw-bolder px-4 py-2" id="agingOver7">0</span>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-3 border-top border-gray-200 d-flex align-items-center justify-content-between text-gray-600 fs-7 fw-semibold">
                                            <span>Total Laporan Aktif (Belum Selesai):</span>
                                            <span class="fw-bolder text-gray-900 fs-6" id="agingTotalActive">0 Laporan</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-7">
                                <div class="card card-flush border border-dashed border-gray-400 h-100">
                                    <div class="card-header pt-6 pb-2">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">
                                                <i class="fa-solid fa-location-dot text-danger me-2"></i>Top 5 Hotspot Ruangan / Fasilitas Paling Sering Dilaporkan
                                            </span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Titik ruangan spesifik dengan frekuensi laporan tertinggi untuk prioritas pemeliharaan</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="table-responsive">
                                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-3 mb-0">
                                                <thead>
                                                    <tr class="fw-bold text-muted fs-7 text-uppercase">
                                                        <th class="min-w-40px">#</th>
                                                        <th class="min-w-180px">Ruangan & Fungsi</th>
                                                        <th class="min-w-150px">Lokasi Gedung & Lantai</th>
                                                        <th class="text-center min-w-80px">Laporan</th>
                                                        <th class="text-center min-w-80px">Selesai</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="hotspotRuanganBody" class="fw-semibold text-gray-700">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ROW: TREN LAPORAN MASUK VS SELESAI --}}
                        <div class="row g-5 g-xl-8 mb-6 print-row-block">
                            <div class="col-12">
                                <div class="card card-flush border border-dashed border-gray-400">
                                    <div class="card-header pt-6 align-items-center">
                                        <h3 class="card-title align-items-start flex-column mb-0">
                                            <span class="card-label fw-bolder text-gray-900 fs-5">Tren Laporan Masuk vs Diselesaikan</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Perkembangan jumlah laporan yang masuk dan diselesaikan pada rentang waktu terpilih</span>
                                        </h3>
                                        <div class="card-toolbar no-print">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light-primary" data-bs-toggle="dropdown" title="Download">
                                                    <i class="fas fa-bars fs-4"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end min-w-125px">
                                                    <li><a class="dropdown-item" onclick="downloadChart('trenPeriodeChart', 'Tren Laporan', 'png')" href="javascript:void(0)">PNG</a></li>
                                                    <li><a class="dropdown-item" onclick="downloadChart('trenPeriodeChart', 'Tren Laporan', 'jpeg')" href="javascript:void(0)">JPEG</a></li>
                                                    <li><a class="dropdown-item" onclick="downloadChart('trenPeriodeChart', 'Tren Laporan', 'pdf')" href="javascript:void(0)">PDF</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2">
                                        <div class="chart-print-box" style="position: relative; height: 320px;">
                                            <canvas id="trenPeriodeChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- GRAFIK LAPORAN PER UNIT --}}
                        <div class="row g-5 g-xl-8 mb-6 print-row-block">
                            <div class="col-xl-12">
                                <div class="card card-flush border border-dashed border-gray-400 h-md-100">
                                    <div class="card-header pt-7 align-items-center">
                                        <h3 class="card-title align-items-start flex-column mb-0">
                                            <span class="card-label fw-bold text-gray-800">Grafik Laporan per Unit Kerja</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Perbandingan jumlah laporan yang masuk ke masing-masing unit</span>
                                        </h3>
                                        <div class="card-toolbar d-flex align-items-center flex-nowrap gap-2 no-print">
                                            <select id="filterKategoriUnit" class="form-select form-select-sm w-250px"
                                                data-control="select2">
                                                <option value="all">Semua Kategori</option>
                                                @foreach ($kategoris as $kat)
                                                    <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                                                @endforeach
                                            </select>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light-primary flex-shrink-0"
                                                    data-bs-toggle="dropdown" title="Download">
                                                    <i class="fas fa-bars fs-4"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end min-w-125px">
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('statistikChart', 'Grafik Statistik Unit', 'png')"
                                                            href="javascript:void(0)">PNG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('statistikChart', 'Grafik Statistik Unit', 'jpeg')"
                                                            href="javascript:void(0)">JPEG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('statistikChart', 'Grafik Statistik Unit', 'pdf')"
                                                            href="javascript:void(0)">PDF</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2">
                                        <div class="chart-print-box" style="position: relative; height: 350px;">
                                            <canvas id="statistikChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- GRAFIK KATEGORI & LOKASI GEDUNG --}}
                        <div class="row g-5 g-xl-8 mb-6 print-grid-7-5">
                            <div class="col-xl-7">
                                <div class="card card-flush border border-dashed border-gray-400 h-md-100">
                                    <div class="card-header pt-7 align-items-center">
                                        <h3 class="card-title align-items-start flex-column mb-0">
                                            <span class="card-label fw-bold text-gray-800">Grafik Laporan per Kategori</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Distribusi berdasarkan kategori laporan</span>
                                        </h3>
                                        <div class="card-toolbar d-flex align-items-center flex-nowrap gap-2 no-print">
                                            <select id="filterUnitKat" class="form-select form-select-sm w-250px"
                                                data-control="select2">
                                                <option value="all">Semua Unit</option>
                                                @foreach ($units as $unit)
                                                    <option value="{{ $unit->id_unit }}">
                                                        {{ $unit->nama_unit ?: $unit->singkatan }}</option>
                                                @endforeach
                                            </select>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light-primary flex-shrink-0"
                                                    data-bs-toggle="dropdown" title="Download">
                                                    <i class="fas fa-bars fs-4"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end min-w-125px">
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('kategoriChart', 'Grafik Kategori', 'png')"
                                                            href="javascript:void(0)">PNG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('kategoriChart', 'Grafik Kategori', 'jpeg')"
                                                            href="javascript:void(0)">JPEG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('kategoriChart', 'Grafik Kategori', 'pdf')"
                                                            href="javascript:void(0)">PDF</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2 d-flex flex-column">
                                        <div id="kategoriChartBox" class="chart-print-box flex-grow-1" style="position: relative; min-height: 380px; height: 380px;">
                                            <canvas id="kategoriChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-5">
                                <div class="card card-flush border border-dashed border-gray-400 h-md-100">
                                    <div class="card-header pt-7 align-items-center">
                                        <h3 class="card-title align-items-start flex-column mb-0">
                                            <span class="card-label fw-bold text-gray-800">Sebaran Lokasi Gedung</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Distribusi titik laporan berdasarkan gedung</span>
                                        </h3>
                                        <div class="card-toolbar no-print">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light-primary flex-shrink-0"
                                                    data-bs-toggle="dropdown" title="Download">
                                                    <i class="fas fa-bars fs-4"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end min-w-125px">
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('gedungChart', 'Grafik Lokasi Gedung', 'png')"
                                                            href="javascript:void(0)">PNG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('gedungChart', 'Grafik Lokasi Gedung', 'jpeg')"
                                                            href="javascript:void(0)">JPEG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('gedungChart', 'Grafik Lokasi Gedung', 'pdf')"
                                                            href="javascript:void(0)">PDF</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2 d-flex flex-column">
                                        <div id="gedungChartBox" class="chart-print-box flex-grow-1" style="position: relative; min-height: 380px; height: 380px;">
                                            <canvas id="gedungChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- GRAFIK SUB KATEGORI --}}
                        <div class="row g-5 g-xl-8 mb-6 print-row-block">
                            <div class="col-xl-12">
                                <div class="card card-flush border border-dashed border-gray-400 h-md-100">
                                    <div class="card-header pt-7 align-items-center">
                                        <h3 class="card-title align-items-start flex-column mb-0">
                                            <span class="card-label fw-bold text-gray-800">Grafik Laporan per Sub Kategori</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Rincian topik laporan pada sub kategori (dapat difilter per kategori)</span>
                                        </h3>
                                        <div class="card-toolbar d-flex align-items-center flex-nowrap gap-2 no-print">
                                            <select id="filterKategoriSub" class="form-select form-select-sm w-250px"
                                                data-control="select2">
                                                <option value="all">Semua Kategori</option>
                                                @foreach ($kategoris as $kat)
                                                    <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                                                @endforeach
                                            </select>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light-primary flex-shrink-0"
                                                    data-bs-toggle="dropdown" title="Download">
                                                    <i class="fas fa-bars fs-4"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end min-w-125px">
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('subKategoriChart', 'Grafik Sub Kategori', 'png')"
                                                            href="javascript:void(0)">PNG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('subKategoriChart', 'Grafik Sub Kategori', 'jpeg')"
                                                            href="javascript:void(0)">JPEG</a></li>
                                                    <li><a class="dropdown-item"
                                                            onclick="downloadChart('subKategoriChart', 'Grafik Sub Kategori', 'pdf')"
                                                            href="javascript:void(0)">PDF</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-2">
                                        <div id="subKategoriChartBox" class="chart-print-box" style="position: relative; height: 420px;">
                                            <canvas id="subKategoriChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TABEL RINCIAN LAPORAN & SLA PER UNIT --}}
                        <div class="row g-5 g-xl-8 print-row-block">
                            <div class="col-xl-12">
                                <div class="card card-flush border border-dashed border-gray-400">
                                    <div class="card-header pt-7">
                                        <h3 class="card-title align-items-start flex-column">
                                            <span class="card-label fw-bold text-gray-800">Tabel Rincian Kinerja & SLA Penanganan Unit</span>
                                            <span class="text-muted mt-1 fw-semibold fs-7">Ringkasan beban laporan, kecepatan rata-rata penyelesaian (SLA), dan persentase penyelesaian tiap unit kerja</span>
                                        </h3>
                                    </div>
                                    <div class="card-body pt-2">
                                        <div class="table-responsive">
                                            <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4"
                                                id="statistikTable">
                                                <thead>
                                                    <tr class="fw-bold text-muted text-center">
                                                        <th class="min-w-45px text-start">No</th>
                                                        <th class="min-w-220px text-start">Unit Tujuan</th>
                                                        <th class="min-w-85px">Menunggu</th>
                                                        <th class="min-w-85px">Diproses</th>
                                                        <th class="min-w-85px">Selesai</th>
                                                        <th class="min-w-85px">Ditolak</th>
                                                        <th class="min-w-90px">Total</th>
                                                        <th class="min-w-110px">Rata-rata SLA</th>
                                                        <th class="min-w-150px text-start">Tingkat Penyelesaian</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Data diisi via JavaScript -->
                                                </tbody>
                                                <tfoot id="statistikTableFoot" class="border-top border-gray-300 fw-bolder bg-light">
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DOKUMEN FORMAL KHUSUS CETAK / PDF --}}
                    <div id="printReportDocument"></div>

                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnFilter = document.getElementById('btnFilter');
            const btnResetDate = document.getElementById('btnResetDate');
            const btnExportCsv = document.getElementById('btnExportCsv');
            const exportToolbar = document.getElementById('exportToolbar');
            const dataContainer = document.getElementById('dataContainer');
            const emptyState = document.getElementById('emptyState');
            const tableBody = document.querySelector('#statistikTable tbody');
            const tableFoot = document.getElementById('statistikTableFoot');
            const hotspotBody = document.getElementById('hotspotRuanganBody');

            let chartInstance = null;
            let katChartInstance = null;
            let subChartInstance = null;
            let gedungChartInstance = null;
            let statusDonutInstance = null;
            let tipeChartInstance = null;
            let privasiChartInstance = null;
            let trenPeriodeInstance = null;
            let latestTableData = [];
            let latestApiData = {};

            window.__statCharts = function() {
                return {
                    statusDonut: statusDonutInstance,
                    tipeDonut: tipeChartInstance,
                    privasiDonut: privasiChartInstance,
                    tren: trenPeriodeInstance,
                    unit: chartInstance,
                    kategori: katChartInstance,
                    gedung: gedungChartInstance,
                    subKategori: subChartInstance
                };
            };
            window.__getLatestApiData = function() {
                return latestApiData;
            };

            let fpStart = null;
            let fpEnd = null;

            if (typeof flatpickr !== 'undefined') {
                fpStart = flatpickr('#startDate', {
                    dateFormat: "Y-m-d",
                    allowInput: true
                });
                fpEnd = flatpickr('#endDate', {
                    dateFormat: "Y-m-d",
                    allowInput: true
                });
            }

            function formatDateYmd(date) {
                const y = date.getFullYear();
                const m = String(date.getMonth() + 1).padStart(2, '0');
                const d = String(date.getDate()).padStart(2, '0');
                return `${y}-${m}-${d}`;
            }

            document.querySelectorAll('.preset-date').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.preset-date').forEach(b => {
                        b.classList.remove('btn-light-primary', 'active');
                        b.classList.add('btn-light');
                    });
                    this.classList.remove('btn-light');
                    this.classList.add('btn-light-primary', 'active');

                    const preset = this.getAttribute('data-preset');
                    const now = new Date();
                    let startStr = '';
                    let endStr = '';

                    if (preset === 'month') {
                        const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                        startStr = formatDateYmd(firstDay);
                        endStr = formatDateYmd(now);
                    } else if (preset === '30days') {
                        const past = new Date();
                        past.setDate(now.getDate() - 30);
                        startStr = formatDateYmd(past);
                        endStr = formatDateYmd(now);
                    } else if (preset === 'year') {
                        const firstDayYear = new Date(now.getFullYear(), 0, 1);
                        startStr = formatDateYmd(firstDayYear);
                        endStr = formatDateYmd(now);
                    }

                    if (fpStart && fpEnd) {
                        fpStart.setDate(startStr, false);
                        fpEnd.setDate(endStr, false);
                    } else {
                        document.getElementById('startDate').value = startStr;
                        document.getElementById('endDate').value = endStr;
                    }
                });
            });

            if (btnResetDate) {
                btnResetDate.addEventListener('click', function() {
                    if (fpStart && fpEnd) {
                        fpStart.clear();
                        fpEnd.clear();
                    } else {
                        document.getElementById('startDate').value = '';
                        document.getElementById('endDate').value = '';
                    }
                    document.querySelectorAll('.preset-date').forEach(b => {
                        b.classList.remove('btn-light-primary', 'active');
                        b.classList.add('btn-light');
                    });
                    dataContainer.classList.add('d-none');
                    exportToolbar.classList.add('d-none');
                    emptyState.classList.remove('d-none');
                });
            }

            if (btnExportCsv) {
                btnExportCsv.addEventListener('click', function() {
                    if (!latestTableData.length) return;
                    const startDate = document.getElementById('startDate').value;
                    const endDate = document.getElementById('endDate').value;
                    const rows = [
                        ['No', 'Unit Kerja', 'Singkatan', 'Menunggu', 'Diproses', 'Selesai', 'Ditolak', 'Total Laporan', 'Rata-rata SLA', 'Tingkat Penyelesaian (%)']
                    ];
                    latestTableData.forEach((item, idx) => {
                        rows.push([
                            idx + 1,
                            `"${(item.nama_unit || '').replace(/"/g, '""')}"`,
                            `"${(item.singkatan || '').replace(/"/g, '""')}"`,
                            item.menunggu || 0,
                            item.proses || 0,
                            item.selesai || 0,
                            item.ditolak || 0,
                            item.total || 0,
                            `"${item.sla || '-'}"`,
                            (item.rate || 0) + '%'
                        ]);
                    });
                    const csvContent = 'data:text/csv;charset=utf-8,' + rows.map(e => e.join(',')).join('\n');
                    const encodedUri = encodeURI(csvContent);
                    const link = document.createElement('a');
                    link.setAttribute('href', encodedUri);
                    link.setAttribute('download', `Rekap_Kinerja_Unit_${startDate}_sd_${endDate}.csv`);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                });
            }

            function fetchAllData(showIndicator = false) {
                const startDate = document.getElementById('startDate').value;
                const endDate = document.getElementById('endDate').value;
                const unitId = document.getElementById('filterUnitKat').value;
                const kategoriId = document.getElementById('filterKategoriUnit').value;
                const subKatFilter = document.getElementById('filterKategoriSub') ? document.getElementById('filterKategoriSub').value : 'all';

                if (!startDate || !endDate) {
                    dataContainer.classList.add('d-none');
                    exportToolbar.classList.add('d-none');
                    emptyState.classList.remove('d-none');
                    return;
                }

                if (showIndicator && btnFilter) {
                    btnFilter.setAttribute('data-kt-indicator', 'on');
                    btnFilter.disabled = true;
                }

                fetch(
                        `{{ route('admin.statistik-unit.data') }}?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}&unit_id=${encodeURIComponent(unitId)}&kategori_id=${encodeURIComponent(kategoriId)}&sub_kategori_filter=${encodeURIComponent(subKatFilter)}`,
                        {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    )
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal memuat data statistik (HTTP ' + response.status + ')');
                        }
                        return response.json();
                    })
                    .then(data => {
                        dataContainer.classList.remove('d-none');
                        exportToolbar.classList.remove('d-none');
                        emptyState.classList.add('d-none');

                        latestApiData = data || {};
                        latestTableData = data.tableData || [];

                        updateSummary(data.summary || {});
                        updateAging(data.aging || {});
                        updateHotspot(data.hotspotRuangan || []);
                        updateStatusDonut(data.summary || {});
                        updateTipePelaporDonut(data.tipeLabels || [], data.tipeValues || []);
                        updatePrivasiDonut(data.privasi || {});
                        updateTrenPeriodeChart(data.trenLabels || [], data.trenMasuk || [], data.trenSelesai || []);
                        updateChart(data.labels || [], data.values || []);
                        updateKategoriChart(data.katLabels || [], data.katValues || []);
                        updateSubKategoriChart(data.subLabels || [], data.subValues || []);
                        updateGedungChart(data.gedungLabels || [], data.gedungValues || []);
                        updateTable(latestTableData, data.summary || {});
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Memuat Statistik',
                                text: error.message || 'Terjadi kesalahan saat mengambil data statistik.'
                            });
                        }
                    })
                    .finally(() => {
                        if (btnFilter) {
                            btnFilter.removeAttribute('data-kt-indicator');
                            btnFilter.disabled = false;
                        }
                    });
            }

            const startDateInput = document.getElementById('startDate');
            const endDateInput = document.getElementById('endDate');

            [startDateInput, endDateInput].forEach(el => {
                if (!el) return;
                el.addEventListener('input', () => el.setCustomValidity(''));
                el.addEventListener('change', () => el.setCustomValidity(''));
            });

            document.getElementById('filterForm').addEventListener('submit', function(e) {
                e.preventDefault();

                startDateInput.setCustomValidity('');
                endDateInput.setCustomValidity('');

                if (!this.checkValidity()) {
                    this.reportValidity();
                    return;
                }

                const start = new Date(startDateInput.value);
                const end = new Date(endDateInput.value);
                if (start > end) {
                    endDateInput.setCustomValidity('Tanggal selesai tidak boleh kurang dari tanggal mulai.');
                    endDateInput.reportValidity();
                    return;
                }

                fetchAllData(true);
            });

            $('#filterUnitKat').on('change', function() {
                fetchAllData(false);
            });

            $('#filterKategoriSub').on('change', function() {
                fetchAllData(false);
            });

            $('#filterKategoriUnit').on('change', function() {
                const startDate = document.getElementById('startDate').value;
                const endDate = document.getElementById('endDate').value;
                const kategoriId = $(this).val();

                fetch(
                        `{{ route('admin.statistik-unit.unit-data') }}?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}&kategori_id=${encodeURIComponent(kategoriId)}`
                    )
                    .then(response => response.json())
                    .then(data => {
                        updateChart(data.labels || [], data.values || []);
                    });
            });

            function updateSummary(summary) {
                document.getElementById('kpiTotal').textContent = summary.total ?? 0;
                document.getElementById('kpiMenunggu').textContent = summary.menunggu ?? 0;
                document.getElementById('kpiProses').textContent = summary.proses ?? 0;
                document.getElementById('kpiSelesai').textContent = summary.selesai ?? 0;
                document.getElementById('kpiDitolak').textContent = summary.ditolak ?? 0;
                document.getElementById('kpiRateBadge').textContent = (summary.completion_rate ?? 0) + '% Selesai';
                document.getElementById('kpiAvgSla').textContent = 'SLA: ' + (summary.avg_sla ?? '-');
            }

            function updateAging(aging) {
                document.getElementById('agingUnder3').textContent = aging.under_3d ?? 0;
                document.getElementById('aging3To7').textContent = aging.between_3_7d ?? 0;
                document.getElementById('agingOver7').textContent = aging.over_7d ?? 0;
                document.getElementById('agingTotalActive').textContent = (aging.total_active ?? 0) + ' Laporan';
            }

            function updateHotspot(items) {
                if (!hotspotBody) return;
                hotspotBody.innerHTML = '';

                if (!items.length) {
                    hotspotBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-6">Tidak ada data titik ruangan pada periode ini</td></tr>';
                    return;
                }

                items.forEach((row, idx) => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td><span class="badge badge-light-danger fw-bolder">#${idx + 1}</span></td>
                        <td>
                            <div class="text-gray-900 fw-bolder">${row.nama_ruangan || '-'}</div>
                            <span class="text-muted fs-8">${row.nama_fungsi || 'Fasilitas Kampus'}</span>
                        </td>
                        <td>
                            <div class="text-gray-800 fw-bold">${row.nama_gedung || '-'}</div>
                            <span class="text-muted fs-8">${row.nama_lantai || '-'}</span>
                        </td>
                        <td class="text-center"><span class="badge badge-light-primary fw-bolder fs-6">${row.total || 0}</span></td>
                        <td class="text-center"><span class="badge badge-light-success fw-bolder fs-6">${row.selesai || 0}</span></td>
                    `;
                    hotspotBody.appendChild(tr);
                });
            }

            function renderLegendList(containerId, labels, values, colors, extraItemHtml = '') {
                const el = document.getElementById(containerId);
                if (!el) return;
                const total = values.reduce((a, b) => a + Number(b || 0), 0);
                el.innerHTML = labels.map((label, i) => {
                    const val = Number(values[i] || 0);
                    const pct = total > 0 ? Math.round((val / total) * 1000) / 10 : 0;
                    return `
                        <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-light rounded-3 border border-dashed border-gray-300">
                            <div class="d-flex align-items-center gap-2">
                                <span class="w-10px h-10px rounded-circle" style="background:${colors[i]}"></span>
                                <span class="text-gray-700 fw-semibold fs-7">${label}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted fs-8 fw-bold">(${pct}%)</span>
                                <span class="badge badge-white text-gray-900 fw-bolder">${val}</span>
                            </div>
                        </div>
                    `;
                }).join('') + extraItemHtml;
            }

            function updateStatusDonut(summary) {
                const ctx = document.getElementById('statusDonutChart');
                if (!ctx) return;
                if (statusDonutInstance) statusDonutInstance.destroy();

                const labels = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];
                const values = [summary.menunggu || 0, summary.proses || 0, summary.selesai || 0, summary.ditolak || 0];
                const colors = ['#ffc700', '#009ef7', '#50cd89', '#f1416c'];
                const total = values.reduce((a, b) => a + Number(b || 0), 0);

                document.getElementById('statusDonutCenter').textContent = summary.total ?? 0;

                statusDonutInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: total > 0 ? labels : ['Belum Ada Data'],
                        datasets: [{
                            data: total > 0 ? values : [1],
                            backgroundColor: total > 0 ? colors : ['#e2e8f0'],
                            borderWidth: total > 0 ? 4 : 0,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: total > 0 }
                        }
                    }
                });

                renderLegendList('statusDonutLegend', labels, values, colors);
            }

            function updateTipePelaporDonut(labels, values) {
                const ctx = document.getElementById('tipePelaporChart');
                if (!ctx) return;
                if (tipeChartInstance) tipeChartInstance.destroy();

                const colors = ['#009ef7', '#50cd89', '#ffc700', '#7239ea'];
                const total = values.reduce((a, b) => a + Number(b || 0), 0);
                document.getElementById('tipeDonutCenter').textContent = total;

                tipeChartInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: total > 0 ? labels : ['Belum Ada Data'],
                        datasets: [{
                            data: total > 0 ? values : [1],
                            backgroundColor: total > 0 ? colors : ['#e2e8f0'],
                            borderWidth: total > 0 ? 4 : 0,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: total > 0 }
                        }
                    }
                });

                renderLegendList('tipePelaporLegend', labels, values, colors);
            }

            function updatePrivasiDonut(privasi) {
                const ctx = document.getElementById('privasiChart');
                if (!ctx) return;
                if (privasiChartInstance) privasiChartInstance.destroy();

                const labels = ['Rahasia (Teridentifikasi)', 'Anonim'];
                const values = [privasi.rahasia || 0, privasi.anonim || 0];
                const colors = ['#009ef7', '#8b5cf6'];
                const total = (privasi.rahasia || 0) + (privasi.anonim || 0);
                document.getElementById('privasiDonutCenter').textContent = total;

                privasiChartInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: total > 0 ? labels : ['Belum Ada Data'],
                        datasets: [{
                            data: total > 0 ? values : [1],
                            backgroundColor: total > 0 ? colors : ['#e2e8f0'],
                            borderWidth: total > 0 ? 4 : 0,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: total > 0 }
                        }
                    }
                });

                const lampiranExtra = `
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-light-primary rounded-3 border border-dashed border-primary mt-1">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-paperclip text-primary fs-7"></i>
                            <span class="text-gray-800 fw-bold fs-7">Disertai Bukti Lampiran</span>
                        </div>
                        <span class="badge badge-primary fw-bolder">${privasi.dengan_lampiran || 0} (${privasi.pct_lampiran || 0}%)</span>
                    </div>
                `;
                renderLegendList('privasiLegend', labels, values, colors, lampiranExtra);
            }

            function updateTrenPeriodeChart(labels, masukData, selesaiData) {
                const ctx = document.getElementById('trenPeriodeChart');
                if (!ctx) return;
                if (trenPeriodeInstance) trenPeriodeInstance.destroy();

                trenPeriodeInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Laporan Masuk',
                                data: masukData,
                                borderColor: '#009ef7',
                                backgroundColor: 'rgba(0, 158, 247, 0.12)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.35
                            },
                            {
                                label: 'Laporan Selesai',
                                data: selesaiData,
                                borderColor: '#50cd89',
                                backgroundColor: 'rgba(80, 205, 137, 0.08)',
                                borderWidth: 2.5,
                                borderDash: [5, 4],
                                fill: true,
                                tension: 0.35
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            function updateChart(labels, values) {
                const ctx = document.getElementById('statistikChart');
                if (chartInstance) chartInstance.destroy();

                const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-primary').trim() || '#009ef7';

                chartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: values,
                            backgroundColor: primaryColor,
                            borderRadius: 5,
                            barPercentage: 0.65
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } },
                            x: { grid: { display: false }, ticks: { autoSkip: false } }
                        }
                    }
                });
            }

            function syncKategoriAndGedungBoxHeight() {
                const katBox = document.getElementById('kategoriChartBox');
                const gedungBox = document.getElementById('gedungChartBox');
                const katLen = (latestApiData.katLabels || []).length;
                const gedungLen = (latestApiData.gedungLabels || []).length;
                const katHeight = Math.max(380, katLen * 32);
                const gedungHeight = Math.max(380, gedungLen * 32);

                if (window.innerWidth >= 1200) {
                    const syncedHeight = Math.max(katHeight, gedungHeight) + 'px';
                    if (katBox) katBox.style.height = syncedHeight;
                    if (gedungBox) gedungBox.style.height = syncedHeight;
                } else {
                    if (katBox) katBox.style.height = katHeight + 'px';
                    if (gedungBox) gedungBox.style.height = gedungHeight + 'px';
                }
            }

            window.addEventListener('resize', function() {
                syncKategoriAndGedungBoxHeight();
                if (katChartInstance) katChartInstance.resize();
                if (gedungChartInstance) gedungChartInstance.resize();
            });

            function updateKategoriChart(labels, values) {
                const ctx = document.getElementById('kategoriChart');
                if (!ctx) return;
                if (katChartInstance) katChartInstance.destroy();

                syncKategoriAndGedungBoxHeight();

                const successColor = getComputedStyle(document.documentElement).getPropertyValue('--bs-success').trim() || '#50cd89';

                katChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: values,
                            backgroundColor: successColor,
                            borderRadius: 6,
                            barThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { stepSize: 1 } },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    autoSkip: false,
                                    color: '#334155',
                                    font: { size: 11, weight: '600' }
                                }
                            }
                        }
                    }
                });
            }

            function updateSubKategoriChart(labels, values) {
                const ctx = document.getElementById('subKategoriChart');
                if (!ctx) return;
                if (subChartInstance) subChartInstance.destroy();

                const box = document.getElementById('subKategoriChartBox');
                if (box) {
                    box.style.height = Math.max(380, labels.length * 32) + 'px';
                }

                subChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: values,
                            backgroundColor: '#7239ea',
                            borderRadius: 6,
                            barThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { stepSize: 1 } },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    autoSkip: false,
                                    color: '#334155',
                                    font: { size: 11, weight: '600' }
                                }
                            }
                        }
                    }
                });
            }

            function updateGedungChart(labels, values) {
                const ctx = document.getElementById('gedungChart');
                if (!ctx) return;
                if (gedungChartInstance) gedungChartInstance.destroy();

                syncKategoriAndGedungBoxHeight();

                gedungChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Laporan',
                            data: values,
                            backgroundColor: '#ffc700',
                            borderRadius: 6,
                            maxBarThickness: 22,
                            barPercentage: 0.65,
                            categoryPercentage: 0.8
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { stepSize: 1 } },
                            y: {
                                grid: { display: false },
                                ticks: {
                                    autoSkip: false,
                                    color: '#334155',
                                    font: { size: 11, weight: '600' }
                                }
                            }
                        }
                    }
                });
            }

            function updateTable(tableData, summary) {
                tableBody.innerHTML = '';
                if (tableFoot) tableFoot.innerHTML = '';

                if (tableData.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="9" class="text-center text-muted">Tidak ada data unit</td></tr>';
                    return;
                }

                let sumMenunggu = 0, sumProses = 0, sumSelesai = 0, sumDitolak = 0, sumTotal = 0;

                tableData.forEach((item, index) => {
                    sumMenunggu += Number(item.menunggu || 0);
                    sumProses += Number(item.proses || 0);
                    sumSelesai += Number(item.selesai || 0);
                    sumDitolak += Number(item.ditolak || 0);
                    sumTotal += Number(item.total || 0);

                    const rate = item.rate ?? 0;
                    const barClass = rate >= 75 ? 'bg-success' : (rate >= 40 ? 'bg-primary' : 'bg-warning');

                    const tr = document.createElement('tr');
                    tr.classList.add('text-center');
                    tr.innerHTML = `
                    <td class="text-start">
                        <span class="text-gray-800 fw-bold fs-6">${index + 1}</span>
                    </td>
                    <td class="text-start">
                        <div class="d-flex align-items-center">
                            <div class="d-flex justify-content-start flex-column">
                                <span class="text-gray-900 fw-bold fs-6">${item.nama_unit}</span>
                                ${item.singkatan ? `<span class="text-muted fw-semibold d-block fs-7">${item.singkatan}</span>` : ''}
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-light-warning fs-6 fw-bold px-3 py-2">${item.menunggu}</span>
                    </td>
                    <td>
                        <span class="badge badge-light-info fs-6 fw-bold px-3 py-2">${item.proses}</span>
                    </td>
                    <td>
                        <span class="badge badge-light-success fs-6 fw-bold px-3 py-2">${item.selesai}</span>
                    </td>
                    <td>
                        <span class="badge badge-light-danger fs-6 fw-bold px-3 py-2">${item.ditolak}</span>
                    </td>
                    <td>
                        <span class="badge badge-light-primary fs-6 fw-bold px-3 py-2">${item.total}</span>
                    </td>
                    <td>
                        <span class="badge badge-light-dark fs-7 fw-bold px-3 py-2">${item.sla || '-'}</span>
                    </td>
                    <td class="text-start">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress h-6px w-100 bg-light">
                                <div class="progress-bar ${barClass}" role="progressbar" style="width: ${rate}%"></div>
                            </div>
                            <span class="text-gray-800 fw-bolder fs-7 min-w-45px text-end">${rate}%</span>
                        </div>
                    </td>
                `;
                    tableBody.appendChild(tr);
                });

                if (tableFoot) {
                    const totalRate = sumTotal > 0 ? Math.round((sumSelesai / sumTotal) * 1000) / 10 : 0;
                    tableFoot.innerHTML = `
                        <tr class="text-center">
                            <td colspan="2" class="text-start ps-4 text-gray-900 fs-6">Total Keseluruhan Unit</td>
                            <td><span class="badge badge-warning fs-6 fw-bolder px-3 py-2">${sumMenunggu}</span></td>
                            <td><span class="badge badge-info fs-6 fw-bolder px-3 py-2">${sumProses}</span></td>
                            <td><span class="badge badge-success fs-6 fw-bolder px-3 py-2">${sumSelesai}</span></td>
                            <td><span class="badge badge-danger fs-6 fw-bolder px-3 py-2">${sumDitolak}</span></td>
                            <td><span class="badge badge-primary fs-6 fw-bolder px-3 py-2">${sumTotal}</span></td>
                            <td><span class="badge badge-dark fs-7 fw-bolder px-3 py-2">${summary.avg_sla || '-'}</span></td>
                            <td class="text-start pe-4">
                                <span class="text-gray-900 fw-bolder fs-6">${totalRate}% Selesai</span>
                            </td>
                        </tr>
                    `;
                }
            }

            window.addEventListener('beforeprint', function() {
                prepareChartsForPrint();
            });
        });

        function captureChartForPrint(chart, targetW, targetH, maxSlice = 0) {
            if (!chart || !chart.canvas) return '';
            const canvas = chart.canvas;
            const parent = canvas.parentElement;
            const origParentW = parent ? parent.style.width : '';
            const origParentH = parent ? parent.style.height : '';
            const origParentMinH = parent ? parent.style.minHeight : '';
            const origAnim = chart.options.animation;
            const origLabels = chart.data?.labels ? [...chart.data.labels] : null;
            const origData = chart.data?.datasets?.[0]?.data ? [...chart.data.datasets[0].data] : null;
            const ds = chart.data?.datasets?.[0];
            const origBarThickness = ds ? ds.barThickness : undefined;
            const origMaxBarThickness = ds ? ds.maxBarThickness : undefined;
            const yTicks = chart.options?.scales?.y?.ticks;
            const origFont = yTicks?.font ? { ...yTicks.font } : undefined;
            try {
                if (maxSlice > 0 && origLabels && origData && origLabels.length > maxSlice) {
                    chart.data.labels = origLabels.slice(0, maxSlice);
                    chart.data.datasets[0].data = origData.slice(0, maxSlice);
                }
                if (targetW && targetH) {
                    const activeCount = (chart.data?.labels || []).length || 1;
                    if (chart.options?.indexAxis === 'y' && ds) {
                        const rowH = Math.max(10, (targetH - 36) / activeCount);
                        ds.barThickness = Math.max(6, Math.min(16, Math.floor(rowH * 0.62)));
                        if (yTicks) {
                            yTicks.font = {
                                size: activeCount > 28 ? 9 : 10,
                                weight: '600'
                            };
                        }
                    }
                    if (parent) {
                        parent.style.width = targetW + 'px';
                        parent.style.height = targetH + 'px';
                        parent.style.minHeight = targetH + 'px';
                    }
                    chart.options.animation = false;
                    chart.resize(targetW, targetH);
                    chart.update('none');
                }
                const tmp = document.createElement('canvas');
                tmp.width = canvas.width;
                tmp.height = canvas.height;
                const ctx = tmp.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, tmp.width, tmp.height);
                ctx.drawImage(canvas, 0, 0);
                return tmp.toDataURL('image/png', 1.0);
            } catch (e) {
                console.warn('Gagal konversi grafik:', e);
                return '';
            } finally {
                if (maxSlice > 0 && origLabels && origData) {
                    chart.data.labels = origLabels;
                    chart.data.datasets[0].data = origData;
                }
                if (ds) {
                    ds.barThickness = origBarThickness;
                    ds.maxBarThickness = origMaxBarThickness;
                }
                if (yTicks && origFont) {
                    yTicks.font = origFont;
                }
                if (parent) {
                    parent.style.width = origParentW;
                    parent.style.height = origParentH;
                    parent.style.minHeight = origParentMinH;
                }
                if (targetW && targetH) {
                    chart.options.animation = origAnim;
                    chart.resize();
                    chart.update('none');
                }
            }
        }

        function prepareChartsForPrint() {
            const docEl = document.getElementById('printReportDocument');
            if (!docEl) return;

            const startDate = document.getElementById('startDate')?.value || '-';
            const endDate = document.getElementById('endDate')?.value || '-';
            const now = new Date();
            const printedAt = now.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            }) + ' WIB';

            const data = (typeof window.__getLatestApiData === 'function') ? (window.__getLatestApiData() || {}) : {};
            const charts = (typeof window.__statCharts === 'function') ? (window.__statCharts() || {}) : {};

            const summary = data.summary || {};
            const aging = data.aging || {};
            const privasi = data.privasi || {};
            const hotspot = data.hotspotRuangan || [];
            const tableData = data.tableData || [];
            const tipeLabels = data.tipeLabels || ['Dosen', 'Mahasiswa', 'Tenaga Pendidik', 'Masyarakat/Umum'];
            const tipeValues = data.tipeValues || [0, 0, 0, 0];

            const katLen = (data.katLabels || []).length;
            const gedungLen = (data.gedungLabels || []).length;
            const subLen = (data.subLabels || []).length;

            const statusImg = captureChartForPrint(charts.statusDonut, 220, 220);
            const tipeImg = captureChartForPrint(charts.tipeDonut, 220, 220);
            const privasiImg = captureChartForPrint(charts.privasiDonut, 220, 220);
            const trenImg = captureChartForPrint(charts.tren, 760, 170);
            const unitImg = captureChartForPrint(charts.unit, 760, 170);
            const sideBySideH = Math.min(340, Math.max(210, katLen * 19, gedungLen * 19));
            const katImg = captureChartForPrint(charts.kategori, 420, sideBySideH);
            const gedungImg = captureChartForPrint(charts.gedung, 420, sideBySideH);
            const subImg = captureChartForPrint(charts.subKategori, 760, Math.min(760, Math.max(240, subLen * 16.5)));

            const totalLap = Number(summary.total || 0);
            const pct = (val) => totalLap > 0 ? Math.round((Number(val || 0) / totalLap) * 1000) / 10 : 0;

            const statusRows = [
                { label: 'Menunggu', val: summary.menunggu || 0, color: '#ffc700' },
                { label: 'Diproses', val: summary.proses || 0, color: '#009ef7' },
                { label: 'Selesai', val: summary.selesai || 0, color: '#50cd89' },
                { label: 'Ditolak', val: summary.ditolak || 0, color: '#f1416c' },
            ].map(r => `
                <tr>
                    <td><span class="pr-dot" style="background:${r.color}"></span>${r.label}</td>
                    <td style="text-align:right;color:#64748b;">${pct(r.val)}%</td>
                    <td style="text-align:right;font-weight:800;">${r.val}</td>
                </tr>
            `).join('');

            const tipeTotal = tipeValues.reduce((a, b) => a + Number(b || 0), 0);
            const tipeColors = ['#009ef7', '#50cd89', '#ffc700', '#7239ea'];
            const tipeRows = tipeLabels.map((lbl, idx) => {
                const v = Number(tipeValues[idx] || 0);
                const p = tipeTotal > 0 ? Math.round((v / tipeTotal) * 1000) / 10 : 0;
                return `
                    <tr>
                        <td><span class="pr-dot" style="background:${tipeColors[idx % tipeColors.length]}"></span>${lbl}</td>
                        <td style="text-align:right;color:#64748b;">${p}%</td>
                        <td style="text-align:right;font-weight:800;">${v}</td>
                    </tr>
                `;
            }).join('');

            const privTotal = Number(privasi.rahasia || 0) + Number(privasi.anonim || 0);
            const privPct = (v) => privTotal > 0 ? Math.round((Number(v || 0) / privTotal) * 1000) / 10 : 0;

            const hotspotRowsHtml = hotspot.length ? hotspot.map((h, i) => `
                <tr>
                    <td style="text-align:center;font-weight:700;">${i + 1}</td>
                    <td style="font-weight:700;color:#0f172a;">${h.nama_ruangan || '-'}</td>
                    <td>${h.nama_fungsi || 'Fasilitas Kampus'}</td>
                    <td><strong>${h.nama_gedung || '-'}</strong> &bull; ${h.nama_lantai || '-'}</td>
                    <td style="text-align:center;font-weight:800;">${h.total || 0}</td>
                    <td style="text-align:center;font-weight:800;color:#059669;">${h.selesai || 0}</td>
                </tr>
            `).join('') : `<tr><td colspan="6" style="text-align:center;color:#64748b;padding:10px;">Tidak ada data titik ruangan pada periode ini</td></tr>`;

            let sumM = 0, sumP = 0, sumS = 0, sumD = 0, sumT = 0;
            const unitRowsHtml = tableData.length ? tableData.map((u, i) => {
                sumM += Number(u.menunggu || 0);
                sumP += Number(u.proses || 0);
                sumS += Number(u.selesai || 0);
                sumD += Number(u.ditolak || 0);
                sumT += Number(u.total || 0);
                return `
                    <tr>
                        <td style="text-align:center;">${i + 1}</td>
                        <td>
                            <div style="font-weight:700;color:#0f172a;">${u.nama_unit || '-'}</div>
                            ${u.singkatan ? `<div style="font-size:8px;color:#64748b;">${u.singkatan}</div>` : ''}
                        </td>
                        <td style="text-align:center;">${u.menunggu || 0}</td>
                        <td style="text-align:center;">${u.proses || 0}</td>
                        <td style="text-align:center;font-weight:700;color:#059669;">${u.selesai || 0}</td>
                        <td style="text-align:center;color:#e11d48;">${u.ditolak || 0}</td>
                        <td style="text-align:center;font-weight:800;">${u.total || 0}</td>
                        <td style="text-align:center;">${u.sla || '-'}</td>
                        <td style="text-align:right;font-weight:800;">${u.rate ?? 0}%</td>
                    </tr>
                `;
            }).join('') : `<tr><td colspan="9" style="text-align:center;color:#64748b;padding:10px;">Tidak ada data unit kerja</td></tr>`;

            const totalUnitRate = sumT > 0 ? Math.round((sumS / sumT) * 1000) / 10 : 0;

            docEl.innerHTML = `
                <!-- HALAMAN 1: RINGKASAN EKSEKUTIF & TABEL KINERJA -->
                <div class="pr-header">
                    <div class="pr-header-left">
                        <img src="{{ asset('assets/media/logos/unuja.png') }}" class="pr-logo" alt="UNUJA" />
                        <div>
                            <div class="pr-inst">Universitas Nurul Jadid &bull; Pusat Analitik E-Lapor</div>
                            <div class="pr-title">LAPORAN STATISTIK & EVALUASI PENANGANAN PENGADUAN</div>
                            <div class="pr-subtitle">Rekapitulasi Kinerja Unit Kerja, Distribusi Status, SLA & Sebaran Lokasi Fasilitas</div>
                        </div>
                    </div>
                    <div class="pr-meta-box">
                        <div class="pr-meta-row">Periode Filter: <strong style="color:#1d4ed8;">${startDate} s/d ${endDate}</strong></div>
                        <div class="pr-meta-row">Dicetak pada: <strong>${printedAt}</strong></div>
                    </div>
                </div>

                <div class="pr-section-title">
                    <span>I. Ringkasan Eksekutif Status & Aging Laporan</span>
                    <span style="font-size:9px;font-weight:700;color:#059669;text-transform:none;">Tingkat Penyelesaian: ${summary.completion_rate ?? 0}% &bull; Rata-rata SLA: ${summary.avg_sla || '-'}</span>
                </div>

                <div class="pr-kpi-grid">
                    <div class="pr-kpi-card" style="border-left: 3.5px solid #009ef7;">
                        <div class="pr-kpi-label">Total Laporan</div>
                        <div class="pr-kpi-val">${summary.total ?? 0}</div>
                        <div class="pr-kpi-sub">${summary.completion_rate ?? 0}% Selesai Ditangani</div>
                    </div>
                    <div class="pr-kpi-card" style="border-left: 3.5px solid #ffc700;">
                        <div class="pr-kpi-label">Menunggu Respons</div>
                        <div class="pr-kpi-val">${summary.menunggu ?? 0}</div>
                        <div class="pr-kpi-sub">Belum ditindaklanjuti</div>
                    </div>
                    <div class="pr-kpi-card" style="border-left: 3.5px solid #009ef7;">
                        <div class="pr-kpi-label">Sedang Diproses</div>
                        <div class="pr-kpi-val">${summary.proses ?? 0}</div>
                        <div class="pr-kpi-sub">Dalam penanganan unit</div>
                    </div>
                    <div class="pr-kpi-card" style="border-left: 3.5px solid #50cd89;">
                        <div class="pr-kpi-label">Selesai Ditangani</div>
                        <div class="pr-kpi-val">${summary.selesai ?? 0}</div>
                        <div class="pr-kpi-sub">Rata-rata SLA: ${summary.avg_sla || '-'}</div>
                    </div>
                    <div class="pr-kpi-card" style="border-left: 3.5px solid #f1416c;">
                        <div class="pr-kpi-label">Laporan Ditolak</div>
                        <div class="pr-kpi-val">${summary.ditolak ?? 0}</div>
                        <div class="pr-kpi-sub">Di luar cakupan / syarat</div>
                    </div>
                </div>

                <div class="pr-aging-bar">
                    <div class="pr-aging-item">
                        <div>
                            <div style="font-weight:800;font-size:9.5px;color:#059669;">&lt; 3 Hari (Normal)</div>
                            <div style="font-size:8px;color:#64748b;">Dalam batas SLA wajar</div>
                        </div>
                        <span class="pr-badge" style="background:#ecfdf5;color:#059669;border-color:#a7f3d0;">${aging.under_3d ?? 0}</span>
                    </div>
                    <div class="pr-aging-item">
                        <div>
                            <div style="font-weight:800;font-size:9.5px;color:#d97706;">3 &ndash; 7 Hari (Atensi)</div>
                            <div style="font-size:8px;color:#64748b;">Perlu tindak lanjut segera</div>
                        </div>
                        <span class="pr-badge" style="background:#fffbeb;color:#d97706;border-color:#fde68a;">${aging.between_3_7d ?? 0}</span>
                    </div>
                    <div class="pr-aging-item">
                        <div>
                            <div style="font-weight:800;font-size:9.5px;color:#e11d48;">&gt; 7 Hari (Overdue)</div>
                            <div style="font-size:8px;color:#64748b;">Tertunda &gt; 1 minggu</div>
                        </div>
                        <span class="pr-badge" style="background:#fff1f2;color:#e11d48;border-color:#fecdd3;">${aging.over_7d ?? 0}</span>
                    </div>
                    <div class="pr-aging-item">
                        <div>
                            <div style="font-weight:800;font-size:9.5px;color:#0f172a;">Total Laporan Aktif</div>
                            <div style="font-size:8px;color:#64748b;">Menunggu &amp; Diproses</div>
                        </div>
                        <span class="pr-badge" style="background:#f1f5f9;color:#0f172a;">${aging.total_active ?? 0} Laporan</span>
                    </div>
                </div>

                <div class="pr-section-title">
                    <span>II. Distribusi Status, Profil Tipe Pelapor & Privasi Laporan</span>
                </div>

                <div class="pr-donut-grid">
                    <div class="pr-box">
                        <div class="pr-box-title">Distribusi Status Laporan</div>
                        <div class="pr-box-sub">Proporsi tahapan penanganan laporan</div>
                        <div class="pr-donut-img-wrap">
                            ${statusImg ? `<img src="${statusImg}" alt="Status" />` : ''}
                            <div class="pr-donut-center">
                                <div style="font-size:7.5px;color:#64748b;font-weight:700;">TOTAL</div>
                                <div style="font-size:13px;font-weight:800;color:#0f172a;">${totalLap}</div>
                            </div>
                        </div>
                        <table class="pr-mini-table">${statusRows}</table>
                    </div>

                    <div class="pr-box">
                        <div class="pr-box-title">Profil Tipe Pelapor</div>
                        <div class="pr-box-sub">Kelompok sivitas &amp; umum (Non-Anonim)</div>
                        <div class="pr-donut-img-wrap">
                            ${tipeImg ? `<img src="${tipeImg}" alt="Tipe Pelapor" />` : ''}
                            <div class="pr-donut-center">
                                <div style="font-size:7.5px;color:#64748b;font-weight:700;">TERDATA</div>
                                <div style="font-size:13px;font-weight:800;color:#0f172a;">${tipeTotal}</div>
                            </div>
                        </div>
                        <table class="pr-mini-table">${tipeRows}</table>
                    </div>

                    <div class="pr-box">
                        <div class="pr-box-title">Privasi &amp; Bukti Lampiran</div>
                        <div class="pr-box-sub">Rahasia vs Anonim &amp; kelengkapan bukti</div>
                        <div class="pr-donut-img-wrap">
                            ${privasiImg ? `<img src="${privasiImg}" alt="Privasi" />` : ''}
                            <div class="pr-donut-center">
                                <div style="font-size:7.5px;color:#64748b;font-weight:700;">TOTAL</div>
                                <div style="font-size:13px;font-weight:800;color:#0f172a;">${privTotal}</div>
                            </div>
                        </div>
                        <table class="pr-mini-table">
                            <tr>
                                <td><span class="pr-dot" style="background:#009ef7"></span>Rahasia (Teridentifikasi)</td>
                                <td style="text-align:right;color:#64748b;">${privPct(privasi.rahasia)}%</td>
                                <td style="text-align:right;font-weight:800;">${privasi.rahasia || 0}</td>
                            </tr>
                            <tr>
                                <td><span class="pr-dot" style="background:#8b5cf6"></span>Anonim</td>
                                <td style="text-align:right;color:#64748b;">${privPct(privasi.anonim)}%</td>
                                <td style="text-align:right;font-weight:800;">${privasi.anonim || 0}</td>
                            </tr>
                            <tr>
                                <td colspan="2" style="font-weight:700;color:#1d4ed8;padding-top:4px;">Disertai Bukti Lampiran</td>
                                <td style="text-align:right;font-weight:800;color:#1d4ed8;padding-top:4px;">${privasi.dengan_lampiran || 0} (${privasi.pct_lampiran || 0}%)</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="pr-section-title">
                    <span>III. Top 5 Hotspot Ruangan / Fasilitas Paling Sering Dilaporkan</span>
                </div>

                <table class="pr-table">
                    <thead>
                        <tr>
                            <th style="width:35px;text-align:center;">No</th>
                            <th style="width:27%;">Nama Ruangan</th>
                            <th style="width:22%;">Fungsi Fasilitas</th>
                            <th style="width:27%;">Lokasi Gedung &amp; Lantai</th>
                            <th style="width:10%;text-align:center;">Laporan</th>
                            <th style="width:10%;text-align:center;">Selesai</th>
                        </tr>
                    </thead>
                    <tbody>${hotspotRowsHtml}</tbody>
                </table>

                <div class="pr-section-title">
                    <span>IV. Tabel Rincian Kinerja &amp; SLA Penanganan Per Unit Kerja</span>
                </div>

                <table class="pr-table">
                    <thead>
                        <tr>
                            <th style="width:30px;text-align:center;">No</th>
                            <th style="width:29%;">Unit Kerja Tujuan</th>
                            <th style="width:9%;text-align:center;">Menunggu</th>
                            <th style="width:9%;text-align:center;">Diproses</th>
                            <th style="width:9%;text-align:center;">Selesai</th>
                            <th style="width:9%;text-align:center;">Ditolak</th>
                            <th style="width:9%;text-align:center;">Total</th>
                            <th style="width:12%;text-align:center;">Rata-rata SLA</th>
                            <th style="width:11%;text-align:right;">Penyelesaian</th>
                        </tr>
                    </thead>
                    <tbody>${unitRowsHtml}</tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total Keseluruhan Unit</td>
                            <td style="text-align:center;">${sumM}</td>
                            <td style="text-align:center;">${sumP}</td>
                            <td style="text-align:center;color:#059669;">${sumS}</td>
                            <td style="text-align:center;color:#e11d48;">${sumD}</td>
                            <td style="text-align:center;">${sumT}</td>
                            <td style="text-align:center;">${summary.avg_sla || '-'}</td>
                            <td style="text-align:right;">${totalUnitRate}%</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- HALAMAN 2: VISUALISASI GRAFIK ANALITIK -->
                <div class="pr-page-break"></div>

                <div class="pr-header" style="margin-bottom:10px;padding-bottom:8px;">
                    <div class="pr-header-left">
                        <img src="{{ asset('assets/media/logos/unuja.png') }}" class="pr-logo" style="width:36px;height:36px;" alt="UNUJA" />
                        <div>
                            <div class="pr-inst">Lampiran Visualisasi Grafik Analitik E-Lapor UNUJA</div>
                            <div class="pr-title" style="font-size:12.5px;">GRAFIK TREN, UNIT KERJA, KATEGORI &amp; SEBARAN LOKASI</div>
                        </div>
                    </div>
                    <div class="pr-meta-box" style="padding:4px 8px;">
                        <div class="pr-meta-row">Periode: <strong>${startDate} s/d ${endDate}</strong></div>
                    </div>
                </div>

                <div class="pr-section-title">
                    <span>V. Visualisasi Grafik Analitik Penanganan Laporan</span>
                </div>

                <div class="pr-chart-full">
                    <div class="pr-box-title">1. Tren Laporan Masuk vs Diselesaikan</div>
                    <div class="pr-box-sub">Perkembangan jumlah laporan yang masuk dan diselesaikan pada rentang waktu terpilih</div>
                    ${trenImg ? `<img src="${trenImg}" alt="Tren Laporan" />` : ''}
                </div>

                <div class="pr-chart-full">
                    <div class="pr-box-title">2. Grafik Laporan per Unit Kerja</div>
                    <div class="pr-box-sub">Perbandingan jumlah beban laporan yang masuk ke masing-masing unit kerja</div>
                    ${unitImg ? `<img src="${unitImg}" alt="Grafik Unit" />` : ''}
                </div>

                <div class="pr-chart-grid-2">
                    <div class="pr-box">
                        <div class="pr-box-title">3. Grafik Laporan per Kategori</div>
                        <div class="pr-box-sub">Distribusi berdasarkan kategori laporan</div>
                        ${katImg ? `<img src="${katImg}" alt="Grafik Kategori" />` : ''}
                    </div>
                    <div class="pr-box">
                        <div class="pr-box-title">4. Sebaran Lokasi Gedung</div>
                        <div class="pr-box-sub">Distribusi titik laporan berdasarkan gedung</div>
                        ${gedungImg ? `<img src="${gedungImg}" alt="Grafik Gedung" />` : ''}
                    </div>
                </div>

                <div class="pr-chart-full" style="margin-bottom:0;">
                    <div class="pr-box-title">5. Grafik Laporan per Sub Kategori</div>
                    <div class="pr-box-sub">Rincian topik permasalahan pada sub kategori laporan</div>
                    ${subImg ? `<img src="${subImg}" alt="Grafik Sub Kategori" />` : ''}
                </div>
            `;
        }

        function printStatistikLaporan() {
            prepareChartsForPrint();
            setTimeout(function() {
                window.print();
            }, 150);
        }

        function downloadChart(canvasId, filename, format) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) return;

            const pad = 24;
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = canvas.width + pad * 2;
            tempCanvas.height = canvas.height + pad * 2;
            const ctx = tempCanvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
            ctx.drawImage(canvas, pad, pad);

            if (format === 'pdf') {
                if (typeof window.jspdf === 'undefined' && typeof jspdf === 'undefined') {
                    const script = document.createElement('script');
                    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
                    script.onload = function() {
                        downloadChart(canvasId, filename, format);
                    };
                    document.head.appendChild(script);
                    return;
                }
                const { jsPDF } = window.jspdf;
                const isTall = tempCanvas.height > tempCanvas.width * 0.85;
                const pdf = new jsPDF(isTall ? 'p' : 'l', 'mm', 'a4');
                const pageW = pdf.internal.pageSize.getWidth();
                const pageH = pdf.internal.pageSize.getHeight();
                const margin = 12;
                const availW = pageW - margin * 2;
                const availH = pageH - margin * 2 - 8;

                pdf.setFontSize(12);
                pdf.setTextColor(15, 23, 42);
                pdf.text(filename, margin, margin + 4);

                const ratio = Math.min(availW / tempCanvas.width, availH / tempCanvas.height);
                const renderW = tempCanvas.width * ratio;
                const renderH = tempCanvas.height * ratio;
                const offsetX = margin + (availW - renderW) / 2;
                const offsetY = margin + 8;

                const imgData = tempCanvas.toDataURL('image/png', 1.0);
                pdf.addImage(imgData, 'PNG', offsetX, offsetY, renderW, renderH);
                pdf.save(filename + '.pdf');
            } else {
                const link = document.createElement('a');
                link.download = filename + '.' + format;
                link.href = format === 'jpeg'
                    ? tempCanvas.toDataURL('image/jpeg', 0.95)
                    : tempCanvas.toDataURL('image/png', 1.0);
                link.click();
            }
        }
    </script>
@endsection
