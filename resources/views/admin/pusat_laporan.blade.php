@extends('admin.layouts.app')

@section('title', 'Pusat Laporan')

@include('partials.favicon')

@section('content')
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printableReportArea,
            #printableReportArea * {
                visibility: visible;
            }
            #printableReportArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
            .print-only-header {
                display: block !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Laporan &amp; ekspor
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Susun rekap sesuai kelas, guru, dan rentang tanggal yang Anda perlukan.
        </p>
    </div>

    {{-- ==================== KARTU FILTER REKAP ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            {{-- Jenis Laporan --}}
            <div>
                <label for="reportTypeSelect" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Jenis laporan
                </label>
                <div class="relative">
                    <select
                        id="reportTypeSelect"
                        onchange="handleReportTypeChange()"
                        class="w-full appearance-none bg-[#F4F7FB] hover:bg-slate-100/90 border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                    >
                        <option value="kelas" selected>Rekap per kelas</option>
                        <option value="guru">Rekap per guru</option>
                        <option value="mapel">Rekap per mata pelajaran</option>
                    </select>
                    <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Kelas / Guru --}}
            <div>
                <label for="reportEntitySelect" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Kelas / guru
                </label>
                <div class="relative">
                    <select
                        id="reportEntitySelect"
                        class="w-full appearance-none bg-[#F4F7FB] hover:bg-slate-100/90 border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Seluruh kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                        <option value="X IPS 1">X IPS 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                    </select>
                    <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Tanggal Mulai --}}
            <div>
                <label for="startDateInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Tanggal mulai
                </label>
                <div class="relative">
                    <button
                        type="button"
                        onclick="openNativeDatePicker('startDateInput')"
                        class="w-full text-left bg-[#F4F7FB] hover:bg-slate-100/90 border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                    >
                        <span id="startDateDisplay">1 November 2026</span>
                    </button>
                    <input
                        id="startDateInput"
                        type="date"
                        value="2026-11-01"
                        onchange="syncFormattedDate('startDateInput', 'startDateDisplay')"
                        class="sr-only"
                    >
                    <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Tanggal Akhir --}}
            <div>
                <label for="endDateInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Tanggal akhir
                </label>
                <div class="relative">
                    <button
                        type="button"
                        onclick="openNativeDatePicker('endDateInput')"
                        class="w-full text-left bg-[#F4F7FB] hover:bg-slate-100/90 border border-transparent focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                    >
                        <span id="endDateDisplay">24 November 2026</span>
                    </button>
                    <input
                        id="endDateInput"
                        type="date"
                        value="2026-11-24"
                        onchange="syncFormattedDate('endDateInput', 'endDateDisplay')"
                        class="sr-only"
                    >
                    <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Baris Periode Aktif & Tombol Tampilkan Rekap --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-6 mt-2">
            <p class="text-xs text-slate-400">
                Periode aktif: 2026/2027 &middot; Ganjil
            </p>

            <button
                type="button"
                onclick="applyReportFilter()"
                class="self-start sm:self-auto inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-7 py-3 rounded-xl shadow-xs transition cursor-pointer"
            >
                Tampilkan rekap
            </button>
        </div>
    </div>

    {{-- ==================== KARTU PRATINJAU REKAP KEHADIRAN ==================== --}}
    <div id="printableReportArea" class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
        {{-- Kop Surat Khusus Saat Cetak PDF --}}
        <div class="hidden print-only-header border-b border-slate-300 pb-4 mb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">SMA NEGERI 8 BANDUNG</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">Laporan Rekapitulasi Kehadiran &amp; Agenda</p>
            <p class="text-xs text-slate-500 mt-0.5">Tahun Ajaran 2026/2027 &middot; Semester Ganjil</p>
        </div>

        {{-- Header Pratinjau & Tombol Ekspor --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h2 id="previewCardTitle" class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                    Pratinjau rekap kehadiran
                </h2>
                <p id="previewCardSubtitle" class="text-xs text-slate-400 mt-1">
                    1&ndash;24 November 2026 &middot; Seluruh kelas
                </p>
            </div>

            <div class="flex items-center gap-2.5 self-start sm:self-auto no-print">
                <button
                    type="button"
                    onclick="exportReportPdf()"
                    class="inline-flex items-center justify-center gap-2 bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-xl transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <polyline points="19 12 12 19 5 12"/>
                    </svg>
                    <span>PDF</span>
                </button>

                <button
                    type="button"
                    onclick="exportReportExcel()"
                    class="inline-flex items-center justify-center gap-2 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <polyline points="19 12 12 19 5 12"/>
                    </svg>
                    <span>Excel</span>
                </button>
            </div>
        </div>

        {{-- Tabel Rekap --}}
        <div class="overflow-x-auto">
            <table id="reportPreviewTable" class="w-full min-w-[680px] text-left border-collapse">
                <thead id="reportTableHead"></thead>
                <tbody id="reportTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Kotak Keterangan Biru Muda --}}
        <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 mt-6 flex items-center gap-2.5 text-[#0066FF]">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
            <p class="text-xs font-medium leading-relaxed">
                Rekap periode dihitung dari seluruh catatan kehadiran pada rentang tanggal terpilih.
            </p>
        </div>
    </div>

    {{-- ==================== MODAL NOTIFIKASI EKSPOR ==================== --}}
    <div
        id="exportSuccessModal"
        onclick="handleBackdropClick(event, 'exportSuccessModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto no-print"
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
                    onclick="closeModal('exportSuccessModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="exportModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Laporan berhasil diekspor
            </h3>

            <p id="exportModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                File rekap kehadiran telah diunduh ke perangkat Anda.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('exportSuccessModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <script>
        const bulanIndo = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const reportDatasets = {
            kelas: {
                title: 'Pratinjau rekap kehadiran',
                defaultAllLabel: 'Seluruh kelas',
                headers: ['KELAS', 'HADIR', 'IZIN', 'SAKIT', 'ALPA', 'PERSENTASE'],
                rows: [
                    { nama: 'X IPA 1', col1: 720, col2: 12, col3: 14, col4: 10, persentase: '95,2%' },
                    { nama: 'X IPA 2', col1: 733, col2: 8, col3: 10, col4: 5, persentase: '97,0%' },
                    { nama: 'X IPS 1', col1: 714, col2: 14, col3: 18, col4: 10, persentase: '94,4%' },
                    { nama: 'XI IPA 1', col1: 740, col2: 6, col3: 8, col4: 4, persentase: '97,9%' },
                ]
            },
            guru: {
                title: 'Pratinjau rekap kehadiran guru',
                defaultAllLabel: 'Seluruh guru',
                headers: ['NAMA GURU', 'HADIR', 'IZIN', 'SAKIT', 'ALPA', 'PERSENTASE'],
                rows: [
                    { nama: 'Siti Rahmawati', col1: 46, col2: 1, col3: 1, col4: 0, persentase: '95,8%' },
                    { nama: 'Ahmad Fauzi', col1: 48, col2: 0, col3: 0, col4: 0, persentase: '100,0%' },
                    { nama: 'Maya Putri', col1: 44, col2: 2, col3: 1, col4: 1, persentase: '91,7%' },
                    { nama: 'Dedi Kurniawan', col1: 47, col2: 1, col3: 0, col4: 0, persentase: '97,9%' },
                    { nama: 'Lestari', col1: 45, col2: 1, col3: 2, col4: 0, persentase: '93,8%' },
                ]
            },
            mapel: {
                title: 'Pratinjau rekap per mata pelajaran',
                defaultAllLabel: 'Seluruh mata pelajaran',
                headers: ['MATA PELAJARAN', 'HADIR', 'IZIN', 'SAKIT', 'ALPA', 'PERSENTASE'],
                rows: [
                    { nama: 'Matematika', col1: 310, col2: 4, col3: 6, col4: 2, persentase: '96,3%' },
                    { nama: 'Fisika', col1: 298, col2: 5, col3: 4, col4: 3, persentase: '96,1%' },
                    { nama: 'Bahasa Indonesia', col1: 305, col2: 6, col3: 7, col4: 4, persentase: '94,7%' },
                    { nama: 'Biologi', col1: 315, col2: 3, col3: 5, col4: 1, persentase: '97,2%' },
                ]
            }
        };

        let currentRenderedRows = [];
        let currentRenderedHeaders = [];

        function formatDateIndo(isoString) {
            if (!isoString) return '-';
            const parts = isoString.split('-');
            if (parts.length !== 3) return isoString;
            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1;
            const day = parseInt(parts[2], 10);
            return `${day} ${bulanIndo[monthIndex]} ${year}`;
        }

        function formatDateRangeSubtitle(startIso, endIso) {
            if (!startIso || !endIso) return '';
            const s = startIso.split('-');
            const e = endIso.split('-');
            const sDay = parseInt(s[2], 10);
            const eDay = parseInt(e[2], 10);
            const sMonth = bulanIndo[parseInt(s[1], 10) - 1];
            const eMonth = bulanIndo[parseInt(e[1], 10) - 1];

            if (s[0] === e[0] && s[1] === e[1]) {
                return `${sDay}\u2013${eDay} ${eMonth} ${e[0]}`;
            }
            if (s[0] === e[0]) {
                return `${sDay} ${sMonth} \u2013 ${eDay} ${eMonth} ${e[0]}`;
            }
            return `${sDay} ${sMonth} ${s[0]} \u2013 ${eDay} ${eMonth} ${e[0]}`;
        }

        function openNativeDatePicker(inputId) {
            const input = document.getElementById(inputId);
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncFormattedDate(inputId, displayId) {
            const val = document.getElementById(inputId).value;
            document.getElementById(displayId).textContent = formatDateIndo(val);
        }

        function handleReportTypeChange() {
            const type = document.getElementById('reportTypeSelect').value;
            const config = reportDatasets[type];
            const entitySelect = document.getElementById('reportEntitySelect');

            entitySelect.innerHTML = `<option value="">${config.defaultAllLabel}</option>` +
                config.rows.map(r => `<option value="${r.nama}">${r.nama}</option>`).join('');
        }

        function applyReportFilter() {
            const type = document.getElementById('reportTypeSelect').value;
            const selectedEntity = document.getElementById('reportEntitySelect').value;
            const startIso = document.getElementById('startDateInput').value;
            const endIso = document.getElementById('endDateInput').value;

            const config = reportDatasets[type];
            const entityLabel = selectedEntity || config.defaultAllLabel;
            const rangeLabel = formatDateRangeSubtitle(startIso, endIso);

            document.getElementById('previewCardTitle').textContent = config.title;
            document.getElementById('previewCardSubtitle').textContent = `${rangeLabel} \u00B7 ${entityLabel}`;

            const filteredRows = selectedEntity
                ? config.rows.filter(r => r.nama === selectedEntity)
                : config.rows;

            currentRenderedHeaders = config.headers;
            currentRenderedRows = filteredRows;

            const thead = document.getElementById('reportTableHead');
            thead.innerHTML = `
                <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    ${config.headers.map((h, idx) => {
                        const rounded = idx === 0 ? 'rounded-l-xl' : (idx === config.headers.length - 1 ? 'rounded-r-xl' : '');
                        return `<th class="py-3.5 px-4 ${rounded}">${h}</th>`;
                    }).join('')}
                </tr>
            `;

            const tbody = document.getElementById('reportTableBody');
            tbody.innerHTML = filteredRows.map(row => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${row.nama}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${row.col1}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${row.col2}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${row.col3}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${row.col4}</td>
                    <td class="py-4 px-4 text-slate-500 whitespace-nowrap">${row.persentase}</td>
                </tr>
            `).join('');
        }

        function exportReportExcel() {
            const title = document.getElementById('previewCardTitle').textContent;
            const subtitle = document.getElementById('previewCardSubtitle').textContent;

            const tableHtml = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
                <head><meta charset="UTF-8"></head>
                <body>
                    <h3>${title}</h3>
                    <p>${subtitle}</p>
                    <table border="1">
                        <thead>
                            <tr>${currentRenderedHeaders.map(h => `<th>${h}</th>`).join('')}</tr>
                        </thead>
                        <tbody>
                            ${currentRenderedRows.map(r => `
                                <tr>
                                    <td>${r.nama}</td>
                                    <td>${r.col1}</td>
                                    <td>${r.col2}</td>
                                    <td>${r.col3}</td>
                                    <td>${r.col4}</td>
                                    <td>${r.persentase}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </body>
                </html>
            `;

            const blob = new Blob(['\ufeff' + tableHtml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'Rekap_Kehadiran_EduAgenda.xls';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);

            openExportModal('Ekspor Excel berhasil', 'File Rekap_Kehadiran_EduAgenda.xls telah diunduh.');
        }

        function exportReportPdf() {
            window.print();
        }

        function openExportModal(title, message) {
            document.getElementById('exportModalTitle').textContent = title;
            document.getElementById('exportModalMessage').textContent = message;
            const modal = document.getElementById('exportSuccessModal');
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
                closeModal('exportSuccessModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            applyReportFilter();
        });
    </script>
@endsection