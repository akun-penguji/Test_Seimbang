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
                                            <h5 class="card-title">Managemen Tagging</h5>
                                            <p class="card-title-desc">Data Managemen Tagging</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambahTags"><i class="fas fa-pencil-alt"></i> Tambah Tagging</button>
                                    </div>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_tag">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Nama Tagging</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="3" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@include('master.tagging.modal_tambah')
@include('master.tagging.modal_ubah')

@endsection

@section('scripts')
<script>
    let table_tag;

    $(function(){
        $('#tambahTags').on('click', function(){
            tambahTags()
        })

        loadData()
    })

    loadData = function(){
        if (undefined !== table_tag) {
            table_tag.destroy()
            table_tag.clear().draw();
        }

        table_tag = $('table#table_tag').DataTable({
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
            pageLength: 10,
            ajax: {
                url: "{{ route('master.tagging.data') }}"
            },
            drawCallback: function(settings){
                $('table#table_tag tr').on('click', '#ubah_tag', function(e){
                    e.preventDefault();

                    let data = table_tag.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    ubah(data, url)
                });

                $('table#table_tag tr').on('click', '#hapus_tag', function(e){
                    e.preventDefault();

                    let data = table_tag.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    hapus(data, url)
                });
            },
            rowGroup: {
                dataSrc: ['group']
            },
            columns: [
                { 
                    width: "5%",
                    data: "nomor",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "85%",
                    data: "uraian",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return "#" + data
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
        table_tag.on('draw', function(){
            $('[data-toggle="tooltip"]').tooltip()
        })
    } 

    tambahTags = function(){
        let form = $('#tambahTaggingForm');
        TriggerReset(form)

        $('select#add_group').select2({
            dropdownParent: $('div#content_tambahTagging'),
            placeholder: 'Pilih Group',
            allowClear: true,
            tags: true,
            ajax: {
                url: "{{ route('master.tagging.group') }}", 
                dataType: 'json', 
                delay: 250, 
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: ''
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data.data, function(item) {
                            return {
                                id: item.id,
                                text: item.text
                            };
                        })
                    };
                },
                cache: true
            },
            templateResult: function(item) {
                if (item.loading) return item.text;

                return item.text;
            },
            templateSelection: function(item) {
                return item.text;
            },
        }).val(null).trigger('change');

        $('div#tambahTaggingModal').on('show.bs.modal', function(){

            $('div#tambahTaggingModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahTaggingModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_tag.ajax.reload(null, false)
            $('div#tambahTaggingModal').modal('hide')
        })
    }

    ubah = function(data, url){
        $.ajax({
            url: "{{ route('master.tagging.detail') }}",
            data: {
                id: data.id
            },
            success: function(response){
                let form = $('#ubahTaggingForm');
                form.attr('action', url)
                TriggerReset(form)

                $('select#ubah_group').select2({
                    dropdownParent: $('div#content_ubahTagging'),
                    placeholder: 'Pilih Group',
                    allowClear: true,
                    tags: true,
                    ajax: {
                        url: "{{ route('master.tagging.group') }}", 
                        dataType: 'json', 
                        delay: 250, 
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: ''
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: $.map(data.data, function(item) {
                                    return {
                                        id: item.id,
                                        text: item.text
                                    };
                                })
                            };
                        },
                        cache: true
                    },
                    templateResult: function(item) {
                        if (item.loading) return item.text;

                        return item.text;
                    },
                    templateSelection: function(item) {
                        return item.text;
                    },
                }).val(null).trigger('change');

                var option_tag = new Option(response.data.group, response.data.group, true, true);
                $('select#ubah_group').append(option_tag).trigger('change');

                $('#ubah_tagging').val(response.data.uraian)

                $('div#ubahTaggingModal').on('show.bs.modal', function(){

                    $('div#ubahTaggingModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahTaggingModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_tag.ajax.reload(null, false)
                    $('div#ubahTaggingModal').modal('hide')
                })
            },
            error: function(err) {
                if (err.responseJSON) {
                    Swal.fire({
                        icon: 'error',
                        title: err.statusText,
                        text: err.responseJSON.message
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: err.statusText
                    });
                }
            }
        })
    }

    hapus = function(data, url) {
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
                        _method: "delete"
                    },
                    type: 'POST',
                    success: function(res) {
                        if (res.status == 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message, // Pesan dari server
                                icon: 'success',
                                timer: 2000,
                                confirmButtonText: 'OK'
                            });
                        } else if (res.status == 'error') {
                            Swal.fire({
                                title: 'Gagal!',
                                text: res.message, // Pesan dari server
                                icon: 'error',
                                timer: 3000,
                                confirmButtonText: 'OK'
                            });
                        }

                        // Reload data tabel
                        table_tag.ajax.reload(null, false);
                    },
                    error: function(err) {
                        let errorMessage = err.statusText;
                        if (err.responseJSON) {
                            errorMessage += ' | ' + err.responseJSON.message;
                        }

                        Swal.fire({
                            title: 'Terjadi Kesalahan!',
                            text: errorMessage,
                            icon: 'error',
                            timer: 3000,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
</script>
@endsection
