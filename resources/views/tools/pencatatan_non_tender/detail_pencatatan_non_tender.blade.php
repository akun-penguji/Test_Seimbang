<div class="modal fade" id="detailPencatatanNonTenderModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_detailPencatatanNonTender">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="detailPencatatanNonTenderlabel"><i class="fas fa-folder-open"></i> Detail Paket Pencatatan Non Tender</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center" id="memuat_detail" style="display: none;">
                    <h5><i class="fa fa-spin fa-spinner"></i> Memuat...</h5>
                </div>
                <div id="data_detail" style="display: none;">
                    <div class="alert alert-dark" role="alert">
                        <span class="fw-bold">Pengumuman</span>
                    </div>
                    <table class="table table-bordered table-sm" width="100%">
                        <tr>
                            <td width="30%">Tahun Anggaran</td>
                            <td width="70%" id="tahun_anggaran"></td>
                        </tr>
                        <tr>
                            <td width="30%">Kode Paket</td>
                            <td width="70%" id="kode_paket"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nama Paket</td>
                            <td width="70%" id="nama_paket"></td>
                        </tr>
                        <tr>
                            <td width="30%">Rencaana Umum Pengadaan</td>
                            <td width="70%" id="rup">
                                <table class="table table-bordered table-sm">
                                    <thead class="bg-light">
                                        <tr class="text-center">
                                            <th>Kode Sirup</th>
                                            <th>Nama Paket</th>
                                            <th>Pagu (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="data_sirup">
                                        
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%">Tanggal Pembuatan</td>
                            <td width="70%" id="tanggal_pembuatan"></td>
                        </tr>
                        <tr>
                            <td width="30%">K/L/PD/Instansi Lainnya</td>
                            <td width="70%" id="klpd"></td>
                        </tr>
                        <tr>
                            <td width="30%">Satuan Kerja</td>
                            <td width="70%" id="satuan_kerja"></td>
                        </tr>
                        <tr>
                            <td width="30%">Jenis Pengadaan	</td>
                            <td width="70%" id="jenis_pengadaan"></td>
                        </tr>
                        <tr>
                            <td width="30%">Metode Pengadaan</td>
                            <td width="70%" id="metode_pengadaan"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nilai Pagu Paket (Rp)</td>
                            <td width="70%" id="pagu"></td>
                        </tr>
                    </table>
    
                    <div class="alert alert-dark" role="alert">
                        <span class="fw-bold">Pemenang Berkontrak</span>
                    </div>
    
                    <table class="table table-bordered table-sm" width="100%">
                        <tr>
                            <td width="30%">Nama Paket</td>
                            <td width="70%" id="p_nama_paket"></td>
                        </tr>
                        <tr>
                            <td width="30%">Metode Pengadaan</td>
                            <td width="70%" id="p_metode_pengadaan"></td>
                        </tr>
                        <tr>
                            <td width="30%">K/L/PD/Instansi Lainnya</td>
                            <td width="70%" id="p_klpd"></td>
                        </tr>
                        <tr>
                            <td width="30%">Satuan Kerja</td>
                            <td width="70%" id="p_satuan_kerja"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nilai Pagu Paket (Rp)</td>
                            <td width="70%" id="p_pagu"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nilai Total Realisasi (Rp)</td>
                            <td width="70%" id="p_nilai_realisasi"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nilai PDN (Rp)</td>
                            <td width="70%" id="p_nilai_pdn"></td>
                        </tr>
                        <tr>
                            <td width="30%">Nilai UMK (Rp)</td>
                            <td width="70%" id="p_nilai_umk"></td>
                        </tr>
                        <tr>
                            <td width="30%">Tanggal Paket Selesai</td>
                            <td width="70%" id="p_tanggal_paket_selesai"></td>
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
                        <tbody id="data_realisasi">
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>