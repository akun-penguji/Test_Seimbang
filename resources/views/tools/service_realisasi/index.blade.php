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
                        <p class="text-muted mb-1 small">Kondisi Saat Ini (Realisasi Belanja)</p>
                        <h2 class="mb-0 fw-bold font-monospace">{{ moneyFormat($belanja->real_keu) }} ({{ persenFormat($belanja->real_keu_pr) }}%)</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="icon-wrapper bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                    <div class="text-end flex-grow-1">
                        <p class="text-muted mb-1 small">Kondisi Saat Ini (Realisasi Pendapatan)</p>
                        <h2 class="mb-0 fw-bold font-monospace">{{ moneyFormat($pendapatan->real_keu) }} ({{ persenFormat($pendapatan->real_keu_pr) }}%)</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Service Realisasi</h5>
									<p class="card-title-desc">Data Service Realisasi</p>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_isb">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold" >No</th>
                                                <th class="align-middle fw-bold">Tahun</th>
                                                <th class="align-middle fw-bold">Nama</th>
                                                <th class="align-middle fw-bold">Status Koneksi</th>
                                                <th class="align-middle fw-bold">Terakhir Tarik Data</th>
                                                <th class="align-middle fw-bold">Status Tarik</th>
                                                <th class="align-middle fw-bold">Total Data Tersedia</th>
                                                <th class="align-middle fw-bold">Status Sinkronisasi</th>
                                                <th class="align-middle fw-bold">Terakhir Sinkronisasi Data</th>
                                                <th class="align-middle fw-bold">Total Data Masuk</th>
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
    let table_isb;

    $(function(){
        loadData()
    })

    loadData = function(){
        if (undefined !== table_isb) {
            table_isb.destroy()
            table_isb.clear().draw();
        }

        table_isb = $('table#table_isb').DataTable({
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
                url: "{{ route('tools.service-realisasi.data') }}"
            },
            rowGroup: {
                dataSrc: ['tipe']
            },
            drawCallback: function(settings){
                $('table#table_isb tr').on('click', '#sinkronisasi', function(e){
                    e.preventDefault();

                    let data = table_isb.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    sync(data, url, $(this))
                });
            },
            columns: [
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.nomor
                    }
                },
                { 
                    width: "5%",
                    data: "tahun",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "30%",
                    data: "name",
                    class: 'fixed-side'
                },
                { 
                    width: "5%",
                    data: "connection",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "10%",
                    data: "last_data_pull",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        if(data){
                            return `<span>${data}</span><br><span class="fst-italic">${row.last_data_pull_human}</span>`
                        }else{
                            return `-`
                        }
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        if(row.run){
                            return `<span class="text-success fw-bold font-monospace">Aktif</span>`;
                        }else{
                            return `<span class="text-danger fw-bold font-monospace">Tidak aktif</span>`;
                        }
                    }
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return `<span class="text-primary fw-bold">${numberFormat(row.total_data_tarik)}</span>`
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
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        if(row.total_data_sync != row.total_data_tarik){
                            return `<span class="text-danger fw-bold">${numberFormat(row.total_data_sync)}</span>`
                        }else{
                            return `<span class="text-success fw-bold">${numberFormat(row.total_data_sync)}</span>`
                        }
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.aksi
                    }
                },
            ]
        });
        table_isb.on('draw', function(){
			$('[data-toggle="tooltip"]').tooltip()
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
                            table_isb.ajax.reload(null, false);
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
</script>

@endsection