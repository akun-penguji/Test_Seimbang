@extends('layouts.app')

@section('content') 
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Managemen Role</h5>
									<p class="card-title-desc">Data Managemen Role</p>
                                </div>
                            </div>
						</div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12 table-responsive">
                                    <table class="table table-bordered table-striped display" width="100%" id="table_role">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="align-middle fw-bold">No</th>
                                                <th class="align-middle fw-bold">Uraian</th>
                                                <th class="align-middle fw-bold">Jumlah User</th>
                                                <th class="align-middle fw-bold">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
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

@include('master.role_permission.modal_ubah')

@endsection

@section('scripts')

<script>
    let table_role;

    $(function(){
        loadData()
    }) 

    loadData = function(){
        if (undefined !== table_role) {
			table_role.destroy()
			table_role.clear().draw();
		}

		table_role = $('table#table_role').DataTable({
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
				url: "{{ route('master.role-permission.data') }}"
			},
            drawCallback: function(settings){
                $('table#table_role tr').on('click', '#ubah_role', function(e){
                    e.preventDefault();

                    let data = table_role.row($(this).parents('tr')).data()

                    var url = $(this).data('url')
                    ubah(data, url)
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
                    width: "70%",
                    class: 'fixed-side',
                    render: function(data, type, row){
                        return row.uraian
                    }
                },
                { 
                    width: "10%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.jumlah_user
                    }
                },
                { 
                    width: "15%",
                    class: 'fixed-side text-center',
                    render: function(data, type, row){
                        return row.aksi
                    }
                }
			]
		});
		table_role.on('draw', function(){
			$('[data-toggle="tooltip"]').tooltip()
		})
    }

    ubah = function(data, url){
        $.ajax({
            url: "{{ route('master.role-permission.detail') }}",
            data: {
                id: data.id
            },
            success: function(response){
                let form = $('#ubahRoleForm');
                form.attr('action', url)
                TriggerReset(form)

                $('input#ubah_uraian').val(response.data.uraian)

                $('div#ubahRoleModal').on('show.bs.modal', function(){

                    $('div#ubahRoleModal').off('hidden.bs.modal')

                    if ($('body').hasClass('modal-open')){
                        $('div#ubahRoleModal').on('hidden.bs.modal', function(){
                            $('body').addClass('modal-open')
                        })
                    }
                }).modal('show')

                form.off('xform-success').on('xform-success', function(){
                    table_role.ajax.reload(null, false)
                    $('div#ubahRoleModal').modal('hide')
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
</script>

@endsection