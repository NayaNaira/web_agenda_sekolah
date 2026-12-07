@extends('ketua_kelas.layouts.app')

@section('title', 'Riwayat Konfirmasi')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Riwayat konfirmasi
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Catatan konfirmasi kehadiran guru kelas X IPA 1 oleh Andi Pratama.
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statConfirmationMonthLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                12 konfirmasi bulan ini
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                X IPA 1
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Oleh ketua kelas
            </p>
        </div>
    </div>

    {{-- ==================== KARTU UTAMA TABEL RIWAYAT KONFIRMASI ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian, Filter & Info Jumlah Data --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-5">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                {{-- Input Pencarian --}}
                <div class="relative w-full sm:w-80">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input
                        id="searchHistoryInput"
                        type="text"
                        onkeyup="handleHistoryFilter()"
                        placeholder="Cari riwayat konfirmasi..."
                        aria-label="Cari riwayat konfirmasi"
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Kelas --}}
                <div class="relative">
                    <select
                        id="filterHistoryClass"
                        onchange="handleHistoryFilter()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <div class="relative">
                    <select
                        id="filterHistoryMonth"
                        onchange="handleHistoryFilter()"
                        aria-label="Filter bulan"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="November 2026" selected>November 2026</option>
                        <option value="Oktober 2026">Oktober 2026</option>
                        <option value="September 2026">September 2026</option>
                        <option value="">Semua bulan</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Info Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="historyTopVisibleCount">6</span> dari <span id="historyTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Riwayat Konfirmasi --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[720px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">TANGGAL</th>
                        <th class="py-3.5 px-4">GURU</th>
                        <th class="py-3.5 px-4">MATA PELAJARAN</th>
                        <th class="py-3.5 px-4">JAM</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="historyTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="historyRangeText">1&ndash;6</span> dari <span id="historyTotalCount">24</span> data
            </p>

            <div id="historyPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL: LIHAT DETAIL RIWAYAT KONFIRMASI ==================== --}}
    <div
        id="viewConfirmationDetailModal"
        onclick="handleBackdropClick(event, 'viewConfirmationDetailModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="viewDetailTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[580px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 id="viewDetailTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail riwayat konfirmasi
                    </h2>
                    <p id="viewDetailSub" class="text-xs text-slate-400 mt-1">
                        24 Nov 2026 &middot; X IPA 1 &middot; Jam 1&ndash;2
                    </p>
                </div>
                <span id="viewDetailBadge"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-5">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Guru Pengajar</p>
                    <p id="viewDetailGuru" class="font-bold text-slate-800 mt-1">Siti Rahmawati</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran</p>
                    <p id="viewDetailMapel" class="font-bold text-slate-800 mt-1">Matematika</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Status Kehadiran Guru</p>
                    <p id="viewDetailKehadiran" class="font-bold text-slate-800 mt-1">Hadir di kelas</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Waktu Konfirmasi</p>
                    <p id="viewDetailWaktu" class="font-bold text-[#0066FF] mt-1">07:15 WIB</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Catatan Tambahan Ketua Kelas</p>
                    <p id="viewDetailCatatan" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF] mb-6">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <p id="viewDetailVerifier" class="text-xs font-medium leading-relaxed">
                    Dikonfirmasi oleh Andi Pratama (Ketua Kelas X IPA 1).
                </p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button
                    type="button"
                    onclick="closeModal('viewConfirmationDetailModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>

                <a
                    href="{{ url('/ketua_kelas/konfirmasi_guru') }}"
                    class="w-full sm:w-52 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm text-center shadow-xs transition"
                >
                    Konfirmasi kehadiran baru
                </a>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const confirmationHistoryData = [
            // November 2026 (24 data)
            { id: 1,  tanggal: '24 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Siti Rahmawati', mapel: 'Matematika',         jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:10 WIB', catatan: 'Guru masuk tepat waktu dan menyampaikan materi Persamaan Linear Tiga Variabel.' },
            { id: 2,  tanggal: '23 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Ahmad Fauzi',    mapel: 'Fisika',             jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:48 WIB', catatan: 'Praktikum singkat Hukum Newton berjalan kondusif di kelas.' },
            { id: 3,  tanggal: '21 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Dewi Lestari',   mapel: 'Bahasa Indonesia',   jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:35 WIB', catatan: 'Siswa mengerjakan latihan analisis teks eksposisi secara berkelompok.' },
            { id: 4,  tanggal: '20 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Rina Kusuma',    mapel: 'Kimia',              jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:12 WIB', catatan: 'Pembahasan ikatan ion dan kovalen selesai sesuai target jam pelajaran.' },
            { id: 5,  tanggal: '19 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Hendra Wijaya',  mapel: 'Biologi',            jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:50 WIB', catatan: 'Materi klasifikasi makhluk hidup dan pengamatan preparat.' },
            { id: 6,  tanggal: '18 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Maya Sari',      mapel: 'Bahasa Inggris',     jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:32 WIB', catatan: 'Diskusi narrative text dan presentasi kelompok 1–3.' },

            { id: 7,  tanggal: '17 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Siti Rahmawati', mapel: 'Matematika',         jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:14 WIB', catatan: 'Latihan soal SPLDV halaman 42–44.' },
            { id: 8,  tanggal: '16 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Bambang Sutrisno', mapel: 'Sejarah',          jam: '7–8', status: 'Belum hadir',  kehadiran: 'Belum hadir (tugas mandiri)', waktu: '12:40 WIB', catatan: 'Guru berhalangan hadir karena rapat dinas, kelas mengerjakan tugas rangkuman.' },
            { id: 9,  tanggal: '14 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Ahmad Fauzi',    mapel: 'Fisika',             jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:45 WIB', catatan: 'Pembahasan soal vektor dan resultan gaya.' },
            { id: 10, tanggal: '13 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Rina Kusuma',    mapel: 'Kimia',              jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:11 WIB', catatan: 'Kuis singkat konfigurasi elektron berjalan lancar.' },
            { id: 11, tanggal: '12 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Dewi Lestari',   mapel: 'Bahasa Indonesia',   jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:33 WIB', catatan: 'Membahas struktur teks anekdot.' },
            { id: 12, tanggal: '11 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Hendra Wijaya',  mapel: 'Biologi',            jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:49 WIB', catatan: 'Materi virus dan peranannya dalam kehidupan.' },

            { id: 13, tanggal: '10 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Maya Sari',      mapel: 'Bahasa Inggris',     jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:30 WIB', catatan: 'Latihan listening dan vocabulary building.' },
            { id: 14, tanggal: '09 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Siti Rahmawati', mapel: 'Matematika',         jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:09 WIB', catatan: 'Pengenalan sistem pertidaksamaan linear.' },
            { id: 15, tanggal: '07 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Ahmad Fauzi',    mapel: 'Fisika',             jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:52 WIB', catatan: 'Materi gerak lurus berubah beraturan (GLBB).' },
            { id: 16, tanggal: '06 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Rina Kusuma',    mapel: 'Kimia',              jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:13 WIB', catatan: 'Pembahasan tabel periodik unsur.' },
            { id: 17, tanggal: '05 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Dewi Lestari',   mapel: 'Bahasa Indonesia',   jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:36 WIB', catatan: 'Review tugas menulis teks laporan hasil observasi.' },
            { id: 18, tanggal: '04 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Hendra Wijaya',  mapel: 'Biologi',            jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:47 WIB', catatan: 'Diskusi keanekaragaman hayati tingkat gen dan jenis.' },

            { id: 19, tanggal: '03 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Siti Rahmawati', mapel: 'Matematika',         jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:10 WIB', catatan: 'Pembahasan ulangan harian bab fungsi.' },
            { id: 20, tanggal: '03 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Maya Sari',      mapel: 'Bahasa Inggris',     jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:34 WIB', catatan: 'Praktik speaking dialog perkenalan.' },
            { id: 21, tanggal: '02 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Ahmad Fauzi',    mapel: 'Fisika',             jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:46 WIB', catatan: 'Materi gerak lurus beraturan (GLB).' },
            { id: 22, tanggal: '02 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Bambang Sutrisno', mapel: 'Sejarah',          jam: '7–8', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '12:35 WIB', catatan: 'Materi kerajaan Hindu-Buddha di Nusantara.' },
            { id: 23, tanggal: '01 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Rina Kusuma',    mapel: 'Kimia',              jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:15 WIB', catatan: 'Pengenalan struktur atom dan nomor massa.' },
            { id: 24, tanggal: '01 Nov 2026', bulan: 'November 2026', kelas: 'X IPA 1', guru: 'Dewi Lestari',   mapel: 'Bahasa Indonesia',   jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:31 WIB', catatan: 'Kaidah kebahasaan teks laporan observasi.' },

            // Oktober 2026
            { id: 25, tanggal: '29 Okt 2026', bulan: 'Oktober 2026',  kelas: 'X IPA 1', guru: 'Siti Rahmawati', mapel: 'Matematika',         jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:12 WIB', catatan: 'Materi nilai mutlak dan persamaan linear satu variabel.' },
            { id: 26, tanggal: '27 Okt 2026', bulan: 'Oktober 2026',  kelas: 'X IPA 1', guru: 'Ahmad Fauzi',    mapel: 'Fisika',             jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:50 WIB', catatan: 'Pengukuran besaran pokok menggunakan jangka sorong.' },
            { id: 27, tanggal: '24 Okt 2026', bulan: 'Oktober 2026',  kelas: 'X IPA 1', guru: 'Maya Sari',      mapel: 'Bahasa Inggris',     jam: '5–6', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '10:33 WIB', catatan: 'Pembahasan expression of congratulation.' },

            // September 2026
            { id: 28, tanggal: '25 Sep 2026', bulan: 'September 2026', kelas: 'X IPA 1', guru: 'Rina Kusuma',   mapel: 'Kimia',              jam: '1–2', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '07:11 WIB', catatan: 'Keselamatan kerja di laboratorium kimia.' },
            { id: 29, tanggal: '22 Sep 2026', bulan: 'September 2026', kelas: 'X IPA 1', guru: 'Hendra Wijaya', mapel: 'Biologi',            jam: '3–4', status: 'Dikonfirmasi', kehadiran: 'Hadir di kelas', waktu: '08:48 WIB', catatan: 'Metode ilmiah dan ruang lingkup biologi.' }
        ];

        const ITEMS_PER_PAGE = 6;
        let currentPage = 1;
        let filteredHistoryData = [];

        function getStatusBadgeHtml(status) {
            if (status === 'Dikonfirmasi') {
                return `
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#ECFDF5] text-[#059669]">
                        Dikonfirmasi
                    </span>
                `;
            }

            return `
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FEF3C7] text-[#D97706]">
                    ${status}
                </span>
            `;
        }

        function handleHistoryFilter() {
            const query = document.getElementById('searchHistoryInput').value.trim().toLowerCase();
            const selectedClass = document.getElementById('filterHistoryClass').value;
            const selectedMonth = document.getElementById('filterHistoryMonth').value;

            filteredHistoryData = confirmationHistoryData.filter((item) => {
                const matchQuery = !query ||
                    item.tanggal.toLowerCase().includes(query) ||
                    item.guru.toLowerCase().includes(query) ||
                    item.mapel.toLowerCase().includes(query) ||
                    item.status.toLowerCase().includes(query);

                const matchClass = !selectedClass || item.kelas === selectedClass;
                const matchMonth = !selectedMonth || item.bulan === selectedMonth;

                return matchQuery && matchClass && matchMonth;
            });

            currentPage = 1;
            renderHistoryTable();
        }

        function renderHistoryTable() {
            const tbody = document.getElementById('historyTableBody');
            const total = filteredHistoryData.length;
            const totalPages = Math.max(1, Math.ceil(total / ITEMS_PER_PAGE));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIdx = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIdx = Math.min(startIdx + ITEMS_PER_PAGE, total);
            const pageItems = filteredHistoryData.slice(startIdx, endIdx);

            document.getElementById('historyTopVisibleCount').textContent = pageItems.length;
            document.getElementById('historyTopTotalCount').textContent = total;
            document.getElementById('historyTotalCount').textContent = total;
            document.getElementById('historyRangeText').innerHTML = total === 0
                ? '0'
                : `${startIdx + 1}&ndash;${endIdx}`;

            if (pageItems.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400 text-xs sm:text-sm">
                            Tidak ada riwayat konfirmasi yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = pageItems.map((item) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${item.tanggal}</td>
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${item.guru}</td>
                        <td class="py-4 px-4 text-slate-600">${item.mapel}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.jam}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${getStatusBadgeHtml(item.status)}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                onclick="openDetailModal(${item.id})"
                                title="Lihat detail"
                                aria-label="Lihat detail konfirmasi ${item.guru} tanggal ${item.tanggal}"
                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-slate-500 hover:text-[#0066FF] hover:bg-[#EDF4FC] transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            renderPaginationControls(totalPages);
        }

        function renderPaginationControls(totalPages) {
            const container = document.getElementById('historyPaginationControls');
            let html = '';

            html += `
                <button
                    type="button"
                    onclick="goToPage(${currentPage - 1})"
                    ${currentPage === 1 ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                </button>
            `;

            for (let page = 1; page <= totalPages; page++) {
                const isActive = page === currentPage;
                html += `
                    <button
                        type="button"
                        onclick="goToPage(${page})"
                        aria-label="Halaman ${page}"
                        aria-current="${isActive ? 'page' : 'false'}"
                        class="w-8 h-8 rounded-lg text-xs font-semibold flex items-center justify-center transition cursor-pointer ${
                            isActive
                                ? 'bg-[#0066FF] text-white shadow-xs'
                                : 'text-slate-600 hover:bg-slate-100'
                        }"
                    >
                        ${page}
                    </button>
                `;
            }

            html += `
                <button
                    type="button"
                    onclick="goToPage(${currentPage + 1})"
                    ${currentPage === totalPages ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </button>
            `;

            container.innerHTML = html;
        }

        function goToPage(page) {
            const totalPages = Math.max(1, Math.ceil(filteredHistoryData.length / ITEMS_PER_PAGE));
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderHistoryTable();
        }

        function openDetailModal(id) {
            const item = confirmationHistoryData.find((entry) => entry.id === id);
            if (!item) return;

            document.getElementById('viewDetailSub').textContent = `${item.tanggal} · ${item.kelas} · Jam ${item.jam}`;
            document.getElementById('viewDetailBadge').innerHTML = getStatusBadgeHtml(item.status);
            document.getElementById('viewDetailGuru').textContent = item.guru;
            document.getElementById('viewDetailMapel').textContent = item.mapel;
            document.getElementById('viewDetailKehadiran').textContent = item.kehadiran;
            document.getElementById('viewDetailWaktu').textContent = item.waktu;
            document.getElementById('viewDetailCatatan').textContent = item.catatan;
            document.getElementById('viewDetailVerifier').textContent = `Dikonfirmasi oleh Andi Pratama (Ketua Kelas ${item.kelas}).`;

            const modal = document.getElementById('viewConfirmationDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function handleBackdropClick(event, modalId) {
            if (event.target.id === modalId) {
                closeModal(modalId);
            }
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeModal('viewConfirmationDetailModal');
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            handleHistoryFilter();
        });
    </script>
@endsection