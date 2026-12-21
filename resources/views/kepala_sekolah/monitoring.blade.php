@extends('kepala_sekolah.layouts.app')

@section('title', 'Monitoring Agenda')

@include('partials.favicon')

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
                        <option value="">Semua kelas</option><optgroup label="Per angkatan">@foreach ($daftarTingkat as $t)<option value="tingkat:{{ $t }}">Kelas {{ $t }}</option>@endforeach</optgroup><optgroup label="Per kelas">@foreach ($daftarKelas as $k)<option value="{{ $k }}">{{ $k }}</option>@endforeach</optgroup>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <form method="GET" class="flex flex-wrap items-center gap-2"><input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><span class="text-xs text-slate-400">s.d.</span><input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><button type="submit" class="rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white px-4 py-2.5 text-xs font-bold transition">Terapkan</button></form><input type="hidden" id="filterMonitoringMonth" value="">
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
        const monitoringAgendasData = @json($agendaRows);

        function cocokKelas(item, pilih) {
            if (!pilih) return true;
            if (pilih.startsWith('tingkat:')) return (item.tingkat || []).includes(pilih.slice(8));
            return String(item.kelas).split(',').map(k => k.trim()).includes(pilih);
        }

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
            const val = (document.getElementById('headerMonthSelect') || {}).value || '';
            document.getElementById('filterMonitoringMonth').value = val;
            handleMonitoringFilter();
        }

        function syncHeaderFromFilter() {
            const val = document.getElementById('filterMonitoringMonth').value;
            const h = document.getElementById('headerMonthSelect'); if (h) h.value = val;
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

                const matchClass = cocokKelas(item, selectedClass);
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