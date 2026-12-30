@extends('layouts.app')

@section('content') 
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
                            <div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Inaproc Service Bus</h5>
                                    <p class="card-title-desc">
                                        <strong>* Data Inaproc Service Bus akan disinkronisasi otomatis setiap hari kerja ( Senin - Jumat ) pukul 17:00 WIB</strong>
                                    </p>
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
                                                <th class="align-middle fw-bold">Download</th>
                                                <th class="align-middle fw-bold">Status Sinkronisasi</th>
                                                <th class="align-middle fw-bold">Terakhir Sinkronisasi Data</th>
                                                <th class="align-middle fw-bold">Total Data Masuk</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="12" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

<!-- Modal Download -->
<div class="modal fade" id="modalDownload" tabindex="-1" aria-labelledby="modalDownloadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDownloadLabel"><i class="fas fa-download"></i> Download Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="download-list-loading" class="text-center py-3">
                    <i class="fa fa-spin fa-spinner fa-2x"></i>
                    <p class="mt-2">Memuat daftar file...</p>
                </div>
                <div id="download-list-content" style="display:none;">
                    <div class="list-group" id="download-list-items">
                    </div>
                </div>
                <div id="download-list-empty" style="display:none;" class="text-center py-3">
                    <i class="fas fa-inbox fa-2x text-muted"></i>
                    <p class="mt-2 text-muted">Tidak ada file yang tersedia untuk diunduh.</p>
                </div>
            </div>
        </div>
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
                url: "{{ route('tools.tarik-data-isb.data') }}"
            },
            drawCallback: function(settings){
                $('table#table_isb tr').on('click', '#sinkronisasi', function(e){
                    e.preventDefault();

                    let data = table_isb.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    sync(data, url, $(this))
                });

                $('table#table_isb tr').on('click', '.btn-download-list', function(e){
                    e.preventDefault();
                    let name = $(this).data('name');
                    let tahun = $(this).data('tahun');
                    showDownloadModal(name, tahun);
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
                    width: "20%",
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
                        return `<span>${data}</span><br><span class="fst-italic">${row.last_data_pull_human}</span>`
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
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.download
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

    showDownloadModal = function(name, tahun){
        $('#download-list-loading').show();
        $('#download-list-content').hide();
        $('#download-list-empty').hide();
        $('#download-list-items').html('');
        $('#modalDownloadLabel').html('<i class="fas fa-download"></i> Download - ' + name);

        var modal = new bootstrap.Modal(document.getElementById('modalDownload'));
        modal.show();

        $.ajax({
            url: "{{ route('tools.tarik-data-isb.download-list') }}",
            type: 'GET',
            data: { name: name, tahun: tahun },
            success: function(result){
                $('#download-list-loading').hide();

                if(result.length === 0){
                    $('#download-list-empty').show();
                    return;
                }

                let html = '';
                result.forEach(function(item){
                    let badge = item.is_parent 
                        ? '<span class="badge bg-primary me-2">Utama</span>' 
                        : '<span class="badge bg-info me-2">Child</span>';
                    
                    let totalBadge = `<span class="badge bg-secondary">${numberFormat(item.total_data)} data</span>`;

                    let actions = '';
                    if(item.file_exists && item.download_url){
                        actions += `<a href="${item.download_url}" data-filename="${item.name}.json" class="btn btn-outline-primary btn-download-file" title="Download JSON"><i class="fas fa-file-code"></i> JSON</a>`;
                    }
                    if(item.file_exists && item.excel_url){
                        actions += `<a href="${item.excel_url}" data-filename="${item.name}.xlsx" class="btn btn-outline-success btn-download-file" title="Download Excel"><i class="fas fa-file-excel"></i> Excel</a>`;
                    }
                    if(item.api_url){
                        actions += `<a href="${item.api_url}" target="_blank" class="btn btn-outline-info" title="Buka API Data"><i class="fas fa-link"></i> API</a>`;
                    }

                    if(actions === '' && !item.file_exists){
                        actions = `<span class="badge bg-danger">File tidak tersedia</span>`;
                    } else {
                        actions = `<div class="btn-group btn-group-sm shadow-sm" role="group">${actions}</div>`;
                    }

                    html += `<div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                ${badge}
                                <span class="fw-semibold">${item.name}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                ${totalBadge}
                                <div class="ms-3 ps-3 border-start">
                                    ${actions}
                                </div>
                            </div>
                        </div>`;
                });

                $('#download-list-items').html(html);
                $('#download-list-content').show();
            },
            error: function(err){
                $('#download-list-loading').hide();
                $('#download-list-empty').show();
            }
        });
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

    $('body').on('click', '.btn-download-file', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        let filename = $(this).data('filename') || 'download';
        let isExcel = filename.endsWith('.xlsx');
        
        Swal.fire({
            title: 'Mempersiapkan File...',
            text: isExcel ? 'Sedang men-generate file Excel, mohon tunggu sebentar...' : 'Sedang mengunduh file JSON...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengunduh file. Kemungkinan data tidak tersedia atau terjadi kesalahan server.');
                }
                return response.blob();
            })
            .then(blob => {
                let downloadUrl = window.URL.createObjectURL(blob);
                let a = document.createElement('a');
                a.style.display = 'none';
                a.href = downloadUrl;
                a.download = filename; 
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(downloadUrl);
                
                Swal.close();
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message
                });
            });
    });
</script>

@endsection