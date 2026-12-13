@extends('layouts.app')

@section('title', 'Panduan & Tata Tertib - Inventaris Lab SMKN 6')

@section('content')
<section class="bg-white border-bottom py-5">
    <div class="container py-lg-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-info-circle-fill me-1"></i> Panduan & Tata Tertib Lab SMKN 6
                </span>
                <h1 class="display-6 fw-bold text-dark mb-3">Panduan Cek Alat & Tata Tertib Laboratorium</h1>
                <p class="lead text-secondary mb-0">Informasi praktis bagi siswa dan guru SMKN 6 untuk mengecek ketersediaan perangkat praktikum, memahami status kelayakan alat, serta melaporkan kendala perangkat ke petugas lab.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                    <a href="{{ route('katalog') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-medium shadow-sm">
                        <i class="bi bi-grid me-1"></i> Buka Katalog
                    </a>
                    <a href="#pengaduan-wa" class="btn btn-outline-success rounded-pill px-4 py-2 fw-medium">
                        <i class="bi bi-whatsapp me-1"></i> Lapor Kendala
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="mb-4">
            <h2 class="h4 fw-bold text-dark mb-1">Cara Mengecek Perangkat di Portal</h2>
            <p class="text-secondary mb-0">Empat langkah mudah sebelum menggunakan perangkat praktikum di ruang laboratorium.</p>
        </div>

        <div class="row g-3 g-md-4 mb-5">
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center fw-bold mb-3" style="width: 42px; height: 42px;">1</div>
                    <h5 class="fw-bold text-dark h6">Masuk ke Katalog Alat</h5>
                    <p class="text-secondary small mb-0">Buka menu Katalog Alat untuk melihat seluruh daftar perangkat praktikum yang tersedia di lab SMKN 6.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center fw-bold mb-3" style="width: 42px; height: 42px;">2</div>
                    <h5 class="fw-bold text-dark h6">Cari & Filter Ruangan</h5>
                    <p class="text-secondary small mb-0">Gunakan kolom pencarian nama atau kode ID alat (contoh: ALT-001), lalu filter sesuai ruangan lab tujuan.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center fw-bold mb-3" style="width: 42px; height: 42px;">3</div>
                    <h5 class="fw-bold text-dark h6">Cek Detail & Status</h5>
                    <p class="text-secondary small mb-0">Buka halaman detail perangkat untuk memastikan statusnya Baik serta melihat tanggal pengecekan terakhir.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                    <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center fw-bold mb-3" style="width: 42px; height: 42px;">4</div>
                    <h5 class="fw-bold text-dark h6">Konfirmasi ke Petugas Lab</h5>
                    <p class="text-secondary small mb-0">Sebutkan atau tunjukkan kode ID alat kepada petugas lab di ruangan terkait untuk pencatatan pemakaian.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold text-dark mb-1">Arti Status Kondisi Alat</h3>
                        <p class="text-secondary small mb-4">Keterangan label warna kondisi perangkat pada katalog.</p>

                        <div class="d-grid gap-3">
                            <div class="p-3 border rounded-4 bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-bold text-dark small">Siap Digunakan</span>
                                    <span class="badge bg-success rounded-pill px-3 py-1">Baik</span>
                                </div>
                                <p class="text-secondary small mb-0">Perangkat sudah dicek oleh petugas lab, berfungsi normal, dan aman dipakai untuk kegiatan praktikum.</p>
                            </div>

                            <div class="p-3 border rounded-4 bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-bold text-dark small">Dalam Pemeliharaan</span>
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Perbaikan</span>
                                </div>
                                <p class="text-secondary small mb-0">Perangkat sedang diservis, dikalibrasi, atau diperbarui sistemnya oleh petugas lab sehingga belum bisa dipinjam.</p>
                            </div>

                            <div class="p-3 border rounded-4 bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="fw-bold text-dark small">Tidak Layak Pakai</span>
                                    <span class="badge bg-danger rounded-pill px-3 py-1">Rusak</span>
                                </div>
                                <p class="text-secondary small mb-0">Perangkat mengalami kerusakan komponen dan sementara dilarang digunakan hingga penggantian selesai.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold text-dark mb-1">Tata Tertib Penggunaan Alat Lab</h3>
                        <p class="text-secondary small mb-4">Aturan bersama untuk menjaga kenyamanan dan keamanan perangkat praktikum.</p>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 py-3 d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Gunakan Sesuai Instruksi Praktikum</h6>
                                    <p class="text-secondary small mb-0">Pastikan pemasangan kabel, sumber daya, dan pengaturan perangkat mengikuti arahan guru maupun panduan modul.</p>
                                </div>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Jangan Memindahkan Alat Tanpa Izin</h6>
                                    <p class="text-secondary small mb-0">Setiap alat sudah didata berdasarkan ruangan masing-masing dan tidak boleh dipindahkan ke lab lain tanpa seizin petugas lab.</p>
                                </div>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Segera Lapor Jika Terjadi Kendala</h6>
                                    <p class="text-secondary small mb-0">Jika menemukan perangkat error, kabel putus, atau tidak menyala, segera lapor ke petugas lab atau melalui layanan pengaduan WhatsApp di bawah.</p>
                                </div>
                            </li>
                            <li class="list-group-item px-0 py-3 d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-primary fs-5 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Rapikan Perangkat Setelah Selesai</h6>
                                    <p class="text-secondary small mb-0">Matikan perangkat komputer atau alat elektronik sesuai prosedur dan kembalikan perlengkapan ke meja atau lemari semula.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="pengaduan-wa" class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-5">
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 mb-3 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> Layanan Pengaduan Cepat
                        </span>
                        <h3 class="h4 fw-bold text-dark mb-2">Lapor Kerusakan Alat ke Petugas Lab</h3>
                        <p class="text-secondary small mb-4">Menemukan perangkat bermasalah saat jam praktikum? Kirim laporan cepat ke WhatsApp layanan petugas lab SMKN 6 agar status alat segera diperbarui dan ditangani.</p>

                        <div class="p-3 rounded-4 bg-light border mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success text-white rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                    <i class="bi bi-headset fs-5"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">Petugas Lab SMKN 6</div>
                                    <div class="text-success fw-semibold small">+62 895-6108-00203</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">Senin - Jumat, 07.00 - 15.30 WIB</div>
                                </div>
                            </div>
                        </div>

                        <a href="https://wa.me/62895610800203?text=Halo%20Petugas%20Lab%20SMKN%206%2C%20saya%20ingin%20melaporkan%20kendala%20perangkat%20laboratorium." target="_blank" class="btn btn-outline-success rounded-pill px-4 fw-medium w-100">
                            <i class="bi bi-whatsapp me-1"></i> Chat Langsung via WhatsApp
                        </a>
                    </div>

                    <div class="col-lg-7">
                        <div class="p-4 rounded-4 bg-light border">
                            <h5 class="fw-bold text-dark h6 mb-1">Buat Format Laporan WhatsApp</h5>
                            <p class="text-muted small mb-3">Isi data singkat di bawah ini untuk otomatis membuat pesan laporan ke petugas lab.</p>

                            <form id="waReportForm" class="row g-3">
                                <div class="col-sm-6">
                                    <label for="waReporter" class="form-label small fw-semibold text-secondary mb-1">Nama & Kelas / Jabatan</label>
                                    <input type="text" id="waReporter" class="form-control bg-white" placeholder="Contoh: Raka - XI TKJ 1" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="waToolId" class="form-label small fw-semibold text-secondary mb-1">ID / Nama Alat</label>
                                    <input type="text" id="waToolId" class="form-control bg-white" placeholder="Contoh: ALT-002 - UPS Prolink" required>
                                </div>
                                <div class="col-12">
                                    <label for="waRoom" class="form-label small fw-semibold text-secondary mb-1">Ruangan Laboratorium</label>
                                    <input type="text" id="waRoom" class="form-control bg-white" placeholder="Contoh: Lab Jaringan Komputer" required>
                                </div>
                                <div class="col-12">
                                    <label for="waIssue" class="form-label small fw-semibold text-secondary mb-1">Keterangan Kendala / Kerusakan</label>
                                    <textarea id="waIssue" rows="2" class="form-control bg-white" placeholder="Tuliskan keluhan perangkat secara singkat..." required></textarea>
                                </div>
                                <div class="col-12 d-flex flex-wrap gap-2">
                                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-medium">
                                        <i class="bi bi-whatsapp me-1"></i> Kirim Laporan ke WhatsApp
                                    </button>
                                    <button type="reset" class="btn btn-light border rounded-pill px-3 text-secondary">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const waForm = document.getElementById('waReportForm');
    if (!waForm) return;

    waForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const reporter = document.getElementById('waReporter').value.trim();
        const toolId = document.getElementById('waToolId').value.trim();
        const room = document.getElementById('waRoom').value.trim();
        const issue = document.getElementById('waIssue').value.trim();

        const message = [
            'Halo Petugas Lab SMKN 6, saya ingin melaporkan kendala alat lab:',
            '',
            `Pelapor: ${reporter}`,
            `Perangkat: ${toolId}`,
            `Lokasi Lab: ${room}`,
            `Kendala: ${issue}`
        ].join('\n');

        const waUrl = `https://wa.me/62895610800203?text=${encodeURIComponent(message)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    });
});
</script>
@endsection