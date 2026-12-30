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
                                            <h5 class="card-title">Kendala dan Solusi SKPD</h5>
                                            <p class="card-title-desc">Data Pencatatan Kendala dan Solusi</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-wrap justify-content-end">
                                        <button type="button" class="btn btn-success btn-rounded" id="tambah_kendala_trigger"><i class="fas fa-plus"></i> Tambah Data</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mb-4 mt-3">
                            <div class="row">
                                @if(Auth::user()->hasRole(['root', 'admin']))
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fil_skpd">Filter Perangkat Daerah</label>
                                        <select class="form-control" id="fil_skpd" name="fil_skpd" style="width: 100%;"></select>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered display" width="100%" id="table_kendala_solusi">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold" width="5%">No</th>
                                                <th class="align-middle fw-bold" width="20%">Perangkat Daerah</th>
                                                <th class="align-middle fw-bold" width="10%">Tgl Kendala</th>
                                                <th class="align-middle fw-bold" width="25%">Deskripsi Kendala</th>
                                                <th class="align-middle fw-bold" width="10%">Tgl Solusi</th>
                                                <th class="align-middle fw-bold" width="25%">Deskripsi Solusi</th>
                                                <th class="align-middle fw-bold" width="5%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="7" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@include('pekerjaan.kendala_solusi.modal')

@endsection

