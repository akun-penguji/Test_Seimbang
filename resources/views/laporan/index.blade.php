@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card w-100">
            <div class="card-body">
                <div class="col-12 mb-3">
                    <h5 class="card-title">Layanan Cetak Laporan</h5>
                    <p class="card-text">Layanan cetak laporan memberikan kemudahan bagi Anda untuk mengakses dan mengunduh berbagai jenis laporan secara cepat, aman, dan sesuai kebutuhan.</p>
                </div>
                <div class="col-12">
					<div class="row">
						@forelse ($rpt as $item)
							<div class="col-md-4 mb-3">
								<label class="card card-select h-100" for="card{{ $item->kode }}">
									<input type="radio" class="d-none" name="option_report" onclick="openConfirm()" id="card{{ $item->kode }}" value="{{ $item->kode }}" data-kode="{{ $item->kode }}">
									<div class="card-body d-flex flex-column align-items-center justify-content-center text-center">
										<h6 class="card-title mb-2 fs-4 fw-bold">{{ $item->nama }}</h6>
										<h6 class="card-title mb-0 fs-5 font-monospace">{{ $item->deskripsi }}</h6>
									</div>
								</label>
							</div>
						@empty
							<div class="col-12">
								<div class="alert alert-warning text-center p-5">
									<i class="mdi mdi-lock-alert fs-1 mb-3 icon-animate text-warning"></i>
									<h5 class="fw-bold">Tidak Ada Akses</h5>
									<p class="mb-0">Anda tidak memiliki akses untuk mencetak laporan apa pun saat ini.</p>
								</div>
							</div>
						@endforelse
					</div>
				</div>	
            </div>
        </div>
    </div>

	<!-- Modal -->
	<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-content" id="reportModalContent">
				<div class="modal-header">
					<h5 class="modal-title" id="reportModalLabel"></h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
				</div>
				<div class="modal-body">
					<div id="cetakLaporanContent"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
				</div>
			</div>
		</div>
	</div>  
    
</div>
@endsection

@section('scripts')
<script type="text/javascript">
	function openConfirm() {
        Pace.start();

		const radio = $('input[name="option_report"]:checked');
		const kode = radio.data('kode');

        const card = radio.closest('.card-select');

        const nama = card.find('.card-title').eq(0).text();
        const deskripsi = card.find('.card-title').eq(1).text();

        $('#reportModalLabel').text(nama);

        $.ajax({
            url: "{{ route('pekerjaan.laporan.form-cetak') }}",
            method: 'GET',
			data: {
				kode:kode
			},
            dataType: 'html',
            success: function(res){
                
				$('#reportModal .modal-body').html(res);

            	$('#reportModal').modal('show');

                Pace.stop();
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                    ? xhr.responseJSON.message 
                    : 'Terjadi kesalahan. Silakan coba lagi.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: errorMessage,
                });

                $('#reportModal').modal('hide');
                Pace.stop();
            }
        });
    }
</script>
@endsection