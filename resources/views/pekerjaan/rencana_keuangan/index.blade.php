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
                  <h5 class="card-title">Anggaran Keuangan</h5>
                  <p class="card-title-desc">Data Anggaran Keuangan</p>
                </div>
              </div>
            </div>

            <div class="col-md-12 mb-4">
              <div class="accordion" id="accordionPanelsStayOpenFilter">
                <div class="accordion-item">
                  <h2 class="accordion-header" id="panelsStayOpen-filter">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFilter" aria-expanded="false" aria-controls="panelsStayOpen-collapseFilter">
                      <i class="fas fa-filter me-2"></i> Filter Data
                    </button>
                  </h2>
                  <div id="panelsStayOpen-collapseFilter" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-filter">
                    <div class="accordion-body">
                      <div class="row">
                        <div class="col-md-6 mt-2">
                          <div class="form-group">
                            <label for="fil_skpd">Perangkat Daerah</label>
                            <select class="form-control" id="fil_skpd" name="fil_skpd" style="width:100%;height:36px;"></select>
                          </div>
                        </div>
                        <div class="col-md-6 mt-2">
                          <div class="form-group">
                            <label for="fil_program">Program</label>
                            <select class="form-control" id="fil_program" name="fil_program" style="width:100%;height:36px;"></select>
                          </div>
                        </div>
                        <div class="col-md-6 mt-2">
                          <div class="form-group">
                            <label for="fil_kegiatan">Kegiatan</label>
                            <select class="form-control" id="fil_kegiatan" name="fil_kegiatan" style="width:100%;height:36px;"></select>
                          </div>
                        </div>
                        <div class="col-md-6 mt-2">
                          <div class="form-group">
                            <label for="fil_subkegiatan">Sub Kegiatan</label>
                            <select class="form-control" id="fil_subkegiatan" name="fil_subkegiatan" style="width:100%;height:36px;"></select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="row">
                <div class="col-md-12 table-responsive">
                  <table class="table table-bordered display align-middle" width="100%" id="table_angkas">
                    <thead class="bg-apik text-center">
                      <tr>
                        <th class="align-middle fw-bold text-center">Aksi</th>
                        <th class="align-middle fw-bold">Uraian Sub Kegiatan</th>
                        <th class="align-middle fw-bold">Pagu (Rp)</th>
                        <th class="align-middle fw-bold">Rencana (Ringkas)</th>
                        <th class="align-middle fw-bold">Rincian</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td colspan="5" class="text-center"><i class="fa fa-info-circle"></i> Silakan pilih Perangkat Daerah terlebih dahulu.</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

          </div> <!-- row -->
        </div> <!-- card-body -->
      </div> <!-- card -->
    </div>
  </div>
</div>

{{-- Modal INPUT Rencana & Realisasi Keuangan + Fisik --}}
<form method="POST" action="" class="xform" id="form_input_angkas">
  @csrf
  @method('put')
  <div class="modal fade" id="InputAngkasModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content" id="content_InputAngkas">
        <div class="modal-header">
          <h5 class="modal-title align-self-center fw-bold" id="InputAngkaslabel">
            <i class="fas fa-bitcoin"></i> Input Rencana & Realisasi Keuangan, Fisik
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="row">
            <!-- INFO KEGIATAN -->
            <div class="col-md-12">
              <div class="alert alert-secondary" role="alert">
                <div class="row">
                  <div class="col-md-6">
                    <div class="row">
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Tahun Anggaran</span>
                        <span class="fs-6" id="progres_ket_tahun">-</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Perangkat Daerah</span>
                        <span class="fs-6" id="progres_ket_skpd">-</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Bidang Urusan</span>
                        <span class="fs-6" id="progres_ket_bidang">-</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Program</span>
                        <span class="fs-6" id="progres_ket_program">-</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Kegiatan</span>
                        <span class="fs-6" id="progres_ket_kegiatan">-</span>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="row">
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Sub Kegiatan</span>
                        <span class="fs-6" id="progres_ket_sub_kegiatan">-</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Pagu (Rp)</span>
                        <span class="fw-bold fs-6 text-success" id="progres_ket_pagu" data-value="0">-</span>
                      </div>

                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Rencana Terpakai (Rp)</span>
                        <span class="fw-bold fs-6 text-primary" id="progres_ket_terpakai">0</span>
                      </div>
                      <div class="col-md-12 mb-2">
                        <span class="fw-bold fs-6 d-block">Sisa Rencana (Rp)</span>
                        <span class="fw-bold fs-6 text-danger" id="progres_ket_sisa">0</span>
                      </div>

                      <div class="col-md-12">
                        <span class="fw-bold fs-6 d-block">Realisasi Keu (Rp) [Total]</span>
                        <span class="fw-bold fs-6 text-info" id="progres_ket_realkeu_total">0</span>
                        <small class="text-muted d-block">= kumulatif jan–des</small>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>

            <!-- TABEL INPUT -->
            <div class="col-md-12">
              <div class="table-responsive">
                <table class="table table-striped table-centered table-hover mb-0" id="tables_input_angkas">
                  <thead>
                    <tr class="text-center">
                      <th rowspan="2" class="align-middle fw-bold">Bulan</th>
                      <th colspan="3" class="align-middle fw-bold">Rencana Keuangan</th>
                      <th colspan="2" class="align-middle fw-bold">Realisasi Keuangan (Kumulatif)</th>
                      <th colspan="2" class="align-middle fw-bold">Fisik (Kumulatif)</th>
                    </tr>
                    <tr class="text-center">
                      <th class="align-middle fw-bold">(Rp)</th>
                      <th class="align-middle fw-bold">Akumulasi (Rp)</th>
                      <th class="align-middle fw-bold">Persen (%)</th>
                      <th class="align-middle fw-bold">(Rp)</th>
                      <th class="align-middle fw-bold">Persen (%)</th>
                      <th class="align-middle fw-bold">Rencana (%)</th>
                      <th class="align-middle fw-bold">Realisasi (%)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td colspan="8" class="text-center"><i class="fa fa-spin fa-spinner"></i> Memuat</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection

@section('scripts')
<script>
let table_angkas;

// ===== Utils
const BULAN = {1:'Jan',2:'Feb',3:'Mar',4:'Apr',5:'Mei',6:'Jun',7:'Jul',8:'Agu',9:'Sep',10:'Okt',11:'Nov',12:'Des'};
function sumAngkas(angkas){ let t=0; for(let i=1;i<=12;i++) t += Number(angkas?.[i]||0); return t; }
function last12(obj){ return Number(obj?.[12] || 0); }
function setTablePlaceholder(text='Memuat'){
  $('#table_angkas tbody').html(
    `<tr><td colspan="5" class="text-center"><i class="fa fa-info-circle"></i> ${text}</td></tr>`
  );
}

$(function(){
  $('#fil_program, #fil_kegiatan, #fil_subkegiatan')
    .select2({ placeholder:'Pilih...', allowClear:true })
    .prop('disabled', true);

  fil_perangkat_daerah();

  // awal: jangan init DataTable; tampilkan placeholder
  setTablePlaceholder('Silakan pilih Perangkat Daerah terlebih dahulu.');
});

// ===== Filters
function fil_perangkat_daerah() {
  $('select#fil_skpd').select2({
    placeholder: 'Pilih Perangkat Daerah',
    allowClear: true,
    ajax: {
      url: "{{ route('pekerjaan.paket.list-skpd') }}",
      data: params => ({ q: params.term || '', edit: '' }),
      dataType: 'json', delay: 250,
      processResults: data => ({
        results: $.map(data.data, item => ({ id:item.kodeskpd, text:item.kodeskpd+' - '+item.uraiskpd }))
      }),
      cache: true
    }
  })
  .off('select2:select').on('select2:select', function(e){
    const kodeskpd = e.params.data.id;

    // reset dropdown turunan
    $('#fil_program,#fil_kegiatan,#fil_subkegiatan').val(null).trigger('change');
    $('#fil_program').prop('disabled', false);
    fil_program(kodeskpd);

    // INIT pertama: JANGAN reload setelah init (biar tidak dobel)
    if (!table_angkas) {
      initDataTable();               // akan auto-request 1x
    } else {
      table_angkas.ajax.reload(null, false); // kalau sudah ada, cukup reload
    }
  })
  .off('select2:unselect').on('select2:unselect', function(){
    $('#fil_program,#fil_kegiatan,#fil_subkegiatan').val(null).trigger('change');
    $('#fil_program,#fil_kegiatan,#fil_subkegiatan').prop('disabled', true);

    if (table_angkas) { table_angkas.clear().destroy(); table_angkas = null; }
    setTablePlaceholder('Silakan pilih Perangkat Daerah terlebih dahulu.');
  })
  .val(null).trigger('change');
}

