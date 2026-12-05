@extends('super_admin.layouts.app')

@section('title', 'Laporan')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Laporan &amp; ekspor
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Susun rekap sesuai kelas, guru, dan rentang tanggal yang Anda perlukan.
            </p>
        </div>
    </div>

    {{-- ==================== KARTU FILTER LAPORAN ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6 mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Jenis Laporan --}}
            <div>
                <label for="filterReportType" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Jenis laporan
                </label>
                <div class="relative">
                    <select
                        id="filterReportType"
                        onchange="handleReportTypeChange()"
                        class="w-full appearance-none bg-[#F8FAFC] hover:bg-slate-100/70 border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-4 pr-9 py-2.5 text-xs sm:text-sm text-slate-600 focus:outline-none cursor-pointer transition"
                    >
                        <option value="kelas">Rekap per kelas</option>
                        <option value="guru">Rekap per guru</option>
                    </select>
                    <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Kelas / Guru --}}
            <div>
                <label for="filterTargetEntity" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Kelas / guru
                </label>
                <div class="relative">
                    <select
                        id="filterTargetEntity"
                        class="w-full appearance-none bg-[#F8FAFC] hover:bg-slate-100/70 border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-4 pr-9 py-2.5 text-xs sm:text-sm text-slate-600 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Seluruh kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                        <option value="X IPS 1">X IPS 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                    </select>
                    <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Tanggal Mulai --}}
            <div>
                <label for="filterStartDate" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Tanggal mulai
                </label>
                <input
                    id="filterStartDate"
                    type="date"
                    value="2026-11-01"
                    class="w-full bg-[#F8FAFC] hover:bg-slate-100/70 border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-600 focus:outline-none cursor-pointer transition"
                >
            </div>

            {{-- Tanggal Akhir --}}
            <div>
                <label for="filterEndDate" class="block text-xs font-bold text-[#0F172A] mb-2">
                    Tanggal akhir
                </label>
                <input
                    id="filterEndDate"
                    type="date"
                    value="2026-11-24"
                    class="w-full bg-[#F8FAFC] hover:bg-slate-100/70 border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-600 focus:outline-none cursor-pointer transition"
                >
            </div>
        </div>

        {{-- Baris Periode Aktif & Tombol Tampilkan Rekap --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5 pt-1">
            <p class="text-xs text-slate-400">
                Periode aktif: 2026/2027 &bull; Ganjil
            </p>

            <button
                type="button"
                onclick="applyReportFilter()"
                class="w-full sm:w-auto inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-7 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
            >
                Tampilkan rekap
            </button>
        </div>
    </div>

    {{-- ==================== KARTU PRATINJAU REKAP KEHADIRAN ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">

        {{-- Header Pratinjau & Tombol Ekspor PDF / Excel --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
            <div>
                <h2 id="previewTitle" class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                    Pratinjau rekap kehadiran
                </h2>
                <p id="previewSubtitle" class="text-xs text-slate-400 mt-1">
                    1&ndash;24 November 2026 &bull; Seluruh kelas
                </p>
            </div>

            {{-- Tombol Ekspor PDF & Excel --}}
            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <button
                    type="button"
                    onclick="exportReport('PDF')"
                    class="inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <polyline points="19 12 12 19 5 12"/>
                    </svg>
                    <span>PDF</span>
                </button>

                <button
                    type="button"
                    onclick="exportReport('Excel')"
                    class="inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <polyline points="19 12 12 19 5 12"/>
                    </svg>
                    <span>Excel</span>
                </button>
            </div>
        </div>

        {{-- Tabel Rekap Kehadiran --}}
        <div class="overflow-x-auto">
            <table id="reportTable" class="w-full min-w-[640px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th id="reportEntityColumnHeader" class="py-3.5 px-4 rounded-l-xl">KELAS</th>
                        <th class="py-3.5 px-4">HADIR</th>
                        <th class="py-3.5 px-4">IZIN</th>
                        <th class="py-3.5 px-4">SAKIT</th>
                        <th class="py-3.5 px-4">ALFA</th>
                        <th class="py-3.5 px-4 rounded-r-xl">PERSENTASE</th>
                    </tr>
                </thead>
                <tbody id="reportTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @php
                        $classReports = [
                            ['nama' => 'X IPA 1', 'hadir' => 720, 'izin' => 12, 'sakit' => 14, 'alfa' => 10, 'persentase' => '95,2%'],
                            ['nama' => 'X IPA 2', 'hadir' => 733, 'izin' => 8, 'sakit' => 10, 'alfa' => 5, 'persentase' => '97,0%'],
                            ['nama' => 'X IPS 1', 'hadir' => 714, 'izin' => 14, 'sakit' => 18, 'alfa' => 10, 'persentase' => '94,4%'],
                            ['nama' => 'XI IPA 1', 'hadir' => 740, 'izin' => 6, 'sakit' => 6, 'alfa' => 4, 'persentase' => '97,9%'],
                        ];
                    @endphp

                    @foreach ($classReports as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800">
                                {{ $item['nama'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $item['hadir'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $item['izin'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $item['sakit'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $item['alfa'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $item['persentase'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Kotak Informasi Biru Muda Bawah Tabel --}}
        <div class="mt-5 bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF]">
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

    {{-- ==================== POP-UP MODAL: NOTIFIKASI BERHASIL ==================== --}}
    <div
        id="successModal"
        onclick="handleBackdropClick(event, 'successModal')"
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
                    onclick="closeModal('successModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="successModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Laporan berhasil diekspor
            </h3>

            <p id="successModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                File laporan rekap kehadiran telah siap dan berhasil diunduh.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('successModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>

                <button
                    type="button"
                    onclick="closeModal('successModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: NOTIFIKASI PERINGATAN / GAGAL ==================== --}}
    <div
        id="errorModal"
        onclick="handleBackdropClick(event, 'errorModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#FEF2F2] text-[#EF4444] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('errorModal')"
                    aria-label="Tutup peringatan"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="errorModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Rentang tanggal tidak valid
            </h3>

            <p id="errorModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Tanggal mulai tidak boleh lebih akhir daripada tanggal akhir. Periksa kembali pilihan tanggal Anda.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('errorModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Perbaiki filter
                </button>

                <button
                    type="button"
                    onclick="closeModal('errorModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    <script>
        const reportDatasets = {
            kelas: [
                { nama: 'X IPA 1', hadir: 720, izin: 12, sakit: 14, alfa: 10, persentase: '95,2%' },
                { nama: 'X IPA 2', hadir: 733, izin: 8, sakit: 10, alfa: 5, persentase: '97,0%' },
                { nama: 'X IPS 1', hadir: 714, izin: 14, sakit: 18, alfa: 10, persentase: '94,4%' },
                { nama: 'XI IPA 1', hadir: 740, izin: 6, sakit: 6, alfa: 4, persentase: '97,9%' },
            ],
            guru: [
                { nama: 'Siti Rahmawati', hadir: 46, izin: 1, sakit: 1, alfa: 0, persentase: '95,8%' },
                { nama: 'Ahmad Fauzi', hadir: 48, izin: 0, sakit: 0, alfa: 0, persentase: '100,0%' },
                { nama: 'Maya Putri', hadir: 45, izin: 2, sakit: 1, alfa: 0, persentase: '93,8%' },
                { nama: 'Dedi Kurniawan', hadir: 47, izin: 1, sakit: 0, alfa: 0, persentase: '97,9%' },
            ]
        };

        const indonesianMonths = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        function formatIndoDate(isoDate) {
            if (!isoDate) return '';
            const parts = isoDate.split('-');
            if (parts.length !== 3) return isoDate;
            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1;
            const day = parseInt(parts[2], 10);
            return `${day} ${indonesianMonths[monthIndex]} ${year}`;
        }

        function formatRangeSubtitle(startIso, endIso, targetLabel) {
            const startParts = startIso.split('-');
            const endParts = endIso.split('-');

            if (
                startParts.length === 3 &&
                endParts.length === 3 &&
                startParts[0] === endParts[0] &&
                startParts[1] === endParts[1]
            ) {
                const dayStart = parseInt(startParts[2], 10);
                const dayEnd = parseInt(endParts[2], 10);
                const monthName = indonesianMonths[parseInt(startParts[1], 10) - 1];
                return `${dayStart}&ndash;${dayEnd} ${monthName} ${startParts[0]} &bull; ${targetLabel}`;
            }

            return `${formatIndoDate(startIso)} &ndash; ${formatIndoDate(endIso)} &bull; ${targetLabel}`;
        }

        function handleReportTypeChange() {
            const reportType = document.getElementById('filterReportType').value;
            const targetSelect = document.getElementById('filterTargetEntity');
            const items = reportDatasets[reportType] || [];

            const defaultLabel = reportType === 'kelas' ? 'Seluruh kelas' : 'Seluruh guru';
            let optionsHtml = `<option value="">${defaultLabel}</option>`;

            items.forEach(item => {
                optionsHtml += `<option value="${item.nama}">${item.nama}</option>`;
            });

            targetSelect.innerHTML = optionsHtml;
        }

        function validateDateRange() {
            const startDate = document.getElementById('filterStartDate').value;
            const endDate = document.getElementById('filterEndDate').value;

            if (!startDate || !endDate) {
                openErrorModal(
                    'Tanggal belum lengkap',
                    'Silakan pilih tanggal mulai dan tanggal akhir terlebih dahulu.'
                );
                return false;
            }

            if (startDate > endDate) {
                openErrorModal(
                    'Rentang tanggal tidak valid',
                    'Tanggal mulai tidak boleh lebih akhir daripada tanggal akhir. Periksa kembali pilihan tanggal Anda.'
                );
                return false;
            }

            return true;
        }

        function applyReportFilter() {
            if (!validateDateRange()) return;

            const reportType = document.getElementById('filterReportType').value;
            const selectedTarget = document.getElementById('filterTargetEntity').value;
            const startDate = document.getElementById('filterStartDate').value;
            const endDate = document.getElementById('filterEndDate').value;

            const headerEl = document.getElementById('reportEntityColumnHeader');
            headerEl.textContent = reportType === 'kelas' ? 'KELAS' : 'GURU';

            const defaultLabel = reportType === 'kelas' ? 'Seluruh kelas' : 'Seluruh guru';
            const targetLabel = selectedTarget || defaultLabel;

            document.getElementById('previewSubtitle').innerHTML = formatRangeSubtitle(startDate, endDate, targetLabel);

            const dataset = reportDatasets[reportType] || [];
            const filtered = selectedTarget
                ? dataset.filter(row => row.nama === selectedTarget)
                : dataset;

            const tbody = document.getElementById('reportTableBody');
            tbody.innerHTML = filtered.map(item => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-4 px-4 font-bold text-slate-800">${item.nama}</td>
                    <td class="py-4 px-4 text-slate-500">${item.hadir}</td>
                    <td class="py-4 px-4 text-slate-500">${item.izin}</td>
                    <td class="py-4 px-4 text-slate-500">${item.sakit}</td>
                    <td class="py-4 px-4 text-slate-500">${item.alfa}</td>
                    <td class="py-4 px-4 text-slate-500">${item.persentase}</td>
                </tr>
            `).join('');

            openSuccessModal(
                'Rekap berhasil ditampilkan',
                `Data pratinjau untuk ${targetLabel} (${formatIndoDate(startDate)} – ${formatIndoDate(endDate)}) telah diperbarui.`
            );
        }

        function exportReport(format) {
            if (!validateDateRange()) return;

            const reportType = document.getElementById('filterReportType').value;
            const selectedTarget = document.getElementById('filterTargetEntity').value;
            const startDate = document.getElementById('filterStartDate').value;
            const endDate = document.getElementById('filterEndDate').value;

            const defaultLabel = reportType === 'kelas' ? 'Seluruh kelas' : 'Seluruh guru';
            const targetLabel = selectedTarget || defaultLabel;
            const fileExt = format === 'PDF' ? '.pdf' : '.xlsx';

            openSuccessModal(
                `Ekspor ${format} berhasil`,
                `Laporan rekap kehadiran (${targetLabel}) periode ${formatIndoDate(startDate)} – ${formatIndoDate(endDate)} telah diunduh dalam format ${fileExt}.`
            );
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

        function openSuccessModal(title, message) {
            document.getElementById('successModalTitle').textContent = title;
            document.getElementById('successModalMessage').textContent = message;
            openModal('successModal');
        }

        function openErrorModal(title, message) {
            document.getElementById('errorModalTitle').textContent = title;
            document.getElementById('errorModalMessage').textContent = message;
            openModal('errorModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('successModal');
                closeModal('errorModal');
            }
        });
    </script>
@endsection