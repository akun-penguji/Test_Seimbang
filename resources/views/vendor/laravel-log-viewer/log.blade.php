@extends('layouts.app')

@section('content') 
<div class="container-fluid">
    <div class="row">
		<div class="{{(empty($folders) and empty($files)) ? 'col-lg-12' : 'col-lg-9'}}">
			<div class="card shadaw rounded">
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div class="d-flex flex-wrap">
                                <div>
                                    <h5 class="card-title">Riwayat Sistem</h5>
									<p class="card-title-desc">Data Riwayat Sistem</p>
                                </div>
                            </div>
						</div>
						<div class="col-12 table-container">
							@if ($logs === null)
							<div>
								Log file >50M, please download it.
							</div>
							@else
							<div class="table-responsive">
								<table id="table-log" class="table table-bordered table-md display wrap" data-ordering-index="{{ $standardFormat ? 2 : 0 }}" style="word-break: break-word;">
									<thead class="text-center bg-apik">
										<tr>
											@if ($standardFormat)
											<th>Level</th>
											<th>Context</th>
											<th>Date</th>
											<th>Content</th>
											@else
											<th>Line number</th>
											<th>Content</th>
											@endif
										</tr>
									</thead>
									<tbody>
										@foreach($logs as $key => $log)
										<tr data-display="stack{{{$key}}}">
											@if ($standardFormat)
											<td class="nowrap text-center text-{{{$log['level_class']}}}" style="width: 10%">
												<span
													class="fa fa-{{{$log['level_img']}}}"
													inert>
												</span>&nbsp;&nbsp;{{$log['level']}}
											</td>
											<td class="text-center" style="width: 10%">
												{{$log['context']}}
											</td> 
											@endif
											<td class="date" style="width: 10%">
												<?= tgl_indo(date('Y-m-d-H-i-s', strtotime($log['date']))) ?>
											</td>
											<td class="text" style="width: 70%">
												@if ($log['stack'])
												<button type="button" 
                                                        class="btn btn-outline-info btn-sm float-end ms-2 mb-2 expand" 
                                                        data-display="stack{{{$key}}}">
                                                    <i class="fa fa-search"></i>
                                                </button>
												@endif
												<span>{{{$log['text']}}}</span>
												@if (isset($log['in_file']))
												<br/>{{{$log['in_file']}}}
												@endif
												@if ($log['stack'])
												<div class="stack" id="stack{{{$key}}}"
													style="display: none; white-space: pre-wrap;">{{{ trim($log['stack']) }}}
												</div>
												@endif
											</td>
										</tr>
										@endforeach
	
									</tbody>
								</table>
							</div>
							@endif  
						</div>
						@if($current_file)
						<div class="col-lg-12">
							<a href="?dl={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}">
								<span class="fa fa-download"></span> Download file
							</a>
							&nbsp;
							<a id="clean-log" href="?clean={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}">
								<i class="fas fa-sync-alt"></i> Clean file
							</a>
							&nbsp;
							<a id="delete-log" href="?del={{ \Illuminate\Support\Facades\Crypt::encrypt($current_file) }}{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}">
								<span class="fa fa-trash"></span> Delete file
							</a>
							@if(count($files) > 1)
							&nbsp;
							<a id="delete-all-log" href="?delall=true{{ ($current_folder) ? '&f=' . \Illuminate\Support\Facades\Crypt::encrypt($current_folder) : '' }}">
								<span class="fa fa-trash-o"></span> Delete all files
							</a>
							@endif
						</div>
						@endif
					</div>
				</div>
			</div>
		</div>
		@if(!empty($folders) or !empty($files))
		<div class="col-lg-3">
			<div class="list-group">
				<li class="list-group-item active" aria-current="true">System 30 hari terakhir</li>
				@foreach($folders as $folder)
				<div class="list-group-item">
					<?php
						\Rap2hpoutre\LaravelLogViewer\LaravelLogViewer::DirectoryTreeStructure( $storage_path, $structure );
					?>
				</div>
				@endforeach
				@foreach($files as $file)
				<a
					href="?l={{ \Illuminate\Support\Facades\Crypt::encrypt($file) }}"
					class="list-group-item list-group-item-action @if ($current_file == $file) bg-light @endif">
					{{$file}}
				</a>
				@endforeach
			</div>
		</div>

		@endif
	</div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
    	$('.table-container tr').on('click', function() {
    		$('#' + $(this).data('display')).toggle();
    	});

		$('#table-log').DataTable({
			order: [$('#table-log').data('orderingIndex'), 'desc'],
			stateSave: true,
			aLengthMenu: [
				[5, 10, 25, 50, 100, 250, 500,  -1],
				[5, 10, 25, 50, 100, 250, 500, "All"]
			], 
			pageLength: 25,
			stateSaveCallback: function (settings, data) {
				window.localStorage.setItem("datatable", JSON.stringify(data));
			},
			stateLoadCallback: function (settings) {
				var data = JSON.parse(window.localStorage.getItem("datatable"));
				if (data) data.start = 0;
				return data;
			}
		});

		$('#delete-log, #clean-log, #delete-all-log').click(function () {
			return confirm('Are you sure?');
		});
  	});
</script>
@endsection