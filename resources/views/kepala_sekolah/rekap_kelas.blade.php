@extends('kepala_sekolah.layouts.app')

@section('title', 'Rekap Seluruh Kelas')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Rekap seluruh kelas
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Ringkasan kehadiran harian seluruh kelas pada periode terpilih.
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statClassCountLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">0 kelas terpantau
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statClassHadirLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                824 hadir dari 864 siswa
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statClassPctLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                95,4% kehadiran
            </p>
        </div>
    </div>

    {{-- ==================== KARTU UTAMA TABEL REKAP SELURUH KELAS ==================== --}}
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
                        id="searchClassRecapInput"
                        type="text"
                        onkeyup="handleClassRecapFilter()"
                        placeholder="Cari rekap seluruh kelas..."
                        aria-label="Cari rekap seluruh kelas"
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Tingkat Kelas --}}
                <div class="relative">
                    <select
                        id="filterClassLevel"
                        onchange="handleClassRecapFilter()"
                        aria-label="Filter tingkat kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>@foreach ($daftarTingkat as $t)<option value="{{ $t }}">Kelas {{ $t }}</option>@endforeach
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <form method="GET" class="flex flex-wrap items-center gap-2"><input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><span class="text-xs text-slate-400">s.d.</span><input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><button type="submit" class="rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white px-4 py-2.5 text-xs font-bold transition">Terapkan</button></form><input type="hidden" id="filterClassMonth" value="">
            </div>

            {{-- Info Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="classTopVisibleCount">6</span> dari <span id="classTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Rekap Seluruh Kelas --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[740px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KELAS</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">ALPA</th>
                        <th class="py-3.5 px-4">KEHADIRAN</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="classRecapTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="classRangeText">1&ndash;6</span> dari <span id="classTotalCount">24</span> data
            </p>

            <div id="classPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL: DETAIL REKAP KELAS ==================== --}}
    <div
        id="viewClassRecapModal"
        onclick="handleBackdropClick(event, 'viewClassRecapModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="classModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[560px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 id="classModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail kehadiran kelas
                    </h2>
                    <p id="classModalSub" class="text-xs text-slate-400 mt-1">
                        X IPA 1 &middot; Wali kelas: Lestari &middot; November 2026
                    </p>
                </div>
                <span id="classModalPctBadge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#EDF4FC] text-[#0066FF]">
                    91,7%
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center mb-5">
                <div class="bg-[#ECFDF5]/80 rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#059669]">Hadir</p>
                    <p id="classModalHadir" class="font-heading text-xl font-extrabold text-[#059669] mt-1">33</p>
                </div>

                <div class="bg-[#EDF4FC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#0066FF]">Izin</p>
                    <p id="classModalIzin" class="font-heading text-xl font-extrabold text-[#0066FF] mt-1">1</p>
                </div>

                <div class="bg-[#FEF3C7]/80 rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#D97706]">Sakit</p>
                    <p id="classModalSakit" class="font-heading text-xl font-extrabold text-[#D97706] mt-1">1</p>
                </div>

                <div class="bg-[#FEF2F2] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#DC2626]">Alpa</p>
                    <p id="classModalAlpa" class="font-heading text-xl font-extrabold text-[#DC2626] mt-1">1</p>
                </div>
            </div>

            <div class="bg-[#F8FAFC] rounded-xl p-4 mb-6">
                <p class="text-[11px] font-semibold text-slate-400">Ringkasan Ketidakhadiran &amp; Catatan Wali Kelas</p>
                <p id="classModalCatatan" class="text-xs sm:text-sm text-slate-700 mt-1.5 leading-relaxed">-</p>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    onclick="closeModal('viewClassRecapModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const classRecapData = @json($kelasRows);

        const ITEMS_PER_PAGE = 6;
        let currentPage = 1;
        let filteredClasses = [];

        function updateClassStats() {
            const h = filteredClasses.reduce((a, c) => a + c.hadir, 0);
            const t = filteredClasses.reduce((a, c) => a + c.hadir + c.izin + c.sakit + c.alpa, 0);
            document.getElementById('statClassCountLabel').textContent = `${filteredClasses.length} kelas terpantau`;
            document.getElementById('statClassHadirLabel').textContent = `${h} hadir dari ${t} catatan presensi`;
            document.getElementById('statClassPctLabel').textContent = (t ? (h / t * 100).toFixed(1).replace('.', ',').replace(/,0$/, '') : '0') + '% kehadiran';
        }

        function handleClassRecapFilter() {
            const query = document.getElementById('searchClassRecapInput').value.trim().toLowerCase();
            const levelPrefix = document.getElementById('filterClassLevel').value;
            const selectedMonth = document.getElementById('filterClassMonth').value;

            filteredClasses = classRecapData.filter((item) => {
                const matchQuery = !query ||
                    item.kelas.toLowerCase().includes(query) ||
                    item.wali.toLowerCase().includes(query) ||
                    item.kehadiran.toLowerCase().includes(query);

                const matchLevel = !levelPrefix || (item.tingkat || []).includes(levelPrefix);
                const matchMonth = !selectedMonth || item.bulan === selectedMonth;

                return matchQuery && matchLevel && matchMonth;
            });

            updateClassStats();
            currentPage = 1;
            renderClassRecapTable();
        }

        function renderClassRecapTable() {
            const tbody = document.getElementById('classRecapTableBody');
            const total = filteredClasses.length;
            const totalPages = Math.max(1, Math.ceil(total / ITEMS_PER_PAGE));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIdx = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIdx = Math.min(startIdx + ITEMS_PER_PAGE, total);
            const pageItems = filteredClasses.slice(startIdx, endIdx);

            document.getElementById('classTopVisibleCount').textContent = pageItems.length;
            document.getElementById('classTopTotalCount').textContent = total;
            document.getElementById('classTotalCount').textContent = total;
            document.getElementById('classRangeText').innerHTML = total === 0
                ? '0'
                : `${startIdx + 1}&ndash;${endIdx}`;

            if (pageItems.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-xs sm:text-sm">
                            Tidak ada data rekap kelas yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = pageItems.map((item) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${item.kelas}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.hadir}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.izin}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.sakit}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.alpa}</td>
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${item.kehadiran}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                onclick="openClassRecapModal(${item.id})"
                                title="Lihat detail kelas"
                                aria-label="Lihat detail rekap kelas ${item.kelas}"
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
            const container = document.getElementById('classPaginationControls');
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
            const totalPages = Math.max(1, Math.ceil(filteredClasses.length / ITEMS_PER_PAGE));
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderClassRecapTable();
        }

        function openClassRecapModal(id) {
            const item = classRecapData.find((entry) => entry.id === id);
            if (!item) return;

            document.getElementById('classModalSub').textContent = `${item.kelas} · Wali kelas: ${item.wali} · ${item.bulan}`;
            document.getElementById('classModalPctBadge').textContent = item.kehadiran;
            document.getElementById('classModalHadir').textContent = item.hadir;
            document.getElementById('classModalIzin').textContent = item.izin;
            document.getElementById('classModalSakit').textContent = item.sakit;
            document.getElementById('classModalAlpa').textContent = item.alpa;
            document.getElementById('classModalCatatan').textContent = item.catatan;

            const modal = document.getElementById('viewClassRecapModal');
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
                closeModal('viewClassRecapModal');
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            handleClassRecapFilter();
        });
    </script>
@endsection
