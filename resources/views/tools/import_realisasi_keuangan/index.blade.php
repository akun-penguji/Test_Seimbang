@extends('layouts.app')

@section('content') 
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6 col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                    <div class="text-end flex-grow-1">
                        <p class="text-muted mb-1 small">Kondisi Saat Ini (Realisasi Keuangan)</p>
                        <h2 class="mb-0 fw-bold font-monospace">{{ moneyFormat($belanja->real_keu) }} ({{ persenFormat($belanja->real_keu_pr) }}%)</h2>
                    </div>
                </div>
            </div>
        </div>                
        
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex flex-wrap">
                                        <div>
                                            <h5 class="card-title">Realisasi Keuangan</h5>
                                            <p class="card-title-desc">Data Realisasi Keuangan</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-soft-success btn-rounded me-2" id="import_dthrth" style="display: none;"><i class="fas fa-cloud-upload-alt"></i>Import</button>

                                        <button type="button" class="btn btn-soft-primary btn-rounded" id="perbaui_tahapan"><i class="fas fa-sync"></i> Perbarui Tahapan</button>
                                    </div>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_dthrth">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">
                                                    <label>
                                                        <input type="checkbox" class="select-checkbox form-check-input">
                                                        <span class="sr-only">Check All</span>
                                                    </label>
                                                </th>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">ID Histori</th>
                                                <th class="align-middle fw-bold">Tahun</th>
                                                <th class="align-middle fw-bold">Jenis</th>
                                                <th class="align-middle fw-bold">Uraian Versi</th>
                                                <th class="align-middle fw-bold">Urutan</th>
                                                <th class="align-middle fw-bold">Nilai Realisasi</th>
                                                <th class="align-middle fw-bold">Status Sinkronisasi</th>
                                                <th class="align-middle fw-bold">Terakhir Sinkronisasi Data</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="11" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
        </div>
        <!-- end col -->
    </div>
</div> 

@endsection

@section('scripts')

