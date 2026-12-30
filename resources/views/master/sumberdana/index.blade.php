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
                                <div class="col-md-4">
                                    <div class="d-flex flex-wrap">
                                        <div>
                                            <h5 class="card-title">Master Sumber Dana</h5>
                                            <p class="card-title-desc">Data Master Sumber Dana</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    @can('master.sumberdana.store')
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah_sumberdana"><i class="fas fa-pencil-alt"></i> Tambah Sumber Dana</button>
                                    </div>
                                    @endcan
                                </div> 
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_sumberdana">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Nama Sumber Dana</th>
                                                <th class="align-middle fw-bold">Set Input</th>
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

{{-- Tambah --}}
@can('master.sumberdana.store')
    @include('master.sumberdana.modal_tambah')
@endcan

{{-- Ubah --}}
@can('master.sumberdana.update')
    @include('master.sumberdana.modal_ubah')
@endcan

@endsection

@section('scripts')
<script>
    let table_sumberdana;

    $(function(){
        $('#tambah_sumberdana').on('click', function(){
            tambah()
        })

        loadData()
    })

    // Load Data
    loadData = function(){
        if (undefined !== table_sumberdana) {
            table_sumberdana.destroy()
            table_sumberdana.clear().draw();
        }

        table_sumberdana = $('table#table_sumberdana').DataTable({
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
            pageLength: 25,
            ajax: {
                url: "{{ route('master.sumberdana.data') }}",
            },
            drawCallback: function(settings){
                $('table#table_sumberdana tr').on('click', '#cb_setinput', function(e){
                    let data = table_sumberdana.row($(this).parents('tr')).data()
                    check(data.id, 'set_input', $(this).val() == 1 ? 0 : 1)
                })

                $('table#table_sumberdana tr').on('click', '#edit_dokumen', function(e){
                    e.preventDefault();

                    let data = table_sumberdana.row($(this).parents('tr')).data()

                    var url_update = $(this).data('url_1')
                    var url_detail = $(this).data('url_2')

                    ubah(data, url_update, url_detail)
                });

                $('table#table_sumberdana tr').on('click', '#delete_dokumen', function(e){
                    e.preventDefault();

                    let data = table_sumberdana.row($(this).parents('tr')).data()

                    var url = $(this).data('url_1')
                    hapus(data, url)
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
                    width: "80%",
                    class: 'fixed-side',
                    data: 'uraisumberdana',
                    render: function(data, type, row){
                        return row.kodedana + ' - ' + data
                    }
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.set_input
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side text-center',
                    data: 'action'
                },
            ]
        });
        table_sumberdana.on('draw', function() {
            var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

    } 

    // Section Tambah Data
    tambah = function(){
        let form = $('#tambahSumberdanaForm');
        TriggerReset(form)

        $('div#tambahSumberdanaModal').on('show.bs.modal', function(){

            $('div#tambahSumberdanaModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahSumberdanaModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_sumberdana.ajax.reload(null, false)
            $('div#tambahSumberdanaModal').modal('hide')
        })
    }

    ubah = function(data, url_update, url_detail){
        $.ajax({
            url: url_detail,
            success: function(response){
                let form = $('#ubahSumberDanaForm');
                form.attr('action', url_update)
                TriggerReset(form)

                $("#ubah_kodedana").val(response.data.kodedana)
                $("#ubah_uraisumberdana").val(response.data.uraisumberdana)

                $('div#ubahSumberDanaModal').on('show.bs.modal', function(){

                    $('div#ubahSumberDanaModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahSumberDanaModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_sumberdana.ajax.reload(null, false)
                    $('div#ubahSumberDanaModal').modal('hide')
                })
            },
            error: function(err){
                if(err.responseJSON){
                    toastr.error(err.statusText + ' | ' + err.responseJSON.message)
                }else{
                    toastr.error(err.statusText)
                }
            }
        })
    }

    hapus = function(data, url){
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ingin Menghapus data ini",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    data: {
                        _method : "delete"
                    },
                    type: 'POST',
                    success: function(res){
                        if(res.status == 'success'){
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.toast,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else if(res.status == 'error'){
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: res.toast
                            });
                        }

                        table_sumberdana.ajax.reload(null, false);
                    },
                    error: function(err){
                        let message = err.statusText;
                        if(err.responseJSON){
                            message += ' | ' + err.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan!',
                            text: message
                        });
                    }
                })
            }
        })
    }

    check = function (id, field, value) {
        $.ajax({
            type: 'POST',
            url: "{{ route('master.sumberdana.status') }}",
            data: {
                _token: '{{ csrf_token() }}',
                _method: 'PUT',
                value: value,
                field: field,
                id: id
            },
            dataType: 'JSON',
            success: function (data) {
                if (data.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.toast,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else if (data.status == 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.toast,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                table_menus.ajax.reload(false);
            },
            error: function (err) {
                if (err.responseJSON) {
                    Swal.fire({
                        icon: 'error',
                        title: err.statusText,
                        text: err.responseJSON.message,
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: err.statusText,
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            }
        });
    }

</script>
@endsection