@section('scripts')
<script>
    let table_kendala_solusi;

    $(function() {
        fil_perangkat_daerah();
        loadData();

        $('#tambah_kendala_trigger').on('click', function() {
            tambahData();
        });
    });

    fil_perangkat_daerah = function() {
        let fil_skpd = $('select#fil_skpd');
        fil_skpd.select2({
            placeholder: 'Semua Perangkat Daerah',
            allowClear: true,
            ajax: {
                url: "{{ route('pekerjaan.kendala-solusi.list-skpd') }}",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || ''
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data.data, function(item) {
                            return {
                                id: item.kodeskpd,
                                text: item.kodeskpd + ' - ' + item.uraiskpd
                            };
                        })
                    };
                },
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            table_kendala_solusi.ajax.reload();
        }).off('select2:unselect').on('select2:unselect', function() {
            table_kendala_solusi.ajax.reload();
        });

        $.ajax({
            url: "{{ route('pekerjaan.kendala-solusi.list-skpd') }}",
            type: "GET",
            dataType: 'json',
            success: function(res) {
                if (res.data && res.data.length === 1) {
                    let item = res.data[0];
                    let option = new Option(item.kodeskpd + ' - ' + item.uraiskpd, item.kodeskpd, true, true);
                    fil_skpd.append(option).trigger('change');
                } else {
                    fil_skpd.val(null).trigger('change');
                }
            }
        });
    };

    loadData = function() {
        if (undefined !== table_kendala_solusi) {
            table_kendala_solusi.destroy()
            table_kendala_solusi.clear().draw();
        }

        table_kendala_solusi = $('table#table_kendala_solusi').DataTable({
            responsive: true,
            searching: true,
            autoWidth: false,
            processing: true,
            serverSide: true,
            aLengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "All"]
            ],
            pageLength: 25,
            ajax: {
                url: "{{ route('pekerjaan.kendala-solusi.data') }}",
                data: function(d) {
                    if ($('#fil_skpd').val()) {
                        d.kodeskpd = $('#fil_skpd').val();
                    }
                }
            },
            columns: [
                {
                    data: "nomor",
                    class: 'text-center',
                    searchable: false,
                    orderable: false,
                    width: "5%"
                },
                {
                    data: "uraiskpd",
                    searchable: true,
                    width: "15%"
                },
                {
                    data: "tanggal_kendala",
                    class: 'text-center',
                    searchable: false,
                    width: "10%",
                    render: function(data) {
                        return data ? formatTanggalTanpaJam(data) : '-';
                    }
                },
                {
                    data: "kendala",
                    searchable: true,
                    width: "25%"
                },
                {
                    data: "tanggal_solusi",
                    class: 'text-center',
                    searchable: false,
                    width: "10%",
                    render: function(data) {
                        return data ? formatTanggalTanpaJam(data) : '-';
                    }
                },
                {
                    data: "solusi",
                    searchable: true,
                    width: "25%",
                    render: function(data) {
                        return data ? data : '-';
                    }
                },
                {
                    data: "action",
                    class: 'text-center',
                    searchable: false,
                    orderable: false,
                    width: "10%"
                }
            ],
            drawCallback: function() {
                $('.edit_trigger').off('click').on('click', function() {
                    let id = $(this).data('id');
                    editData(id);
                });

                $('.delete_trigger').off('click').on('click', function() {
                    let id = $(this).data('id');
                    hapusData(id);
                });
            }
        });
    }

    function formatTanggalTanpaJam(tanggal) {
        if (!tanggal) return '-';
        const date = new Date(tanggal);
        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    // ================== Modal Scripts ==================
    $(function() {
        @if(Auth::user()->hasRole(['root', 'admin']))
        $('select#kodeskpd').select2({
            placeholder: 'Pilih Perangkat Daerah',
            allowClear: true,
            dropdownParent: $('#modalKendalaSolusi'),
            ajax: {
                url: "{{ route('pekerjaan.kendala-solusi.list-skpd') }}",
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
                                id: item.kodeskpd,
                                text: item.kodeskpd + ' - ' + item.uraiskpd
                            };
                        })
                    };
                },
                cache: true
            }
        });
        @endif

        $('#formKendalaSolusi').on('submit', function(e) {
            e.preventDefault();
            let id = $('#id_kendala_solusi').val();
            let url = id ? "{{ url('pekerjaan/kendala-solusi/update') }}/" + id : "{{ route('pekerjaan.kendala-solusi.store') }}";

            let btn = $('.btn-save');
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize() + '&_token={{ csrf_token() }}',
                success: function(response) {
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
                    if(response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: response.message
                        });
                        $('#modalKendalaSolusi').modal('hide');
                        table_kendala_solusi.ajax.reload();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
                    let msg = "Terjadi kesalahan";
                    if(xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: msg
                    });
                }
            });
        });
    });

    function tambahData() {
        $('#formKendalaSolusi')[0].reset();
        $('#id_kendala_solusi').val('');
        @if(Auth::user()->hasRole(['root', 'admin']))
        $('#kodeskpd').val(null).trigger('change');
        @endif
        
        $('#modalKendalaSolusiLabel').text('Tambah Pencatatan Kendala & Solusi');
        $('#modalKendalaSolusi').modal('show');

        @if(Auth::user()->hasRole(['root', 'admin']))
        $.ajax({
            url: "{{ route('pekerjaan.kendala-solusi.list-skpd') }}",
            type: "GET",
            dataType: 'json',
            success: function(res) {
                if (res.data && res.data.length === 1) {
                    let item = res.data[0];
                    let option = new Option(item.kodeskpd + ' - ' + item.uraiskpd, item.kodeskpd, true, true);
                    $('#kodeskpd').append(option).trigger('change');
                }
            }
        });
        @endif
    }

    function editData(id) {
        $.ajax({
            url: "{{ url('pekerjaan/kendala-solusi/edit') }}/" + id,
            type: "GET",
            success: function(response) {
                if(response.status === 'success') {
                    $('#formKendalaSolusi')[0].reset();
                    let data = response.data;
                    $('#id_kendala_solusi').val(data.id);
                    
                    @if(Auth::user()->hasRole(['root', 'admin']))
                    var option = new Option(data.uraiskpd, data.kodeskpd, true, true);
                    $('#kodeskpd').append(option).trigger('change');
                    @endif

                    $('#tanggal_kendala').val(data.tanggal_kendala);
                    $('#tanggal_solusi').val(data.tanggal_solusi);
                    $('#kendala').val(data.kendala);
                    $('#solusi').val(data.solusi);

                    $('#modalKendalaSolusiLabel').text('Ubah Pencatatan Kendala & Solusi');
                    $('#modalKendalaSolusi').modal('show');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Gagal mengambil data', 'error');
            }
        });
    }

    function hapusData(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('pekerjaan/kendala-solusi/destroy') }}/" + id,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                    },
                    success: function(response) {
                        if(response.status === 'success') {
                            Swal.fire('Terhapus!', response.message, 'success');
                            table_kendala_solusi.ajax.reload();
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Gagal menghapus data', 'error');
                    }
                });
            }
        });
    }

</script>
@endsection
