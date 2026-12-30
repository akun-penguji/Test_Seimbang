@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap">
                                        <div>
                                            <h5 class="card-title">Managemen API Registry</h5>
                                            <p class="card-title-desc">Data Registrasi Modul & Konfigurasi Endpoint API</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        @can('master.api-registry.store')
                                        <button type="button" class="btn btn-success btn-rounded" id="tambahData"><i class="fas fa-plus"></i> Tambah Modul</button>
                                        @endcan
                                    </div>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_data">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Nama Modul</th>
                                                <th class="align-middle fw-bold">Inisial / Slug</th>
                                                <th class="align-middle fw-bold">Deskripsi</th>
                                                <th class="align-middle fw-bold">Disk & Path</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="6" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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
    </div>
</div> 

@can('master.api-registry.store')
    @include('master.api_registry.modal_tambah')
@endcan

@can('master.api-registry.update')
    @include('master.api_registry.modal_ubah')
@endcan

@can('master.api-registry.detail')
    @include('master.api_registry.modal_detail')
@endcan

@endsection

@section('scripts')
<script>
    let table_data;

    $(function(){
        $('#tambahData').on('click', function(){
            tambahData()
        })

        loadData()
    })

    loadData = function(){
        if (undefined !== table_data) {
            table_data.destroy()
            table_data.clear().draw();
        }

        table_data = $('table#table_data').DataTable({
            responsive: true,
            searching: true,
            autoWidth: false,
            ordering: false,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            pageLength: 10,
            ajax: {
                url: "{{ route('master.api-registry.data') }}"
            },
            drawCallback: function(settings){
                $('table#table_data tr').on('click', '#ubah_data', function(e){
                    e.preventDefault();
                    let data = table_data.row($(this).parents('tr')).data()
                    var url = $(this).data('url')
                    ubah(data, url)
                });

                $('table#table_data tr').on('click', '#hapus_data', function(e){
                    e.preventDefault();
                    let data = table_data.row($(this).parents('tr')).data()
                    var url = $(this).data('url')
                    hapus(data, url)
                });
                
                $('table#table_data tr').on('click', '#detail_data', function(e){
                    e.preventDefault();
                    let data = table_data.row($(this).parents('tr')).data()
                    detail(data)
                });
            },
            columns: [
                { 
                    width: "5%",
                    data: "nomor",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "20%",
                    data: "module_name",
                    class: 'fixed-side fw-bold'
                },
                { 
                    width: "15%",
                    data: "module_initial",
                    class: 'fixed-side',
                    render: function(data){ return `<code>${data}</code>`; }
                },
                { 
                    width: "25%",
                    data: "module_description",
                    class: 'fixed-side'
                },
                { 
                    width: "25%",
                    data: "disk",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        let disk = row.disk ? row.disk : '-';
                        let path = row.path ? row.path : '-';
                        return `Disk: <b>${disk}</b><br>Path: <small>${path}</small>`;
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
        table_data.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip()
        })
    } 

    tambahData = function(){
        let form = $('#tambahDataForm');
        TriggerReset(form)

        $('div#tambahDataModal').on('show.bs.modal', function(){
            $('div#tambahDataModal').off('hidden.bs.modal')
            if ($('body').hasClass('modal-open')){
                $('div#tambahDataModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_data.ajax.reload(null, false)
            $('div#tambahDataModal').modal('hide')
        })
    }

    ubah = function(data, url){
        $.ajax({
            url: "{{ route('master.api-registry.detail') }}",
            data: { id: data.id },
            success: function(response){
                let form = $('#ubahDataForm');
                form.attr('action', url)
                TriggerReset(form)

                $('#ubah_module_name').val(response.data.module_name)
                $('#ubah_module_initial').val(response.data.module_initial)
                $('#ubah_module_description').val(response.data.module_description)
                $('#ubah_disk').val(response.data.disk)
                $('#ubah_path').val(response.data.path)
                
                if(response.data.validations && typeof response.data.validations === 'object') {
                    $('#ubah_validations').val(JSON.stringify(response.data.validations, null, 4))
                } else if(response.data.validations) {
                    $('#ubah_validations').val(response.data.validations)
                }

                $('div#ubahDataModal').on('show.bs.modal', function(){
                    $('div#ubahDataModal').off('hidden.bs.modal')
                    if ($('body').hasClass('modal-open')){
                        $('div#ubahDataModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_data.ajax.reload(null, false)
                    $('div#ubahDataModal').modal('hide')
                })
            },
            error: function(err) {
                if (err.responseJSON) {
                    Swal.fire({ icon: 'error', title: err.statusText, text: err.responseJSON.message });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: err.statusText });
                }
            }
        })
    }
    
    detail = function(data){
        $.ajax({
            url: "{{ route('master.api-registry.detail') }}",
            data: { id: data.id },
            success: function(response){
                $('#detail_module_name').text(response.data.module_name)
                $('#detail_module_initial').text(response.data.module_initial)
                $('#detail_module_description').text(response.data.module_description || '-')
                $('#detail_disk').text(response.data.disk || '-')
                $('#detail_path').text(response.data.path || '-')
                
                let valText = '-';
                if(response.data.validations) {
                    valText = typeof response.data.validations === 'object' ? JSON.stringify(response.data.validations, null, 4) : response.data.validations;
                }
                $('#detail_validations').text(valText);
                
                $('div#detailDataModal').modal('show')
            },
            error: function(err) {
                if (err.responseJSON) {
                    Swal.fire({ icon: 'error', title: err.statusText, text: err.responseJSON.message });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: err.statusText });
                }
            }
        })
    }

    hapus = function(data, url) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin menghapus modul " + data.module_name + "?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    data: { _method: "delete" },
                    type: 'POST',
                    success: function(res) {
                        if (res.status == 'success') {
                            Swal.fire({ title: 'Berhasil!', text: res.message, icon: 'success', timer: 2000, confirmButtonText: 'OK' });
                        } else {
                            Swal.fire({ title: 'Gagal!', text: res.message, icon: 'error', timer: 3000, confirmButtonText: 'OK' });
                        }
                        table_data.ajax.reload(null, false);
                    },
                    error: function(err) {
                        let errorMessage = err.statusText;
                        if (err.responseJSON) errorMessage += ' | ' + err.responseJSON.message;
                        Swal.fire({ title: 'Terjadi Kesalahan!', text: errorMessage, icon: 'error', timer: 3000, confirmButtonText: 'OK' });
                    }
                });
            }
        });
    }
</script>
@endsection