function fil_program(kodeskpd) {
  $('select#fil_program').select2({
    placeholder: 'Pilih Program', allowClear: true,
    ajax: {
      url: "{{ route('pekerjaan.paket.list-program') }}",
      data: params => ({ q: params.term || '', edit: '', kodeskpd }),
      dataType: 'json', delay: 250,
      processResults: data => ({
        results: $.map(data.data, item => ({
          id:item.kodeprogram, text:item.kodeprogram+' - '+item.uraiprogram,
          kodeskpd:item.kodeskpd, kodebidang:item.kodebidang
        }))
      }),
      cache: true
    }
  })
  .off('select2:select').on('select2:select', function(e){
    const kodeskpd = e.params.data.kodeskpd;
    const kodebidang = e.params.data.kodebidang;
    const kodeprogram = e.params.data.id;

    $('#fil_kegiatan,#fil_subkegiatan').val(null).trigger('change');
    $('#fil_kegiatan').prop('disabled', false);
    fil_kegiatan(kodeskpd, kodebidang, kodeprogram);

    if (table_angkas) table_angkas.ajax.reload(null, false);
  })
  .off('select2:unselect').on('select2:unselect', function(){
    $('#fil_kegiatan,#fil_subkegiatan').val(null).trigger('change');
    $('#fil_kegiatan,#fil_subkegiatan').prop('disabled', true);
    if (table_angkas) table_angkas.ajax.reload(null, false);
  })
  .val(null).trigger('change');
}

function fil_kegiatan(kodeskpd, kodebidang, kodeprogram) {
  $('select#fil_kegiatan').select2({
    placeholder: 'Pilih Kegiatan', allowClear: true,
    ajax: {
      url: "{{ route('pekerjaan.paket.list-kegiatan') }}",
      data: params => ({ q: params.term || '', edit:'', kodeskpd, kodebidang, kodeprogram }),
      dataType: 'json', delay: 250,
      processResults: data => ({
        results: $.map(data.data, item => ({
          id:item.kodekegiatan, text:item.kodekegiatan+' - '+item.uraikegiatan,
          kodeskpd:item.kodeskpd, kodebidang:item.kodebidang, kodeprogram:item.kodeprogram
        }))
      }),
      cache: true
    }
  })
  .off('select2:select').on('select2:select', function(){
    if (table_angkas) table_angkas.ajax.reload(null, false);
  })
  .off('select2:unselect').on('select2:unselect', function(){
    if (table_angkas) table_angkas.ajax.reload(null, false);
  })
  .val(null).trigger('change');
}

// ===== DataTable (init hanya setelah SKPD dipilih)
function initDataTable(){
  if (table_angkas) { table_angkas.clear().destroy(); table_angkas = null; }

  table_angkas = $('#table_angkas').DataTable({
    responsive:true, 
    searching:true, 
    search: {
        return: true,
        regex: true
    },
    autoWidth:false, 
    ordering:false,
    paging: false,
    info: false, 
    processing:true, 
    serverSide:true,
    aLengthMenu:[[5,10,25,50,100,250,500,-1],[5,10,25,50,100,250,500,"All"]], pageLength:25,
    ajax:{
      url: "{{ route('pekerjaan.rencana-keuangan.data') }}",
      data: function(d){
        const skpd = $('#fil_skpd').val();
        if (!skpd) return; // guard: tanpa SKPD jangan kirim apa2
        d.kodeskpd = skpd;
        if ($('#fil_program').val()) d.kodeprogram = $('#fil_program').val();
        if ($('#fil_kegiatan').val()) d.kodekegiatan = $('#fil_kegiatan').val();
        if ($('#fil_subkegiatan').val()) d.kodesubkegiatan = $('#fil_subkegiatan').val();
      }
    },
	rowGroup: {
		startRender: function (rows, group, level) {
			// level: 0 = SKPD, 1 = Program, 2 = Kegiatan
			let totalPagu           = 0;
			let totalRencanaKeu     = 0;
			let totalRealisasiKeu   = 0;
			let totalTargetFisik    = 0;
			let totalRealisasiFisik = 0;
			let jumlahPaket         = rows.count();

			rows.data().each(function (row) {
				const pagu     = parseFloat(row.pagu_p)            || 0;
				const rencana  = parseFloat(row.rencana_keu)     || 0; // sesuaikan nama field
				const realKeu  = parseFloat(row.realisasi_keu)   || 0;
				const tFisik   = parseFloat(row.target_fisik)    || 0;
				const rFisik   = parseFloat(row.realisasi_fisik) || 0;

				totalPagu           += pagu;
				totalRencanaKeu     += rencana;
				totalRealisasiKeu   += realKeu;
				totalTargetFisik    += tFisik;
				totalRealisasiFisik += rFisik;
			});

			const persenRencana   = totalPagu ? (totalRencanaKeu   / totalPagu * 100) : 0;
			const persenRealisasi = totalPagu ? (totalRealisasiKeu / totalPagu * 100) : 0;
			const avgTargetFisik  = jumlahPaket ? (totalTargetFisik    / jumlahPaket) : 0;
			const avgRealFisik    = jumlahPaket ? (totalRealisasiFisik / jumlahPaket) : 0;

			const fmtPct = v => v.toFixed(2).replace('.', ',') + ' %';

			// styling beda dikit per level (optional)
			const bg =
				level === 0 ? 'background-color:#e9ecef;' :
				level === 1 ? 'background-color:#f5f5f5;' :
							'background-color:#fafafa;';

			const result = `
				<th colspan="9" style="${bg}">
					<div style="display:flex; flex-direction:column; gap:4px;">
						<!-- baris uraian group -->
						<div>
							<span>${group}</span>
						</div>

						<div class="d-flex flex-wrap gap-2 small">
							<span class="fw-semibold text-primary">
								Total Pagu: Rp ${money(totalPagu)}
							</span>
							<span class="fw-semibold text-info">
								Rencana: Rp ${money(totalRencanaKeu)} (${fmtPct(persenRencana)})
							</span>
							<span class="fw-semibold text-success">
								Realisasi Keu: Rp ${money(totalRealisasiKeu)} (${fmtPct(persenRealisasi)})
							</span>
							<span class="fw-semibold text-warning">
								Target Fisik: ${fmtPct(avgTargetFisik)}
							</span>
							<span class="fw-semibold text-danger">
								Realisasi Fisik: ${fmtPct(avgRealFisik)}
							</span>
						</div>
					</div>
				</th>
			`;

			return $('<tr/>')
				.append(result);
		},
		dataSrc: ['uraiskpd_str', 'uraiprogram_str', 'uraikegiatan_str']
	},
    columns:[
      { width:"5%",  class:'fixed-side text-center', data:"action" },
      { width:"45%", class:'fixed-side', data:"uraisubkegiatan_str" },
      { width:"10%", class:'fixed-side text-end', render:(data, type, row)=>'Rp '+money(row.pagu_p) },
      { width:"30%", class:'align-middle', data:null, render:(_,__,row)=>renderRingkas(row) },
      { width:"10%", class:'text-center align-middle', data:null,
        render:()=>`<button type="button" class="btn btn-sm btn-outline-primary btn-rincian">
                      <i class="fas fa-list"></i> Rincian
                    </button>`
      }
    ],
    drawCallback:function(){
      $('#table_angkas').find('tr').on('click','#input_angkas',function(e){
        e.preventDefault();
        const data = table_angkas.row($(this).closest('tr')).data();
        const url = $(this).data('url_1');
        const url_update = $(this).data('url_2');
        input_angkas(data, url, url_update);
      });

      $('#table_angkas tbody').off('click.dt.rincian').on('click.dt.rincian','.btn-rincian',function(){
        const tr = $(this).closest('tr'), row = table_angkas.row(tr);
        if (row.child.isShown()){
          row.child.hide(); tr.removeClass('shown');
          $(this).removeClass('btn-outline-danger').addClass('btn-outline-primary').html('<i class="fas fa-list"></i> Rincian');
        } else {
          row.child(formatRincianRow(row.data())).show(); tr.addClass('shown');
          $(this).removeClass('btn-outline-primary').addClass('btn-outline-danger').html('<i class="fas fa-times"></i> Tutup');
        }
      });

      $('[data-toggle="tooltip"]').tooltip();
    }
  });

  table_angkas.on('draw', function(){ $('[data-toggle="tooltip"]').tooltip(); });
}