<script>
    let table_dthrth;

    $(function(){
        $('#perbaui_tahapan').on('click', function(){
            perbaui_tahapan($(this))
        })

        loadData()

        $('#table_dthrth').on('change', 'th input[type="checkbox"]', function () {
            var isChecked = $(this).is(':checked');
            $("table#table_dthrth tbody input.dt-checkboxes").prop('checked', isChecked);
            updateTandaPaketSelesai();
        });

        $("table#table_dthrth tbody").on("change", "input.dt-checkboxes", updateTandaPaketSelesai);

        $('#import_dthrth').on('click', function(){
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin import?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Selesai',
                cancelButtonText: 'Batal'
                }).then((result) => {
                if(result.isConfirmed){
                    // Ubah tampilan tombol menjadi loading
                    var $btn = $(this);
                    $btn.prop('disabled', true);
                    $btn.html('<i class="fas fa-spinner fa-spin"></i> Sedang Memproses...');
                    import_masal();
                }
            });
        })
    })

    function updateTandaPaketSelesai() {
        var selectedCount = $("table#table_dthrth tbody input.dt-checkboxes:checked").length;
        $('button#import_dthrth').toggle(selectedCount > 0);
    }

    loadData = function(){
        if (undefined !== table_dthrth) {
            table_dthrth.destroy()
            table_dthrth.clear().draw();
        }

        table_dthrth = $('table#table_dthrth').DataTable({
            responsive: true,
            searching: true,
            autoWidth: false,
            ordering: false,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [5, 10, 25, 50, 100, 250, 500,  -1],
                [5, 10, 25, 50, 100, 250, 500, "All"]
            ],
            pageLength: -1,
            ajax: {
                url: "{{ route('tools.import-realisasi-keuangan.data') }}"
            },
            select: {
                style: 'multi'  // Memungkinkan pemilihan banyak baris
            },
            drawCallback: function(settings){
                $('table#table_dthrth tr').on('click', '#sinkronisasi', function(e){
                    e.preventDefault();

                    let data = table_dthrth.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    sync(data, url, $(this))
                });

                $('table#table_dthrth tr').on('click', '#hapus_data', function(e){
                    e.preventDefault();
                    let id = $(this).data('id');
                    hapus_data(id, $(this));
                });

                $('table#table_dthrth tr').on('click', '#edit_order', function(e){
                    e.preventDefault();
                    let id = $(this).data('id');
                    let order = $(this).data('order');
                    edit_order(id, order, $(this));
                });
            },
            columns: [
                {
                    data: null,
                    width: "5%",
                    checkboxes: {
                        selectRow: true
                    },
                },
                { 
                    width: "3%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.nomor
                    }
                },
                { 
                    width: "4%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.id_history
                    }
                },
                { 
                    width: "4%",
                    data: "tahun",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "4%",
                    data: "jenis_kode",
                    class: 'fixed-side'
                },
                { 
                    width: "25%",
                    data: "versi",
                    class: 'fixed-side'
                },
                { 
                    width: "5%",
                    data: "order",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return data ? data : '-';
                    }
                },
                { 
                    width: "15%",
                    data: "total_realisasi",
                    class: 'fixed-side text-end',
                    render: function(data, type, row){
                        return money(data)
                    }
                },
                { 
                    width: "5%",
                    data: "sync_status",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        if(data){
                            return `<span>${data}</span>`
                        }else{
                            return `-`
                        }
                    }
                },
                { 
                    width: "10%",
                    data: "last_data_sync",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        if(data){
                            return `<span>${data}</span><br><span class="fst-italic">${row.last_sync_human}</span>`
                        }else{
                            return `-`
                        }
                    }
                },
                { 
                    width: "20%",
                    data: "action",
                    class: 'fixed-side text-center',
                    orderable: false,
                    searchable: false
                }
            ]
        });
        table_dthrth.on('draw', function(){
			$('[data-toggle="tooltip"]').tooltip()
		})
    } 

    perbaui_tahapan = function(element){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Perbaui Tahapan?" ,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Perbarui'
        }).then((result) => {
            if (result.isConfirmed) {
                    
                $.ajax({
                    url: "{{ route('tools.import-realisasi-keuangan.perbarui-tahapan') }}",
                    type: 'POST',
                    beforeSend: function(){
                        element.html('<i class="fa fa-spin fa-spinner"></i> Menuat...').attr('disabled', true)
                    },
                    success: function(result){
                        element.html('<i class="fas fa-sync"></i> Perbarui Tahapan').attr('disabled', false);

                        if(result.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: result.message
                            });
                            table_dthrth.ajax.reload(null, false);
                        } else if(result.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: result.message
                            });
                        }
                    },
                    error: function(err){
                        element.html('<i class="fas fa-sync"></i> Perbarui Tahapan').attr('disabled', false);
                        
                        let errorMessage = err.statusText;
                        if(err.responseJSON){
                            errorMessage += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: errorMessage
                        });
                    }

                })
            }
        })
    }

    sync = function(data, url, element){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Sikronisasi Data?" ,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Sinkronisasi'
        }).then((result) => {
            if (result.isConfirmed) {
                    
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        id: data.id
                    },
                    beforeSend: function(){
                        element.html('<i class="fa fa-spin fa-spinner"></i> Menuat...').attr('disabled', true)
                    },
                    success: function(result){
                        $('button.sinkronisasi').html('<i class="fas fa-sync-alt"></i> Sinkronisasi').attr('disabled', false);

                        if(result.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: result.message
                            });
                            table_dthrth.ajax.reload(null, false);
                        } else if(result.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: result.message
                            });
                        }
                    },
                    error: function(err){
                        element.html('<i class="fas fa-sync-alt"></i> Sinkronisasi').attr('disabled', false);
                        
                        let errorMessage = err.statusText;
                        if(err.responseJSON){
                            errorMessage += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: errorMessage
                        });
                    }

                })
            }
        })
    }

    hapus_data = function(id, element){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data yang dihapus tidak akan ditampilkan lagi!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('tools/import-realisasi-keuangan/destroy') }}", 
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    beforeSend: function(){
                        element.html('<i class="fa fa-spin fa-spinner"></i>').attr('disabled', true);
                    },
                    success: function(result){
                        if(result.status == 'success'){
                            Swal.fire('Berhasil!', result.message, 'success');
                            table_dthrth.ajax.reload(null, false);
                        } else {
                            Swal.fire('Gagal!', result.message, 'error');
                            element.html('<i class="fas fa-trash"></i> Hapus').attr('disabled', false);
                        }
                    },
                    error: function(err){
                        element.html('<i class="fas fa-trash"></i> Hapus').attr('disabled', false);
                        Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                    }
                });
            }
        });
    }

    edit_order = function(id, current_order, element){
        Swal.fire({
            title: 'Edit Urutan',
            input: 'number',
            inputValue: current_order,
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            showLoaderOnConfirm: true,
            preConfirm: (order) => {
                return $.ajax({
                    url: "{{ url('tools/import-realisasi-keuangan/update-order') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        order: order
                    }
                }).then(response => {
                    if (response.status !== 'success') {
                        throw new Error(response.message)
                    }
                    return response
                }).catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error.responseJSON ? error.responseJSON.message : error.message}`
                    )
                })
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: result.value.message,
                    icon: 'success'
                });
                table_dthrth.ajax.reload(null, false);
            }
        });
    }

    import_masal = function(){
        // Ambil elemen <tr> terkait checkbox yang tercentang
        var selectedNodes = $("table#table_dthrth tbody input.dt-checkboxes:checked").closest('tr');

        // Kumpulkan data setiap baris, hanya mengambil properti yang diperlukan
        var rowsData = [];
        $(selectedNodes).each(function(index, tr) {
            var rowData = table_dthrth.row(tr).data();
            var item = {
                id: rowData.id
            };
            rowsData.push(item);
        });

        // Mulai tampilan loading
        Pace.start();

        // Lakukan POST data berupa array item data yang sudah dikumpulkan
        $.ajax({
            url: "{{ route('tools.import-realisasi-keuangan.import-dthrth') }}",
            method: 'POST',
            dataType: 'json',
            data: {
                rowsData: rowsData
            },
            success: function(res){
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Realisasi Keuangan telah berhasil diimport!',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Kembalikan tampilan tombol
                $('#import_dthrth').prop('disabled', false);
                $('#import_dthrth').html('<i class="fas fa-cloud-upload-alt"></i>Import');

                if(res.redirect){
                    setTimeout(function(){
                        window.location.href = res.redirect;
                    }, 1500);
                } else {
                    // Reload table jika tidak ada redirect
                    table_dthrth.ajax.reload(null, false);
                }
                // Hentikan loading dan lakukan aksi lanjutan bila perlu
                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });
                
                Pace.stop();

                $('#import_dthrth').prop('disabled', false);
                $('#import_dthrth').html('<i class="fas fa-cloud-upload-alt"></i>Import');
            }
        });
    }
</script>

@endsection