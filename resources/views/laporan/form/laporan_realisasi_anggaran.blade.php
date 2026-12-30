<form method="post" action="{{ route('pekerjaan.laporan.cetak') }}" id="form_laporan_realisasi_anggaran" target="_blank">
    @csrf
    <input type="hidden" name="file" value="{{ $data->file }}">
    <input type="hidden" name="GRUP" value="{{ $data->grup }}">
    <input type="hidden" name="report_name" value="{{ $data->init }}">
    <input type="hidden" name="TH" value="{{ Session::get('tahun') }}">
    <div class="form-group mb-2">
        <label for="laporan_realisasi_anggaran_skpd">SKPD</label>
        <select
            name="SKPD"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="laporan_realisasi_anggaran_skpd">
        </select>
    </div>

    <div class="form-group mb-2">
        <label for="laporan_realisasi_anggaran_bln">Bulan</label>
        <select
            name="BLN"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="laporan_realisasi_anggaran_bln">
        </select>
    </div>

    <div class="form-group mb-2">
        <label class="form-label fw-bold d-block mb-1">Format Laporan</label>
    
        <input type="radio" class="btn-check" name="report_type" id="info-outlined" autocomplete="off" checked value="pdf">
        <label class="btn btn-outline-info" for="info-outlined">
            <i class="fas fa-file-pdf"></i> PDF
        </label>
    
        <input type="radio" class="btn-check" name="report_type" id="success-outlined" autocomplete="off" value="xml">
        <label class="btn btn-outline-success" for="success-outlined">
            <i class="fas fa-file-excel"></i> Excel
        </label>
    </div>

    <div class="form-group mb-2">
        <button
            type="submit"
            class="btn w-100 waves-effect waves-light text-white btn-primary"
            onclick="cetak(this)">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
    
    
</form>

<script>
    $(function(){
        $.ajax({
			url: "{{ route('pekerjaan.laporan.skpd') }}",
			success: function(skpd_data){
				$('select[name="SKPD"]').empty().select2({
					placeholder: 'SKPD',
					allowClear: true,
                    dropdownParent: $('div#reportModalContent'),
					data: $.map(skpd_data.data, function(item){
						return {
							id: item.kodeskpd,
							text: item.kodeskpd + ' - ' + item.uraiskpd
						}
					})
				})
			}
		})
        
		$.ajax({
			url: "{{ route('pekerjaan.laporan.bulan') }}",
			success: function(bulan_data){
				$('select[name="BLN"]').empty().select2({
					placeholder: 'Bulan',
					allowClear: true,
                    dropdownParent: $('div#reportModalContent'),
					data: $.map(bulan_data, function(text, id){

						return {
							id: id,
							text: text
						}
					})
				})
			}
		})
	})
</script>