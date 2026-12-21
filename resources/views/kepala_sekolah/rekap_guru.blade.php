@extends('kepala_sekolah.layouts.app')

@section('title', 'Rekap Kehadiran Guru')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Rekap kehadiran guru
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Pantau keterlaksanaan tugas mengajar pada setiap periode.
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statTeacherCountLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">0 guru
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statTeacherPctLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">0% kehadiran
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statTeacherPeriodLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Periode November 2026
            </p>
        </div>
    </div>

    {{-- ==================== KARTU UTAMA TABEL REKAP KEHADIRAN GURU ==================== --}}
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
                        id="searchTeacherRecapInput"
                        type="text"
                        onkeyup="handleTeacherRecapFilter()"
                        placeholder="Cari rekap kehadiran guru..."
                        aria-label="Cari rekap kehadiran guru"
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Kelas --}}
                <div class="relative">
                    <select
                        id="filterTeacherClass"
                        onchange="handleTeacherRecapFilter()"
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
                <form method="GET" class="flex flex-wrap items-center gap-2"><input type="date" name="dari" value="{{ $dari }}" aria-label="Dari tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><span class="text-xs text-slate-400">s.d.</span><input type="date" name="sampai" value="{{ $sampai }}" aria-label="Sampai tanggal" class="rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]"><button type="submit" class="rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white px-4 py-2.5 text-xs font-bold transition">Terapkan</button></form><input type="hidden" id="filterTeacherMonth" value="">
            </div>

            {{-- Info Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="teacherTopVisibleCount">6</span> dari <span id="teacherTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Rekap Kehadiran Guru --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[780px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA GURU</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">DINAS/TUGAS</th>
                        <th class="py-3.5 px-4">TANPA KETERANGAN</th>
                        <th class="py-3.5 px-4">PERSENTASE</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="teacherRecapTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="teacherRangeText">1&ndash;6</span> dari <span id="teacherTotalCount">24</span> data
            </p>

            <div id="teacherPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL: DETAIL REKAP KEHADIRAN GURU ==================== --}}
    <div
        id="viewTeacherRecapModal"
        onclick="handleBackdropClick(event, 'viewTeacherRecapModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="teacherModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[580px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 id="teacherModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail kehadiran guru
                    </h2>
                    <p id="teacherModalSub" class="text-xs text-slate-400 mt-1">
                        Siti Rahmawati &middot; Matematika &middot; November 2026
                    </p>
                </div>
                <span id="teacherModalPctBadge" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#ECFDF5] text-[#059669]">
                    100%
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center mb-5">
                <div class="bg-[#ECFDF5]/80 rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#059669]">Hadir</p>
                    <p id="teacherModalHadir" class="font-heading text-xl font-extrabold text-[#059669] mt-1">20</p>
                </div>

                <div class="bg-[#EDF4FC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#0066FF]">Izin</p>
                    <p id="teacherModalIzin" class="font-heading text-xl font-extrabold text-[#0066FF] mt-1">0</p>
                </div>

                <div class="bg-[#FEF3C7]/80 rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-[#D97706]">Sakit</p>
                    <p id="teacherModalSakit" class="font-heading text-xl font-extrabold text-[#D97706] mt-1">0</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-500">Dinas/Tugas</p>
                    <p id="teacherModalDinas" class="font-heading text-xl font-extrabold text-slate-700 mt-1">0</p>
                </div>
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-500">Tanpa keterangan</p>
                    <p id="teacherModalTanpa" class="font-heading text-xl font-extrabold text-slate-700 mt-1">0</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-6">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Kelas Diampu</p>
                    <p id="teacherModalKelas" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran</p>
                    <p id="teacherModalMapel" class="font-bold text-slate-800 mt-1">-</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Catatan Keterlaksanaan Tugas Mengajar</p>
                    <p id="teacherModalCatatan" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    onclick="closeModal('viewTeacherRecapModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const teacherRecapData = @json($guruRows);

        const PERIODE = @json($labelRentang);
        function cocokKelas(item, pilih) {
            if (!pilih) return true;
            if (pilih.startsWith('tingkat:')) return (item.tingkat || []).includes(pilih.slice(8));
            return String(item.kelas).split(',').map(k => k.trim()).includes(pilih);
        }

        const ITEMS_PER_PAGE = 6;
        let currentPage = 1;
        let filteredTeachers = [];

        function updateTeacherStats() {
            const h = filteredTeachers.reduce((a, t) => a + t.hadir, 0);
            const total = filteredTeachers.reduce((a, t) => a + t.hadir + t.izin + t.sakit + t.dinas + t.tanpa, 0);
            document.getElementById('statTeacherCountLabel').textContent = `${filteredTeachers.length} guru`;
            document.getElementById('statTeacherPctLabel').textContent = (total ? (h / total * 100).toFixed(1).replace('.', ',').replace(/,0$/, '') : '0') + '% kehadiran';
        }

        function handleTeacherRecapFilter() {
            const query = document.getElementById('searchTeacherRecapInput').value.trim().toLowerCase();
            const selectedClass = document.getElementById('filterTeacherClass').value;
            const selectedMonth = document.getElementById('filterTeacherMonth').value;

            document.getElementById('statTeacherPeriodLabel').textContent = `Periode ${PERIODE}`;

            filteredTeachers = teacherRecapData.filter((item) => {
                const matchQuery = !query ||
                    item.nama.toLowerCase().includes(query) ||
                    item.mapel.toLowerCase().includes(query) ||
                    item.kelas.toLowerCase().includes(query);

                const matchClass = cocokKelas(item, selectedClass);
                const matchMonth = !selectedMonth || item.bulan === selectedMonth;

                return matchQuery && matchClass && matchMonth;
            });

            updateTeacherStats();
            currentPage = 1;
            renderTeacherRecapTable();
        }

        function renderTeacherRecapTable() {
            const tbody = document.getElementById('teacherRecapTableBody');
            const total = filteredTeachers.length;
            const totalPages = Math.max(1, Math.ceil(total / ITEMS_PER_PAGE));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIdx = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIdx = Math.min(startIdx + ITEMS_PER_PAGE, total);
            const pageItems = filteredTeachers.slice(startIdx, endIdx);

            document.getElementById('teacherTopVisibleCount').textContent = pageItems.length;
            document.getElementById('teacherTopTotalCount').textContent = total;
            document.getElementById('teacherTotalCount').textContent = total;
            document.getElementById('teacherRangeText').innerHTML = total === 0
                ? '0'
                : `${startIdx + 1}&ndash;${endIdx}`;

            if (pageItems.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400 text-xs sm:text-sm">
                            Tidak ada data rekap kehadiran guru yang sesuai dengan pencarian atau filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = pageItems.map((item) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${item.nama}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.hadir}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.izin}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.sakit}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.dinas}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${item.tanpa}</td>
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${item.persentase}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <button
                                type="button"
                                onclick="openTeacherRecapModal(${item.id})"
                                title="Lihat detail guru"
                                aria-label="Lihat detail rekap kehadiran ${item.nama}"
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
            const container = document.getElementById('teacherPaginationControls');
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
            const totalPages = Math.max(1, Math.ceil(filteredTeachers.length / ITEMS_PER_PAGE));
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderTeacherRecapTable();
        }

        function openTeacherRecapModal(id) {
            const item = teacherRecapData.find((entry) => entry.id === id);
            if (!item) return;

            document.getElementById('teacherModalSub').textContent = `${item.nama} · ${item.mapel} · ${item.bulan}`;
            document.getElementById('teacherModalPctBadge').textContent = item.persentase;
            document.getElementById('teacherModalHadir').textContent = item.hadir;
            document.getElementById('teacherModalIzin').textContent = item.izin;
            document.getElementById('teacherModalSakit').textContent = item.sakit;
            document.getElementById('teacherModalDinas').textContent = item.dinas;
            document.getElementById('teacherModalTanpa').textContent = item.tanpa;
            document.getElementById('teacherModalKelas').textContent = item.kelas;
            document.getElementById('teacherModalMapel').textContent = item.mapel;
            document.getElementById('teacherModalCatatan').textContent = item.catatan;

            const modal = document.getElementById('viewTeacherRecapModal');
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
                closeModal('viewTeacherRecapModal');
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            handleTeacherRecapFilter();
        });
    </script>
@endsection