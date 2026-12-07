@extends('ketua_kelas.layouts.app')

@section('title', 'Jadwal & Agenda Kelas')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Jadwal &amp; agenda kelas
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            X IPA 1 &middot; Semester ganjil &middot; Lihat materi pembelajaran setiap pelajaran.
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN KELAS ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                36 siswa
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Ruang 101
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Wali kelas: Lestari
            </p>
        </div>
    </div>

    {{-- ==================== KARTU TABEL JADWAL & AGENDA KELAS ==================== --}}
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
                        id="searchKelasInput"
                        type="text"
                        onkeyup="handleKelasFilter()"
                        placeholder="Cari jadwal & agenda kelas..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Bulan --}}
                <div class="relative">
                    <select
                        id="filterKelasMonth"
                        onchange="handleKelasFilter()"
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
                <span id="kelasTopVisibleCount">6</span> dari <span id="kelasTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Jadwal & Agenda --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left border-collapse">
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
                <tbody id="kelasScheduleTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="kelasRangeText">1&ndash;6</span> dari <span id="kelasTotalCount">24</span> data
            </p>

            <div id="kelasPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL DETAIL AGENDA KELAS (IKON MATA) ==================== --}}
    <div
        id="viewKelasAgendaModal"
        onclick="handleBackdropClick(event, 'viewKelasAgendaModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[560px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail jadwal &amp; agenda kelas
                    </h2>
                    <p id="modalKelasSub" class="text-xs text-slate-400 mt-1">
                        Selasa &middot; 1&ndash;2 &middot; X IPA 1
                    </p>
                </div>
                <span id="modalKelasStatusBadge"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs sm:text-sm mb-6">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran</p>
                    <p id="modalKelasMapel" class="font-bold text-slate-800 mt-1">Matematika</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Guru Pengajar</p>
                    <p id="modalKelasGuru" class="font-bold text-slate-800 mt-1">Siti Rahmawati</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Materi Pembelajaran</p>
                    <p id="modalKelasMateri" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    onclick="closeModal('viewKelasAgendaModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentKelasPage = 1;
        const rowsPerKelasPage = 6;

        const kelasSchedules = [
            { id: 1, hariJam: 'Selasa · 1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Sistem persamaan', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 2, hariJam: 'Selasa · 1–2', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Teks eksposisi', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 3, hariJam: 'Selasa · 1–2', mapel: 'Bahasa Indonesia', guru: 'Maya Putri', materi: 'Sistem persamaan', status: '', bulan: 'November 2026' },
            { id: 4, hariJam: 'Rabu · 3–4', mapel: 'Bahasa Indonesia', guru: 'Dedi Kurniawan', materi: 'Teks eksposisi', status: '', bulan: 'November 2026' },
            { id: 5, hariJam: 'Rabu · 3–4', mapel: 'Biologi', guru: 'Lestari', materi: 'Sistem persamaan', status: '', bulan: 'November 2026' },
            { id: 6, hariJam: 'Rabu · 3–4', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Teks eksposisi', status: '', bulan: 'November 2026' },

            { id: 7, hariJam: 'Kamis · 1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Persamaan kuadrat', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 8, hariJam: 'Kamis · 3–4', mapel: 'Bahasa Inggris', guru: 'Rina Melati', materi: 'Narrative text', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 9, hariJam: 'Kamis · 5–6', mapel: 'Sejarah', guru: 'Budi Santoso', materi: 'Kerajaan Nusantara', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 10, hariJam: 'Jumat · 1–2', mapel: 'Pendidikan Agama', guru: 'Hendra Wijaya', materi: 'Akhlak terpuji', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 11, hariJam: 'Jumat · 3–4', mapel: 'Informatika', guru: 'Dimas Pratama', materi: 'Algoritma dasar', status: '', bulan: 'November 2026' },
            { id: 12, hariJam: 'Senin · 1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Fungsi komposisi', status: 'Tersimpan', bulan: 'November 2026' },

            { id: 13, hariJam: 'Senin · 3–4', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Gerak lurus beraturan', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 14, hariJam: 'Senin · 5–6', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Ikatan kimia', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 15, hariJam: 'Selasa · 5–6', mapel: 'Biologi', guru: 'Lestari', materi: 'Struktur sel', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 16, hariJam: 'Rabu · 1–2', mapel: 'PKN', guru: 'Sari Dewi', materi: 'Konstitusi negara', status: '', bulan: 'November 2026' },
            { id: 17, hariJam: 'Rabu · 5–6', mapel: 'Seni Budaya', guru: 'Eko Nugroho', materi: 'Seni rupa dua dimensi', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 18, hariJam: 'Kamis · 7–8', mapel: 'Penjaskes', guru: 'Fajar Ramadhan', materi: 'Kebugaran jasmani', status: 'Tersimpan', bulan: 'November 2026' },

            { id: 19, hariJam: 'Senin · 1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Pertidaksamaan linear', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 20, hariJam: 'Selasa · 3–4', mapel: 'Bahasa Indonesia', guru: 'Maya Putri', materi: 'Laporan hasil observasi', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 21, hariJam: 'Rabu · 1–2', mapel: 'Fisika', guru: 'Ahmad Fauzi', materi: 'Besaran dan satuan', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 22, hariJam: 'Kamis · 1–2', mapel: 'Biologi', guru: 'Lestari', materi: 'Keanekaragaman hayati', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 23, hariJam: 'Jumat · 1–2', mapel: 'Kimia', guru: 'Agus Hidayat', materi: 'Tabel periodik unsur', status: 'Tersimpan', bulan: 'November 2026' },
            { id: 24, hariJam: 'Senin · 7–8', mapel: 'Bahasa Inggris', guru: 'Rina Melati', materi: 'Descriptive text', status: 'Tersimpan', bulan: 'November 2026' }
        ];

        function getKelasBadgeHtml(status) {
            if (status === 'Tersimpan') {
                return `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Tersimpan</span>`;
            }
            return '';
        }

        function handleKelasFilter() {
            currentKelasPage = 1;
            renderKelasScheduleTable();
        }

        function goToKelasPage(page) {
            currentKelasPage = page;
            renderKelasScheduleTable();
        }

        function renderKelasScheduleTable() {
            const keyword = document.getElementById('searchKelasInput').value.toLowerCase();
            const monthFilter = document.getElementById('filterKelasMonth').value;

            const filtered = kelasSchedules.filter(item => {
                const matchKeyword =
                    item.hariJam.toLowerCase().includes(keyword) ||
                    item.mapel.toLowerCase().includes(keyword) ||
                    item.guru.toLowerCase().includes(keyword) ||
                    item.materi.toLowerCase().includes(keyword) ||
                    item.status.toLowerCase().includes(keyword);
                const matchMonth = !monthFilter || item.bulan === monthFilter;
                return matchKeyword && matchMonth;
            });

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerKelasPage));
            if (currentKelasPage > totalPages) currentKelasPage = totalPages;
            if (currentKelasPage < 1) currentKelasPage = 1;

            const startIndex = (currentKelasPage - 1) * rowsPerKelasPage;
            const visibleSlice = filtered.slice(startIndex, startIndex + rowsPerKelasPage);

            const tbody = document.getElementById('kelasScheduleTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada jadwal &amp; agenda kelas yang sesuai.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${item.hariJam}</td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${item.mapel}</td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${item.guru}</td>
                        <td class="py-4 px-4 text-slate-500">${item.materi}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">${getKelasBadgeHtml(item.status)}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${item.status === 'Tersimpan' ? `
                                <button
                                    type="button"
                                    title="Lihat detail agenda"
                                    onclick="openViewKelasAgendaModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-700 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;

            document.getElementById('kelasTopVisibleCount').textContent = visibleSlice.length;
            document.getElementById('kelasTopTotalCount').textContent = totalFiltered;
            document.getElementById('kelasRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('kelasTotalCount').textContent = totalFiltered;

            renderKelasPagination(totalPages);
        }

        function renderKelasPagination(totalPages) {
            const container = document.getElementById('kelasPaginationControls');
            const prevDisabled = currentKelasPage === 1;
            const nextDisabled = currentKelasPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToKelasPage(${currentKelasPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentKelasPage
                    ? `<button type="button" onclick="goToKelasPage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToKelasPage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToKelasPage(${currentKelasPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function openViewKelasAgendaModal(id) {
            const item = kelasSchedules.find(r => r.id === id);
            if (!item) return;

            document.getElementById('modalKelasSub').textContent = `${item.hariJam} · X IPA 1`;
            document.getElementById('modalKelasMapel').textContent = item.mapel;
            document.getElementById('modalKelasGuru').textContent = item.guru;
            document.getElementById('modalKelasMateri').textContent = item.materi;
            document.getElementById('modalKelasStatusBadge').innerHTML = getKelasBadgeHtml(item.status);

            const modal = document.getElementById('viewKelasAgendaModal');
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
                closeModal('viewKelasAgendaModal');
            }
        });

        document.addEventListener('DOMContentLoaded', renderKelasScheduleTable);
    </script>
@endsection