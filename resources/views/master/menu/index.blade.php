@extends('layouts.app')

@section('styles')
<style>
    .badge.bg-info:hover {
        color: white !important;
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
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Managemen Menu</h5>
									<p class="card-title-desc">Data Managemen Menu</p>
                                </div>
                            </div>
						</div>

						<div class="col-md-12">
							<div class="row">
                                @can('master.menu.store')
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-end align-self-center d-none d-md-flex mb-3">
                                        <a href="javascript:void(0)" class="btn btn-success btn-sm rounded" id="tambah_menu">
                                            <i class="fa fw fa-plus"></i>
                                            Tambah
                                        </a>
                                    </div>
                                </div>
                                @endcan
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_menus">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold" colspan="3">No</th>
                                                <th class="align-middle fw-bold">Nama Menu</th>
                                                <th class="align-middle fw-bold">Route</th>
                                                <th class="align-middle fw-bold">Deskripsi</th>
                                                <th class="align-middle fw-bold">Level</th>
                                                <th class="align-middle fw-bold">Menu?</th>
                                                <th class="align-middle fw-bold">Link?</th>
                                                <th class="align-middle fw-bold">Action?</th>
                                                <th class="align-middle fw-bold">Aktif?</th>
                                                <th class="align-middle fw-bold">Urut</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="11" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@can('master.menu.store')
    @include('master.menu.modal_tambah')
@endcan

@can('master.menu.update')
    @include('master.menu.modal_ubah')
@endcan

@endsection

@section('scripts')

<script>
    let table_menus;

    $(function(){
        loadData()
    })

    $('#tambah_menu').on('click', function(){
        tambah()
    })

    loadData = function(){
        if (undefined !== table_menus) {
            table_menus.destroy()
            table_menus.clear().draw();
        }

        table_menus = $('table#table_menus').DataTable({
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
                url: "{{ route('master.menu.data') }}"
            },
            rowGroup: {
                dataSrc: ['label']
            },
            drawCallback: function(settings){

                $('table#table_menus tr').on('click', '#cb_ismenu', function(e){
                    let data = table_menus.row($(this).parents('tr')).data()
                    check(data.id, 'is_menu', $(this).val() == 1 ? 0 : 1)
                })

                $('table#table_menus tr').on('click', '#cb_islink', function(e){
                    let data = table_menus.row($(this).parents('tr')).data()
                    check(data.id, 'is_link', $(this).val() == 1 ? 0 : 1)
                })

                $('table#table_menus tr').on('click', '#cb_isaction', function(e){
                    let data = table_menus.row($(this).parents('tr')).data()
                    check(data.id, 'action', $(this).val() == 1 ? 0 : 1)
                })

                $('table#table_menus tr').on('click', '#cb_isactive', function(e){
                    let data = table_menus.row($(this).parents('tr')).data()
                    check(data.id, 'is_aktif', $(this).val() == 1 ? 0 : 1)
                })

                $('table#table_menus tr').on('click', '#hapus_menu', function(e){
                    e.preventDefault();

                    let data = table_menus.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    hapus(data, url)
                });

                $('table#table_menus tr').on('click', '#ubah_menu', function(e){
                    e.preventDefault();

                    let data = table_menus.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    ubah(data, url)
                });
            },
            columns: [
                { 
                    width: "2%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.no_p
                    }
                },
                { 
                    width: "3%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.no_c
                    }
                },
                { 
                    width: "4%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.no_sc
                    }
                },
                { 
                    width: "20%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return `<i class="mdi mdi-18px ${row.icon}"></i> ${row.display_name}`
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.name + '<br>' + row.url
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.description ? row.description : '-';
                    }
                },
                { 
                    width: "20%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        let result = '';

                        if(row.role.length == 0){
                            result += '<span class="text-muted">Tidak ada role</span>'
                        }else{
                            $.each(row.role, function(_, data){
                                result += `<span class="badge bg-primary">${data.uraian}</span> `
                            })
                        }

                        return result
                    }
                },
                { 
                    data: 'is_menu',
                    width: "4%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: 'is_link',
                    width: "4%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: 'action_status',
                    width: "4%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: 'is_aktif',
                    width: "4%",
                    class: 'fixed-side text-center'
                },
                { 
                    data: "urut",
                    width: "1%",
                    class: 'fixed-side text-center'
                },
                { 
                    width: "13%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.action
                    }
                }
            ]
        });
        table_menus.on('draw', function(){
			$('[data-toggle="tooltip"]').tooltip()
		})
    } 

    check = function (id, field, value) {
        $.ajax({
            type: 'POST',
            url: "{{ route('master.menu.status') }}",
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

    tambah = function(){
        let form = $('#tambahMenuForm');
        TriggerReset(form)

        $('#parent').select2({
            placeholder: 'Pilih...',
            allowClear: true
        }).prop('disabled', true);

        $("#isactive").bootstrapSwitch({
            'size': 'small',
            'onText' : 'Aktif',
            'offText' : 'Non Aktif'
        });

        $("#is_menu, #is_link, #is_action").bootstrapSwitch({
            'size': 'small',
            'onText' : 'Ya',
            'offText' : 'Tidak'
        });

        $('select#label').select2({
            dropdownParent: $('div#content_tambahMenu'),
            placeholder: 'Pilih label',
            allowClear: true,
            tags: true,
            ajax: {
                url: "{{ route('master.menu.label') }}", 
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

        $('select#label').on('change', function() {
            let labelId = $(this).val();
            $('#parent').val(null).trigger('change'); 

            if (labelId) {
                $('#parent').prop('disabled', false); 
                $('#parent').select2({
                    ajax: {
                        url: "{{ route('master.menu.parent') }}",
                        data: function(params) {
                            return {
                                q: params.term || '',
                                edit: '',
                                label_id: labelId
                            };
                        },
                        dataType: 'json',
                        delay: 250,
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function (item) {
                                    return {
                                        id: item.id,
                                        text: item.display_name,
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    dropdownParent: $('div#content_tambahMenu'),
                    placeholder: 'Pilih Parent',
                    allowClear: true,
                }).val(null).trigger('change')
            }else{
                $('#parent').prop('disabled', true);
            }
        })

        $('#level').select2({
            dropdownParent: $('div#content_tambahMenu'),
            placeholder: 'Pilih Level',
            allowClear: true,
            multiple: true,
            ajax: {
                url: "{{ route('master.menu.level') }}",
                data: function(params) {
                    return {
                        q: params.term || '',
                        edit: ''
                    };
                },
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data.data, function (item) {
                            return {
                                id: item.id,
                                text: item.uraian,
                            }
                        })
                    };
                },
                cache: true
            }
        }).val(null).trigger('change')

        $('select#icon').empty().select2({
            placeholder: 'Pilih Icon',
            allowClear: true,
            ajax: {
                url: "{{ route('master.menu.icon') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term || '',
                        edit: ''
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: data.data.map(function (item) {
                            let text = item.format
                                        .replace('mdi-', '')
                                        .replace(/-/g, ' ')
                                        .replace(/\b[a-z]/g, first_letter => first_letter.toUpperCase());

                            return {
                                id: item.format,
                                text: `<i class="mdi mdi-18px ${item.format}"></i> ${text}`,
                                tags: [text.toLowerCase()]
                            };
                        })
                    };
                },
                cache: true
            },
            dropdownParent: $('div#content_tambahMenu'),
            escapeMarkup: function (es) {
                return es;
            },
            matcher: function (params, data) {
                if ($.trim(params.term) === '') return data;

                if (typeof data.text === 'undefined') return null;

                if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) return data;

                let matched_tag = false;
                $.each(data.tags, function (_, tag) {
                    if (tag.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
                        matched_tag = true;
                        return false;
                    }
                });

                if (matched_tag) return data;

                return null;
            }
        }).val(null).trigger('change');

        $('div#tambahMenuModal').on('show.bs.modal', function(){

            $('div#tambahMenuModal').off('hidden.bs.modal')

            if ($('body').hasClass('modal-open')){
                $('div#tambahMenuModal').on('hidden.bs.modal', function(){
                    $('body').addClass('modal-open')
                })
            }
        }).modal('show')

        form.off('xform-success').on('xform-success', function(){
            table_menus.ajax.reload(null, false)
            $('div#tambahMenuModal').modal('hide')
        })
    }

    ubah = function(data, url){
        $.ajax({
            url: "{{ route('master.menu.one') }}",
            data: {
                id: data.id
            },
            success: function(response){
                let form = $('#ubahMenuForm');
                form.attr('action', url)
                TriggerReset(form)

                $('select#ubah_label').select2({
                    dropdownParent: $('div#content_ubahMenu'),
                    placeholder: 'Pilih label',
                    allowClear: true,
                    tags: true,
                    ajax: {
                        url: "{{ route('master.menu.label') }}", 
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

                var option_label = new Option(response.data.urai_label, response.data.label, true, true);
                $('select#ubah_label').append(option_label).trigger('change');

                const loadParent = function(labelId){
                    if (labelId) {
                        $('#ubah_parent').prop('disabled', false); 
                        $('#ubah_parent').select2({
                            ajax: {
                                url: "{{ route('master.menu.parent') }}",
                                data: function(params) {
                                    return {
                                        q: params.term || '',
                                        edit: '',
                                        label_id: labelId
                                    };
                                },
                                dataType: 'json',
                                delay: 250,
                                processResults: function (data) {
                                    return {
                                        results: $.map(data.data, function (item) {
                                            return {
                                                id: item.id,
                                                text: item.display_name,
                                            }
                                        })
                                    };
                                },
                                cache: true
                            },
                            dropdownParent: $('div#content_ubahMenu'),
                            placeholder: 'Pilih Parent',
                            allowClear: true,
                        }).val(null).trigger('change')
                    }else{
                        $('#ubah_parent').prop('disabled', true);
                    }
                }

                if(response.data.label){
                    loadParent($('#ubah_label').val())
                    $('#ubah_parent').prop('disabled', false);
                    if(response.data.parent_id != null){
                        var option_parent = new Option(response.data.parent_name, response.data.parent_id, true, true);
                        $('select#ubah_parent').append(option_parent).trigger('change');
                    }
                }

                $('#ubah_no_urut').val(response.data.urut)
                $('#ubah_nama').val(response.data.display_name)
                $('#ubah_deskripsi').val(response.data.description)
                $('#ubah_route').val(response.data.name)

                $('select#ubah_icon').empty().select2({
                    placeholder: 'Pilih Icon',
                    allowClear: true,
                    ajax: {
                        url: "{{ route('master.menu.icon') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term || '',
                                edit: ''
                            };
                        },
                        processResults: function (data, params) {
                            return {
                                results: data.data.map(function (item) {
                                    let text = item.format
                                                .replace('mdi-', '')
                                                .replace(/-/g, ' ')
                                                .replace(/\b[a-z]/g, first_letter => first_letter.toUpperCase());

                                    return {
                                        id: item.format,
                                        text: `<i class="mdi mdi-18px ${item.format}"></i> ${text}`,
                                        tags: [text.toLowerCase()]
                                    };
                                })
                            };
                        },
                        cache: true
                    },
                    dropdownParent: $('div#content_ubahMenu'),
                    escapeMarkup: function (es) {
                        return es;
                    },
                    matcher: function (params, data) {
                        if ($.trim(params.term) === '') return data;

                        if (typeof data.text === 'undefined') return null;

                        if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) return data;

                        let matched_tag = false;
                        $.each(data.tags, function (_, tag) {
                            if (tag.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
                                matched_tag = true;
                                return false;
                            }
                        });

                        if (matched_tag) return data;

                        return null;
                    }
                }).val(null).trigger('change');

                let icon_formated = response.data.icon.replace('mdi-', '').replace(/-/g, ' ').replace(/\b[a-z]/g, first_letter => first_letter.toUpperCase());
                var option_icon = new Option(`<i class="mdi mdi-18px ${response.data.icon}"></i> ${icon_formated}`, response.data.icon, true, true);
                $('select#ubah_icon').append(option_icon).trigger('change');

                var level = []
                $.each(response.data.roles, function(_, row){
                    level.push(parseInt(row))
                })

                $.ajax({
                    url: "{{ route('master.menu.level') }}",
                    success: function(result){
                        $('select#ubah_level').empty().select2({
                            dropdownParent: $('div#content_ubahMenu'),
                            placeholder: 'Pilih Level',
                            allowClear: true,
                            multiple: true,
                            data: $.map(result.data, function(item){
                                return {
                                    id: item.id,
                                    text: item.uraian
                                }            
                            })

                        }).val(level).trigger('change')
                    }
                })

                $("#ubah_isactive").bootstrapSwitch({
            'size': 'small',
            'onText' : 'Aktif',
            'offText' : 'Non Aktif'
        });
        
        $("#ubah_is_menu, #ubah_is_link, #ubah_is_action").bootstrapSwitch({
            'size': 'small',
            'onText' : 'Ya',
            'offText' : 'Tidak'
        });

                $("#ubah_isactive").bootstrapSwitch('state', response.data.is_aktif == 1 ? true : false);
                $("#ubah_is_menu").bootstrapSwitch('state', response.data.is_menu == 1 ? true : false);
                $("#ubah_is_link").bootstrapSwitch('state', response.data.is_link == 1 ? true : false);
                $("#ubah_is_action").bootstrapSwitch('state', response.data.action == 1 ? true : false);

                $('div#ubahMenuModal').on('show.bs.modal', function(){

                    $('div#ubahMenuModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahMenuModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_menus.ajax.reload(null, false)
                    $('div#ubahMenuModal').modal('hide')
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
                                text: res.toast, // Pesan dari server
                                icon: 'success',
                                timer: 2000,
                                confirmButtonText: 'OK'
                            });
                        } else if (res.status == 'error') {
                            Swal.fire({
                                title: 'Gagal!',
                                text: res.toast, // Pesan dari server
                                icon: 'error',
                                timer: 3000,
                                confirmButtonText: 'OK'
                            });
                        }

                        // Reload data tabel
                        table_menus.ajax.reload(null, false);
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