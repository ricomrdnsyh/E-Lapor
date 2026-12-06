@extends('layouts.main')

@section('title', 'Edit History Laporan')

@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div id="kt_app_content" class="app-content flex-column-fluid mt-7">
                <div id="kt_app_content_container" class="app-container container-fluid">
                    @php
                        $pengalihanPending = $history->laporan?->pengalihanPending;
                        $pengalihanTerakhir = $history->laporan?->pengalihanTerakhir;
                    @endphp

                    @if ($pengalihanPending)
                        <div class="alert alert-warning d-flex align-items-start gap-3 p-5 mb-5 border border-dashed border-warning rounded-4">
                            <i class="fas fa-exchange-alt fs-2 text-warning mt-1"></i>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold text-warning mb-1">Menunggu Persetujuan Pengalihan Unit oleh Admin</h5>
                                <p class="mb-2 text-gray-800 fs-7">
                                    Laporan ini sedang diajukan untuk dialihkan ke
                                    <strong>{{ $pengalihanPending->unitTujuan?->nama_unit ?? '-' }}</strong>
                                    (Kategori: <strong>{{ $pengalihanPending->kategoriTujuan?->nama_kategori ?? '-' }}</strong>@if ($pengalihanPending->subKategoriTujuan), Sub Kategori: <strong>{{ $pengalihanPending->subKategoriTujuan->nama_sub }}</strong>@endif).
                                </p>
                                <div class="text-gray-700 fs-7 mb-1">
                                    <strong>Alasan:</strong> {{ $pengalihanPending->alasan_pengalihan }}
                                </div>
                                <div class="text-muted fs-8">
                                    Diajukan oleh {{ $pengalihanPending->pengaju?->nama ?? '-' }} pada
                                    {{ $pengalihanPending->created_at?->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }}.
                                    Aksi tindak lanjut laporan dikunci sementara sampai Admin memberikan keputusan.
                                </div>
                            </div>
                        </div>
                    @elseif ($pengalihanTerakhir && $pengalihanTerakhir->status === 'ditolak')
                        <div class="alert alert-danger d-flex align-items-start gap-3 p-5 mb-5 border border-dashed border-danger rounded-4">
                            <i class="fas fa-times-circle fs-2 text-danger mt-1"></i>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold text-danger mb-1">Pengajuan Pengalihan Sebelumnya Ditolak Admin</h5>
                                <p class="mb-1 text-gray-800 fs-7">
                                    Usulan pengalihan ke
                                    <strong>{{ $pengalihanTerakhir->unitTujuan?->nama_unit ?? '-' }}</strong>
                                    ({{ $pengalihanTerakhir->kategoriTujuan?->nama_kategori ?? '-' }}) ditolak oleh
                                    <strong>{{ $pengalihanTerakhir->pemroses?->nama ?? 'Admin' }}</strong>
                                    pada {{ $pengalihanTerakhir->diproses_at?->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}.
                                </p>
                                @if ($pengalihanTerakhir->catatan_admin)
                                    <div class="text-gray-800 fs-7">
                                        <strong>Catatan Admin:</strong> {{ $pengalihanTerakhir->catatan_admin }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('unit.history-laporan.update', $history->id_history) }}" method="POST"
                        enctype="multipart/form-data" id="form_edit_history">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" id="form_status" value="{{ $history->status }}">

                        <div class="row g-5">
                            <div class="col-12">
                                <div class="card shadow-sm border border-dashed border-dark rounded-4 mb-0 overflow-hidden">
                                    <div class="card-header py-3 bg-light-primary border-0">
                                        <div class="card-title d-flex align-items-center gap-2 mb-0">
                                            <span class="badge badge-primary p-2">
                                                <i class="ki-duotone ki-tag fs-4 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <h6 class="fw-bold fs-6 mb-0 text-primary">Kategori Laporan</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4 pb-7">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Kode Tiket</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->kode_tiket ?? '-' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Unit Tujuan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->kategori->unit->nama_unit ?? '-' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Kategori Laporan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->kategori->nama_kategori ?? '-' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Sub Kategori Laporan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->subKategori->nama_sub ?? '-' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card shadow-sm border border-dashed border-dark rounded-4 mb-0 overflow-hidden">
                                    <div class="card-header py-3 bg-light-primary border-0">
                                        <div class="card-title d-flex align-items-center gap-2 mb-0">
                                            <span class="badge badge-primary p-2">
                                                <i class="ki-duotone ki-geolocation fs-4 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <h6 class="fw-bold fs-6 mb-0 text-primary">Lokasi Kejadian</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4 pb-7">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Nama Gedung</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->ruangan->lantai->gedung->nama_gedung ?? '-' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Lantai</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->ruangan->lantai->nama_lantai ?? '-' }}">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Ruangan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->ruangan->nama_ruangan ?? '-' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card shadow-sm border border-dashed border-dark rounded-4 mb-0 overflow-hidden">
                                    <div class="card-header py-3 bg-light-primary border-0">
                                        <div class="card-title d-flex align-items-center gap-2 mb-0">
                                            <span class="badge badge-primary p-2">
                                                <i class="ki-duotone ki-document fs-4 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <h6 class="fw-bold fs-6 mb-0 text-primary">Detail Laporan</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4 pb-7">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Judul Laporan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->judul_laporan ?? '-' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Tanggal & Waktu Kejadian</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->tgl_kejadian ? \Carbon\Carbon::parse($history->laporan->tgl_kejadian)->translatedFormat('d F Y, H:i') : '-' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Status Saat Ini</span>
                                                </label>
                                                <div class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark d-flex align-items-center"
                                                    style="background-color: #e9ecef; cursor: not-allowed;">
                                                    @php
                                                        $statusLaporan =
                                                            $history->status ?? ($history->laporan->status ?? '-');
                                                        $badgeClass = 'bg-secondary text-white';
                                                        if ($statusLaporan === 'menunggu') {
                                                            $badgeClass = 'bg-warning text-white';
                                                        } elseif ($statusLaporan === 'diproses') {
                                                            $badgeClass = 'bg-info text-white';
                                                        } elseif ($statusLaporan === 'selesai') {
                                                            $badgeClass = 'bg-success text-white';
                                                        } elseif ($statusLaporan === 'ditolak') {
                                                            $badgeClass = 'bg-danger text-white';
                                                        }
                                                    @endphp
                                                    <span
                                                        class="badge {{ $badgeClass }} px-2 py-1">{{ ucfirst($statusLaporan) }}</span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Kronologi / Deskripsi</span>
                                                </label>
                                                <textarea rows="4" class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>{{ $history->laporan->deskripsi_laporan ?? '-' }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Lampiran Bukti (Awal Laporan)</span>
                                                </label>
                                                <div>
                                                    @if ($history->laporan->lampiran_file)
                                                        @php
                                                            $ext = strtolower(
                                                                pathinfo(
                                                                    $history->laporan->lampiran_file,
                                                                    PATHINFO_EXTENSION,
                                                                ),
                                                            );
                                                            $lampiranUrl = route('lampiran.laporan', ['filename' => $history->laporan->lampiran_file]);
                                                        @endphp
                                                        @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                                                            <img src="{{ $lampiranUrl }}" alt="Lampiran" style="max-width: 100%; max-height: 300px; border-radius: 5px; border: 1px solid #dee2e6;">
                                                        @elseif(in_array($ext, ['pdf']))
                                                            <a href="{{ $lampiranUrl }}" target="_blank" class="btn btn-sm btn-danger"><i class="fas fa-file fs-4 me-1"></i>Lihat File</a>
                                                        @else
                                                            <a href="{{ $lampiranUrl }}" target="_blank" class="btn btn-sm btn-light-primary">Unduh File</a>
                                                        @endif
                                                    @else
                                                        <span class="text-gray-600 fs-8">-</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div
                                    class="card shadow-sm border border-dashed border-dark rounded-4 mb-0 overflow-hidden">
                                    <div class="card-header py-3 bg-light-primary border-0">
                                        <div class="card-title d-flex align-items-center gap-2 mb-0">
                                            <span class="badge badge-primary p-2">
                                                <i class="ki-duotone ki-user fs-4 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <h6 class="fw-bold fs-6 mb-0 text-primary">Data Pelapor</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4 pb-7">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Privasi Laporan</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->is_anonymous == 'y' ? 'Anonim' : 'Rahasia' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Nama Pelapor</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->nama_pelapor ?? '-' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Email Pelapor</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->is_anonymous == 'y' ? 'Anonymous' : $history->laporan->email_pelapor ?? '-' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>No. Telepon Pelapor</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->no_telp_pelapor ?? '-' }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Tipe Pelapor</span>
                                                </label>
                                                <input type="text"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled
                                                    value="{{ $history->laporan->tipe_pelapor ?? '-' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div
                                    class="card shadow-sm border border-dashed border-dark rounded-4 mb-0 overflow-hidden">
                                    <div class="card-header py-3 bg-light-primary border-0">
                                        <div class="card-title d-flex align-items-center gap-2 mb-0">
                                            <span class="badge badge-primary p-2">
                                                <i class="ki-duotone ki-arrows-circle fs-4 text-white">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                            </span>
                                            <h6 class="fw-bold fs-6 mb-0 text-primary">Update Status & Catatan</h6>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4 pb-8">
                                        <div class="row g-3">
                                            @if ($history->status === 'diproses' || $history->status === 'selesai')
                                                <div class="col-12" id="edit_lampiran_bukti_wrapper">
                                                    <label
                                                        class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                                        <span>Lampiran Bukti Penanganan</span>
                                                    </label>
                                                    @if ($history->lampiran_file)
                                                        <div id="edit_lampiran_bukti_preview"
                                                            class="text-gray-600 fs-8 mb-2">
                                                            @php
                                                                $hext = strtolower(
                                                                    pathinfo(
                                                                        $history->lampiran_file,
                                                                        PATHINFO_EXTENSION,
                                                                    ),
                                                                );
                                                            @endphp
                                                            @if (in_array($hext, ['jpg', 'jpeg', 'png']))
                                                                <img src="{{ asset('uploads/history-laporan/' . $history->lampiran_file) }}"
                                                                    alt="Lampiran"
                                                                    style="max-width: 100%; max-height: 300px; border-radius: 5px; border: 1px solid #dee2e6;">
                                                            @elseif(in_array($hext, ['pdf']))
                                                                <a href="{{ asset('uploads/history-laporan/' . $history->lampiran_file) }}"
                                                                    target="_blank" class="btn btn-sm btn-danger"><i
                                                                        class="fas fa-file fs-4 me-1"></i>Lihat File</a>
                                                            @else
                                                                <a href="{{ asset('uploads/history-laporan/' . $history->lampiran_file) }}"
                                                                    target="_blank"
                                                                    class="btn btn-sm btn-light-primary">Unduh File</a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                    <input type="file" name="lampiran_file" id="edit_lampiran_bukti"
                                                        class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark"
                                                        accept=".jpg,.jpeg,.png,.pdf">
                                                    <small class="text-muted mt-1 d-block">Format: JPG / JPEG / PNG / PDF.
                                                        Maksimal ukuran file: <b>5MB</b>.</small>
                                                    @error('lampiran_file')
                                                        <div class="text-danger mt-1 fs-8">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            @endif

                                            <div class="col-12">
                                                <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                    <span>Catatan Tindak Lanjut</span>
                                                </label>
                                                <textarea name="catatan" id="edit_catatan" rows="4"
                                                    class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark"
                                                    placeholder="Isi catatan tindak lanjut jika ada..." {{ $pengalihanPending ? 'disabled' : '' }}>{{ old('catatan', $history->catatan) }}</textarea>
                                                @error('catatan')
                                                    <div class="text-danger mt-1 fs-8">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="mt-8 d-flex flex-wrap justify-content-end gap-2">
                                            <a href="{{ route('unit.history-laporan.index') }}"
                                                class="btn btn-light btn-sm fs-sm-8 fs-lg-6">
                                                <i class="fas fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            @if ($history->status === 'menunggu')
                                                @if ($pengalihanPending)
                                                    <button type="button" class="btn btn-warning btn-sm fs-sm-8 fs-lg-6" disabled>
                                                        <i class="fas fa-clock me-1"></i> Menunggu Persetujuan Pengalihan Admin
                                                    </button>
                                                @else
                                                    <button type="button"
                                                        class="btn btn-warning btn-sm fs-sm-8 fs-lg-6"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modal_pengalihan_unit">
                                                        <i class="fas fa-exchange-alt me-1"></i> Ajukan Pengalihan Unit
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm fs-sm-8 fs-lg-6 btn-submit-status"
                                                        data-status="ditolak">
                                                        <i class="fas fa-times me-1"></i> Tolak Laporan
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-primary btn-sm fs-sm-8 fs-lg-6 btn-submit-status"
                                                        data-status="diproses">
                                                        <i class="fas fa-spinner me-1"></i> Proses Laporan
                                                    </button>
                                                @endif
                                            @elseif($history->status === 'diproses')
                                                <button type="button"
                                                    class="btn btn-danger btn-sm fs-sm-8 fs-lg-6 btn-submit-status"
                                                    data-status="ditolak">
                                                    <i class="fas fa-times me-1"></i> Tolak Laporan
                                                </button>
                                                <button type="button"
                                                    class="btn btn-success btn-sm fs-sm-8 fs-lg-6 btn-submit-status"
                                                    data-status="selesai">
                                                    <i class="fas fa-check-circle me-1"></i> Selesai
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>

                    @if ($history->status === 'menunggu' && !$pengalihanPending)
                        <div class="modal fade" id="modal_pengalihan_unit" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <form action="{{ route('unit.history-laporan.pengalihan.store', $history->id_history) }}"
                                    method="POST" id="form_pengalihan_unit" novalidate>
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Ajukan Pengalihan Unit</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body px-6 py-5 pb-8" style="max-height: 600px; overflow-y: auto;">
                                            <div class="row g-5">
                                                <div class="col-12">
                                                    <div class="card card-flush shadow-sm border border-gray-300 rounded-4 mb-0">
                                                        <div class="card-header py-3 bg-light-primary border-bottom border-gray-200 rounded-top-4">
                                                            <div class="card-title d-flex align-items-center gap-2 mb-0">
                                                                <span class="badge badge-primary p-2">
                                                                    <i class="ki-duotone ki-tag fs-4 text-white">
                                                                        <span class="path1"></span>
                                                                        <span class="path2"></span>
                                                                    </i>
                                                                </span>
                                                                <h6 class="fw-bold fs-6 mb-0 text-primary">Tujuan Pengalihan</h6>
                                                            </div>
                                                        </div>
                                                        <div class="card-body pt-4 pb-7">
                                                            <div class="row g-3">
                                                                <div class="col-md-4">
                                                                    <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                                                        <span>Unit Tujuan</span>
                                                                    </label>
                                                                    <select name="unit_tujuan_id" id="pengalihan_unit_tujuan_id"
                                                                        class="form-select form-select-sm fs-sm-8 fs-lg-6" required>
                                                                        <option value="">-- Pilih Unit Tujuan --</option>
                                                                        @foreach ($units as $unit)
                                                                            <option value="{{ $unit->id_unit }}"
                                                                                {{ old('unit_tujuan_id') == $unit->id_unit ? 'selected' : '' }}>
                                                                                {{ $unit->nama_unit }}{{ $unit->singkatan ? ' (' . $unit->singkatan . ')' : '' }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                                                        <span>Kategori Tujuan</span>
                                                                    </label>
                                                                    <select name="kategori_tujuan_id" id="pengalihan_kategori_tujuan_id"
                                                                        class="form-select form-select-sm fs-sm-8 fs-lg-6" required disabled>
                                                                        <option value="">-- Pilih Unit Terlebih Dahulu --</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                                                        <span>Sub Kategori Tujuan <span class="text-muted fw-normal ms-1">(Opsional)</span></span>
                                                                    </label>
                                                                    <select name="sub_kategori_tujuan_id" id="pengalihan_sub_kategori_tujuan_id"
                                                                        class="form-select form-select-sm fs-sm-8 fs-lg-6" disabled>
                                                                        <option value="">-- Pilih Kategori Terlebih Dahulu --</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="card card-flush shadow-sm border border-gray-300 rounded-4 mb-0">
                                                        <div class="card-header py-3 bg-light-primary border-bottom border-gray-200 rounded-top-4">
                                                            <div class="card-title d-flex align-items-center gap-2 mb-0">
                                                                <span class="badge badge-primary p-2">
                                                                    <i class="ki-duotone ki-document fs-4 text-white">
                                                                        <span class="path1"></span>
                                                                        <span class="path2"></span>
                                                                    </i>
                                                                </span>
                                                                <h6 class="fw-bold fs-6 mb-0 text-primary">Alasan Pengalihan</h6>
                                                            </div>
                                                        </div>
                                                        <div class="card-body pt-4 pb-7">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                                                        <span>Alasan Pengalihan</span>
                                                                    </label>
                                                                    <textarea name="alasan_pengalihan" id="pengalihan_alasan" rows="4"
                                                                        class="form-control form-control-sm fs-sm-8 fs-lg-6"
                                                                        placeholder="Jelaskan mengapa laporan ini bukan kewenangan unit Anda dan lebih tepat ditangani unit tujuan..."
                                                                        maxlength="1000" required>{{ old('alasan_pengalihan') }}</textarea>
                                                                    <small class="text-muted mt-1 d-block">
                                                                        Pengajuan akan dikirim ke Admin (beserta notifikasi Telegram) dan laporan baru berpindah setelah disetujui Admin.
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal-footer py-4">
                                            <button type="button" class="btn btn-sm btn-secondary fs-sm-8 fs-lg-6" data-bs-dismiss="modal">
                                                <i class="fas fa-times me-1"></i> Batal
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-warning fs-sm-8 fs-lg-6" id="btn_submit_pengalihan">
                                                <span class="indicator-label">
                                                    <i class="fas fa-paper-plane me-1"></i> Kirim Pengajuan
                                                </span>
                                                <span class="indicator-progress" style="display:none;">
                                                    Tunggu sebentar...
                                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @include('layouts.footer')
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('.btn-submit-status').click(function(e) {
                e.preventDefault();
                var status = $(this).data('status');
                var form = $('#form_edit_history');
                var btn = $(this);

                // Validation for Selesai
                if (status === 'selesai') {
                    var fileInput = $('#edit_lampiran_bukti');
                    var hasExistingFile = {!! json_encode(!empty($history->lampiran_file)) !!};

                    if (!hasExistingFile && (!fileInput.length || !fileInput[0].files.length)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Lampiran wajib diisi',
                            text: 'Lampiran file wajib diunggah ketika status diubah menjadi selesai.'
                        });
                        fileInput.addClass('is-invalid');
                        return;
                    }
                }

                // Validation for Ditolak
                if (status === 'ditolak') {
                    var catatanInput = $('#edit_catatan').val().trim();
                    if (!catatanInput) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Catatan wajib diisi',
                            text: 'Catatan tindak lanjut wajib diisi ketika menolak laporan.'
                        });
                        $('#edit_catatan').addClass('is-invalid');
                        return;
                    } else {
                        $('#edit_catatan').removeClass('is-invalid');
                    }
                }

                var confirmText = '';
                if (status === 'ditolak') confirmText = 'Anda akan menolak laporan ini.';
                else if (status === 'diproses') confirmText = 'Anda akan memproses laporan ini.';
                else if (status === 'selesai') confirmText = 'Anda akan menyelesaikan laporan ini.';

                var confirmBtnClass = 'btn-primary';
                if (status === 'ditolak') confirmBtnClass = 'btn-danger';
                else if (status === 'selesai') confirmBtnClass = 'btn-success';

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: confirmText,
                    icon: 'question',
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal',
                    customClass: {
                        confirmButton: 'btn fw-bold ' + confirmBtnClass,
                        cancelButton: 'btn fw-bold btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#form_status').val(status);

                        // Show loading
                        btn.html(
                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
                        );
                        $('.btn-submit-status').prop('disabled', true);

                        form.submit();
                    }
                });
            });

            @if ($message = Session::get('success'))
                Swal.fire({
                    text: @json($message),
                    icon: "success",
                    confirmButtonText: "Ok, got it!",
                    confirmButtonColor: '#004289',
                });
            @endif

            @if ($message = Session::get('failed'))
                Swal.fire({
                    text: @json($message),
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, got it!",
                    customClass: {
                        confirmButton: "btn btn-sm btn-danger"
                    }
                });
            @endif

            @if ($errors->any())
                Swal.fire({
                    text: @json($errors->first()),
                    icon: "error",
                    buttonsStyling: false,
                    confirmButtonText: "Ok, got it!",
                    customClass: {
                        confirmButton: "btn btn-sm btn-danger"
                    }
                });
            @endif

            var modalPengalihan = $('#modal_pengalihan_unit');
            if (modalPengalihan.length) {
                var $unitTujuan = $('#pengalihan_unit_tujuan_id');
                var $kategoriTujuan = $('#pengalihan_kategori_tujuan_id');
                var $subKategoriTujuan = $('#pengalihan_sub_kategori_tujuan_id');

                $unitTujuan.select2({
                    placeholder: '-- Pilih Unit Tujuan --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: modalPengalihan
                });
                $kategoriTujuan.select2({
                    placeholder: '-- Pilih Kategori Tujuan --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: modalPengalihan
                });
                $subKategoriTujuan.select2({
                    placeholder: '-- Pilih Sub Kategori (Opsional) --',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: modalPengalihan
                });

                function resetKategoriPengalihan() {
                    $kategoriTujuan.empty().append('<option value="">-- Pilih Unit Terlebih Dahulu --</option>');
                    $kategoriTujuan.prop('disabled', true).val(null).trigger('change');
                }

                function resetSubKategoriPengalihan() {
                    $subKategoriTujuan.empty().append('<option value="">-- Pilih Kategori Terlebih Dahulu --</option>');
                    $subKategoriTujuan.prop('disabled', true).val(null).trigger('change');
                }

                $unitTujuan.on('change', function() {
                    var unitId = $(this).val();
                    resetKategoriPengalihan();
                    resetSubKategoriPengalihan();

                    if (!unitId) return;

                    $kategoriTujuan.empty().append('<option value="">Memuat kategori...</option>');
                    $.get('{{ route('lapor.categories') }}', { unit_id: unitId }, function(data) {
                        $kategoriTujuan.empty().append('<option value="">-- Pilih Kategori Tujuan --</option>');
                        $.each(data, function(_, item) {
                            $kategoriTujuan.append('<option value="' + item.id + '">' + item.nama + '</option>');
                        });
                        $kategoriTujuan.prop('disabled', false).trigger('change');
                    });
                });

                $kategoriTujuan.on('change', function() {
                    var kategoriId = $(this).val();
                    resetSubKategoriPengalihan();

                    if (!kategoriId) return;

                    $subKategoriTujuan.empty().append('<option value="">Memuat sub kategori...</option>');
                    $.get('{{ route('lapor.subkategoris') }}', { kategori_id: kategoriId }, function(data) {
                        $subKategoriTujuan.empty().append('<option value="">-- Tidak Ada / Opsional --</option>');
                        $.each(data, function(_, item) {
                            $subKategoriTujuan.append('<option value="' + item.id + '">' + item.nama + '</option>');
                        });
                        $subKategoriTujuan.prop('disabled', false).trigger('change');
                    });
                });

                $('#form_pengalihan_unit').on('submit', function(e) {
                    var unitId = $unitTujuan.val();
                    var kategoriId = $kategoriTujuan.val();
                    var alasan = $('#pengalihan_alasan').val().trim();

                    if (!unitId || !kategoriId || !alasan) {
                        e.preventDefault();
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data belum lengkap',
                            text: 'Unit tujuan, kategori tujuan, dan alasan pengalihan wajib diisi.'
                        });
                        return;
                    }

                    var $btn = $('#btn_submit_pengalihan');
                    $btn.prop('disabled', true);
                    $btn.find('.indicator-label').hide();
                    $btn.find('.indicator-progress').show();
                });
            }
        });
    </script>
@endsection