function renderRingkas(row){
  const pagu = Number(row?.pagu_p || 0);
  const angkas = row?.angkas || {};
  const realkeu= row?.realkeu || {};
  const target = row?.targetfis || {};
  const realf  = row?.realfis || {};

  let totalRencana = 0;
  for(let i=1;i<=12;i++) totalRencana += Number(angkas[i]||0);
  const prRencana = pagu>0 ? Math.min(100,(totalRencana/pagu)*100) : 0;

  const lastIdx = 12;
  const lastRealKeu = Number(realkeu[lastIdx] || 0);
  const prRealKeu   = pagu>0 ? Math.min(100,(lastRealKeu/pagu)*100) : 0;
  const lastTarget  = Math.min(100, Number(target[lastIdx] || 0));
  const lastRealf   = Math.min(100, Number(realf[lastIdx]  || 0));

  return `
    <div>
      <div class="d-flex justify-content-between small">
        <span>Total Rencana</span><span><b>Rp ${money(totalRencana)}</b></span>
      </div>
      <div class="progress mb-1" style="height:10px;">
        <div class="progress-bar ${prRencana>=100?'bg-danger':(prRencana>=75?'bg-warning':'bg-success')}" style="width:${prRencana.toFixed(2)}%"></div>
      </div>
      <div class="d-flex justify-content-between small">
        <span>Rencana vs Pagu</span><span><b>${prRencana.toFixed(2)}%</b> dari Rp ${money(pagu)}</span>
      </div>
      <div class="mt-2 small">Realisasi Keuangan: Rp ${money(lastRealKeu)} (${prRealKeu.toFixed(2)}%)</div>
      <div class="progress mb-2" style="height:8px;"><div class="progress-bar bg-info" style="width:${prRealKeu.toFixed(2)}%"></div></div>
      <div class="small">Target Fisik: ${lastTarget.toFixed(2)}%</div>
      <div class="progress mb-2" style="height:8px;"><div class="progress-bar bg-secondary" style="width:${lastTarget.toFixed(2)}%"></div></div>
      <div class="small">Realisasi Fisik: ${lastRealf.toFixed(2)}%</div>
      <div class="progress" style="height:8px;"><div class="progress-bar bg-primary" style="width:${lastRealf.toFixed(2)}%"></div></div>
    </div>`;
}

