<script>
    $(function() {
        var urlParams = new URLSearchParams(window.location.search);
        var statusParam = urlParams.get('status');
        if (statusParam) {
            $('#filter_status').val(statusParam).trigger('change.select2');
        }

        $.fn.dataTable.ext.errMode = 'none';
        $('#pengalihan_table').on('error.dt', function(e, settings, techNote, message) {
            console.log('An error has been reported by DataTables: ', message);
        });

        window.pengalihanTable = $('#pengalihan_table').DataTable({
            processing: false,
            serverSide: true,
            responsive: {
                details: {
                    type: 'column',
                    target: 0
                }
            },
            ajax: {
                url: '{{ route('admin.pengalihan-laporan.data', [], false) }}',
                data: function(d) {
                    d.status = $('#filter_status').val();
                    d.unit_asal_id = $('#filter_unit_asal').val();
                    d.unit_tujuan_id = $('#filter_unit_tujuan').val();
                    d.start_date = $('#filter_start_date').val();
                    d.end_date = $('#filter_end_date').val();
                }
            },
            order: [],
            columnDefs: [{
                    targets: 0,
                    className: 'dt-control',
                    orderable: false,
                    searchable: false
                },
                {
                    targets: 1,
                    orderable: false,
                    searchable: false
                },
                {
                    targets: [5, 6, 7, 9],
                    orderable: false
                }
            ],
            columns: [{
                    data: null,
                    defaultContent: ''
                },
                {
                    data: 'action',
                    name: 'action'
                },
                {
                    data: 'kode_tiket',
                    name: 'kode_tiket'
                },
                {
                    data: 'tgl_pengajuan',
                    name: 'created_at'
                },
                {
                    data: 'judul_laporan',
                    name: 'judul_laporan'
                },
                {
                    data: 'asal',
                    name: 'asal'
                },
                {
                    data: 'usulan',
                    name: 'usulan'
                },
                {
                    data: 'pengaju_alasan',
                    name: 'alasan_pengalihan'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'keputusan',
                    name: 'keputusan'
                }
            ],
            searchHighlight: true,
            lengthMenu: [
                [10, 15, 20, 25],
                [10, 15, 20, 25]
            ],
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'colvis',
                    collectionLayout: 'fixed columns',
                    collectionTitle: 'Pengaturan Kolom',
                    className: 'btn btn-sm btn-primary mt-2 rounded-2',
                    columns: ':not(.noVis)'
                },
                {
                    extend: 'csv',
                    titleAttr: 'Csv',
                    title: 'Data Pengajuan Pengalihan Unit',
                    action: newexportaction,
                    className: 'btn btn-sm btn-primary mt-2 rounded-2'
                },
                {
                    extend: 'excel',
                    titleAttr: 'Excel',
                    title: 'Data Pengajuan Pengalihan Unit',
                    action: newexportaction,
                    className: 'btn btn-sm btn-primary mt-2 rounded-2'
                }
            ],
        });

        if (typeof flatpickr !== 'undefined') {
            flatpickr('#filter_start_date', {
                dateFormat: "Y-m-d",
                allowInput: true
            });
            flatpickr('#filter_end_date', {
                dateFormat: "Y-m-d",
                allowInput: true
            });
        }

        $('#filter_status, #filter_unit_asal, #filter_unit_tujuan, #filter_start_date, #filter_end_date').on('change', function() {
            window.pengalihanTable.ajax.reload();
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
    });
</script>
