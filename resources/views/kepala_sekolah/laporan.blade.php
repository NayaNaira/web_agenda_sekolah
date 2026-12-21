@extends('kepala_sekolah.layouts.app')

@section('title', 'Laporan & Ekspor')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Laporan &amp; ekspor
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Susun rekap sesuai kelas, guru, dan rentang tanggal yang Anda perlukan.
        </p>
    </div>

    {{-- ==================== KARTU FILTER PENYUSUNAN REKAP ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6 mb-6">
        <form method="GET" action="{{ route('kepala-sekolah.laporan') }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Jenis laporan --}}
                <div>
                    <label for="reportTypeSelect" class="block text-xs font-bold text-slate-800 mb-2">
                        Jenis laporan
                    </label>
                    <div class="relative">
                        <select
                            id="reportTypeSelect" name="jenis"
                            onchange="updateTargetOptions()"
                            class="w-full appearance-none bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] rounded-xl pl-4 pr-9 py-3 text-xs sm:text-sm font-medium text-slate-700 focus:outline-none cursor-pointer transition"
                        >
                            <option value="kelas" selected>Rekap per kelas</option>
                            <option value="guru">Rekap per guru</option>
                        </select>
                        <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                </div>

                {{-- Kelas / guru --}}
                <div>
                    <label for="reportTargetSelect" class="block text-xs font-bold text-slate-800 mb-2">
                        Kelas / guru
                    </label>
                    <div class="relative">
                        <select
                            id="reportTargetSelect" name="target"
                            class="w-full appearance-none bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] rounded-xl pl-4 pr-9 py-3 text-xs sm:text-sm font-medium text-slate-700 focus:outline-none cursor-pointer transition"
                        >
                            <option value="Seluruh kelas" selected>Seluruh kelas</option>@foreach ($daftarKelas as $k)<option value="{{ $k }}">{{ $k }}</option>@endforeach
                        </select>
                        <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                </div>

                {{-- Tanggal mulai --}}
                <div>
                    <label for="reportStartDateSelect" class="block text-xs font-bold text-slate-800 mb-2">
                        Tanggal mulai
                    </label>
                    <input type="date" id="reportStartDateSelect" name="dari" value="{{ $dari }}" class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]">
                </div>

                {{-- Tanggal akhir --}}
                <div>
                    <label for="reportEndDateSelect" class="block text-xs font-bold text-slate-800 mb-2">
                        Tanggal akhir
                    </label>
                    <input type="date" id="reportEndDateSelect" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-xs text-slate-600 font-medium focus:outline-none focus:border-[#0066FF]">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5 pt-1">
                <p class="text-xs text-slate-400">
                    Periode aktif: 2026/2027 &middot; Ganjil
                </p>

                <button
                    type="submit"
                    class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Tampilkan rekap
                </button>
            </div>
        </form>
    </div>

    {{-- ==================== KARTU PRATINJAU REKAP KEHADIRAN ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">

        {{-- Header Pratinjau & Tombol Ekspor --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                    Pratinjau rekap kehadiran
                </h2>
                <p id="previewPeriodSubtitle" class="text-xs text-slate-400 mt-0.5">
                    1&ndash;24 November 2026 &middot; Seluruh kelas
                </p>
            </div>

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    onclick="openExportModal('pdf')"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14"/>
                        <path d="m19 12-7 7-7-7"/>
                    </svg>
                    <span>PDF</span>
                </button>

                <button
                    type="button"
                    onclick="openExportModal('excel')"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14"/>
                        <path d="m19 12-7 7-7-7"/>
                    </svg>
                    <span>Excel</span>
                </button>
            </div>
        </div>

        {{-- Tabel Pratinjau --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left border-collapse">
                <thead id="previewTableHead">
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KELAS</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">ALPA</th>
                        <th class="py-3.5 px-4 rounded-r-xl">PERSENTASE</th>
                    </tr>
                </thead>
                <tbody id="previewTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Banner Info Bawah --}}
        <div class="mt-6 bg-[#EDF4FC]/85 rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF]">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
            <p class="text-xs font-medium leading-relaxed">
                Rekap periode dihitung dari seluruh catatan kehadiran pada rentang tanggal terpilih.
            </p>
        </div>
    </div>

    {{-- ==================== MODAL: LAPORAN PDF / EXCEL SIAP ==================== --}}
    <div
        id="exportReadyModal"
        onclick="handleBackdropClick(event, 'exportReadyModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="exportModalTitle"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('exportReadyModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="exportModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Laporan PDF siap
            </h3>

            <p id="exportModalDesc" class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                Pratinjau hasil ekspor kehadiran periode 1&ndash;24 November 2026. Pada prototipe, unduhan disimulasikan.
            </p>

            <div class="mt-7 space-y-2.5">
                <button
                    type="button"
                    onclick="closeModal('exportReadyModal')"
                    class="w-full py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>

                <button
                    type="button"
                    onclick="closeModal('exportReadyModal')"
                    class="w-full py-2.5 px-5 rounded-xl text-slate-600 hover:bg-slate-100 font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT INTERAKTIF ==================== --}}
    <script>
        const classReportRows = @json($laporanKelas);

        const teacherReportRows = @json($laporanGuru);
        const JENIS = @json($jenis), TARGET = @json($target);
        const EXPORT_URL = "{{ route('kepala-sekolah.laporan.unduh') }}";
        const KELAS_LIST = @json($daftarKelas);
        const GURU_LIST = @json($daftarGuru);

        function updateTargetOptions() {
            const type = document.getElementById('reportTypeSelect').value;
            const sel = document.getElementById('reportTargetSelect');
            const [semua, list] = type === 'kelas' ? ['Seluruh kelas', KELAS_LIST] : ['Seluruh guru', GURU_LIST];
            sel.innerHTML = [semua, ...list].map(v => `<option value="${v}">${v}</option>`).join('');
        }

        function formatRangeLabel(startDate, endDate) {
            const f = d => new Date(d + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            return `${f(startDate)} – ${f(endDate)}`;
        }

        function applyReportFilter(event) {
            if (event) event.preventDefault();

            const type = document.getElementById('reportTypeSelect').value;
            const target = document.getElementById('reportTargetSelect').value;
            const startDate = document.getElementById('reportStartDateSelect').value;
            const endDate = document.getElementById('reportEndDateSelect').value;

            const rangeLabel = formatRangeLabel(startDate, endDate);
            document.getElementById('previewPeriodSubtitle').textContent = `${rangeLabel} · ${target}`;

            renderPreviewTable(type, target);
        }

        function renderPreviewTable(type, target) {
            const thead = document.getElementById('previewTableHead');
            const tbody = document.getElementById('previewTableBody');

            if (type === 'kelas') {
                thead.innerHTML = `
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KELAS</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">ALPA</th>
                        <th class="py-3.5 px-4 rounded-r-xl">PERSENTASE</th>
                    </tr>
                `;

                const rows = target === 'Seluruh kelas'
                    ? classReportRows
                    : classReportRows.filter((row) => row.target === target);

                tbody.innerHTML = rows.map((row) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${row.target}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.hadir}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.izin}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.sakit}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.alpa}</td>
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${row.persentase}</td>
                    </tr>
                `).join('');
            } else {
                thead.innerHTML = `
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA GURU</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">DINAS/TUGAS</th>
                        <th class="py-3.5 px-4">TANPA KETERANGAN</th>
                        <th class="py-3.5 px-4 rounded-r-xl">PERSENTASE</th>
                    </tr>
                `;

                const rows = target === 'Seluruh guru'
                    ? teacherReportRows
                    : teacherReportRows.filter((row) => row.target === target);

                tbody.innerHTML = rows.map((row) => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${row.target}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.hadir}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.izin}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.sakit}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.dinas}</td>
                        <td class="py-4 px-4 text-slate-600 whitespace-nowrap">${row.tanpa}</td>
                        <td class="py-4 px-4 font-semibold text-slate-800 whitespace-nowrap">${row.persentase}</td>
                    </tr>
                `).join('');
            }
        }

        function openExportModal(format) {
            const p = new URLSearchParams({
                format,
                jenis: document.getElementById('reportTypeSelect').value,
                target: document.getElementById('reportTargetSelect').value,
                dari: document.getElementById('reportStartDateSelect').value,
                sampai: document.getElementById('reportEndDateSelect').value,
            });
            const url = EXPORT_URL + '?' + p.toString();
            if (format === 'pdf') window.open(url, '_blank'); else window.location.href = url;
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
                closeModal('exportReadyModal');
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('reportTypeSelect').value = JENIS;
            updateTargetOptions();
            if (TARGET) document.getElementById('reportTargetSelect').value = TARGET;
            applyReportFilter();
        });
    </script>
@endsection