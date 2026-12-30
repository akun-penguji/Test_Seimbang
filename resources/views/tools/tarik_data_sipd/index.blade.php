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
                        <p class="text-muted mb-1 small">Kondisi Saat Ini (Anggaran Belanja)</p>
                        <h2 class="mb-0 fw-bold font-monospace">{{ moneyFormat($belanja->pagu_p ?? 0) }}</h2>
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
                        <p class="text-muted mb-1 small">Kondisi Saat Ini (Anggaran Pendapatan)</p>
                        <h2 class="mb-0 fw-bold font-monospace">{{ moneyFormat($pendapatan->pagu_p ?? 0) }}</h2>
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
                                            <h5 class="card-title">Service Anggaran</h5>
                                            <p class="card-title-desc">Data Service Anggaran</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-soft-primary btn-rounded" id="perbaui_tahapan"><i class="fas fa-sync"></i> Perbarui Tahapan</button>
                                    </div>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_tahapan_anggaran">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">ID Histori</th>
                                                <th class="align-middle fw-bold">Tahun</th>
                                                <th class="align-middle fw-bold">Jenis</th>
                                                <th class="align-middle fw-bold">Uraian Versi</th>
                                                <th class="align-middle fw-bold">Tahapan</th>
                                                <th class="align-middle fw-bold">Total Pagu</th>
                                                <th class="align-middle fw-bold">Status Sinkronisasi</th>
                                                <th class="align-middle fw-bold">Terakhir Sinkronisasi Data</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="10" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
    let table_tahapan_anggaran;

    $(function(){
        $('#perbaui_tahapan').on('click', function(){
            perbaui_tahapan($(this))
        })

        loadData()
    })

    loadData = function(){
        if (undefined !== table_tahapan_anggaran) {
            table_tahapan_anggaran.destroy()
            table_tahapan_anggaran.clear().draw();
        }

        table_tahapan_anggaran = $('table#table_tahapan_anggaran').DataTable({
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
                url: "{{ route('tools.service-anggaran.data') }}"
            },
            rowGroup: {
                dataSrc: ['jenis_akun']
            },
            drawCallback: function(settings){
                $('table#table_tahapan_anggaran tr').on('click', '#sinkronisasi', function(e){
                    e.preventDefault();

                    let data = table_tahapan_anggaran.row($(this).parents('tr')).data()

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
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.id_history
                    }
                },
                { 
                    width: "5%",
                    data: "tahun",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "5%",
                    data: "jenis_akun",
                    class: 'fixed-side'
                },
                { 
                    width: "25%",
                    data: "versi",
                    class: 'fixed-side'
                },
                { 
                    width: "15%",
                    data: "tahapan",
                    class: 'fixed-side'
                },
                { 
                    width: "15%",
                    data: "total_pagu",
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
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.action
                    }
                }
            ]
        });
        table_tahapan_anggaran.on('draw', function(){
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
                    url: "{{ route('tools.service-anggaran.perbarui-tahapan') }}",
                    type: 'POST',
                    beforeSend: function(){
                        element.html('<i class="fa fa-spin fa-spinner"></i> Menuat...').attr('disabled', true)
                    },
                    success: function(result){
                        $('perbaui_tahapan').html('<i class="fas fa-sync"></i> Perbarui Tahapan').attr('disabled', false);

                        if(result.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: result.message
                            });
                            table_tahapan_anggaran.ajax.reload(null, false);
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
                            table_tahapan_anggaran.ajax.reload(null, false);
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