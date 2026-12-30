<div class="modal fade" id="detailspseModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_detailspse">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="detailspselabel"><i class="fas fa-search-plus"></i> Detail Paket SPSE</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="placeholder_detail_spse">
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
                <div class="row" id="detail_spse_show">
                    <div class="col-md-12">
                        <table class="table table-bordered table-sm" width="100%">
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi Umum Spse</td>
                            </tr>
                            <tr>
                                <td width="30%">Tahun Anggaran</td>
                                <td width="70%" id="tahun_anggaran"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kode SPSE</td>
                                <td width="70%" id="kode_spse"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nama Paket</td>
                                <td width="70%" id="nama_paket"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Pembuatan</td>
                                <td width="70%" id="tanggal_pembuatan"></td>
                            </tr>
                            <tr>
                                <td width="30%">K/L/PD</td>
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
                            <tr>
                                <td width="30%">Nilai HPS Paket	(Rp)</td>
                                <td width="70%" id="hps"></td>
                            </tr>
                            <tr>
                                <td width="30%">Jenis Kontrak</td>
                                <td width="70%" id="jenis_kontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Lokasi Pekerjaan</td>
                                <td width="70%" id="lokasi"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kualifikasi Usaha</td>
                                <td width="70%" id="kualifikasi_usaha"></td>
                            </tr>
                            <tr>
                                <td width="30%">Harga Penawaran (Rp)</td>
                                <td width="70%" id="harga_penawaran"></td>
                            </tr>
                            <tr>
                                <td width="30%">Harga Terkoreksi (Rp)</td>
                                <td width="70%" id="harga_terkoreksi"></td>
                            </tr>
                            <tr>
                                <td width="30%">Harga Negosiasi (Rp)</td>
                                <td width="70%" id="harga_negosiasi"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai kontrak (Rp)</td>
                                <td width="70%" id="nilai_kontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai PDN (Rp)</td>
                                <td width="70%" id="nilai_pdn"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai UMK (Rp)</td>
                                <td width="70%" id="nilai_umk"></td>
                            </tr>
                            <tr>
                                <td width="30%">PPK</td>
                                <td width="70%" id="ppk"></td>
                            </tr>
                            <tr>
                                <td width="30%">Penyedia</td>
                                <td width="70%" id="penyedia"></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi Penyedia Berdasarkan E-kontrak</td>
                            </tr>
                            <tr>
                                <td width="30%">NPWP Penyedia</td>
                                <td width="70%" id="npwp_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nama Penyedia</td>
                                <td width="70%" id="nama_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Alamat Penyedia</td>
                                <td width="70%" id="alamat_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Wakil Sah Penyedia</td>
                                <td width="70%" id="wakil_sah_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Jabatan Wakil Penyedia</td>
                                <td width="70%" id="jabatan_wakil_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Bentuk Usaha Penyedia</td>
                                <td width="70%" id="bentuk_usaha_penyedia"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tipe Penyedia</td>
                                <td width="70%" id="tipe_penyedia"></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi E-kontrak SPPBJ</td>
                            </tr>
                            <tr>
                                <td width="30%">Nomor SPPBJ</td>
                                <td width="70%" id="nomor_sppbj"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal SPPBJ</td>
                                <td width="70%" id="tanggal_sppbj"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kota SPPBJ</td>
                                <td width="70%" id="kota_sppbj"></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi E-kontrak Kontrak</td>
                            </tr>
                            <tr>
                                <td width="30%">Nomor Kontrak</td>
                                <td width="70%" id="nomor_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Kontrak</td>
                                <td width="70%" id="tanggal_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kota Kontrak</td>
                                <td width="70%" id="kota_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Awal Kontrak</td>
                                <td width="70%" id="tanggal_awal_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Akhir Kontrak</td>
                                <td width="70%" id="tanggal_akhir_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai PDN Kontrak (Rp)</td>
                                <td width="70%" id="nilai_pdn_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nilai UMK Kontrak (Rp)</td>
                                <td width="70%" id="nilai_umk_ekontrak"></td>
                            </tr>
                            <tr>
                                <td width="30%">Jenis Kontrak</td>
                                <td width="70%" id="jenis_ekontrak"></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi E-kontrak SPMKSPP</td>
                            </tr>
                            <tr>
                                <td width="30%">Nomor SMPK SPP</td>
                                <td width="70%" id="nomor_spmk_spp"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal SPMK SPP</td>
                                <td width="70%" id="tanggal_spmk_spp"></td>
                            </tr>
                            <tr>
                                <td width="30%">Kota SPMK SPP</td>
                                <td width="70%" id="kota_spmk_spp"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Mulai Pekerjaan</td>
                                <td width="70%" id="tanggal_mulai_pekerjaan"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal Selesai Pekerjaan</td>
                                <td width="70%" id="tanggal_selesai_pekerjaan"></td>
                            </tr>
                            <tr>
                                <td width="30%">Waktu Penyelesaian</td>
                                <td width="70%" id="waktu_penyelesaian"></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="bg-light fw-bold">Data Informasi E-kontrak BAPBAST</td>
                            </tr>
                            <tr>
                                <td width="30%">Nomor BAP</td>
                                <td width="70%" id="nomor_bap"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal BAP</td>
                                <td width="70%" id="tanggal_bap"></td>
                            </tr>
                            <tr>
                                <td width="30%">Nomor BAST</td>
                                <td width="70%" id="nomor_bast"></td>
                            </tr>
                            <tr>
                                <td width="30%">Tanggal BAST</td>
                                <td width="70%" id="tanggal_bast"></td>
                            </tr>
                            <tr>
                                <td width="30%">Besar Pembayaran</td>
                                <td width="70%" id="besar_pembayaran"></td>
                            </tr>
                            <tr>
                                <td width="30%">Cara Pembayaran</td>
                                <td width="70%" id="cara_pembayaran"></td>
                            </tr>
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