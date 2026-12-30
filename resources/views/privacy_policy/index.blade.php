<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Privacy Policy - SEIMBANG</title>
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
      }

      .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        animation: fadeInUp 0.8s ease-out;
      }

      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
      }

      .app-logo {
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        animation: pulse 3s infinite;
      }

      .app-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
      }

      @keyframes pulse {
        0%,
        100% {
          transform: scale(1);
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        50% {
          transform: scale(1.05);
          box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
      }

      .app-name {
        font-size: 2.8rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
      }

      .app-subtitle {
        font-size: 1.2rem;
        color: #666;
        margin-bottom: 10px;
        font-weight: 500;
      }

      .developer-info {
        color: #888;
        font-size: 1rem;
      }

      .content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
      }

      .section {
        margin-bottom: 35px;
        animation: slideInLeft 0.6s ease-out;
        animation-fill-mode: both;
      }

      .section:nth-child(1) {
        animation-delay: 0.1s;
      }
      .section:nth-child(2) {
        animation-delay: 0.2s;
      }
      .section:nth-child(3) {
        animation-delay: 0.3s;
      }
      .section:nth-child(4) {
        animation-delay: 0.4s;
      }
      .section:nth-child(5) {
        animation-delay: 0.5s;
      }
      .section:nth-child(6) {
        animation-delay: 0.6s;
      }
      .section:nth-child(7) {
        animation-delay: 0.7s;
      }
      .section:nth-child(8) {
        animation-delay: 0.8s;
      }

      @keyframes slideInLeft {
        from {
          opacity: 0;
          transform: translateX(-30px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }

      .section-title {
        font-size: 1.8rem;
        font-weight: bold;
        margin-bottom: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
      }

      .section-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
      }

      .section-content {
        color: #555;
        line-height: 1.8;
        font-size: 1rem;
      }

      .permission-card {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 15px;
        padding: 25px;
        margin: 20px 0;
        color: white;
        box-shadow: 0 10px 25px rgba(240, 147, 251, 0.3);
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
      }

      .permission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(240, 147, 251, 0.4);
      }

      .permission-card:nth-child(even) {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.3);
      }

      .permission-card:nth-child(even):hover {
        box-shadow: 0 15px 35px rgba(79, 172, 254, 0.4);
      }

      .permission-card:nth-child(3) {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        box-shadow: 0 10px 25px rgba(67, 233, 123, 0.3);
      }

      .permission-card:nth-child(3):hover {
        box-shadow: 0 15px 35px rgba(67, 233, 123, 0.4);
      }

      .permission-title {
        font-size: 1.3rem;
        font-weight: bold;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
      }

      .permission-icon {
        margin-right: 10px;
        font-size: 1.5rem;
      }

      .data-list {
        background: rgba(102, 126, 234, 0.1);
        border-radius: 10px;
        padding: 20px;
        margin: 15px 0;
        border-left: 4px solid #667eea;
      }

      .data-list ul {
        margin-left: 20px;
        margin-top: 10px;
      }

      .data-list li {
        margin-bottom: 8px;
        color: #444;
      }

      .contact-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 25px;
        color: white;
        text-align: center;
        margin-top: 30px;
      }

      .contact-email {
        font-size: 1.2rem;
        font-weight: bold;
        color: #fff;
        text-decoration: none;
        transition: opacity 0.3s ease;
      }

      .contact-email:hover {
        opacity: 0.8;
      }

      .last-updated {
        text-align: center;
        margin-top: 30px;
        color: #666;
        font-style: italic;
      }

      .highlight {
        background: rgba(102, 126, 234, 0.1);
        padding: 2px 6px;
        border-radius: 4px;
        color: #667eea;
        font-weight: 600;
      }

      .important-note {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        border-left: 4px solid #ff6b6b;
      }

      .playstore-ready {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        border-radius: 15px;
        padding: 20px;
        margin: 20px 0;
        text-align: center;
        border: 2px solid #4ecdc4;
      }

      @media (max-width: 768px) {
        .container {
          padding: 15px;
        }

        .header,
        .content {
          padding: 25px;
        }

        .app-name {
          font-size: 2.2rem;
        }

        .section-title {
          font-size: 1.5rem;
        }

        .app-logo {
          width: 80px;
          height: 80px;
        }
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="header">
        <div class="app-logo">
          <img
            src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d4/Lambang_Kabupaten_Garut.svg/512px-Lambang_Kabupaten_Garut.svg.png"
            alt="Logo SEIMBANG"
          />
        </div>
        <h1 class="app-name">SEIMBANG</h1>
        <p class="app-subtitle">
          Sistem Monitoring Proyek & Realisasi Anggaran
        </p>
        <p class="developer-info">Dikembangkan oleh Global Intermedia</p>
        <p class="developer-info">Terakhir diperbarui 30 Juli 2025</p>
      </div>

      <div class="content">
        <div class="section">
          <h2 class="section-title">Kebijakan Privasi</h2>
          <div class="section-content">
            <p>
              Kebijakan Privasi ini menjelaskan bagaimana aplikasi
              <span class="highlight">SEIMBANG</span> yang dikembangkan oleh
              <span class="highlight">Global Intermedia</span> mengumpulkan,
              menggunakan, menyimpan, dan melindungi informasi pribadi Anda.
            </p>

            <p style="margin-top: 15px">
              <strong>SEIMBANG</strong> adalah aplikasi untuk memantau progres
              proyek lapangan, melacak realisasi anggaran, dan mengelola
              dokumentasi proyek dengan detail lokasi geografis yang akurat.
              Kami berkomitmen penuh untuk melindungi privasi dan keamanan data
              pengguna sesuai dengan Undang-Undang Perlindungan Data Pribadi
              Indonesia dan standar internasional.
            </p>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Tentang Aplikasi SEIMBANG</h2>
          <div class="section-content">
            <p>
              <strong>SEIMBANG</strong> adalah sistem digital terintegrasi yang
              menyediakan:
            </p>
            <div class="data-list">
              <ul>
                <li>
                  <strong>Monitoring Proyek Real-time:</strong> Pemantauan
                  progres fisik dan keuangan proyek secara langsung
                </li>
                <li>
                  <strong>Pelacakan Realisasi Anggaran:</strong> Sistem tracking
                  pengeluaran dan alokasi budget proyek
                </li>
                <li>
                  <strong>Dokumentasi Lapangan:</strong> Pengambilan foto
                  progres dengan metadata lokasi dan waktu
                </li>
                <li>
                  <strong>Pemetaan Lokasi:</strong> Penentuan titik koordinat
                  proyek dengan akurasi tinggi
                </li>
                <li>
                  <strong>Pelaporan Terintegrasi:</strong> Generate laporan
                  komprehensif progres dan keuangan
                </li>
                <li>
                  <strong>Manajemen Tim:</strong> Koordinasi tim lapangan dan
                  supervisor proyek
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Informasi yang Kami Kumpulkan</h2>
          <div class="section-content">
            <p>
              Untuk memastikan fungsi optimal aplikasi SEIMBANG dalam monitoring
              proyek, kami mengumpulkan kategoris informasi berikut:
            </p>

            <div class="data-list">
              <strong>A. Data Akun Pengguna & Profil:</strong>
              <ul>
                <li>Nama lengkap</li>
                <li>Email, nomor telepon, dan informasi kontak</li>
                <li>Username, password terenkripsi, dan preferensi akun</li>
                <li>Riwayat login dan aktivitas akun</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>B. Data Lokasi & Geografis:</strong>
              <ul>
                <li>Koordinat GPS akurat lokasi proyek (latitude/longitude)</li>
                <li>Alamat lengkap dan deskripsi lokasi proyek</li>
                <li>Rute perjalanan tim lapangan (opsional)</li>
                <li>Zona waktu dan informasi geografis terkait</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>C. Data Visual & Dokumentasi:</strong>
              <ul>
                <li>Foto progres proyek dengan timestamp dan geotag</li>
                <li>Gambar teknis, sketsa, dan dokumen visual</li>
                <li>Screenshot QR code untuk tracking material/aset</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>D. Data Proyek & Keuangan:</strong>
              <ul>
                <li>Detail anggaran, alokasi dana, dan realisasi keuangan</li>
                <li>Informasi kontrak, vendor, dan pihak terkait</li>
                <li>Timeline proyek, milestone, dan target completion</li>
                <li>Laporan progres fisik dan evaluasi kinerja</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>E. Data Teknis Perangkat:</strong>
              <ul>
                <li>Model perangkat, versi OS, dan spesifikasi hardware</li>
                <li>Alamat IP, MAC address, dan identifier unik perangkat</li>
                <li>Log error, crash reports, dan data performa aplikasi</li>
                <li>Penggunaan fitur dan pola interaksi pengguna</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Izin Aplikasi yang Diperlukan</h2>
          <div class="section-content">
            <p>
              SEIMBANG memerlukan izin akses berikut untuk fungsi monitoring
              proyek yang optimal:
            </p>

            <div class="permission-card">
              <div class="permission-title">
                <span class="permission-icon">📷</span>
                Akses Kamera
              </div>
              <p><strong>Tujuan Utama:</strong></p>
              <ul style="margin-left: 20px; margin-top: 10px">
                <li>
                  <strong>Scan QR Code:</strong> Membaca kode QR untuk tracking
                  material, peralatan, dan aset proyek
                </li>
                <li>
                  <strong>Dokumentasi Progres:</strong> Mengambil foto
                  before/after dan dokumentasi tahapan konstruksi
                </li>
                <li>
                  <strong>Bukti Lapangan:</strong> Foto kondisi site, material
                  delivery, dan verifikasi pekerjaan
                </li>
                <li>
                  <strong>Laporan Visual:</strong> Gambar pendukung untuk
                  laporan progres dan evaluasi
                </li>
              </ul>
              <p style="margin-top: 10px">
                <strong>Keamanan:</strong> Semua foto disimpan dengan enkripsi
                dan hanya dapat diakses oleh pengguna yang berwenang. Metadata
                lokasi dan waktu otomatis tertanam untuk validasi.
                <strong
                  >Izin ini bersifat opsional dan dapat diaktifkan sesuai
                  kebutuhan pengguna.</strong
                >
              </p>
            </div>

            <div class="permission-card">
              <div class="permission-title">
                <span class="permission-icon">🛰️</span>
                Akses Lokasi (GPS)
              </div>
              <p><strong>Fungsi Kritis:</strong></p>
              <ul style="margin-left: 20px; margin-top: 10px">
                <li>
                  <strong>Penentuan Titik Proyek:</strong> Koordinat GPS akurat
                  untuk pemetaan lokasi kerja
                </li>
                <li>
                  <strong>Geo-fencing:</strong> Memastikan pengambilan data
                  hanya di area proyek yang valid
                </li>
                <li>
                  <strong>Tracking Tim:</strong> Monitoring kehadiran dan
                  mobilitas tim lapangan (real-time)
                </li>
                <li>
                  <strong>Navigasi:</strong> Panduan rute menuju lokasi proyek
                  untuk tim baru
                </li>
              </ul>
              <p style="margin-top: 10px">
                <strong>Akurasi:</strong> Menggunakan GPS precision tinggi untuk
                mapping yang tepat. Data lokasi dienkripsi dan hanya digunakan
                untuk keperluan operasional proyek.
                <strong
                  >Pengguna dapat memilih untuk mengaktifkan atau menonaktifkan
                  akses lokasi sesuai kebutuhan.</strong
                >
              </p>
            </div>

            <div class="permission-card">
              <div class="permission-title">
                <span class="permission-icon">📁</span>
                Akses Penyimpanan
              </div>
              <p><strong>Kebutuhan Storage:</strong></p>
              <ul style="margin-left: 20px; margin-top: 10px">
                <li>
                  <strong>Cache Offline:</strong> Menyimpan data proyek untuk
                  akses tanpa internet
                </li>
                <li>
                  <strong>Backup Lokal:</strong> Backup foto dan dokumen penting
                  di perangkat
                </li>
                <li>
                  <strong>Download Laporan:</strong> Menyimpan laporan PDF,
                  Excel, dan dokumen proyek
                </li>
                <li>
                  <strong>Sync Management:</strong> Mengelola sinkronisasi data
                  antara perangkat dan server
                </li>
              </ul>
              <p style="margin-top: 10px">
                <strong>Fleksibilitas:</strong> Pengguna dapat mengatur
                preferensi penyimpanan dan memilih fitur mana yang ingin
                digunakan.
              </p>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Penggunaan & Pemrosesan Data</h2>
          <div class="section-content">
            <p>
              Data yang dikumpulkan diproses secara legal dan transparan untuk
              tujuan:
            </p>

            <div class="data-list">
              <strong>Operasional Utama:</strong>
              <ul>
                <li>
                  Menyediakan layanan monitoring proyek real-time dan akurat
                </li>
                <li>Melacak progres fisik konstruksi dan realisasi anggaran</li>
                <li>Menghasilkan laporan komprehensif untuk stakeholder</li>
                <li>Memfasilitasi koordinasi tim lapangan dan manajemen</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Peningkatan Layanan:</strong>
              <ul>
                <li>Analisis performa dan optimasi workflow proyek</li>
                <li>Pengembangan fitur berdasarkan kebutuhan pengguna</li>
                <li>Peningkatan akurasi sistem tracking dan reporting</li>
                <li>Maintenance dan troubleshooting aplikasi</li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Kepatuhan & Audit:</strong>
              <ul>
                <li>Memenuhi kewajiban pelaporan regulasi</li>
                <li>Audit trail untuk transparansi dan akuntabilitas</li>
                <li>Compliance dengan standar konstruksi dan keuangan</li>
                <li>Dukungan investigasi atau pemeriksaan</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Perlindungan & Keamanan Data</h2>
          <div class="section-content">
            <p>
              Kami menerapkan sistem keamanan berlapis (multi-layer security)
              untuk melindungi data Anda:
            </p>

            <div class="important-note">
              <strong>🔒 Enkripsi End-to-End:</strong> Semua data sensitif
              dienkripsi menggunakan standar AES-256 dari perangkat hingga
              server, termasuk foto, lokasi, dan informasi keuangan.
            </div>

            <div class="data-list">
              <strong>Infrastruktur Keamanan:</strong>
              <ul>
                <li>
                  <strong>Server Security:</strong> Hosting di data center
                  bersertifikat ISO 27001 dengan monitoring 24/7
                </li>
                <li>
                  <strong>Network Protection:</strong> Firewall enterprise, DDoS
                  protection, dan intrusion detection
                </li>
                <li>
                  <strong>Access Control:</strong> Multi-factor authentication
                  dan role-based access control
                </li>
                <li>
                  <strong>Data Backup:</strong> Automated backup dengan disaster
                  recovery plan
                </li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Privasi by Design:</strong>
              <ul>
                <li>
                  Data minimization - hanya mengumpulkan data yang diperlukan
                </li>
                <li>
                  Purpose limitation - penggunaan data sesuai tujuan yang
                  dinyatakan
                </li>
                <li>
                  Storage limitation - retensi data sesuai periode yang
                  diperlukan
                </li>
                <li>Regular security audit dan vulnerability assessment</li>
              </ul>
            </div>

            <p style="margin-top: 15px">
              <strong>Komitmen:</strong> Data Anda TIDAK AKAN PERNAH dijual,
              disewakan, atau dibagikan kepada pihak ketiga untuk tujuan
              komersial tanpa persetujuan eksplisit Anda.
            </p>

            <div class="important-note">
              <strong>🔒 Kebijakan Pihak Ketiga:</strong> SEIMBANG tidak
              mengumpulkan, menyimpan, atau membagikan data pengguna dengan
              pihak ketiga manapun. Semua data tetap dalam kendali penuh
              instansi pemerintah dan hanya digunakan untuk keperluan internal
              monitoring proyek.
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Hak Pengguna atas Data Pribadi</h2>
          <div class="section-content">
            <p>
              Sesuai dengan UU Perlindungan Data Pribadi, Anda memiliki hak-hak
              berikut:
            </p>

            <div class="data-list">
              <strong>Hak Akses & Transparansi:</strong>
              <ul>
                <li>
                  <strong>Right to Access:</strong> Meminta salinan lengkap data
                  pribadi yang kami simpan
                </li>
                <li>
                  <strong>Right to Information:</strong> Mengetahui bagaimana
                  data Anda diproses dan digunakan
                </li>
                <li>
                  <strong>Data Portability:</strong> Memindahkan data Anda ke
                  platform lain dalam format standar
                </li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Hak Kontrol & Koreksi:</strong>
              <ul>
                <li>
                  <strong>Right to Rectification:</strong> Meminta perbaikan
                  data yang tidak akurat atau tidak lengkap
                </li>
                <li>
                  <strong>Right to Update:</strong> Mengubah informasi profil
                  dan preferensi kapan saja
                </li>
                <li>
                  <strong>Consent Management:</strong> Menarik atau mengubah
                  persetujuan penggunaan data
                </li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Hak Penghapusan:</strong>
              <ul>
                <li>
                  <strong>Right to Erasure:</strong> Meminta penghapusan data
                  pribadi dalam kondisi tertentu
                </li>
                <li>
                  <strong>Account Deletion:</strong> Menghapus akun dan semua
                  data terkait secara permanen
                </li>
                <li>
                  <strong>Selective Deletion:</strong> Menghapus data spesifik
                  yang tidak lagi diperlukan
                </li>
              </ul>
            </div>

            <div class="important-note">
              <strong>⚠️ Catatan Penting:</strong> Beberapa data mungkin perlu
              dipertahankan untuk jangka waktu tertentu sesuai dengan kewajiban
              hukum, regulasi audit, atau keperluan investigasi.
            </div>

            <div class="data-list">
              <strong>Hak Penghapusan Data:</strong>
              <ul>
                <li>
                  <strong>Penghapusan Akun:</strong> Pengguna dapat meminta
                  penghapusan akun dan semua data terkait secara permanen
                  melalui admin sistem
                </li>
                <li>
                  <strong>Penghapusan Data Spesifik:</strong> Pengguna dapat
                  meminta penghapusan data tertentu yang tidak lagi diperlukan
                </li>
                <li>
                  <strong>Proses Penghapusan:</strong> Permintaan penghapusan
                  akan diproses dalam waktu maksimal 30 hari kerja
                </li>
                <li>
                  <strong>Konfirmasi Penghapusan:</strong> Admin akan memberikan
                  konfirmasi tertulis setelah proses penghapusan selesai
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Registrasi & Akses Pengguna</h2>
          <div class="section-content">
            <div class="playstore-ready">
              <strong>🔐 Kebijakan Registrasi:</strong> SEIMBANG adalah aplikasi
              internal yang tidak tersedia untuk registrasi umum. Akses pengguna
              hanya disediakan oleh administrator sistem sesuai dengan kebutuhan
              dan wewenang masing-masing pengguna.
            </div>

            <div class="data-list">
              <strong>Proses Registrasi:</strong>
              <ul>
                <li>
                  <strong>Registrasi Tertutup:</strong> Tidak ada fitur
                  registrasi publik atau self-registration dalam aplikasi
                </li>
                <li>
                  <strong>Pembuatan Akun oleh Admin:</strong> Semua akun
                  pengguna dibuat dan dikelola oleh administrator sistem
                </li>
                <li>
                  <strong>Validasi Identitas:</strong> Setiap pengguna harus
                  melalui proses verifikasi identitas oleh admin
                </li>
                <li>
                  <strong>Penentuan Role & Akses:</strong> Admin menentukan
                  level akses dan wewenang sesuai kebutuhan kerja
                </li>
              </ul>
            </div>

            <div class="data-list">
              <strong>Keamanan Akses:</strong>
              <ul>
                <li>
                  <strong>Kontrol Ketat:</strong> Hanya pengguna yang telah
                  diverifikasi dan disetujui yang dapat mengakses sistem
                </li>
                <li>
                  <strong>Audit Trail:</strong> Semua aktivitas login dan
                  penggunaan sistem dicatat untuk keamanan
                </li>
                <li>
                  <strong>Pembatasan Akses:</strong> Pengguna hanya dapat
                  mengakses fitur sesuai dengan role yang ditentukan
                </li>
              </ul>
            </div>
          </div>
        </div>

        <div class="section">
          <h2 class="section-title">Retensi & Penghapusan Data</h2>
          <div class="section-content">
            <div class="data-list">
              <strong>Periode Penyimpanana Data:</strong>
              <ul>
                <li>
                  <strong>Data Proyek Aktif:</strong> Selama masa konstruksi + 5
                  tahun untuk audit
                </li>
                <li>
                  <strong>Data Keuangan:</strong> 10 tahun sesuai regulasi
                  akuntansi dan perpajakan
                </li>
                <li>
                  <strong>Foto & Dokumentasi:</strong> 7 tahun atau sesuai
                  ketentuan proyek
                </li>
                <li>
                  <strong>Data Pengguna:</strong> Selama akun aktif + 2 tahun
                  setelah deaktivasi untuk keperluan audit
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
