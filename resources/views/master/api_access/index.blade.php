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
                                            <h5 class="card-title">Managemen API Access</h5>
                                            <p class="card-title-desc">Data Kredensial Akses API Client</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        @can('master.api_access.store')
                                        <button type="button" class="btn btn-success btn-rounded" id="tambahData"><i class="fas fa-plus"></i> Tambah Kredensial</button>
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
                                                <th class="align-middle fw-bold">Nama Client</th>
                                                <th class="align-middle fw-bold">Access Key</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="4" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@can('master.api_access.store')
    @include('master.api_access.modal_tambah')
@endcan

@can('master.api_access.update')
    @include('master.api_access.modal_ubah')
@endcan

@can('master.api_access.detail')
    @include('master.api_access.modal_detail')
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
                url: "{{ route('master.api-access.data') }}"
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
                    width: "40%",
                    data: "name",
                    class: 'fixed-side'
                },
                { 
                    width: "40%",
                    data: "access_key",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return `<code class="text-primary">${data}</code>`;
                    }
                },
                { 
                    width: "15%",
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
            url: "{{ route('master.api-access.detail') }}",
            data: { id: data.id },
            success: function(response){
                let form = $('#ubahDataForm');
                form.attr('action', url)
                TriggerReset(form)

                $('#ubah_name').val(response.data.name)
                // We keep access_key and secret_key empty in update form unless user wants to change them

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
            url: "{{ route('master.api-access.detail') }}",
            data: { id: data.id },
            success: function(response){
                $('#detail_name').text(response.data.name)
                $('#detail_access_key').text(response.data.access_key)
                $('#detail_secret_key').text(response.data.secret_key)
                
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
            text: "Ingin menghapus kredensial " + data.name + "?",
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
