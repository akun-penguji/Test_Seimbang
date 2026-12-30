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
                                    <h5 class="card-title">NRP Pengecualian ( Pengecualian Sub Kegiatan )</h5>
									<p class="card-title-desc">Data NRP Pengecualian ( Pengecualian Sub Kegiatan )</p>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_nrb_pengecualian">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">Aksi</th>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Kode Perangkat Daerah</th>
                                                <th class="align-middle fw-bold">Nama Perangkat Daerah</th>
                                                <th class="align-middle fw-bold">Nama Singkat</th>
                                                <th class="align-middle fw-bold">Total Dikecualikan</th>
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

@include('pekerjaan.nrb_pengecualian.modal_kecualikan')
@endsection

@section('scripts')
    <script>
        let table_nrb_pengecualian;

        $(function(){
            loadData()
        })

        loadData = function(){
            if (undefined !== table_nrb_pengecualian) {
                table_nrb_pengecualian.destroy()
                table_nrb_pengecualian.clear().draw();
            }

            table_nrb_pengecualian = $('table#table_nrb_pengecualian').DataTable({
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
                    url: "{{ route('pekerjaan.nrb-pengecualian.data') }}"
                },
                drawCallback: function(settings){
                    $('table#table_nrb_pengecualian tr').on('click', '#kecualikan_trigger', function(e){
                        e.preventDefault();

                        let data = table_nrb_pengecualian.row($(this).parents('tr')).data()
                        var url = $(this).data('url')

                        kecualikan_subkegiatan(data, url)
                    });
                },
                columns: [
                    { 
                        width: "5%",
                        data: "action",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return data
                        }
                    },
                    { 
                        width: "2%",
                        data: "nomor",
                        class: 'fixed-side text-center'
                    },
                    { 
                        width: "13%",
                        data: "kodeskpd",
                        class: 'fixed-side'
                    },
                    { 
                        width: "60%",
                        data: "uraiskpd",
                        class: 'fixed-side'
                    },
                    { 
                        width: "10%",
                        data: "singkat",
                        class: 'fixed-side'
                    },
                    { 
                        width: "10%",
                        data: "total_dikecualikan",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            if(data > 0){
                                return `<span class="fw-bold">${data} / ${row.jumlahsubkegiatan} Sub Kegiatan</span>`
                            }
                            return '-'
                        }
                    },
                ]
            });
            table_nrb_pengecualian.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        } 

        kecualikan_subkegiatan = function(data, url){
            $.ajax({
                url: "{{ route('pekerjaan.nrb-pengecualian.list-pengecualian') }}",
                data: {
                    kodeskpd: data.kodeskpd
                },
                beforeSend: function() {
                    $('#placeholder_kecualikan_kegiatan').show();
                    $('#section_kecualikan_kegiatan').hide();
                },
                success: function(res){
                    if (res.status == 'success') {
                        $('#placeholder_kecualikan_kegiatan').hide();
                        $('#section_kecualikan_kegiatan').show();

                        let form = $('#kecualikanKegiatanForm');
                        form.attr('action', url)
                        TriggerReset(form)

                        $('div#list_subkegiatan_dikecualikan').jstree("destroy").empty();

                        $('div#list_subkegiatan_dikecualikan').jstree({
                            core: {
                                data: res.data
                            },
                            plugins: ['checkbox']
                        }).on('ready.jstree after_open.jstree', function() {
                            $('[data-toggle="tooltip"]').tooltip();
                        }).on('loaded.jstree', function() {
                            $(this).jstree('open_all'); // Membuka semua node setelah data dimuat
                        });


                        $('div#kecualikanKegiatanModal').on('show.bs.modal', function(){

                            $('div#kecualikanKegiatanModal').off('hidden.bs.modal')

                            if ($('body').hasClass('modal-open')){
                                $('div#kecualikanKegiatanModal').on('hidden.bs.modal', function(){
                                    $('body').addClass('modal-open')
                                })
                            }
                        }).modal('show')

                        form.off('xform-submit').on('xform-submit', function(_, data){

                            let subkegiatan_dikecualikan = $('div#list_subkegiatan_dikecualikan').jstree(true).get_selected();

                            $.each(subkegiatan_dikecualikan, function(_, item){

                                if (4 == item.split('|').length) {

                                    data.append('subkegiatan_dikecualikan[]', item);
                                }
                            });
                        });

                        form.off('xform-success').on('xform-success', function(){
                            table_nrb_pengecualian.ajax.reload(null, false)
                            $('div#kecualikanKegiatanModal').modal('hide')
                        })
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal memuat data',
                            text: res.message || 'Silakan coba lagi.',
                        });

                        $('#placeholder_kecualikan_kegiatan').show();
                        $('#section_kecualikan_kegiatan').hide();

                        $('#detailSp2dModal').modal('hide');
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

            $('#kecualikanKegiatanModal').modal('show')
        }

    </script>
@endsection