function formatRincianRow(row){
  const pagu   = Number(row?.pagu_p || 0);
  const angkas = row?.angkas || {};
  const realkeu= row?.realkeu || {};
  const target = row?.targetfis || {};
  const realf  = row?.realfis || {};

  const now = new Date();
  const currentYear = now.getFullYear();
  const sessionTahun = Number("{{ session('tahun') }}");
  console.log(sessionTahun)
  let highlightIdx;

  if (sessionTahun === currentYear) {
      // tahun berjalan → bulan sekarang
      highlightIdx = now.getMonth() + 1;
  } else if (sessionTahun < currentYear) {
      // tahun lalu → full 12 bulan
      highlightIdx = 12;
  } else {
      // tahun depan → belum ada bulan
      highlightIdx = 0;
  }

  let trs = '';
  let akumRencana = 0;

  for(let i=1;i<=12;i++){
    const rencanaBulan = Number(angkas[i]||0);
    akumRencana += rencanaBulan;

    const prRencana = pagu>0 ? ((akumRencana/pagu)*100) : 0;
    const realKeuKum = Math.min(pagu, Number(realkeu[i]||0));
    const prRealKeu  = pagu>0 ? ((realKeuKum/pagu)*100) : 0;
    const tFis = Math.min(100, Math.max(0, Number(target[i]||0)));
    const rFis = Math.min(100, Math.max(0, Number(realf[i] ||0)));

    const isHL = i === highlightIdx;
    const trClass = `row-soft ${isHL ? 'row-highlight' : ''}`;
    const monthLabel = `${BULAN[i]}${isHL ? ' <i class="bi bi-calendar-event ms-1 text-warning"></i>' : ''}`;

    trs += `
      <tr class="${trClass}">
        <td class="text-center ${isHL ? 'text-dark fw-semibold' : 'text-muted'}">${monthLabel}</td>
        <td class="text-end">Rp ${money(rencanaBulan)}</td>
        <td class="text-end">Rp ${money(akumRencana)}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress progress-xxs flex-grow-1">
              <div class="progress-bar ${prRencana>=100?'bg-danger':(prRencana>=75?'bg-warning':'bg-success')}" style="width:${prRencana.toFixed(2)}%"></div>
            </div>
            <span class="text-muted small fw-semibold">${prRencana.toFixed(2)}%</span>
          </div>
        </td>
        <td class="text-end">Rp ${money(realKeuKum)}</td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress progress-xxs flex-grow-1">
              <div class="progress-bar bg-info" style="width:${prRealKeu.toFixed(2)}%"></div>
            </div>
            <span class="text-muted small fw-semibold">${prRealKeu.toFixed(2)}%</span>
          </div>
        </td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress progress-xxs flex-grow-1">
              <div class="progress-bar bg-secondary" style="width:${tFis.toFixed(2)}%"></div>
            </div>
            <span class="text-muted small fw-semibold">${tFis.toFixed(2)}%</span>
          </div>
        </td>
        <td>
          <div class="d-flex align-items-center gap-2">
            <div class="progress progress-xxs flex-grow-1">
              <div class="progress-bar bg-primary" style="width:${rFis.toFixed(2)}%"></div>
            </div>
            <span class="text-muted small fw-semibold">${rFis.toFixed(2)}%</span>
          </div>
        </td>
      </tr>`;
  }

  const terpakai = akumRencana;
  const sisa = Math.max(0, pagu - terpakai);

  return `
    <div class="p-3 rounded-3 border bg-body-tertiary">
      <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="mini-card"><div class="mini-title fw-bold">Pagu</div><div class="mini-value fw-bold">Rp ${money(pagu)}</div></div></div>
        <div class="col-md-4"><div class="mini-card"><div class="mini-title fw-bold">Terpakai Rencana</div><div class="mini-value text-primary fw-bold">Rp ${money(terpakai||0)}</div></div></div>
        <div class="col-md-4"><div class="mini-card"><div class="mini-title fw-bold">Sisa Pagu</div><div class="mini-value ${sisa===0?'text-danger':'text-success'} fw-bold">Rp ${money(sisa)}</div></div></div>
      </div>
      <div class="table-responsive rounded-3 shadow-sm">
        <table class="table table-hover align-middle mb-2 table-modern">
          <thead>
            <tr>
              <th class="fw-bold text-center" style="width:9%">Bulan</th>
              <th class="fw-bold text-end"   style="width:13%">Angkas (Rp)</th>
              <th class="fw-bold text-end"   style="width:13%">Akumulasi (Rp)</th>
              <th class="fw-bold text-start" style="width:12%">Rencana %</th>
              <th class="fw-bold text-end"   style="width:13%">Real Keu (Rp)</th>
              <th class="fw-bold text-start" style="width:12%">Real Keu %</th>
              <th class="fw-bold text-start" style="width:14%">Target Fisik %</th>
              <th class="fw-bold text-start" style="width:14%">Real Fisik %</th>
            </tr>
          </thead>
          <tbody>${trs}</tbody>
        </table>
      </div>
      <div class="fw-bold d-flex justify-content-end flex-wrap gap-2 mt-2">
        <span class="chip chip-primary">Terpakai Rencana: Rp ${money(terpakai||0)}</span>
        <span class="chip ${sisa===0?'chip-danger':'chip-success'}">Sisa Pagu: Rp ${money(sisa)}</span>
      </div>
    </div>`;
}

