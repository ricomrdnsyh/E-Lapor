<div class="modal fade" id="modal_review_pengalihan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tinjau Pengajuan Pengalihan Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body px-6 py-5 pb-8" style="max-height: 600px; overflow-y: auto;">
                <div class="row g-5">
                    {{-- Detail Laporan --}}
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
                                    <h6 class="fw-bold fs-6 mb-0 text-primary">Detail Laporan</h6>
                                </div>
                            </div>
                            <div class="card-body pt-4 pb-7">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Kode Tiket</span>
                                        </label>
                                        <input type="text" id="rev_kode_tiket"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Tanggal & Waktu Kejadian</span>
                                        </label>
                                        <input type="text" id="rev_tgl_kejadian"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Lokasi Kejadian</span>
                                        </label>
                                        <input type="text" id="rev_lokasi"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Judul Laporan</span>
                                        </label>
                                        <input type="text" id="rev_judul"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Kronologi / Deskripsi</span>
                                        </label>
                                        <textarea id="rev_deskripsi" rows="3" class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled></textarea>
                                    </div>
                                    <div class="col-12" id="rev_lampiran_wrap">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Lampiran Bukti Laporan</span>
                                        </label>
                                        <div id="rev_lampiran_preview" class="text-gray-600 fs-8">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Posisi Asal --}}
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
                                    <h6 class="fw-bold fs-6 mb-0 text-primary">Posisi Laporan Saat Ini (Asal)</h6>
                                </div>
                            </div>
                            <div class="card-body pt-4 pb-7">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Unit Asal</span>
                                        </label>
                                        <input type="text" id="rev_unit_asal"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Kategori Asal</span>
                                        </label>
                                        <input type="text" id="rev_kategori_asal"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Sub Kategori Asal</span>
                                        </label>
                                        <input type="text" id="rev_sub_kategori_asal"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Usulan Pengalihan dari Unit --}}
                    <div class="col-12">
                        <div class="card card-flush shadow-sm border border-gray-300 rounded-4 mb-0">
                            <div class="card-header py-3 bg-light-primary border-bottom border-gray-200 rounded-top-4">
                                <div class="card-title d-flex align-items-center gap-2 mb-0">
                                    <span class="badge badge-primary p-2">
                                        <i class="ki-duotone ki-arrows-circle fs-4 text-white">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </span>
                                    <h6 class="fw-bold fs-6 mb-0 text-primary">Usulan Pengalihan dari Unit</h6>
                                </div>
                            </div>
                            <div class="card-body pt-4 pb-7">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Diajukan Oleh & Waktu</span>
                                        </label>
                                        <input type="text" id="rev_pengaju"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Unit Tujuan Usulan</span>
                                        </label>
                                        <input type="text" id="rev_unit_tujuan"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Kategori Tujuan Usulan</span>
                                        </label>
                                        <input type="text" id="rev_kategori_tujuan"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Sub Kategori Usulan</span>
                                        </label>
                                        <input type="text" id="rev_sub_kategori_tujuan"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Alasan Pengalihan</span>
                                        </label>
                                        <textarea id="rev_alasan" rows="3" class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Keputusan Admin (Pending) --}}
                    <div class="col-12" id="rev_decision_form_wrap">
                        <div class="card card-flush shadow-sm border border-gray-300 rounded-4 mb-0">
                            <div class="card-header py-3 bg-light-primary border-bottom border-gray-200 rounded-top-4">
                                <div class="card-title d-flex align-items-center gap-2 mb-0">
                                    <span class="badge badge-primary p-2">
                                        <i class="ki-duotone ki-check-circle fs-4 text-white">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </span>
                                    <h6 class="fw-bold fs-6 mb-0 text-primary">Keputusan Admin (Unit & Kategori Final)
                                    </h6>
                                </div>
                            </div>
                            <div class="card-body pt-4 pb-7">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label
                                            class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                            <span>Unit Tujuan Final</span>
                                        </label>
                                        <select id="rev_unit_disetujui_id"
                                            class="form-select form-select-sm fs-sm-8 fs-lg-6" required>
                                            <option value="">-- Pilih Unit --</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->id_unit }}">
                                                    {{ $unit->nama_unit }}{{ $unit->singkatan ? ' (' . $unit->singkatan . ')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label
                                            class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1 required">
                                            <span>Kategori Tujuan Final</span>
                                        </label>
                                        <select id="rev_kategori_disetujui_id"
                                            class="form-select form-select-sm fs-sm-8 fs-lg-6" required disabled>
                                            <option value="">-- Pilih Unit Terlebih Dahulu --</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Sub Kategori Final <span
                                                    class="text-muted fw-normal ms-1">(Opsional)</span></span>
                                        </label>
                                        <select id="rev_sub_kategori_disetujui_id"
                                            class="form-select form-select-sm fs-sm-8 fs-lg-6" disabled>
                                            <option value="">-- Pilih Kategori Terlebih Dahulu --</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <small class="text-muted d-block">
                                            Pilihan otomatis diisi sesuai usulan unit dan dapat diubah Admin sebelum
                                            menyetujui jika usulan unit kurang tepat.
                                        </small>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Catatan Admin <span class="text-muted fw-normal ms-1">(Opsional jika
                                                    disetujui, wajib jika ditolak)</span></span>
                                        </label>
                                        <textarea id="rev_catatan_admin" rows="3" class="form-control form-control-sm fs-sm-8 fs-lg-6"
                                            maxlength="1000" placeholder="Tambahkan catatan persetujuan atau alasan penolakan..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Ringkasan Keputusan (Read-only jika sudah diproses) --}}
                    <div class="col-12" id="rev_decision_readonly_wrap" style="display: none;">
                        <div class="card card-flush shadow-sm border border-gray-300 rounded-4 mb-0">
                            <div class="card-header py-3 bg-light-primary border-bottom border-gray-200 rounded-top-4">
                                <div class="card-title d-flex align-items-center gap-2 mb-0">
                                    <span class="badge badge-primary p-2">
                                        <i class="ki-duotone ki-information fs-4 text-white">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </span>
                                    <h6 class="fw-bold fs-6 mb-0 text-primary">Hasil Keputusan Admin</h6>
                                </div>
                            </div>
                            <div class="card-body pt-4 pb-7">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Status Keputusan</span>
                                        </label>
                                        <div id="rev_status_badge"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 d-flex align-items-center"
                                            style="background-color: #e9ecef; cursor: not-allowed; min-height: 34px;">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Diproses Oleh</span>
                                        </label>
                                        <input type="text" id="rev_pemroses"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Waktu Keputusan</span>
                                        </label>
                                        <input type="text" id="rev_diproses_at"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-12" id="rev_final_target_wrap">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Unit / Kategori / Sub Kategori Final</span>
                                        </label>
                                        <input type="text" id="rev_final_target"
                                            class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark" disabled>
                                    </div>
                                    <div class="col-12">
                                        <label class="d-flex align-items-center fs-sm-8 fs-lg-6 fw-bolder mb-1">
                                            <span>Catatan Admin</span>
                                        </label>
                                        <textarea id="rev_catatan_readonly" rows="3" class="form-control form-control-sm fs-sm-8 fs-lg-6 text-dark"
                                            disabled></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-4">
                <button type="button" class="btn btn-sm btn-secondary fs-sm-8 fs-lg-6" data-bs-dismiss="modal">Tutup
                </button>
                <button type="button" class="btn btn-sm btn-danger fs-sm-8 fs-lg-6" id="btn_reject_pengalihan"
                    style="display: none;">
                    <i class="fas fa-times-circle me-1"></i> Tolak Pengajuan
                </button>
                <button type="button" class="btn btn-sm btn-success fs-sm-8 fs-lg-6" id="btn_approve_pengalihan"
                    style="display: none;">
                    <i class="fas fa-check-circle me-1"></i> Setujui & Alihkan
                </button>
            </div>
        </div>
    </div>
</div>
