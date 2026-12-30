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
                                    <h5 class="card-title">Managemen Perangkat Daerah</h5>
									<p class="card-title-desc">Data Managemen Perangkat Daerah</p>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_perangkat_daerah">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Kode Perangkat Daerah</th>
                                                <th class="align-middle fw-bold">Kode Satker Sirup</th>
                                                <th class="align-middle fw-bold">Asisten</th>
                                                <th class="align-middle fw-bold">Nama Perangkat Daerah</th>
                                                <th class="align-middle fw-bold">Nama Singkat</th>
                                                <th class="align-middle fw-bold">Nama Kepala Dinas</th>
                                                <th class="align-middle fw-bold">Jabatan Kepala Dinas</th>
                                                <th class="align-middle fw-bold">Pangkat Kepala Dinas</th>
                                                <th class="align-middle fw-bold">SP2D Manual</th>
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
    </div>
</div> 

@can('master.skpd.update')
    @include('master.skpd.modal_ubah')
@endcan

@can('master.skpd.detail')
    @include('master.skpd.modal_detail')
@endcan

@endsection

@section('scripts')
    <script>
        let table_perangkat_daerah;

        $(function(){
            loadData()
        })

        loadData = function(){
            if (undefined !== table_perangkat_daerah) {
                table_perangkat_daerah.destroy()
                table_perangkat_daerah.clear().draw();
            }

            table_perangkat_daerah = $('table#table_perangkat_daerah').DataTable({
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
                    url: "{{ route('master.skpd.data') }}"
                },
                drawCallback: function(settings){
                    $('table#table_perangkat_daerah tr').on('click', '#ubah_skpd', function(e){
                        e.preventDefault();

                        let data = table_perangkat_daerah.row($(this).parents('tr')).data()

                        var url = $(this).data('url')
                        ubah(data, url)
                    });
                    
                    $('table#table_perangkat_daerah tr').on('click', '#detail_skpd', function(e){
                        e.preventDefault();

                        let data = table_perangkat_daerah.row($(this).parents('tr')).data()

                        detail(data)
                    });

                    $('table#table_perangkat_daerah .sp2d-manual-toggle').on('change', function() {
                        let url = $(this).data('url');
                        let isChecked = $(this).is(':checked') ? 1 : 0;
                        
                        $.ajax({
                            url: url,
                            type: 'PUT',
                            data: {
                                _token: '{{ csrf_token() }}',
                                sp2d_manual: isChecked
                            },
                            success: function(response) {
                                if(response.status === 'success'){
                                    toastr.success(response.message);
                                }else{
                                    toastr.error(response.message);
                                    table_perangkat_daerah.ajax.reload(null, false);
                                }
                            },
                            error: function() {
                                toastr.error('Terjadi kesalahan');
                                table_perangkat_daerah.ajax.reload(null, false);
                            }
                        });
                    });
                },
                columns: [
                    { 
                        width: "3%",
                        data: "nomor",
                        class: 'fixed-side text-center'
                    },
                    { 
                        width: "10%",
                        data: "kodeskpd",
                        class: 'fixed-side'
                    },
                    { 
                        width: "9%",
                        data: "satker_sirup",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return data.kode_satker ?? '-'
                        }
                    },
                    { 
                        width: "9%",
                        data: "k_asisten_urai",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return data ?? '-'
                        }
                    },
                    { 
                        width: "18%",
                        data: "uraiskpd",
                        class: 'fixed-side'
                    },
                    { 
                        width: "8%",
                        data: "singkat",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return data ?? '-'
                        }
                    },
                    { 
                        width: "12%",
                        data: "singkat",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return `
                                <span>${row.kepala.nama ?? '-'}</span>
                                <br><span>NIP ${row.kepala.nip ?? '-'}</span>
                            `
                        }
                    },
                    { 
                        width: "11%",
                        data: "singkat",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return `
                                <span>${row.kepala.jabatan ?? '-'}</span>
                            `
                        }
                    },
                    { 
                        width: "10%",
                        data: "singkat",
                        class: 'fixed-side',
                        render: function(data, type, row){
                            return `
                                <span>${row.kepala.pangkat ?? '-'}</span>
                            `
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.sp2d_manual_toggle
                        }
                    },
                    { 
                        width: "5%",
                        class: 'fixed-side text-center',
                        render: function(data, type, row){
                            return row.action
                        }
                    }
                ]
            });
            table_perangkat_daerah.on('draw', function(){
                $('[data-toggle="tooltip"]').tooltip()
            })
        } 

        ubah = function(data, url){
            $.ajax({
                url: "{{ route('master.skpd.detail') }}",
                data: {
                    kodeskpd: data.kodeskpd
                },
                success: function(response){
                    let form = $('#ubahSkpdForm');
                    form.attr('action', url)
                    TriggerReset(form)

                    $('select#ubah_satker').select2({
                        dropdownParent: $('div#content_ubahSkpd'),
                        placeholder: 'Pilih label',
                        allowClear: true,
                        ajax: {
                            url: "{{ route('master.skpd.satker') }}", 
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
                                            id: item.kode_satker,
                                            text: item.kode_satker + ' - ' + item.nama_satker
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

                    if(response.data.satker_sirup.kode_satker){
                        var option_satker = new Option(response.data.satker_sirup.nama_satker, response.data.satker_sirup.kode_satker, true, true);
                        $('select#ubah_satker').append(option_satker).trigger('change');
                    }

                    $('select#ubah_k_asisten').select2({
                        dropdownParent: $('div#content_ubahSkpd'),
                        placeholder: 'Pilih Asisten',
                        allowClear: true,
                        ajax: {
                            url: "{{ route('master.skpd.k_asisten') }}", 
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
                                            text: item.urai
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

                    if(response.data.k_asisten){
                        var option_asisten = new Option(response.data.k_asisten_urai, response.data.k_asisten, true, true);
                        $('select#ubah_k_asisten').append(option_asisten).trigger('change');
                    }

                    $('#ubah_uraiskpd').val(response.data.uraiskpd)
                    $('#ubah_singkatskpd').val(response.data.singkat)
                    $('#ubah_kepala_nama').val(response.data.kepala.nama)
                    $('#ubah_kepala_nip').val(response.data.kepala.nip)
                    $('#ubah_kepala_pangkat').val(response.data.kepala.pangkat)
                    $('#ubah_kepala_jabatan').val(response.data.kepala.jabatan)

                    if (response.data.sp2d_manual) {
                        $('#ubah_sp2d_manual').prop('checked', true);
                    } else {
                        $('#ubah_sp2d_manual').prop('checked', false);
                    }

                    $('div#ubahSkpdModal').on('show.bs.modal', function(){

                        $('div#ubahSkpdModal').off('hidden.bs.modal')

                        if ($('body').hasClass('modal-open')){
                            $('div#ubahSkpdModal').on('hidden.bs.modal', function(){
                                $('body').addClass('modal-open')
                            })
                        }
                    }).modal('show')

                    form.off('xform-success').on('xform-success', function(){
                        table_perangkat_daerah.ajax.reload(null, false)
                        $('div#ubahSkpdModal').modal('hide')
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

        detail = function(data){
            $.ajax({
                url: "{{ route('master.skpd.detail') }}",
                data: {
                    kodeskpd: data.kodeskpd
                },
                success: function(result){

                    $('#view_kodesatker').text(result.data.satker_sirup.kode_satker ? result.data.satker_sirup.kode_satker + ' - ' + result.data.satker_sirup.nama_satker : '-')
                    $('#view_kodeskpd').text(result.data.kodeskpd + ' - ' + result.data.uraiskpd)
                    $('#view_singkatskpd').text(result.data.singkat)
                    $('#view_satker').text(result.data.kodesatker + ' - ' + result.data.nama_satker)
                    $('#view_kepala_nama').text(result.data.kepala.nama)
                    $('#view_kepala_nip').text(result.data.kepala.nip)
                    $('#view_kepala_pangkat').text(result.data.kepala.pangkat)
                    $('#view_kepala_jabatan').text(result.data.kepala.jabatan)
                    $('#view_k_asisten').text(result.data.k_asisten_urai ?? '-')

                    $('#detailSkpdModal').modal('show')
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
    </script>
@endsection
