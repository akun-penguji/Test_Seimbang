<form method="post" action="{{ route('pekerjaan.laporan.cetak') }}" id="form_format_d" target="_blank">
    @csrf
    <input type="hidden" name="file" value="{{ $data->file }}">
    <input type="hidden" name="grup" value="{{ $data->grup }}">
    <input type="hidden" name="report_name" value="{{ $data->init }}">
    <input type="hidden" name="th" value="{{ Session::get('tahun') }}">
    <div class="form-group mb-2">
        <label for="format_d_skpd">SKPD</label>
        <select
            name="kdskpd"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="format_d_skpd">
        </select>
    </div>

    <div class="form-group mb-2">
        <label for="format_d_bln">Bulan</label>
        <select
            name="bln"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="format_d_bln">
        </select>
    </div>
    
    <div class="form-group mb-2">
        <label for="format_d_jp">Jenis Pengadaan</label>
        <select
            name="jnspengadaan"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="format_d_jp">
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
				$('select[name="kdskpd"]').empty().select2({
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
				$('select[name="bln"]').empty().select2({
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
		
        $.ajax({
            url: "{{ route('pekerjaan.laporan.jenis-pengadaan') }}",
            success: function(response){
                var selectElement = $('select[name="jnspengadaan"]');
                selectElement.empty().select2({
                    placeholder: 'Pilih Jenis Pengadaan',
                    allowClear: true,
                    dropdownParent: $('div#reportModalContent'),
                    data: $.map(response.data, function(item){
                        return {
                            id: item.kodejenispengadaan,
                            text: item.uraijenispengadaan
                        }
                    })
                })
                
                // Add "Semua" option at the beginning
                selectElement.prepend('<option value="0">Semua Jenis Pengadaan</option>');
                selectElement.val('0').trigger('change');
            }
        })
	})
</script>