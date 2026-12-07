@extends('kepala_sekolah.layouts.app')

@section('title', 'Monitoring Agenda')

@section('content')
    {{-- ==================== HEADER HALAMAN & PILIH BULAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Monitoring Agenda
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau keterisian agenda pembelajaran di seluruh sekolah.
            </p>
        </div>

        <div class="relative self-start sm:self-auto">
            <select
                id="headerMonthSelect"
                onchange="syncMonthFromHeader()"
                aria-label="Pilih bulan monitoring"
                class="appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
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

    {{-- ==================== KARTU UTAMA TABEL MONITORING AGENDA ==================== --}}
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
                        id="searchMonitoringInput"
                        type="text"
                        onkeyup="handleMonitoringFilter()"
                        placeholder="Cari semua agenda guru..."
                        aria-label="Cari semua agenda guru"
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Kelas --}}
                <div class="relative">
                    <select
                        id="filterMonitoringClass"
                        onchange="handleMonitoringFilter()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                        <option value="X IPS 1">X IPS 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                        <option value="XI IPA 2">XI IPA 2</option>
                        <option value="XI IPS 1">XI IPS 1</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <div class="relative">
                    <select
                        id="filterMonitoringMonth"
                        onchange="syncHeaderFromFilter()"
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
                <span id="monitoringTopVisibleCount">6</span> dari <span id="monitoringTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Monitoring Agenda --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[780px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">TANGGAL</th>
                        <th class="py-3.5 px-4">GURU</th>
                        <th class="py-3.5 px-4">KELAS</th>
                        <th class="py-3.5 px-4">MATERI PEMBELAJARAN</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="monitoringTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="monitoringRangeText">1&ndash;6</span> dari <span id="monitoringTotalCount">24</span> data
            </p>

            <div id="monitoringPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL: DETAIL MONITORING AGENDA ==================== --}}
    <div
        id="viewMonitoringDetailModal"
        onclick="handleBackdropClick(event, 'viewMonitoringDetailModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="monitoringModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[580px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 id="monitoringModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail agenda pembelajaran
                    </h2>
                    <p id="monitoringModalSub" class="text-xs text-slate-400 mt-1">
                        24 Nov 2026 &middot; X IPA 1 &middot; Jam 1&ndash;2
                    </p>
                </div>
                <span id="monitoringModalBadge"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-5">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Guru Pengajar</p>
                    <p id="monitoringModalGuru" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Kelas &amp; Mapel</p>
                    <p id="monitoringModalKelasMapel" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Materi Pembelajaran</p>
                    <p id="monitoringModalMateri" class="font-semibold text-slate-800 mt-1">-</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Catatan Pelaksanaan</p>
                    <p id="monitoringModalCatatan" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button
                    type="button"
                    onclick="closeModal('viewMonitoringDetailModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const monitoringAgendasData = [
            // November 2026 (24 data)
            { id: 1,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Siti Rahmawati', kelas: 'X IPA 1',  mapel: 'Matematika',       jam: '1–2', materi: 'Sistem persamaan linear', status: 'Tersimpan',   catatan: 'Pembelajaran berjalan lancar, 35 dari 36 siswa hadir.' },
            { id: 2,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Ahmad Fauzi',    kelas: 'X IPA 2',  mapel: 'Fisika',           jam: '3–4', materi: 'Gerak lurus beraturan',   status: 'Tersimpan',   catatan: 'Praktikum menggunakan ticker timer di ruang kelas.' },
            { id: 3,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Maya Putri',     kelas: 'X IPS 1',  mapel: 'Bahasa Indonesia', jam: '1–2', materi: 'Teks eksposisi',          status: 'Menunggu',    catatan: 'Agenda sudah diisi ketua kelas, menunggu verifikasi guru.' },
            { id: 4,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Dedi Kurniawan', kelas: 'XI IPA 1', mapel: 'Bahasa Indonesia', jam: '5–6', materi: 'Teks argumentasi',        status: 'Tersimpan',   catatan: 'Diskusi kelompok membuat kerangka paragraf argumentasi.' },
            { id: 5,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Lestari',        kelas: 'XI IPA 2', mapel: 'Biologi',          jam: '3–4', materi: 'Struktur sel',            status: 'Tersimpan',   catatan: 'Pengamatan preparat sel tumbuhan menggunakan mikroskop.' },
            { id: 6,  tanggal: '24 Nov 2026', bulan: 'November 2026', guru: 'Agus Hidayat',   kelas: 'XI IPS 1', mapel: 'Kimia',            jam: '7–8', materi: 'Ikatan kimia',            status: 'Belum diisi', catatan: 'Guru belum menginput ringkasan materi pembelajaran.' },

            { id: 7,  tanggal: '23 Nov 2026', bulan: 'November 2026', guru: 'Siti Rahmawati', kelas: 'X IPA 2',  mapel: 'Matematika',       jam: '1–2', materi: 'Pertidaksamaan linear',   status: 'Tersimpan',   catatan: 'Latihan soal mandiri bab 3.' },
            { id: 8,  tanggal: '23 Nov 2026', bulan: 'November 2026', guru: 'Ahmad Fauzi',    kelas: 'X IPA 1',  mapel: 'Fisika',           jam: '3–4', materi: 'Hukum Newton tentang gerak', status: 'Tersimpan', catatan: 'Pembahasan gaya gesek dan tegangan tali.' },
            { id: 9,  tanggal: '23 Nov 2026', bulan: 'November 2026', guru: 'Maya Putri',     kelas: 'XI IPA 1', mapel: 'Bahasa Inggris',   jam: '5–6', materi: 'Analytical exposition',   status: 'Tersimpan',   catatan: 'Presentasi kelompok topik lingkungan.' },
            { id: 10, tanggal: '23 Nov 2026', bulan: 'November 2026', guru: 'Dedi Kurniawan', kelas: 'X IPS 1',  mapel: 'Sejarah',          jam: '7–8', materi: 'Kerajaan maritim Nusantara', status: 'Menunggu', catatan: 'Menunggu konfirmasi detail tugas.' },
            { id: 11, tanggal: '21 Nov 2026', bulan: 'November 2026', guru: 'Lestari',        kelas: 'X IPA 1',  mapel: 'Biologi',          jam: '1–2', materi: 'Klasifikasi makhluk hidup', status: 'Tersimpan', catatan: 'Penyusunan kunci determinasi sederhana.' },
            { id: 12, tanggal: '21 Nov 2026', bulan: 'November 2026', guru: 'Agus Hidayat',   kelas: 'XI IPA 2', mapel: 'Kimia',            jam: '3–4', materi: 'Termokimia & entalpi',    status: 'Tersimpan',   catatan: 'Perhitungan hukum Hess.' },

            { id: 13, tanggal: '20 Nov 2026', bulan: 'November 2026', guru: 'Siti Rahmawati', kelas: 'XI IPA 1', mapel: 'Matematika',       jam: '1–2', materi: 'Matriks dan determinan',  status: 'Tersimpan',   catatan: 'Operasi baris elementer.' },
            { id: 14, tanggal: '20 Nov 2026', bulan: 'November 2026', guru: 'Ahmad Fauzi',    kelas: 'XI IPA 2', mapel: 'Fisika',           jam: '3–4', materi: 'Usaha dan energi',        status: 'Tersimpan',   catatan: 'Pembahasan kekekalan energi mekanik.' },
            { id: 15, tanggal: '19 Nov 2026', bulan: 'November 2026', guru: 'Maya Putri',     kelas: 'X IPA 1',  mapel: 'Bahasa Inggris',   jam: '5–6', materi: 'Narrative text',          status: 'Tersimpan',   catatan: 'Membaca cerita rakyat dan tanya jawab.' },
            { id: 16, tanggal: '19 Nov 2026', bulan: 'November 2026', guru: 'Dedi Kurniawan', kelas: 'XI IPS 1', mapel: 'Bahasa Indonesia', jam: '1–2', materi: 'Teks editorial',          status: 'Belum diisi', catatan: 'Belum ada input agenda dari guru.' },
            { id: 17, tanggal: '18 Nov 2026', bulan: 'November 2026', guru: 'Lestari',        kelas: 'X IPA 2',  mapel: 'Biologi',          jam: '3–4', materi: 'Virus dan peranannya',    status: 'Tersimpan',   catatan: 'Studi kasus pencegahan penyakit menular.' },
            { id: 18, tanggal: '18 Nov 2026', bulan: 'November 2026', guru: 'Agus Hidayat',   kelas: 'X IPA 1',  mapel: 'Kimia',            jam: '5–6', materi: 'Konfigurasi elektron',    status: 'Tersimpan',   catatan: 'Penulisan diagram orbital.' },

            { id: 19, tanggal: '17 Nov 2026', bulan: 'November 2026', guru: 'Siti Rahmawati', kelas: 'X IPA 1',  mapel: 'Matematika',       jam: '1–2', materi: 'SPLDV lanjutan',          status: 'Tersimpan',   catatan: 'Latihan soal cerita aplikasi.' },
            { id: 20, tanggal: '16 Nov 2026', bulan: 'November 2026', guru: 'Ahmad Fauzi',    kelas: 'X IPS 1',  mapel: 'Fisika',           jam: '3–4', materi: 'Besaran dan satuan',      status: 'Tersimpan',   catatan: 'Konversi satuan SI.' },
            { id: 21, tanggal: '14 Nov 2026', bulan: 'November 2026', guru: 'Maya Putri',     kelas: 'XI IPA 2', mapel: 'Bahasa Inggris',   jam: '5–6', materi: 'Passive voice',           status: 'Tersimpan',   catatan: 'Latihan mengubah kalimat aktif ke pasif.' },
            { id: 22, tanggal: '13 Nov 2026', bulan: 'November 2026', guru: 'Dedi Kurniawan', kelas: 'X IPA 2',  mapel: 'Bahasa Indonesia', jam: '1–2', materi: 'Teks anekdot',            status: 'Tersimpan',   catatan: 'Analisis makna tersirat.' },
            { id: 23, tanggal: '12 Nov 2026', bulan: 'November 2026', guru: 'Lestari',        kelas: 'XI IPA 1', mapel: 'Biologi',          jam: '3–4', materi: 'Jaringan tumbuhan',       status: 'Tersimpan',   catatan: 'Pengamatan penampang melintang batang.' },
            { id: 24, tanggal: '11 Nov 2026', bulan: 'November 2026', guru: 'Agus Hidayat',   kelas: 'X IPA 2',  mapel: 'Kimia',            jam: '5–6', materi: 'Tabel periodik unsur',    status: 'Tersimpan',   catatan: 'Kuis singkat golongan utama.' },

            // Oktober 2026
            { id: 25, tanggal: '29 Okt 2026', bulan: 'Oktober 2026',  guru: 'Siti Rahmawati', kelas: 'X IPA 1',  mapel: 'Matematika',       jam: '1–2', materi: 'Nilai mutlak',            status: 'Tersimpan',   catatan: 'Persamaan nilai mutlak linear satu variabel.' },
            { id: 26, tanggal: '27 Okt 2026', bulan: 'Oktober 2026',  guru: 'Ahmad Fauzi',    kelas: 'X IPA 2',  mapel: 'Fisika',           jam: '3–4', materi: 'Pengukuran jangka sorong', status: 'Tersimpan',  catatan: 'Praktikum pengukuran ketebalan benda.' },

            // September 2026
            { id: 27, tanggal: '25 Sep 2026', bulan: 'September 2026', guru: 'Agus Hidayat',  kelas: 'X IPA 1',  mapel: 'Kimia',            jam: '1–2', materi: 'Keselamatan laboratorium', status: 'Tersimpan',  catatan: 'Pengenalan alat dan simbol bahan kimia.' }
        ];

        const ITEMS_PER_PAGE = 6;
        let currentPage = 1;
        let filteredAgendas = [];

        function getStatusBadgeHtml(status) {
            if (status === 'Tersimpan') {
                return `
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#ECFDF5] text-[#059669]">
                        Tersimpan
                    </span>
                `;
            }

            return `
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#FEF3C7] text-[#D97706]">
                    ${status}
                </span>
            `;
        }

        function syncMonthFromHeader() {
            const val = document.getElementById('headerMonthSelect').value;
            document.getElementById('filterMonitoringMonth').value = val;
            handleMonitoringFilter();
        }

        function syncHeaderFromFilter() {
            const val = document.getElementById('filterMonitoringMonth').value;
            document.getElementById('headerMonthSelect').value = val;
            handleMonitoringFilter();
        }

        function handleMonitoringFilter() {
            const query = document.getElementById('searchMonitoringInput').value.trim().toLowerCase();
            const selectedClass = document.getElementById('filterMonitoringClass').value;
            const selectedMonth = document.getElementById('filterMonitoringMonth').value;

            filteredAgendas = monitoringAgendasData.filter((item) => {
                const matchQuery = !query ||
                    item.tanggal.toLowerCase().includes(query) ||
                    item.guru.toLowerCase().includes(query) ||
                    item.kelas.toLowerCase().includes(query) ||
                    item.materi.toLowerCase().includes(query) ||
                    item.status.toLowerCase().includes(query);

                const matchClass = !selectedClass || item.kelas === selectedClass;
                const matchMonth = !selectedMonth || item.bulan === selectedMonth;

                return matchQuery && matchClass && matchMonth;
            });

            currentPage = 1;
            renderMonitoringTable();
        }

        function renderMonitoringTable() {
            const tbody = document.getElementById('monitoringTableBody');
            const total = filteredAgendas.length;
            const totalPages = Math.max(1, Math.ceil(total / ITEMS_PER_PAGE));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIdx = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIdx = Math.min(startIdx + ITEMS_PER_PAGE, total);
            const pageItems = filteredAgendas.slice(startIdx, endIdx);

            document.getElementById('monitoringTopVisibleCount').textContent = pageItems.length;
            document.getElementById('monitoringTopTotalCount').textContent = total;
            document.getElementById('monitoringTotalCount').textContent = total;
            document.getElementById('monitoringRangeText').innerHTML = total === 0
                ? '0'
                : `${startIdx + 1}&ndash;${endIdx}`;

            if (pageItems.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400 text-xs sm:text-sm">
                            Tidak ada data agenda yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = pageItems.map((item) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${item.tanggal}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.guru}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.kelas}</td>
                        <td class="py-4 px-4 text-slate-600">${item.materi}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${getStatusBadgeHtml(item.status)}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                onclick="openMonitoringModal(${item.id})"
                                title="Lihat detail agenda"
                                aria-label="Lihat detail agenda ${item.guru} kelas ${item.kelas}"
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
            const container = document.getElementById('monitoringPaginationControls');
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
            const totalPages = Math.max(1, Math.ceil(filteredAgendas.length / ITEMS_PER_PAGE));
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderMonitoringTable();
        }

        function openMonitoringModal(id) {
            const item = monitoringAgendasData.find((entry) => entry.id === id);
            if (!item) return;

            document.getElementById('monitoringModalSub').textContent = `${item.tanggal} · ${item.kelas} · Jam ${item.jam}`;
            document.getElementById('monitoringModalBadge').innerHTML = getStatusBadgeHtml(item.status);
            document.getElementById('monitoringModalGuru').textContent = item.guru;
            document.getElementById('monitoringModalKelasMapel').textContent = `${item.kelas} · ${item.mapel}`;
            document.getElementById('monitoringModalMateri').textContent = item.materi;
            document.getElementById('monitoringModalCatatan').textContent = item.catatan;

            const modal = document.getElementById('viewMonitoringDetailModal');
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
                closeModal('viewMonitoringDetailModal');
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            handleMonitoringFilter();
        });
    </script>
@endsection