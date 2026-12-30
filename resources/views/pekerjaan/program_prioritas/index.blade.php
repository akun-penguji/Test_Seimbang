@extends('layouts.app')

@section('styles')
<style>
    .sticky-search {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: white; /* atau warna sesuai desainmu */
        padding-top: 10px;
        padding-bottom: 10px;
    }
</style>
@endsection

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
                                            <h5 class="card-title">Indikator Prioritas Daerah</h5>
                                            <p class="card-title-desc">Data Indikator Prioritas Daerah</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah"><i class="fas fa-pencil-alt"></i> Tambah</button>
                                    </div>
                                </div> 
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_program_prioritas">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">Aksi</th>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Indikator</th>
                                                <th class="align-middle fw-bold">Program Pendukung</th>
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

@include('pekerjaan.program_prioritas.modal_list')
@include('pekerjaan.program_prioritas.modal_tambah')
@include('pekerjaan.program_prioritas.modal_ubah')
@endsection

@section('scripts')
    <script>
        let table_program_prioritas;

        $(function(){
            $('#tambah').on('click', function(){
                tambah()
            })

            loadData()
        })

        loadData = function(){
            if (undefined !== table_program_prioritas) {
                table_program_prioritas.destroy()
                table_program_prioritas.clear().draw();
            }

            table_program_prioritas = $('table#table_program_prioritas').DataTable({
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
                    url: "{{ route('pekerjaan.program-prioritas.data') }}"
                },
                drawCallback: function(settings){
                    $('table#table_program_prioritas tr').on('click', '#prioritas_trigger', function(e){
                        e.preventDefault();

                        let data = table_program_prioritas.row($(this).parents('tr')).data()
                        var url = $(this).data('url')

                        list_program(data, url)
                    });

                    $('table#table_program_prioritas tr').on('click', '#ubah_trigger', function(e){
                        e.preventDefault();

                        let data = table_program_prioritas.row($(this).parents('tr')).data()

                        var url_update = $(this).data('url')
                        var url_detail = $(this).data('url_2')

                        ubah(data, url_update, url_detail)
                    });

                    $('table#table_program_prioritas tr').on('click', '#hapus_trigger', function(e){
                        e.preventDefault();

                        let data = table_program_prioritas.row($(this).parents('tr')).data()

                        var url = $(this).data('url')
                        hapus(data, url)
                    });
                },
                columns: [
                    { 
                        width: "10%",
                        data: "action",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data
                        }
                    },
                    { 
                        width: "5%",
                        data: "nomor",
                        class: 'fixed-side text-center'
                    },
                    { 
                        width: "40%",
                        data: "uraian",
                        class: 'fixed-side'
                    },
                    {
                        width: '45%',
                        className: 'fixed-side',
                        data: 'skpd_program',
                        render: function(data, type, row, meta) {
                            if (!data || data.length === 0) {
                            return '<em>Tidak ada data</em>';
                            }

                            let html = '<div class="list-group">';

                            data.forEach((skpd, i) => {
                            const collapseId = `skpd-${meta.row}-${i}`;

                            html += `
                                <button 
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse"
                                data-bs-target="#${collapseId}"
                                aria-expanded="false"
                                aria-controls="${collapseId}"
                                >
                                <span class="fw-bold">
                                    ${skpd.kodeskpd ?? '-'} – ${skpd.uraiskpd ?? '-'}
                                </span>
                                <i class="fas fa-chevron-down"></i>
                                </button>

                                <div class="collapse ms-4" id="${collapseId}">
                                <ul class="list-group list-group-flush">`;

                            if (Array.isArray(skpd.program) && skpd.program.length > 0) {
                                skpd.program.forEach(prog => {
                                html += `
                                    <li class="list-group-item py-2">
                                    ${prog.kodeprogram} – ${prog.uraiprogram}
                                    </li>`;
                                });
                            } else {
                                html += `
                                    <li class="list-group-item py-2">
                                    <em>Tidak ada program</em>
                                    </li>`;
                            }

                            html += `
                                </ul>
                                </div>`;
                            });

                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
            table_program_prioritas.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        } 

        list_program = function(data, url){
            $.ajax({
                url: "{{ route('pekerjaan.program-prioritas.list-program') }}",
                data: {
                    id: data.id
                },
                beforeSend: function() {
                    $('#placeholder_list_program').show();
                    $('#section_list_program').hide();
                },
                success: function(res){
                    if (res.status == 'success') {
                        $('#placeholder_list_program').hide();
                        $('#section_list_program').show();

                        let form = $('#listProgramForm');
                        form.attr('action', url)
                        TriggerReset(form)

                        $('div#list_program').jstree("destroy").empty();

                        $('div#list_program').jstree({
                            core: {
                                data: res.data
                            },
                            plugins: ['checkbox', 'search'],
                            search: {
                                show_only_matches: true,
                                show_only_matches_children: true
                            }
                        }).on('ready.jstree after_open.jstree', function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        }).on('loaded.jstree', function() {
                            $(this).jstree('open_all');
                        });

                        // pencarian
                        let to = false;
                        $('#search_list_program').off('keyup').on('keyup', function () {
                            if(to) clearTimeout(to);
                            to = setTimeout(function () {
                                let to = false;
                                $('#search_list_program').off('keyup').on('keyup', function () {
                                    if (to) clearTimeout(to);
                                    to = setTimeout(function () {
                                        let v = $('#search_list_program').val();

                                        const jstree = $('div#list_program').jstree(true);

                                        if (v === '') {
                                            jstree.clear_search(); // reset hasil pencarian
                                        } else {
                                            jstree.search(v); // cari yang cocok
                                        }
                                    }, 250);
                                });
                            }, 250);
                        });

                        $('div#listProgramModal').on('show.bs.modal', function(){

                            $('div#listProgramModal').off('hidden.bs.modal')

                            if ($('body').hasClass('modal-open')){
                                $('div#listProgramModal').on('hidden.bs.modal', function(){
                                    $('body').addClass('modal-open')
                                })
                            }
                        }).modal('show')

                        form.off('xform-submit').on('xform-submit', function(_, data){

                            let program_prioritas = $('div#list_program').jstree(true).get_selected();

                            $.each(program_prioritas, function(_, item){

                                if (2 == item.split('|').length) {

                                    data.append('program_prioritas[]', item);
                                }
                            });
                        });

                        form.off('xform-success').on('xform-success', function(){
                            table_program_prioritas.ajax.reload(null, false)
                            $('div#listProgramModal').modal('hide')
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: res.message || 'Silakan coba lagi.',
                        });

                        $('#placeholder_list_program').show();
                        $('#section_list_program').hide();

                        $('#listProgramModal').modal('hide');
                    }
                    Pace.stop();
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

            $('#listProgramModal').modal('show')
        } 

        tambah = function(){
            let form = $('#tambahProgramPrioritasForm');
            TriggerReset(form)

            $('div#tambahProgramPrioritasModal').on('show.bs.modal', function(){

                $('div#tambahProgramPrioritasModal').off('hidden.bs.modal')

                if ($('body').hasClass('modal-open')){
                    $('div#tambahProgramPrioritasModal').on('hidden.bs.modal', function(){
                        $('body').addClass('modal-open')
                    })
                }
            }).modal('show')

            form.off('xform-success').on('xform-success', function(){
                table_program_prioritas.ajax.reload(null, false)
                $('div#tambahProgramPrioritasModal').modal('hide')
            })
        }

        ubah = function(data, url_update, url_detail){
            $.ajax({
                url: url_detail,
                success: function(response){
                    let form = $('#ubahProgramPrioritasForm');
                    form.attr('action', url_update)
                    TriggerReset(form)

                    $("#ubah_uraian").val(response.data.uraian)

                    $('div#ubahProgramPrioritasModal').on('show.bs.modal', function(){

                        $('div#ubahProgramPrioritasModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#ubahProgramPrioritasModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                    }).modal('show')

                    form.off('xform-success').on('xform-success', function(){
                        table_program_prioritas.ajax.reload(null, false)
                        $('div#ubahProgramPrioritasModal').modal('hide')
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

                            table_program_prioritas.ajax.reload(null, false);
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