function input_angkas(data, url, url_update){
  if (typeof Pace!=='undefined') Pace.start();
  $('form#form_input_angkas').trigger('reset').attr('action', url_update);

  $.ajax({
    url:url, method:'GET', dataType:'json',
    success:function(res){
      if(res.status==='success'){
        const dataR = res.data;
        const tbody = $('#tables_input_angkas tbody'); tbody.empty();

        $('#progres_ket_tahun').text(dataR.belanja.tahun);
        $('#progres_ket_skpd').text(dataR.belanja.uraiskpd||'-');
        $('#progres_ket_bidang').text(dataR.belanja.uraibidang||'-');
        $('#progres_ket_program').text(dataR.belanja.uraiprogram||'-');
        $('#progres_ket_kegiatan').text(dataR.belanja.uraikegiatan||'-');
        $('#progres_ket_sub_kegiatan').text(dataR.belanja.uraisubkegiatan||'-');
        $('#progres_ket_pagu').text(Number(dataR.belanja.pagu_p).toLocaleString('id-ID')).data('value', dataR.belanja.pagu_p);
        $('#progres_ket_terpakai').text(Number(dataR.belanja.pagu_terpakai).toLocaleString('id-ID'));
        $('#progres_ket_sisa').text(Number(dataR.belanja.pagu_sisa).toLocaleString('id-ID'));
        const sumRealKeu = Object.values(dataR.realkeu||{}).reduce((a,b)=>a+Number(b||0),0);
        $('#progres_ket_realkeu_total').text(sumRealKeu.toLocaleString('id-ID'));

        let runningAngkas = 0;
        const pagu_p = Number(dataR.belanja.pagu_p||0);

        Object.keys(dataR.bulan).forEach(function(i){
          const bulanLbl = dataR.bulan[i];
          let angkasVal    = Math.max(0, Number(dataR.angkas[i]||0)); 
          let realkeuKum   = Math.min(pagu_p, Math.max(0, Number(dataR.realkeu[i]||0))); 
          let targetfisKum = Math.min(100, Math.max(0, Number(dataR.targetfis[i]||0)));
          let realfisKum   = Math.min(100, Math.max(0, Number(dataR.realfis[i]||0)));

          runningAngkas += angkasVal;
          const persenAngkasKum = pagu_p>0 ? ((runningAngkas/pagu_p)*100) : 0;
          const persenRealKeu   = pagu_p>0 ? ((realkeuKum/pagu_p)*100)   : 0;

          const now = new Date();
          const isNow = (parseInt(i)===(now.getMonth()+1)) && (parseInt(dataR.belanja.tahun)===now.getFullYear());
          const rowClass = isNow ? 'table-warning fw-bold' : '';

          tbody.append(`
            <tr class="${rowClass}">
              <td class="align-middle" width="10%">
                ${bulanLbl} ${isNow?'<i class="bi bi-calendar-event text-danger ms-1"></i>':''}
                <input type="hidden" name="bulan[]" value="${i}">
              </td>

              <td width="15%"><input type="text" class="form-control text-end input-angkas" name="angkas[]" value="${angkasVal}" data-index="${i}"></td>
              <td class="text-end align-middle fw-semibold text-primary akumulasi-angk" width="15%">${runningAngkas.toLocaleString('id-ID')}</td>
              <td class="text-center align-middle fw-semibold text-success persen-angk" width="10%">${persenAngkasKum.toFixed(2)}%</td>

              <td width="15%"><input type="text" class="form-control text-end input-realkeu" name="realkeu[]" value="${realkeuKum}" data-index="${i}"></td>
              <td class="text-center align-middle fw-semibold text-info persen-real" width="10%">${persenRealKeu.toFixed(2)}%</td>

              <td width="10%"><input type="number" step="0.01" min="0" max="100" class="form-control text-center input-targetfis" name="targetfis[]" value="${targetfisKum}" data-index="${i}"></td>
              <td width="10%"><input type="number" step="0.01" min="0" max="100" class="form-control text-center input-realfis" name="realfis[]" value="${realfisKum}" data-index="${i}"></td>
            </tr>
          `);
        });

        $('#InputAngkasModal').modal('show');

        if ($.fn.inputmask) {
          $('.input-angkas, .input-realkeu').inputmask({ alias:'numeric', groupSeparator:'.', autoGroup:true, digits:0, rightAlign:true, removeMaskOnSubmit:true });
        }

        function parseRupiahInput($el){ return $.fn.inputmask ? Number($el.inputmask('unmaskedvalue')||0) : Number($el.val()||0); }
        function setRupiahInput($el, num){ num=Number(num||0); $.fn.inputmask ? $el.val(num.toString()) : $el.val(num); }
        function clamp01to100($el){ let v=Number($el.val()||0); if(v<0)v=0; if(v>100)v=100; $el.val(Number.isInteger(v)?v:v.toFixed(2)); return v; }
        function getMonthRows(){ return Array.from(document.querySelectorAll('#tables_input_angkas tbody tr')); }
        function getValAt(rows, idx, selector, isCurrency=true){ const $inp=$(rows[idx]).find(selector); return isCurrency?parseRupiahInput($inp):Number($inp.val()||0); }

        function propagateCurrencyDownCapped(rows, startIdx, selector, minVal, pagu){
          for(let j=startIdx;j<rows.length;j++){
            const $inp=$(rows[j]).find(selector);
            let v=parseRupiahInput($inp);
            let nv = Math.min(pagu, Math.max(v, minVal));
            if (nv !== v) setRupiahInput($inp, nv);
          }
        }
        function propagatePercentDownCapped(rows, startIdx, selector, minVal){
          for(let j=startIdx;j<rows.length;j++){
            const $inp=$(rows[j]).find(selector);
            let v=Number($inp.val()||0);
            let nv = Math.min(100, Math.max(v, minVal));
            if (nv !== v) $inp.val(nv);
          }
        }

        function recalcAllKumulatif(){
          const pagu_p = Number($('#progres_ket_pagu').data('value')||0);
          let totalRencana = 0;
          let lastRealKeu  = 0;

          $('#tables_input_angkas tbody tr').each(function(){
            const $row=$(this);

            const $iAng=$row.find('.input-angkas'); let ang= parseRupiahInput($iAng);
            totalRencana += ang;
            const prAng = pagu_p>0?((totalRencana/pagu_p)*100).toFixed(2):'0.00';
            $row.find('.akumulasi-angk').text(totalRencana.toLocaleString('id-ID'));
            $row.find('.persen-angk').text(prAng+'%');

            const $iRel=$row.find('.input-realkeu'); let rel= Math.min(pagu_p, parseRupiahInput($iRel));
            if (rel !== parseRupiahInput($iRel)) setRupiahInput($iRel, rel);
            lastRealKeu = rel;
            const prRel = pagu_p>0?((rel/pagu_p)*100).toFixed(2):'0.00';
            $row.find('.persen-real').text(prRel+'%');

            clamp01to100($row.find('.input-targetfis'));
            clamp01to100($row.find('.input-realfis'));
          });

          $('#progres_ket_terpakai').text(totalRencana.toLocaleString('id-ID'));
          const sisa = Math.max(pagu_p - totalRencana, 0);
          const $sisa = $('#progres_ket_sisa');
          $sisa.text(sisa.toLocaleString('id-ID'));
          if(sisa===0){ $sisa.removeClass('text-success').addClass('text-danger fw-bold'); }
          else { $sisa.removeClass('text-danger fw-bold').addClass('text-success'); }

          $('#progres_ket_realkeu_total').text(lastRealKeu.toLocaleString('id-ID'));
        }

        function attachMonotonicHandlers(){
          const rows = getMonthRows();
          const pagu_p = Number($('#progres_ket_pagu').data('value')||0);

          $('#tables_input_angkas').off('blur', '.input-realkeu').on('blur', '.input-realkeu', function(){
            const $this=$(this), $tr=$this.closest('tr'); const idx=rows.indexOf($tr.get(0)); if(idx===-1) return;
            let cur = Math.min(pagu_p, Math.max(0, parseRupiahInput($this)));
            if(idx>0){
              const prev = Math.min(pagu_p, Math.max(0, getValAt(rows, idx-1, '.input-realkeu', true)));
              if(cur<prev){
                cur=prev; if(typeof Swal!=='undefined'){ Swal.fire({icon:'info', title:'Wajib ≥ bulan sebelumnya', text:'Nilai kumulatif tidak boleh turun.', timer:1200, showConfirmButton:false}); }
              }
            }
            setRupiahInput($this, cur);
            propagateCurrencyDownCapped(rows, idx+1, '.input-realkeu', cur, pagu_p);
            recalcAllKumulatif();
          });

          $('#tables_input_angkas').off('blur', '.input-targetfis').on('blur', '.input-targetfis', function(){
            const $this=$(this), $tr=$this.closest('tr'); const idx=rows.indexOf($tr.get(0)); if(idx===-1) return;
            let cur = Math.min(100, Math.max(0, Number($this.val()||0)));
            if(idx>0){
              const prev = Math.min(100, Math.max(0, getValAt(rows, idx-1, '.input-targetfis', false)));
              if(cur<prev){ cur=prev; if(typeof Swal!=='undefined'){ Swal.fire({icon:'info', title:'Wajib ≥ bulan sebelumnya', text:'Persentase kumulatif tidak boleh turun.', timer:1200, showConfirmButton:false}); } }
            }
            $this.val(cur);
            propagatePercentDownCapped(rows, idx+1, '.input-targetfis', cur);
            recalcAllKumulatif();
          });

          $('#tables_input_angkas').off('blur', '.input-realfis').on('blur', '.input-realfis', function(){
            const $this=$(this), $tr=$this.closest('tr'); const idx=rows.indexOf($tr.get(0)); if(idx===-1) return;
            let cur = Math.min(100, Math.max(0, Number($this.val()||0)));
            if(idx>0){
              const prev = Math.min(100, Math.max(0, getValAt(rows, idx-1, '.input-realfis', false)));
              if(cur<prev){ cur=prev; if(typeof Swal!=='undefined'){ Swal.fire({icon:'info', title:'Wajib ≥ bulan sebelumnya', text:'Persentase kumulatif tidak boleh turun.', timer:1200, showConfirmButton:false}); } }
            }
            $this.val(cur);
            propagatePercentDownCapped(rows, idx+1, '.input-realfis', cur);
            recalcAllKumulatif();
          });
        }

        recalcAllKumulatif();
        attachMonotonicHandlers();

        $('.input-angkas').off('blur').on('blur', function(){
          const pagu_p = Number($('#progres_ket_pagu').data('value')||0);
          let totalRencana = 0;

          $('#tables_input_angkas tbody tr').each(function(){
            const $row=$(this);
            const $iAng=$row.find('.input-angkas');
            let v = Math.max(0, parseRupiahInput($iAng));

            if((totalRencana + v) > pagu_p){
              v=0; setRupiahInput($iAng,0);
              $iAng.addClass('is-invalid'); $row.addClass('table-danger');
              if(typeof Swal!=='undefined'){ Swal.fire({icon:'warning', title:'Melebihi Pagu', text:'Rencana kumulatif tidak boleh melebihi pagu.', timer:1400, showConfirmButton:false}); }
            }else{
              $iAng.removeClass('is-invalid'); $row.removeClass('table-danger');
              totalRencana += v;
            }

            const pr = pagu_p>0?((totalRencana/pagu_p)*100).toFixed(2):'0.00';
            $row.find('.akumulasi-angk').text(totalRencana.toLocaleString('id-ID'));
            $row.find('.persen-angk').text(pr+'%');
          });

          const sisa = Math.max(pagu_p - totalRencana, 0);
          $('#progres_ket_terpakai').text(totalRencana.toLocaleString('id-ID'));
          $('#progres_ket_sisa').text(sisa.toLocaleString('id-ID'));
        });

        $('#InputAngkasModal').on('show.bs.modal', function(){
          $('#InputAngkasModal').off('hidden.bs.modal');
          if ($('body').hasClass('modal-open')) {
            $('#InputAngkasModal').on('hidden.bs.modal', function(){ $('body').addClass('modal-open'); });
          }
        }).modal('show');

        const form = $('form#form_input_angkas');
        form.off('xform-success').on('xform-success', function(){
          if (table_angkas) table_angkas.ajax.reload(null,false);
          $('#InputAngkasModal').modal('hide');
        });

      } else {
        if(typeof Swal!=='undefined') Swal.fire({icon:'error', title:'Gagal', text:res.message||'Silakan coba lagi.'});
        $('#InputAngkasModal').modal('hide');
      }
      if (typeof Pace!=='undefined') Pace.stop();
    },
    error:function(xhr){
      const msg = xhr.responseJSON?.message || 'Terjadi kesalahan. Silakan coba lagi.';
      if(typeof Swal!=='undefined') Swal.fire({icon:'error', title:'Terjadi kesalahan', text:msg});
      $('#InputAngkasModal').modal('hide');
      if (typeof Pace!=='undefined') Pace.stop();
    }
  });

  $('#InputAngkasModal').modal('show');
}
</script>
@endsection
