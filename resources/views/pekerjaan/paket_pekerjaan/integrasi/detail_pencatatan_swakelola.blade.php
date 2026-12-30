<div class="modal fade" id="detailPencatatanSwakelolaModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_detailPencatatanSwakelola">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="detailPencatatanSwakelolalabel"><i class="fas fa-search-plus"></i> Detail Paket Pencatatan Swakelola</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="placeholder_detail_ps">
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
                <div class="row" id="detail_ps_show">
                    <div class="col-md-12">
                        <div class="alert alert-dark" role="alert">
                            <span class="fw-bold">Pengumuman</span>
                        </div>
                        <table class="table table-bordered table-sm" width="100%">
                            <tr>
                                <td width="30%">Tahun Anggaran</td>
                                <td width="70%" id="ps_tahun_anggaran"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kode Paket</td>
                                <td width="70%" id="ps_kode_paket"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nama Paket</td>
                                <td width="70%" id="ps_nama_paket"></td>
                            </tr>
                            <tr>
                                <td width="30%">Rencaana Umum Pengadaan</td>
                                <td width="70%" id="ps_rup">
                                    <table class="table table-bordered table-sm">
                                        <thead class="bg-light">
                                            <tr class="text-center">
                                                <th>Kode Sirup</th>
                                                <th>Nama Paket</th>
                                                <th>Pagu (Rp)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="ps_data_sirup">
                                            
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Pembuatan</td>
                                <td width="70%" id="ps_tanggal_pembuatan"></td>
                            </tr>
                            <tr>
                                <td width="30%">K/L/PD/Instansi Lainnya</td>
                                <td width="70%" id="ps_klpd"></td>
                            </tr>
                            <tr>
                                <td width="30%">Satuan Kerja</td>
                                <td width="70%" id="ps_satuan_kerja"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai Pagu Paket (Rp)</td>
                                <td width="70%" id="ps_pagu"></td>
                            </tr>
                        </table>

                        <div class="alert alert-dark" role="alert">
                            <span class="fw-bold">Pelaksana Swakelola</span>
                        </div>

                        <table class="table table-bordered table-sm" width="100%">
                            <tr>
                                <td width="30%">Nama Paket</td>
                                <td width="70%" id="p_ps_nama_paket"></td>
                            </tr>
                            <tr>
                                <td width="30%">K/L/PD/Instansi Lainnya</td>
                                <td width="70%" id="p_ps_klpd"></td>
                            </tr>
                            <tr>
                                <td width="30%">Satuan Kerja</td>
                                <td width="70%" id="p_ps_satuan_kerja"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai Pagu Paket (Rp)</td>
                                <td width="70%" id="p_ps_pagu"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai Total Realisasi (Rp)</td>
                                <td width="70%" id="p_ps_nilai_realisasi"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai PDN (Rp)</td>
                                <td width="70%" id="p_ps_nilai_pdn"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai UMK (Rp)</td>
                                <td width="70%" id="p_ps_nilai_umk"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Paket Selesai</td>
                                <td width="70%" id="p_ps_tanggal_paket_selesai"></td>
                            </tr>
                            
                        </table>

                        <div class="alert alert-dark" role="alert">
                            <span class="fw-bold">Realisasi</span>
                        </div>

                        <table class="table table-bordered table-sm">
                            <thead class="bg-light">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Jenis Realisasi</th>
                                    <th>Nomor Realisasi</th>
                                    <th>Keterangan Realisasi</th>
                                    <th>Nilai Realisasi (Rp)</th>
                                    <th>Tanggal Realisasi</th>
                                </tr>
                            </thead>
                            <tbody id="ps_data_realisasi">
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>