@extends('guru_pengajar.layouts.app')

@section('title', 'Jadwal Hari Ini')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Jadwal mengajar hari ini
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Selasa, 24 November 2026 &middot; Siti Rahmawati &middot; Matematika
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN JADWAL ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                3 jadwal hari ini
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                6 jam pelajaran
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                4 kelas diajar
            </p>
        </div>
    </div>

    {{-- ==================== KARTU TABEL JADWAL MENGAJAR ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian, Filter & Info Jumlah Data --}}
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
                        id="searchTodayInput"
                        type="text"
                        onkeyup="handleTodayFilter()"
                        placeholder="Cari jadwal mengajar hari ini..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Semua Kelas --}}
                <div class="relative">
                    <select
                        id="filterTodayClass"
                        onchange="handleTodayFilter()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="XI IPA 2">XI IPA 2</option>
                        <option value="XII IPA 1">XII IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <div class="relative">
                    <select
                        id="filterTodayMonth"
                        onchange="handleTodayFilter()"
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

            {{-- Info Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="todayTopVisibleCount">6</span> dari <span id="todayTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Jadwal Mengajar --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">JAM PELAJARAN</th>
                        <th class="py-3.5 px-4">KELAS</th>
                        <th class="py-3.5 px-4">RUANG</th>
                        <th class="py-3.5 px-4">MATERI / RENCANA</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl pr-6">AKSI</th>
                    </tr>
                </thead>
                <tbody id="todayScheduleTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="todayRangeText">1&ndash;6</span> dari <span id="todayTotalCount">24</span> data
            </p>

            <div id="todayPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL 1: ISI / PERBARUI AGENDA MENGAJAR ==================== --}}
    <div
        id="fillScheduleAgendaModal"
        onclick="handleBackdropClick(event, 'fillScheduleAgendaModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[600px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <h2 id="modalAgendaHeading" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Isi agenda pembelajaran
                    </h2>
                    <p id="modalAgendaSub" class="text-xs text-slate-400 mt-1">
                        X IPA 1 &middot; Ruang 101 &middot; 07.00&ndash;08.30
                    </p>
                </div>
                <span id="modalAgendaCurrentBadge"></span>
            </div>

            <form onsubmit="saveScheduleAgenda(event)" class="space-y-4">
                <input type="hidden" id="editingScheduleId">

                <div>
                    <label for="modalMateriInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Materi / rencana pembelajaran <span class="text-slate-700">*</span>
                    </label>
                    <input
                        id="modalMateriInput"
                        type="text"
                        required
                        placeholder="Masukkan materi atau rencana pembelajaran..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="modalCatatanInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Catatan pelaksanaan kelas
                    </label>
                    <textarea
                        id="modalCatatanInput"
                        rows="3"
                        placeholder="Tuliskan ringkasan kegiatan belajar, latihan soal, atau kendala di kelas..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:outline-none"
                    ></textarea>
                </div>

                <div>
                    <label for="modalStatusSelect" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Status agenda
                    </label>
                    <div class="relative">
                        <select
                            id="modalStatusSelect"
                            class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:outline-none cursor-pointer"
                        >
                            <option value="Selesai">Selesai (Sudah diisi)</option>
                            <option value="Belum diisi">Belum diisi (Simpan sebagai draf)</option>
                        </select>
                        <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-3">
                    <button
                        type="button"
                        onclick="closeModal('fillScheduleAgendaModal')"
                        class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-56 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan agenda
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 2: NOTIFIKASI AGENDA BERHASIL DISIMPAN ==================== --}}
    <div
        id="scheduleSuccessModal"
        onclick="handleBackdropClick(event, 'scheduleSuccessModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('scheduleSuccessModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="scheduleNotifTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Agenda berhasil disimpan
            </h3>

            <p id="scheduleNotifMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Catatan materi dan status pembelajaran telah diperbarui ke dalam jadwal mengajar Anda.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('scheduleSuccessModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const rowsPerPage = 6;

        const teachingSchedules = [
            { id: 1, jam: '07.00–08.30', kelas: 'X IPA 1', ruang: '101', materi: 'Sistem persamaan linear', status: 'Selesai', bulan: 'November 2026', catatan: 'Pembahasan SPLTV menggunakan metode eliminasi dan substitusi.' },
            { id: 2, jam: '08.30–10.00', kelas: 'XI IPA 2', ruang: '202', materi: 'Sistem persamaan linear', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 3, jam: '10.15–11.45', kelas: 'XII IPA 1', ruang: '301', materi: 'Sistem persamaan linear', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 4, jam: '07.00–08.30', kelas: 'X IPA 1', ruang: '101', materi: 'Persamaan kuadrat', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 5, jam: '08.30–10.00', kelas: 'XI IPA 2', ruang: '202', materi: 'Persamaan kuadrat', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 6, jam: '10.15–11.45', kelas: 'XII IPA 1', ruang: '301', materi: 'Persamaan kuadrat', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },

            { id: 7, jam: '07.00–08.30', kelas: 'X IPA 2', ruang: '102', materi: 'Pertidaksamaan nilai mutlak', status: 'Selesai', bulan: 'November 2026', catatan: 'Latihan soal mandiri bab 1.' },
            { id: 8, jam: '08.30–10.00', kelas: 'X IPA 1', ruang: '101', materi: 'Fungsi komposisi dan invers', status: 'Selesai', bulan: 'November 2026', catatan: 'Diskusi kelompok menentukan daerah asal fungsi.' },
            { id: 9, jam: '10.15–11.45', kelas: 'XI IPA 2', ruang: '202', materi: 'Matriks dan determinan', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 10, jam: '07.00–08.30', kelas: 'XII IPA 1', ruang: '301', materi: 'Limit fungsi aljabar', status: 'Selesai', bulan: 'November 2026', catatan: 'Pembahasan soal pemfaktoran limit.' },
            { id: 11, jam: '08.30–10.00', kelas: 'X IPA 2', ruang: '102', materi: 'Trigonometri dasar', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 12, jam: '10.15–11.45', kelas: 'X IPA 1', ruang: '101', materi: 'Barisan dan deret aritmatika', status: 'Selesai', bulan: 'November 2026', catatan: 'Kuis harian 10 soal.' },

            { id: 13, jam: '07.00–08.30', kelas: 'XI IPA 2', ruang: '202', materi: 'Transformasi geometri', status: 'Selesai', bulan: 'November 2026', catatan: 'Refleksi dan rotasi pada bidang Kartesius.' },
            { id: 14, jam: '08.30–10.00', kelas: 'XII IPA 1', ruang: '301', materi: 'Turunan fungsi aljabar', status: 'Selesai', bulan: 'November 2026', catatan: 'Aplikasi turunan menentukan nilai stasioner.' },
            { id: 15, jam: '10.15–11.45', kelas: 'X IPA 2', ruang: '102', materi: 'Logaritma dan sifatnya', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 16, jam: '07.00–08.30', kelas: 'X IPA 1', ruang: '101', materi: 'Eksponen dan bentuk akar', status: 'Selesai', bulan: 'November 2026', catatan: 'Merasionalkan penyebut bentuk akar.' },
            { id: 17, jam: '08.30–10.00', kelas: 'XI IPA 2', ruang: '202', materi: 'Program linear dua variabel', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 18, jam: '10.15–11.45', kelas: 'XII IPA 1', ruang: '301', materi: 'Integral tak tentu', status: 'Selesai', bulan: 'November 2026', catatan: 'Latihan antiturunan fungsi polinomial.' },

            { id: 19, jam: '07.00–08.30', kelas: 'X IPA 2', ruang: '102', materi: 'Vektor pada bidang datar', status: 'Selesai', bulan: 'November 2026', catatan: 'Operasi penjumlahan vektor.' },
            { id: 20, jam: '08.30–10.00', kelas: 'X IPA 1', ruang: '101', materi: 'Statistika data berkelompok', status: 'Selesai', bulan: 'November 2026', catatan: 'Menghitung mean, median, dan modus.' },
            { id: 21, jam: '10.15–11.45', kelas: 'XI IPA 2', ruang: '202', materi: 'Polinomial dan teorema sisa', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
            { id: 22, jam: '07.00–08.30', kelas: 'XII IPA 1', ruang: '301', materi: 'Kaidah pencacahan dan peluang', status: 'Selesai', bulan: 'November 2026', catatan: 'Permutasi dan kombinasi.' },
            { id: 23, jam: '08.30–10.00', kelas: 'X IPA 2', ruang: '102', materi: 'Relasi dan fungsi', status: 'Selesai', bulan: 'November 2026', catatan: 'Menentukan domain dan kodomain.' },
            { id: 24, jam: '10.15–11.45', kelas: 'X IPA 1', ruang: '101', materi: 'Evaluasi akhir bab', status: 'Belum diisi', bulan: 'November 2026', catatan: '' },
        ];

        function getTodayBadgeHtml(status) {
            if (status === 'Selesai') {
                return `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Selesai</span>`;
            }
            return `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">Belum diisi</span>`;
        }

        function handleTodayFilter() {
            currentPage = 1;
            renderTodayScheduleTable();
        }

        function goToTodayPage(page) {
            currentPage = page;
            renderTodayScheduleTable();
        }

        function renderTodayScheduleTable() {
            const keyword = document.getElementById('searchTodayInput').value.toLowerCase();
            const classFilter = document.getElementById('filterTodayClass').value;
            const monthFilter = document.getElementById('filterTodayMonth').value;

            const filtered = teachingSchedules.filter(item => {
                const matchKeyword =
                    item.jam.toLowerCase().includes(keyword) ||
                    item.kelas.toLowerCase().includes(keyword) ||
                    item.ruang.toLowerCase().includes(keyword) ||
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

            const tbody = document.getElementById('todayScheduleTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada jadwal mengajar yang sesuai dengan filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                            ${item.jam}
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.kelas}
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.ruang}
                        </td>
                        <td class="py-4 px-4 text-slate-500">
                            ${item.materi}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${getTodayBadgeHtml(item.status)}
                        </td>
                        <td class="py-4 px-4 text-right pr-6 whitespace-nowrap">
                            <button
                                type="button"
                                onclick="openScheduleAgendaModal(${item.id})"
                                class="inline-flex items-center gap-1 text-[#0066FF] hover:text-[#0052CC] font-bold text-xs transition cursor-pointer"
                            >
                                <span>Isi</span>
                                <span>&rarr;</span>
                            </button>
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;

            document.getElementById('todayTopVisibleCount').textContent = visibleSlice.length;
            document.getElementById('todayTopTotalCount').textContent = totalFiltered;
            document.getElementById('todayRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('todayTotalCount').textContent = totalFiltered;

            renderTodayPagination(totalPages);
        }

        function renderTodayPagination(totalPages) {
            const container = document.getElementById('todayPaginationControls');
            const prevDisabled = currentPage === 1;
            const nextDisabled = currentPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToTodayPage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentPage
                    ? `<button type="button" onclick="goToTodayPage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToTodayPage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToTodayPage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function openScheduleAgendaModal(id) {
            const item = teachingSchedules.find(r => r.id === id);
            if (!item) return;

            document.getElementById('editingScheduleId').value = item.id;
            document.getElementById('modalAgendaHeading').textContent =
                item.status === 'Selesai' ? 'Perbarui agenda pembelajaran' : 'Isi agenda pembelajaran';
            document.getElementById('modalAgendaSub').textContent =
                `${item.kelas} \u00B7 Ruang ${item.ruang} \u00B7 ${item.jam}`;
            document.getElementById('modalAgendaCurrentBadge').innerHTML = getTodayBadgeHtml(item.status);
            document.getElementById('modalMateriInput').value = item.materi;
            document.getElementById('modalCatatanInput').value = item.catatan || '';
            document.getElementById('modalStatusSelect').value = 'Selesai';

            openModal('fillScheduleAgendaModal');
        }

        function saveScheduleAgenda(event) {
            event.preventDefault();
            const id = Number(document.getElementById('editingScheduleId').value);
            const item = teachingSchedules.find(r => r.id === id);
            if (!item) return;

            const updatedMateri = document.getElementById('modalMateriInput').value.trim();
            const updatedCatatan = document.getElementById('modalCatatanInput').value.trim();
            const updatedStatus = document.getElementById('modalStatusSelect').value;

            item.materi = updatedMateri;
            item.catatan = updatedCatatan;
            item.status = updatedStatus;

            closeModal('fillScheduleAgendaModal');
            renderTodayScheduleTable();

            if (updatedStatus === 'Selesai') {
                document.getElementById('scheduleNotifTitle').textContent = 'Agenda berhasil disimpan';
                document.getElementById('scheduleNotifMessage').textContent =
                    `Agenda pembelajaran kelas ${item.kelas} (Ruang ${item.ruang} \u00B7 ${item.jam}) telah ditandai Selesai.`;
            } else {
                document.getElementById('scheduleNotifTitle').textContent = 'Draf agenda tersimpan';
                document.getElementById('scheduleNotifMessage').textContent =
                    `Perubahan materi kelas ${item.kelas} (${item.jam}) disimpan dengan status Belum diisi.`;
            }

            openModal('scheduleSuccessModal');
        }

        function openModal(id) {
            const modal = document.getElementById(id);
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
                closeModal('fillScheduleAgendaModal');
                closeModal('scheduleSuccessModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderTodayScheduleTable();
        });
    </script>
@endsection