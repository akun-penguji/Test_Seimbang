<div class="modal fade" id="qrcodePaketModal" tabindex="-1" role="dialog" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content" id="content_qrcodePaket">
            <div class="modal-header">
                <h5 class="modal-title align-self-center fw-bold"
                    id="qrcodePaketlabel"><i class="fas fa-qrcode"></i> QR Code Paket Pekerjaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="placeholder">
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
                <div class="row" id="qrcode_show">
                    <div class="col-md-6 d-flex flex-column justify-content-center align-items-center">
                        <img src="" id="qrcode_paket" class="mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary mb-2" id="btn-download-qr">
                            <i class="fas fa-download"></i> Download QR
                        </button>
                        <span class="font-monospace fw-bold fs-1" id="qr_kodepekerjaan" style="letter-spacing: 0.2em;">-</span>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Tahun Anggaran</span>
                                <span class="fs-5" id="qr_ket_tahun">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Perangkat Daerah</span>
                                <span class="fs-5" id="qr_ket_skpd">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Bidang Urusan</span>
                                <span class="fs-5" id="qr_ket_bidang">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Program</span>
                                <span class="fs-5" id="qr_ket_program">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Kegiatan</span>
                                <span class="fs-5" id="qr_ket_kegiatan">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Sub Kegiatan</span>
                                <span class="fs-5" id="qr_ket_sub_kegiatan">-</span>
                            </div>
                            <div class="col-md-12 mb-2">
                                <span class="fw-bold fs-5 d-block">Nama Paket</span>
                                <span class="fs-5" id="qr_ket_nama_paket">-</span>
                            </div>
                            <div class="col-md-12">
                                <span class="fw-bold fs-5 d-block">Pagu (Rp)</span>
                                <span class="fs-5" id="qr_ket_pagu">-</span>
                            </div>
                        </div>
                    </div> 

                    <div class="col-md-12 mt-3">
                        <div class="table-responsive position-relative" style="overflow-x: auto;">
                            <table class="table table-bordered mb-0" style="min-width: 1000px;">
                                <thead class="bg-apik text-center">
                                    <tr>
                                        <th rowspan="2" class="align-middle fw-bold text-center sticky-col" style="left: 0; z-index: 2;" >Kriteria</th>
                                        <th colspan="12" class="align-middle fw-bold text-center">Bulan</th>
                                    </tr>
                                    <tr>
                                        <th class="align-middle fw-bold">Januari</th>
                                        <th class="align-middle fw-bold">Februari</th>
                                        <th class="align-middle fw-bold">Maret</th>
                                        <th class="align-middle fw-bold">April</th>
                                        <th class="align-middle fw-bold">Mei</th>
                                        <th class="align-middle fw-bold">Juni</th>
                                        <th class="align-middle fw-bold">Juli</th>
                                        <th class="align-middle fw-bold">Agustus</th>
                                        <th class="align-middle fw-bold">September</th>
                                        <th class="align-middle fw-bold">Oktober</th>
                                        <th class="align-middle fw-bold">November</th>
                                        <th class="align-middle fw-bold">Desember</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>