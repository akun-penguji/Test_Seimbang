@extends('layouts.app')

@section('styles')

@endsection

@section('content') 
<div class="container-fluid">
    <form action="{{ route('master.role-permission.permissions-update', encrypt($role->id)) }}" method="POST" class="xform" id="updatePermissionsForm">
        @csrf
        @method('put')

        <div class="row">

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <h5 class="card-title">Managemen Permission ( {{ $role->uraian }} )</h5>
                                        <p class="card-title-desc">Data Managemen Permission ( {{ $role->uraian }} )</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <div class="button-items">
                                    @foreach ($roles as $item)
                                        @if($role->id == $item->id)
                                            <a href="javascript:void(0)" class="btn btn-primary">{{ $item->uraian }}</a>
                                        @else
                                            <a href="{{ route('master.role-permission.permissions-list', encrypt($item->id)) }}" class="btn btn-outline-primary">{{ $item->uraian }}</a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-12" data-simplebar style="height: 600px;">
                                <input id="ri" name="role" type="hidden" />
                                @foreach($labels as $items)
                                    <h6 class="fw-bold mt-3">{{ Str::upper($items->urai) }}</h6>
                                    <ul class="list-group checktree">
                                        @foreach ($permissions as $parent)
                                            @if($parent->label == $items->id)
                                                <li class="list-group-item">
                                                    <div class="form-check mb-2">
                                                        <input type="checkbox" class="form-check-input parent-checkbox" name="lbid[{{ $parent->id }}]" id="lbid[{{ $parent->id }}]" />
                                                        <label class="form-check-label" for="lbid[{{ $parent->id }}]"><i class="mdi mdi-18px {{ $parent->icon }}"></i> {{ $parent->display_name }}</label>
                                                    </div>
                                                    @if($parent->children->count())
                                                        <ul class="list-group ms-3">
                                                            @foreach($parent->children as $child)
                                                                <li class="list-group-item">
                                                                    <div class="form-check mb-2">
                                                                        <input type="checkbox" class="form-check-input child-checkbox" name="lbid[{{ $child->id }}]" id="lbid[{{ $child->id }}]" />
                                                                        <label class="form-check-label" for="lbid[{{ $child->id }}]"><i class="mdi mdi-18px {{ $child->icon }}"></i> {{ $child->display_name }}</label>
                                                                    </div>
                                                                    @if($child->children->count())
                                                                        <ul class="list-group ms-3">
                                                                            @foreach($child->children as $act)
                                                                                <li class="list-group-item">
                                                                                    <div class="form-check mb-2">
                                                                                        <input type="checkbox" class="form-check-input child-checkbox" name="lbid[{{ $act->id }}]" id="lbid[{{ $act->id }}]" />
                                                                                        <label class="form-check-label" for="lbid[{{ $act->id }}]"> <i class="mdi mdi-18px {{ $act->icon }}"></i> {{ $act->display_name }}</label>
                                                                                    </div>
                                                                                    @if($act->children->count())
                                                                                        <ul class="list-group ms-3">
                                                                                            @foreach($act->children as $cucu)
                                                                                                <li class="list-group-item">
                                                                                                    <div class="form-check mb-2">
                                                                                                        <input type="checkbox" class="form-check-input child-checkbox" name="lbid[{{ $cucu->id }}]" id="lbid[{{ $cucu->id }}]" />
                                                                                                        <label class="form-check-label" for="lbid[{{ $cucu->id }}]"><i class="mdi mdi-18px {{ $cucu->icon }}"></i> {{ $cucu->display_name }}</label>
                                                                                                    </div>
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                            
                            <div class="col-md-12 mt-4">
                                <div class="d-flex flex-wrap">
                                    <div>
                                        <button type="submit" class="btn btn-success mt-3"><i class="fas fa-save"></i> Update</button>
                                        <a href="{{ route('master.role-permission') }}" class="btn btn-secondary mt-3"><i class="fas fa-chevron-left"></i>
                                            Kembali</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')

<script>
    $(function(){
        $(".checktree").checktree();

        $('.checktree').on('change', 'input:checkbox', function() {
            var checkbox = $(this);

            // Jika checkbox dicentang, parent-nya harus dicentang juga
            if (checkbox.prop('checked')) {
                checkbox.parents('ul').siblings('div').find('input[type="checkbox"]').prop('checked', true);
            } else {
                // Jika checkbox tidak dicentang, cek semua child
                var siblingsUnchecked = checkbox.closest('ul').find('input[type="checkbox"]:checked').length === 0;
                if (siblingsUnchecked) {
                    checkbox.parents('ul').siblings('div').find('input[type="checkbox"]').prop('checked', false);
                }
            }
        });

        clickedRole("{{ $role->name }}", "{{ $role->uraian }}")
    })

    function clickedRole(role, uraian) {
        $("#title-priv").text(uraian);
        $("#ri").val(role);

        $.ajax({
            type: 'POST',
            url: "{{ route('master.role-permission.get-role-permissions') }}",
            data: {
                _token: '{{ csrf_token() }}', 
                role: role 
            },
            dataType: 'JSON',
            success: function (data) { 
                $('ul.list-group .form-check-input').prop('checked', false);

                data.data.forEach(function(permissionId) {
                    let checkbox = $(`.form-check-input[name="lbid[${permissionId}]"]`);
                    if (checkbox.length) {
                        checkbox.prop('checked', true);
                    }
                });
            },
            error: function(err) {
                let message = err.responseJSON ? err.responseJSON.message : err.statusText;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            }
        }); 
    }

</script>

@endsection