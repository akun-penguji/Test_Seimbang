<form method="post" action="{{ route('pekerjaan.sp2d.tautan-paket') }}" class="xform" id="form_link_paket">
    <div class="modal fade" id="tautanPaketModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            <div class="modal-content" id="content_tautanPaket">
                <div class="modal-header">
                    <h5 class="modal-title align-self-center fw-bold"
                        id="tautanPaketlabel"><i class="fas fa-link"></i> Tautan Paket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row" id="placeholder_tautan_paket">
                        <div class="col-md-12">
                            <div>
                                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" id="section_tautan_paket">
                        <div class="col-md-12">
                            {{-- Petunjuk / Rules Pengisian --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info border-0 shadow-sm">
                                        <h6 class="fw-bold mb-2">
                                            <i class="fas fa-info-circle me-1"></i> Petunjuk Pengisian
                                        </h6>
                                        <ol class="mb-2 ps-3">
                                            <li>Pilih paket yang sesuai dengan data SP2D berdasarkan kegiatan, sub kegiatan, rekening, dan nilai transaksi.</li>
                                            <li>Centang satu atau beberapa paket yang akan ditautkan ke SP2D ini.</li>
                                            <li>Gunakan <b>Pilih Semua Paket</b> jika seluruh paket pada daftar ingin ditautkan.</li>
                                            <li>Pastikan total <b>Jumlah (Rp.)</b> paket yang dipilih sesuai dengan kebutuhan penautan.</li>
                                            <li>Untuk SP2D hasil <b>pecah plotting</b>, pilih paket berdasarkan nilai plotting yang ditautkan, bukan total nilai SP2D keseluruhan.</li>
                                            <li>Jangan memilih paket yang tidak sesuai dengan rekening atau sub kegiatan.</li>
                                            <li>Setelah selesai memilih, klik <b>Simpan</b> untuk memproses penautan.</li>
                                        </ol>

                                        <h6 class="fw-bold mb-2">
                                            Rules validasi
                                        </h6>
                                        <ul class="mb-0 ps-3">
                                            <li>Paket yang dipilih harus sesuai dengan sub kegiatan dan rekening transaksi.</li>
                                            <li>Total nilai paket yang dipilih tidak boleh melebihi kebutuhan penautan SP2D/jurnal.</li>
                                            <li>Jika tidak ada paket yang sesuai, jangan lakukan penautan.</li>
                                            <li>Hindari memilih paket yang dapat menyebabkan dobel realisasi.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Perangkat Daerah :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="skpd_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Program :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="program_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Kegiatan :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="kegiatan_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Sub Kegiatan :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="subkegiatan_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Rekening :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="rekening_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Tanggal :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="tanggal_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Nomor :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="nosp2d_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Jenis :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="jenissp2d_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Deskripsi :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="deskripsisp2d_t_paket_view"></span>
                                </div>
                            </div>
            
                            <div class="row">
                                <div class="col-md-3 text-end">
                                    <span>Jumlah (Rp) :</span>
                                </div>
                                <div class="col-md-9">
                                    <span id="jumlah_t_paket_view"></span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <table class="table table-bordered table-hover" id="data_paket_sp2d">
                                        <thead class="bg-apik text-center">
                                            <tr>
                                                <th class="text-center" style="width: 5%">No.</th>
                                                <th class="text-center" style="width: 35%">Paket</th>
                                                <th class="text-center" style="width: 15%">Jenis Pengadaan</th>
                                                <th class="text-center" style="width: 15%">Metode Pengadaan</th>
                                                <th class="text-center" style="width: 15%">Pagu (Rp.)</th>
                                                <th class="text-center" style="width: 15%">Jumlah (Rp.)</th>
                                            </tr>
                                            <thead class="bg-light text-center">
                                                <tr>
                                                    <th colspan="5" class="text-end fw-bold">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="all_paket" id="link_all_paket_check" class="form-check-input" checked>
                                                            <label for="link_all_paket_check" class="form-check-label fw-bold ms-2">
                                                                Pilih Semua Paket
                                                            </label>
                                                        </div>
                                                    </th>
                                                    <th class="text-end fw-bold"></th>
                                                </tr>
                                            </thead>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr class="table-secondary">
                                                <th colspan="3" class="text-end" style="font-weight: 900">Total (Rp.)</th>
                                                <th colspan="3" id="total_nilai_paket_sp2d" class="text-end" style="font-weight: 900">0</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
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