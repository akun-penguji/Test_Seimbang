<form method="post" action="{{ route('pekerjaan.laporan.cetak') }}" id="form_nrb_pengecualian" target="_blank">
    @csrf
    <input type="hidden" name="file" value="{{ $data->file }}">
    <input type="hidden" name="grup" value="{{ $data->grup }}">
    <input type="hidden" name="report_name" value="{{ $data->init }}">
    <input type="hidden" name="th" value="{{ Session::get('tahun') }}">
    <input type="hidden" name="pengecualian" value="Y">

    <div class="form-group mb-2">
        <label for="nrb_pengecualian_bln">Bulan</label>
        <select
            name="bln"
            class="form-control custom-select"
            style="width: 100%; height:36px;"
            id="nrb_pengecualian_bln">
        </select>
    </div>

    <div class="form-group mb-2">
        <label for="nrb_pengecualian_tanggal">Tanggal</label>
        <input
            type="text"
            name="tglcetak"
            class="form-control"
            id="nrb_pengecualian_tanggal"
            placeholder="Tanggal">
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

        $('input[name="tglcetak"]').daterangepicker({
			autoApply: true,
			singleDatePicker: true,
			locale: {
				format: 'DD-MM-YYYY'
			}
		})
	})
</script>