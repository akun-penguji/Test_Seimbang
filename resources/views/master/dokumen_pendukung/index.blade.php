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
                                            <h5 class="card-title">Master Dokumen Pendukung</h5>
                                            <p class="card-title-desc">Data Master Dokumen Pendukung</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    @can('master.dokumen-pendukung.store')
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah_dokumen"><i class="fas fa-pencil-alt"></i> Tambah Dokumen</button>
                                    </div>
                                    @endcan
                                </div> 
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_dokumen">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Nama Dokumen</th>
                                                <th class="align-middle fw-bold">Status</th>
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

{{-- Tambah Pengguna --}}
@can('master.dokumen-pendukung.store')
    @include('master.dokumen_pendukung.modal_tambah')
@endcan

{{-- Ubah Pengguna --}}
@can('master.dokumen-pendukung.update')
    @include('master.dokumen_pendukung.modal_ubah')
@endcan

@endsection

@section('scripts')
<script>
    let table_dokumen;

    $(function(){
        $('#tambah_dokumen').on('click', function(){
            tambah()
        })

        loadData()
    })

    // Load Data
    loadData = function(){
        if (undefined !== table_dokumen) {
            table_dokumen.destroy()
            table_dokumen.clear().draw();
        }

        table_dokumen = $('table#table_dokumen').DataTable({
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
                url: "{{ route('master.dokumen-pendukung.data') }}",
            },
            drawCallback: function(settings){
                $('table#table_dokumen tr').on('click', '#edit_dokumen', function(e){
                    e.preventDefault();

                    let data = table_dokumen.row($(this).parents('tr')).data()

                    var url_update = $(this).data('url_1')
                    var url_detail = $(this).data('url_2')

                    ubah(data, url_update, url_detail)
                });

                $('table#table_dokumen tr').on('click', '#delete_dokumen', function(e){
                    e.preventDefault();

                    let data = table_dokumen.row($(this).parents('tr')).data()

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
                    data: 'nama_dokumen'
                },
                { 
                    width: "5%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.is_aktif
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side text-center',
                    data: 'action'
                },
            ]
        });
        table_dokumen.on('draw', function() {
            var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

    } 

    // Section Tambah Data
    tambah = function(){
        let form = $('#tambahDokumenForm');
        TriggerReset(form)

        $('div#tambahDokumenModal').on('show.bs.modal', function(){

            $('div#tambahDokumenModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahDokumenModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_dokumen.ajax.reload(null, false)
            $('div#tambahDokumenModal').modal('hide')
        })
    }

    ubah = function(data, url_update, url_detail){
        $.ajax({
            url: url_detail,
            success: function(response){
                let form = $('#ubahDokumenForm');
                form.attr('action', url_update)
                TriggerReset(form)

                $("#ubah_nama_dokumen").val(response.data.nama_dokumen)
                if (response.data.is_aktif) {
                    $('input[name="status"][value="aktif"]').prop("checked", true);
                } else {
                    $('input[name="status"][value="non_aktif"]').prop("checked", true);
                }

                $('div#ubahDokumenModal').on('show.bs.modal', function(){

                    $('div#ubahDokumenModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahDokumenModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_dokumen.ajax.reload(null, false)
                    $('div#ubahDokumenModal').modal('hide')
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

                        table_dokumen.ajax.reload(null, false);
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

</script>
@endsection
