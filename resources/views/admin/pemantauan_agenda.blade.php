@extends('admin.layouts.app')

@section('title', 'Pemantauan Agenda')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Jadwal &amp; agenda kelas
        </h1>
        <p id="agendaPageSubtitle" class="text-xs sm:text-sm text-slate-500 mt-1">
            X IPA 1 &middot; Semester ganjil - Lihat materi pembelajaran setiap pelajaran.
        </p>
    </div>

    {{-- ==================== 3 KARTU INFO RINGKAS KELAS ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="infoJumlahSiswa" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                36 siswa
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="infoRuangKelas" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Ruang 101
            </p>
        </div>

        {{-- Kartu Wali Kelas (Dapat Dipilih) --}}
        <div class="bg-[#EDF4FC]/85 hover:bg-[#E2EEFC] rounded-xl px-5 py-3.5 flex items-center gap-1.5 transition">
            <label for="selectWaliKelas" class="text-xs sm:text-[13px] font-bold text-[#0066FF] whitespace-nowrap cursor-pointer">
                Wali kelas:
            </label>
            <div class="relative flex-1 min-w-0">
                <select
                    id="selectWaliKelas"
                    onchange="handleWaliKelasChange()"
                    aria-label="Pilih wali kelas"
                    class="w-full appearance-none bg-transparent text-xs sm:text-[13px] font-bold text-[#0066FF] pr-5 focus:outline-none cursor-pointer truncate"
                >
                    <option value="Lestari" selected>Lestari</option>
                    <option value="Siti Rahmawati">Siti Rahmawati</option>
                    <option value="Ahmad Fauzi">Ahmad Fauzi</option>
                    <option value="Maya Putri">Maya Putri</option>
                    <option value="Agus Hidayat">Agus Hidayat</option>
                    <option value="Dedi Kurniawan">Dedi Kurniawan</option>
                    <option value="Asep">Asep</option>
                    <option value="Rina Marlina">Rina Marlina</option>
                </select>
                <svg class="w-3.5 h-3.5 text-[#0066FF] absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 10l5 5 5-5z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ==================== KARTU UTAMA JADWAL & AGENDA KELAS ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian, Filter Dropdown & Info Jumlah Data --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-5">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                {{-- Input Pencarian --}}
                <div class="relative w-full sm:w-80">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input
                        id="searchAgendaInput"
                        type="text"
                        onkeyup="handleAgendaFilter()"
                        placeholder="Cari jadwal & agenda kelas..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Semua Kelas --}}
                <div class="relative">
                    <select
                        id="filterAgendaClass"
                        onchange="handleAgendaClassChange()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                        <option value="X IPS 1">X IPS 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                        <option value="XI IPS 1">XI IPS 1</option>
                        <option value="XII RPL 1">XII RPL 1</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <div class="relative">
                    <select
                        id="filterAgendaMonth"
                        onchange="handleAgendaFilter()"
                        aria-label="Filter bulan"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="November 2026" selected>November 2026</option>
                        <option value="Oktober 2026">Oktober 2026</option>
                        <option value="Desember 2026">Desember 2026</option>
                        <option value="">Semua bulan</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Keterangan Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="agendaTopVisibleCount">6</span> dari <span id="agendaTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Jadwal & Agenda Kelas --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">HARI / JAM</th>
                        <th class="py-3.5 px-4">MATA PELAJARAN</th>
                        <th class="py-3.5 px-4">GURU</th>
                        <th class="py-3.5 px-4">MATERI</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="agendaTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="agendaRangeText">1&ndash;6</span> dari <span id="agendaTotalCount">24</span> data
            </p>

            <div id="agendaPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Keterangan Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== TOAST NOTIFIKASI PERUBAHAN WALI KELAS ==================== --}}
    <div
        id="waliKelasToast"
        class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 bg-slate-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg"
    >
        <span class="w-5 h-5 rounded-full bg-[#10B981]/20 text-[#10B981] flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </span>
        <span id="waliKelasToastText">Wali kelas berhasil diperbarui.</span>
    </div>

    {{-- ==================== MODAL DETAIL JADWAL & AGENDA KELAS ==================== --}}
    <div
        id="agendaDetailModal"
        onclick="handleBackdropClick(event, 'agendaDetailModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[640px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail agenda pembelajaran
                    </h2>
                    <p id="detailAgendaSub" class="text-xs text-slate-400 mt-1">
                        X IPA 1 &middot; Selasa &middot; Jam 1&ndash;2
                    </p>
                </div>
                <span id="detailAgendaBadge"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-5">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran</p>
                    <p id="detailMapel" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Guru Pengampu</p>
                    <p id="detailGuru" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Wali Kelas</p>
                    <p id="detailWaliKelas" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Ruang Kelas</p>
                    <p id="detailRuangKelas" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Materi Pembelajaran</p>
                    <p id="detailMateri" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Catatan &amp; Keterangan</p>
                    <p id="detailCatatan" class="text-xs text-slate-600 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            {{-- Kotak Informasi Biru Muda --}}
            <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF] mb-6">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <p id="detailPresensiSiswa" class="text-xs font-medium leading-relaxed">
                    Kehadiran siswa: 35 hadir, 1 izin, 0 sakit, 0 alpa.
                </p>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    onclick="closeModal('agendaDetailModal')"
                    class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const rowsPerPage = 6;
        let toastTimer = null;

        const classMetadata = {
            'X IPA 1': { siswa: '36 siswa', ruang: 'Ruang 101', waliName: 'Lestari', label: 'X IPA 1' },
            'X IPA 2': { siswa: '35 siswa', ruang: 'Ruang 102', waliName: 'Ahmad Fauzi', label: 'X IPA 2' },
            'X IPS 1': { siswa: '34 siswa', ruang: 'Ruang 103', waliName: 'Maya Putri', label: 'X IPS 1' },
            'XI IPA 1': { siswa: '36 siswa', ruang: 'Ruang 201', waliName: 'Siti Rahmawati', label: 'XI IPA 1' },
            'XI IPS 1': { siswa: '33 siswa', ruang: 'Ruang 202', waliName: 'Agus Hidayat', label: 'XI IPS 1' },
            'XII RPL 1': { siswa: '36 siswa', ruang: 'Lab RPL 1', waliName: 'Asep', label: 'XII RPL 1' },
        };

        const agendaScheduleList = [
            { id: 1, hari: 'Selasa', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Sistem persamaan', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Pembelajaran berjalan sesuai RPP dan latihan soal dikerjakan berkelompok.', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 2, hari: 'Selasa', jam: '1–2', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Teks eksposisi', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Diskusi konsep dan pengerjaan modul praktikum.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 3, hari: 'Selasa', jam: '1–2', mapel: 'Bahasa Indonesia', guru: 'Maya Putri', materi: 'Sistem persamaan', status: 'Tidak Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Guru izin dinas luar; tugas mandiri diberikan melalui ketua kelas.', presensi: '34 hadir, 1 izin, 1 sakit, 0 alpa' },
            { id: 4, hari: 'Rabu', jam: '1–2', mapel: 'Biologi', guru: 'Lestari', materi: 'Struktur & fungsi sel', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Pengamatan preparat sel menggunakan mikroskop.', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 5, hari: 'Rabu', jam: '3–4', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Ikatan kimia dan kovalen', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Latihan menggambar struktur Lewis.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 6, hari: 'Kamis', jam: '1–2', mapel: 'Bahasa Inggris', guru: 'Dedi Kurniawan', materi: 'Narrative text & vocabulary', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Presentasi kelompok ringkasan cerita.', presensi: '34 hadir, 2 izin, 0 sakit, 0 alpa' },

            { id: 7, hari: 'Senin', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Pertidaksamaan nilai mutlak', status: 'Hadir', kelas: 'X IPA 2', bulan: 'November 2026', catatan: 'Kuis singkat 15 menit di awal sesi.', presensi: '34 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 8, hari: 'Senin', jam: '3–4', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Besaran dan satuan', status: 'Hadir', kelas: 'X IPA 2', bulan: 'November 2026', catatan: 'Praktik pengukuran jangka sorong.', presensi: '35 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 9, hari: 'Selasa', jam: '3–4', mapel: 'Bahasa Indonesia', guru: 'Maya Putri', materi: 'Teks laporan hasil observasi', status: 'Hadir', kelas: 'X IPS 1', bulan: 'November 2026', catatan: 'Menyusun kerangka laporan observasi lingkungan sekolah.', presensi: '33 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 10, hari: 'Rabu', jam: '1–2', mapel: 'Ekonomi', guru: 'Rina Marlina', materi: 'Masalah pokok ekonomi', status: 'Tidak Hadir', kelas: 'X IPS 1', bulan: 'November 2026', catatan: 'Guru sakit; penugasan merangkum bab 2.', presensi: '32 hadir, 1 izin, 1 sakit, 0 alpa' },
            { id: 11, hari: 'Kamis', jam: '3–4', mapel: 'Biologi', guru: 'Lestari', materi: 'Jaringan tumbuhan', status: 'Hadir', kelas: 'XI IPA 1', bulan: 'November 2026', catatan: 'Identifikasi jaringan meristem dan dewasa.', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 12, hari: 'Jumat', jam: '1–2', mapel: 'Pemrograman Berbasis Object', guru: 'Asep', materi: 'Class, Object & Inheritance', status: 'Hadir', kelas: 'XII RPL 1', bulan: 'November 2026', catatan: 'Implementasi kode Java di Lab RPL 1.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },

            { id: 13, hari: 'Senin', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Sistem persamaan tiga variabel', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Pembahasan metode eliminasi substitusi.', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 14, hari: 'Senin', jam: '3–4', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Gerak lurus beraturan', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Analisis grafik jarak terhadap waktu.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 15, hari: 'Selasa', jam: '3–4', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Konfigurasi elektron', status: 'Hadir', kelas: 'X IPA 2', bulan: 'November 2026', catatan: 'Latihan penentuan golongan dan periode.', presensi: '34 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 16, hari: 'Rabu', jam: '3–4', mapel: 'Sejarah', guru: 'Dedi Kurniawan', materi: 'Konsep ruang dan waktu', status: 'Hadir', kelas: 'X IPS 1', bulan: 'November 2026', catatan: 'Diskusi kronologi sejarah lokal.', presensi: '33 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 17, hari: 'Kamis', jam: '1–2', mapel: 'Matematika Lanjut', guru: 'Siti Rahmawati', materi: 'Polinomial dan teorema sisa', status: 'Hadir', kelas: 'XI IPA 1', bulan: 'November 2026', catatan: 'Latihan pembagian suku banyak.', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 18, hari: 'Jumat', jam: '3–4', mapel: 'Basis Data', guru: 'Asep', materi: 'Normalisasi tabel & relasi ERD', status: 'Hadir', kelas: 'XII RPL 1', bulan: 'November 2026', catatan: 'Perancangan skema database proyek akhir.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },

            { id: 19, hari: 'Senin', jam: '1–2', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Laju reaksi kimia', status: 'Hadir', kelas: 'XI IPS 1', bulan: 'November 2026', catatan: 'Simulasi faktor yang memengaruhi laju reaksi.', presensi: '32 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 20, hari: 'Selasa', jam: '1–2', mapel: 'Bahasa Indonesia', guru: 'Maya Putri', materi: 'Teks prosedur kompleks', status: 'Hadir', kelas: 'XI IPA 1', bulan: 'November 2026', catatan: 'Analisis kebahasaan teks prosedur.', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 21, hari: 'Rabu', jam: '1–2', mapel: 'Biologi', guru: 'Lestari', materi: 'Keanekaragaman hayati', status: 'Tidak Hadir', kelas: 'X IPA 2', bulan: 'November 2026', catatan: 'Guru mengikuti pelatihan kurikulum.', presensi: '34 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 22, hari: 'Kamis', jam: '3–4', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Dinamika gerak & Hukum Newton', status: 'Hadir', kelas: 'XI IPA 1', bulan: 'November 2026', catatan: 'Penyelesaian soal gaya gesek.', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 23, hari: 'Jumat', jam: '1–2', mapel: 'Bahasa Indonesia', guru: 'Dedi Kurniawan', materi: 'Teks argumentasi', status: 'Hadir', kelas: 'XI IPS 1', bulan: 'November 2026', catatan: 'Debat terbimbing antar kelompok.', presensi: '31 hadir, 2 izin, 0 sakit, 0 alpa' },
            { id: 24, hari: 'Jumat', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Fungsi komposisi dan invers', status: 'Hadir', kelas: 'X IPA 1', bulan: 'November 2026', catatan: 'Evaluasi harian akhir pekan.', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
        ];

        function getActiveClassKey() {
            return document.getElementById('filterAgendaClass').value || 'X IPA 1';
        }

        function getAgendaStatusBadgeHtml(status) {
            if (status === 'Hadir') {
                return `<span class="inline-flex items-center justify-center min-w-[84px] px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>`;
            }
            return `<span class="inline-flex items-center justify-center min-w-[84px] px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">Tidak Hadir</span>`;
        }

        function handleAgendaClassChange() {
            const activeKey = getActiveClassKey();
            const meta = classMetadata[activeKey];

            document.getElementById('agendaPageSubtitle').textContent =
                `${meta.label} \u00B7 Semester ganjil - Lihat materi pembelajaran setiap pelajaran.`;
            document.getElementById('infoJumlahSiswa').textContent = meta.siswa;
            document.getElementById('infoRuangKelas').textContent = meta.ruang;
            document.getElementById('selectWaliKelas').value = meta.waliName;

            currentPage = 1;
            renderAgendaTable();
        }

        function handleWaliKelasChange() {
            const activeKey = getActiveClassKey();
            const selectedWali = document.getElementById('selectWaliKelas').value;

            if (classMetadata[activeKey]) {
                classMetadata[activeKey].waliName = selectedWali;
            }

            showWaliToast(`Wali kelas ${activeKey} diatur ke ${selectedWali}`);
        }

        function showWaliToast(message) {
            const toast = document.getElementById('waliKelasToast');
            document.getElementById('waliKelasToastText').textContent = message;
            toast.classList.remove('hidden');
            toast.classList.add('flex');

            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2600);
        }

        function handleAgendaFilter() {
            currentPage = 1;
            renderAgendaTable();
        }

        function goToAgendaPage(page) {
            currentPage = page;
            renderAgendaTable();
        }

        function renderAgendaTable() {
            const keyword = document.getElementById('searchAgendaInput').value.toLowerCase();
            const classFilter = document.getElementById('filterAgendaClass').value;
            const monthFilter = document.getElementById('filterAgendaMonth').value;

            const filtered = agendaScheduleList.filter(item => {
                const matchKeyword =
                    item.hari.toLowerCase().includes(keyword) ||
                    item.mapel.toLowerCase().includes(keyword) ||
                    item.guru.toLowerCase().includes(keyword) ||
                    item.materi.toLowerCase().includes(keyword) ||
                    item.status.toLowerCase().includes(keyword);
                const matchClass = !classFilter || item.kelas === classFilter;
                const matchMonth = !monthFilter || item.bulan === monthFilter;

                return matchKeyword && matchClass && matchMonth;
            });

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const visibleSlice = filtered.slice(startIndex, startIndex + rowsPerPage);

            const tbody = document.getElementById('agendaTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada jadwal atau agenda kelas yang sesuai dengan filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="font-bold text-slate-800">${item.hari}</span>
                            <span class="text-slate-400"> &middot; ${item.jam}</span>
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.mapel}
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.guru}
                        </td>
                        <td class="py-4 px-4 text-slate-500">
                            ${item.materi}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${getAgendaStatusBadgeHtml(item.status)}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                title="Lihat detail agenda"
                                onclick="openAgendaDetailModal(${item.id})"
                                class="inline-flex items-center justify-center p-1.5 rounded-lg text-slate-700 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;

            document.getElementById('agendaTopVisibleCount').textContent = visibleSlice.length;
            document.getElementById('agendaTopTotalCount').textContent = totalFiltered;
            document.getElementById('agendaRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('agendaTotalCount').textContent = totalFiltered;

            renderAgendaPagination(totalPages);
        }

        function renderAgendaPagination(totalPages) {
            const container = document.getElementById('agendaPaginationControls');
            const prevDisabled = currentPage === 1;
            const nextDisabled = currentPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToAgendaPage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentPage
                    ? `<button type="button" onclick="goToAgendaPage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToAgendaPage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToAgendaPage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function openAgendaDetailModal(id) {
            const item = agendaScheduleList.find(r => r.id === id);
            if (!item) return;

            const classInfo = classMetadata[item.kelas] || classMetadata['X IPA 1'];

            document.getElementById('detailAgendaSub').textContent =
                `${item.kelas} \u00B7 ${item.hari} \u00B7 Jam ${item.jam} (${item.bulan})`;
            document.getElementById('detailAgendaBadge').innerHTML = getAgendaStatusBadgeHtml(item.status);
            document.getElementById('detailMapel').textContent = item.mapel;
            document.getElementById('detailGuru').textContent = item.guru;
            document.getElementById('detailWaliKelas').textContent = classInfo.waliName;
            document.getElementById('detailRuangKelas').textContent = classInfo.ruang;
            document.getElementById('detailMateri').textContent = item.materi;
            document.getElementById('detailCatatan').textContent = item.catatan;
            document.getElementById('detailPresensiSiswa').textContent = `Kehadiran siswa: ${item.presensi}.`;

            const modal = document.getElementById('agendaDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function handleBackdropClick(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('agendaDetailModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderAgendaTable();
        });
    </script>
@endsection