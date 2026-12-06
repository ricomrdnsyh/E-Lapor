<script>
    $(function() {
        var modalEl = document.getElementById('modal_review_pengalihan');
        var $modal = $(modalEl);
        var $unitSelect = $('#rev_unit_disetujui_id');
        var $katSelect = $('#rev_kategori_disetujui_id');
        var $subSelect = $('#rev_sub_kategori_disetujui_id');

        var currentPengalihanId = null;
        var preload = {
            kategoriId: null,
            subKategoriId: null
        };

        $unitSelect.select2({
            placeholder: '-- Pilih Unit --',
            allowClear: true,
            width: '100%',
            dropdownParent: $modal
        });

        $katSelect.select2({
            placeholder: '-- Pilih Kategori --',
            allowClear: true,
            width: '100%',
            dropdownParent: $modal
        });

        $subSelect.select2({
            placeholder: '-- Tidak Ada / Opsional --',
            allowClear: true,
            width: '100%',
            dropdownParent: $modal
        });

        function resetKategori() {
            $katSelect.empty().append('<option value="">-- Pilih Unit Terlebih Dahulu --</option>');
            $katSelect.prop('disabled', true).val(null).trigger('change');
        }

        function resetSubKategori() {
            $subSelect.empty().append('<option value="">-- Pilih Kategori Terlebih Dahulu --</option>');
            $subSelect.prop('disabled', true).val(null).trigger('change');
        }

        function loadCategories(unitId, selectedKategoriId) {
            resetKategori();
            resetSubKategori();
            if (!unitId) return;

            $katSelect.empty().append('<option value="">Memuat kategori...</option>');
            $.get('{{ route('lapor.categories') }}', { unit_id: unitId }, function(data) {
                $katSelect.empty().append('<option value="">-- Pilih Kategori --</option>');
                $.each(data, function(_, item) {
                    $katSelect.append($('<option>', { value: item.id, text: item.nama }));
                });
                $katSelect.prop('disabled', false);
                if (selectedKategoriId) {
                    $katSelect.val(String(selectedKategoriId)).trigger('change');
                } else {
                    $katSelect.val(null).trigger('change');
                }
            });
        }

        function loadSubCategories(kategoriId, selectedSubId) {
            resetSubKategori();
            if (!kategoriId) return;

            $subSelect.empty().append('<option value="">Memuat sub kategori...</option>');
            $.get('{{ route('lapor.subkategoris') }}', { kategori_id: kategoriId }, function(data) {
                $subSelect.empty().append('<option value="">-- Tidak Ada / Opsional --</option>');
                $.each(data, function(_, item) {
                    $subSelect.append($('<option>', { value: item.id, text: item.nama }));
                });
                $subSelect.prop('disabled', false);
                if (selectedSubId) {
                    $subSelect.val(String(selectedSubId)).trigger('change');
                } else {
                    $subSelect.val(null).trigger('change');
                }
            });
        }

        $unitSelect.on('change', function() {
            var unitId = $(this).val();
            var katId = preload.kategoriId;
            preload.kategoriId = null;
            loadCategories(unitId, katId);
        });

        $katSelect.on('change', function() {
            var katId = $(this).val();
            var subId = preload.subKategoriId;
            preload.subKategoriId = null;
            loadSubCategories(katId, subId);
        });

        function updatePendingBadges(count) {
            var $headerBadge = $('#header_pending_badge');
            var $sidebarBadge = $('#sidebar_pengalihan_badge');
            if (count > 0) {
                $('#header_pending_count').text(count);
                $headerBadge.removeClass('d-none');
                if ($sidebarBadge.length) {
                    $sidebarBadge.text(count).removeClass('d-none');
                }
            } else {
                $headerBadge.addClass('d-none');
                if ($sidebarBadge.length) {
                    $sidebarBadge.addClass('d-none');
                }
            }
        }

        function openReviewModal(id) {
            currentPengalihanId = id;
            preload = { kategoriId: null, subKategoriId: null };
            $('#rev_catatan_admin').val('');

            $.ajax({
                url: '{{ url('/admin/pengalihan-laporan') }}/' + encodeURIComponent(id),
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    var p = res.pengalihan;
                    var lap = p.laporan || {};

                    $('#rev_kode_tiket').val(lap.kode_tiket || '-');
                    $('#rev_tgl_kejadian').val(res.tgl_kejadian_formatted || '-');
                    $('#rev_judul').val(lap.judul_laporan || '-');
                    $('#rev_deskripsi').val(lap.deskripsi_laporan || '-');

                    var lokasiParts = [];
                    if (lap.ruangan && lap.ruangan.lantai && lap.ruangan.lantai.gedung) {
                        lokasiParts.push(lap.ruangan.lantai.gedung.nama_gedung);
                    }
                    if (lap.ruangan && lap.ruangan.lantai) {
                        lokasiParts.push(lap.ruangan.lantai.nama_lantai);
                    }
                    if (lap.ruangan) {
                        lokasiParts.push(lap.ruangan.nama_ruangan);
                    }
                    $('#rev_lokasi').val(lokasiParts.length ? lokasiParts.join(' - ') : '-');

                    var $lampiranPreview = $('#rev_lampiran_preview').empty();
                    if (res.lampiran_url && lap.lampiran_file) {
                        var ext = lap.lampiran_file.split('.').pop().toLowerCase();
                        if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                            var $link = $('<a>', { href: res.lampiran_url, target: '_blank' });
                            $link.append($('<img>', {
                                src: res.lampiran_url,
                                alt: 'Lampiran Bukti Laporan',
                                style: 'max-width: 100%; max-height: 300px; border-radius: 5px; border: 1px solid #dee2e6;'
                            }));
                            $lampiranPreview.append($link);
                        } else if (ext === 'pdf') {
                            $lampiranPreview.append($('<a>', {
                                href: res.lampiran_url,
                                target: '_blank',
                                class: 'btn btn-sm btn-danger'
                            }).html('<i class="fas fa-file-pdf fs-4 me-1"></i>Lihat PDF'));
                        } else {
                            $lampiranPreview.append($('<a>', {
                                href: res.lampiran_url,
                                target: '_blank',
                                class: 'btn btn-sm btn-light-primary',
                                text: 'Unduh Lampiran'
                            }));
                        }
                    } else {
                        $lampiranPreview.text('-');
                    }

                    $('#rev_unit_asal').val(p.unit_asal ? p.unit_asal.nama_unit : '-');
                    $('#rev_kategori_asal').val(p.kategori_asal ? p.kategori_asal.nama_kategori : '-');
                    $('#rev_sub_kategori_asal').val(p.sub_kategori_asal ? p.sub_kategori_asal.nama_sub : '-');

                    var pengajuText = (p.pengaju ? p.pengaju.nama : '-') + ' (' + (res.created_at_formatted || '-') + ')';
                    $('#rev_pengaju').val(pengajuText);
                    $('#rev_unit_tujuan').val(p.unit_tujuan ? p.unit_tujuan.nama_unit : '-');
                    $('#rev_kategori_tujuan').val(p.kategori_tujuan ? p.kategori_tujuan.nama_kategori : '-');
                    $('#rev_sub_kategori_tujuan').val(p.sub_kategori_tujuan ? p.sub_kategori_tujuan.nama_sub : '-');
                    $('#rev_alasan').val(p.alasan_pengalihan || '-');

                    if (p.status === 'pending') {
                        $('#rev_decision_form_wrap').show();
                        $('#rev_decision_readonly_wrap').hide();
                        $('#btn_approve_pengalihan, #btn_reject_pengalihan').show().prop('disabled', false);

                        preload.kategoriId = p.kategori_tujuan_id || null;
                        preload.subKategoriId = p.sub_kategori_tujuan_id || null;
                        $unitSelect.val(p.unit_tujuan_id ? String(p.unit_tujuan_id) : null).trigger('change');
                    } else {
                        $('#rev_decision_form_wrap').hide();
                        $('#rev_decision_readonly_wrap').show();
                        $('#btn_approve_pengalihan, #btn_reject_pengalihan').hide();

                        var badgeClass = p.status === 'disetujui' ? 'bg-success' : 'bg-danger';
                        var badgeLabel = p.status === 'disetujui' ? 'Disetujui' : 'Ditolak';
                        $('#rev_status_badge').html('<span class="badge text-white ' + badgeClass + '">' + badgeLabel + '</span>');
                        $('#rev_pemroses').val(p.pemroses ? p.pemroses.nama : 'Admin');
                        $('#rev_diproses_at').val(res.diproses_at_formatted || '-');
                        $('#rev_catatan_readonly').val(p.catatan_admin || '-');

                        if (p.status === 'disetujui') {
                            var finalText = (p.unit_disetujui ? p.unit_disetujui.nama_unit : '-')
                                + ' — ' + (p.kategori_disetujui ? p.kategori_disetujui.nama_kategori : '-')
                                + (p.sub_kategori_disetujui ? ' / ' + p.sub_kategori_disetujui.nama_sub : '');
                            $('#rev_final_target').val(finalText);
                            $('#rev_final_target_wrap').show();
                        } else {
                            $('#rev_final_target_wrap').hide();
                        }
                    }

                    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                    modal.show();
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal memuat detail pengajuan pengalihan.'
                    });
                }
            });
        }

        $(document).on('click', '.btn-review', function() {
            var id = $(this).data('id');
            if (id) openReviewModal(id);
        });

        $('#btn_approve_pengalihan').on('click', function() {
            if (!currentPengalihanId) return;

            var unitId = $unitSelect.val();
            var kategoriId = $katSelect.val();
            var subKategoriId = $subSelect.val();
            var catatan = $('#rev_catatan_admin').val().trim();

            if (!unitId || !kategoriId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data belum lengkap',
                    text: 'Unit tujuan final dan kategori tujuan final wajib dipilih.'
                });
                return;
            }

            Swal.fire({
                title: 'Setujui pengalihan unit?',
                text: 'Laporan akan dipindahkan ke unit & kategori yang Anda pilih dan unit tujuan akan menerima notifikasi Telegram.',
                icon: 'question',
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: 'Ya, Setujui & Alihkan',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn fw-bold btn-success',
                    cancelButton: 'btn fw-bold btn-secondary'
                }
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $('#btn_approve_pengalihan, #btn_reject_pengalihan').prop('disabled', true);

                $.ajax({
                    url: '{{ url('/admin/pengalihan-laporan') }}/' + encodeURIComponent(currentPengalihanId) + '/approve',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        unit_disetujui_id: unitId,
                        kategori_disetujui_id: kategoriId,
                        sub_kategori_disetujui_id: subKategoriId || '',
                        catatan_admin: catatan
                    },
                    success: function(res) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        if (window.pengalihanTable) window.pengalihanTable.ajax.reload(null, false);
                        if (typeof res.pending_count !== 'undefined') updatePendingBadges(res.pending_count);

                        Swal.fire({
                            icon: 'success',
                            text: res.message || 'Pengalihan berhasil disetujui.',
                            confirmButtonColor: '#004289'
                        });
                    },
                    error: function(xhr) {
                        $('#btn_approve_pengalihan, #btn_reject_pengalihan').prop('disabled', false);
                        var msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Gagal menyetujui pengalihan.';
                        Swal.fire({
                            icon: 'error',
                            text: msg
                        });
                    }
                });
            });
        });

        $('#btn_reject_pengalihan').on('click', function() {
            if (!currentPengalihanId) return;

            var catatan = $('#rev_catatan_admin').val().trim();
            if (!catatan) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Catatan wajib diisi',
                    text: 'Silakan isi catatan alasan penolakan terlebih dahulu.'
                });
                $('#rev_catatan_admin').focus();
                return;
            }

            Swal.fire({
                title: 'Tolak pengajuan pengalihan?',
                text: 'Laporan akan tetap berada di unit asal dan kunci aksi di unit akan dibuka kembali.',
                icon: 'warning',
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal',
                customClass: {
                    confirmButton: 'btn fw-bold btn-danger',
                    cancelButton: 'btn fw-bold btn-secondary'
                }
            }).then(function(result) {
                if (!result.isConfirmed) return;

                $('#btn_approve_pengalihan, #btn_reject_pengalihan').prop('disabled', true);

                $.ajax({
                    url: '{{ url('/admin/pengalihan-laporan') }}/' + encodeURIComponent(currentPengalihanId) + '/reject',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        catatan_admin: catatan
                    },
                    success: function(res) {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                        if (window.pengalihanTable) window.pengalihanTable.ajax.reload(null, false);
                        if (typeof res.pending_count !== 'undefined') updatePendingBadges(res.pending_count);

                        Swal.fire({
                            icon: 'success',
                            text: res.message || 'Pengajuan pengalihan ditolak.',
                            confirmButtonColor: '#004289'
                        });
                    },
                    error: function(xhr) {
                        $('#btn_approve_pengalihan, #btn_reject_pengalihan').prop('disabled', false);
                        var msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Gagal menolak pengalihan.';
                        Swal.fire({
                            icon: 'error',
                            text: msg
                        });
                    }
                });
            });
        });

        // Auto-buka modal jika datang dari link Telegram (?pengalihan=ID)
        var initialPengalihanId = new URLSearchParams(window.location.search).get('pengalihan');
        if (initialPengalihanId) {
            openReviewModal(initialPengalihanId);
        }
    });
</script>
