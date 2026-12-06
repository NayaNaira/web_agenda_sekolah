@extends('guru_pengajar.layouts.app')

@section('title', 'Presensi Siswa')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Presensi siswa per jam
        </h1>
        <p id="presensiPageSubtitle" class="text-xs sm:text-sm text-slate-500 mt-1">
            Matematika &middot; X IPA 1 &middot; Jam ke-1&ndash;2 &middot; Siti Rahmawati
        </p>
    </div>

    {{-- ==================== BAR FILTER KELAS, TANGGAL, JAM & TANDAI SEMUA ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs px-5 py-4 mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex flex-wrap items-center gap-5 sm:gap-8">
            {{-- Pemilih Kelas --}}
            <div class="relative">
                <select
                    id="presensiClassSelect"
                    onchange="handlePresensiClassChange()"
                    aria-label="Pilih kelas"
                    class="appearance-none bg-transparent font-bold text-xs sm:text-[13px] text-slate-900 pr-5 focus:outline-none cursor-pointer"
                >
                    <option value="X IPA 1" selected>Kelas X IPA 1</option>
                    <option value="XI IPA 2">Kelas XI IPA 2</option>
                    <option value="XII IPA 1">Kelas XII IPA 1</option>
                    <option value="X IPA 2">Kelas X IPA 2</option>
                </select>
                <svg class="w-3 h-3 text-slate-500 absolute right-0 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 10l5 5 5-5z"/>
                </svg>
            </div>

            {{-- Pemilih Tanggal --}}
            <div class="relative">
                <button
                    type="button"
                    onclick="openPresensiDatePicker()"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    <span id="presensiDateDisplay">24 November 2026</span>
                    <svg class="w-3 h-3 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </button>
                <input
                    id="presensiDateInput"
                    type="date"
                    value="2026-11-24"
                    onchange="syncPresensiDate()"
                    class="sr-only"
                >
            </div>

            {{-- Pemilih Jam Pelajaran --}}
            <div class="relative">
                <select
                    id="presensiSlotSelect"
                    onchange="updatePresensiSubtitle()"
                    aria-label="Pilih jam pelajaran"
                    class="appearance-none bg-transparent text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 pr-4 focus:outline-none cursor-pointer"
                >
                    <option value="Jam ke-1–2 · 07.00–08.30" selected>Jam ke-1&ndash;2 &middot; 07.00&ndash;08.30</option>
                    <option value="Jam ke-3–4 · 08.30–10.00">Jam ke-3&ndash;4 &middot; 08.30&ndash;10.00</option>
                    <option value="Jam ke-5–6 · 10.15–11.45">Jam ke-5&ndash;6 &middot; 10.15&ndash;11.45</option>
                    <option value="Jam ke-7–8 · 13.00–14.30">Jam ke-7&ndash;8 &middot; 13.00&ndash;14.30</option>
                </select>
            </div>
        </div>

        {{-- Tombol Tandai Semua Hadir --}}
        <button
            type="button"
            onclick="markAllStudentsPresent()"
            class="self-start lg:self-auto inline-flex items-center justify-center bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs px-5 py-2.5 rounded-xl transition cursor-pointer"
        >
            Tandai semua hadir
        </button>
    </div>

    {{-- ==================== LAYOUT 2 KOLOM ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

        {{-- ==================== KOLOM KIRI (8 KOLOM): DAFTAR SISWA ==================== --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6 flex flex-col justify-between">
            <div>
                {{-- Baris Pencarian, Mata Pelajaran & Jumlah Siswa --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                        {{-- Input Pencarian --}}
                        <div class="relative w-full sm:w-64">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="m21 21-4.3-4.3"/>
                                </svg>
                            </span>
                            <input
                                id="searchStudentInput"
                                type="text"
                                onkeyup="handleStudentSearch()"
                                placeholder="Cari nama atau NISN siswa..."
                                class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                            >
                        </div>

                        {{-- Dropdown Mata Pelajaran --}}
                        <div class="relative">
                            <select
                                id="presensiSubjectSelect"
                                onchange="updatePresensiSubtitle()"
                                aria-label="Pilih mata pelajaran"
                                class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0066FF] font-semibold text-xs rounded-xl px-4 py-2 focus:outline-none cursor-pointer transition text-center"
                            >
                                <option value="Matematika" selected>Mata Pelajaran</option>
                                <option value="Matematika">Matematika</option>
                                <option value="Matematika Lanjut">Matematika Lanjut</option>
                            </select>
                        </div>
                    </div>

                    <p id="totalStudentsCountLabel" class="text-xs text-slate-400 self-end sm:self-auto">
                        36 siswa
                    </p>
                </div>

                {{-- Tabel Presensi Siswa --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[540px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                                <th class="py-3 px-4 rounded-l-xl w-[46%]">NAMA / NISN SISWA</th>
                                <th class="py-3 px-4 rounded-r-xl">STATUS KEHADIRAN</th>
                            </tr>
                        </thead>
                        <tbody id="studentAttendanceTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
                    </table>
                </div>
            </div>

            {{-- Footer Tabel & Pagination < 1 / 6 > --}}
            <div class="flex items-center justify-between gap-3 pt-5 mt-3">
                <p id="studentRangeLabel" class="text-xs text-slate-400">
                    1&ndash;6 dari 36 siswa
                </p>

                <div class="inline-flex items-center gap-3 bg-[#EDF4FC] rounded-xl px-3.5 py-2 text-xs font-bold text-[#0066FF]">
                    <button
                        id="btnPrevStudentPage"
                        type="button"
                        onclick="changeStudentPage(-1)"
                        aria-label="Halaman sebelumnya"
                        class="hover:text-[#0052CC] disabled:opacity-35 disabled:cursor-not-allowed transition cursor-pointer px-1"
                    >
                        &lsaquo;
                    </button>
                    <span id="studentPageIndicator" class="tracking-wide">1 / 6</span>
                    <button
                        id="btnNextStudentPage"
                        type="button"
                        onclick="changeStudentPage(1)"
                        aria-label="Halaman berikutnya"
                        class="hover:text-[#0052CC] disabled:opacity-35 disabled:cursor-not-allowed transition cursor-pointer px-1"
                    >
                        &rsaquo;
                    </button>
                </div>
            </div>
        </div>

        {{-- ==================== KOLOM KANAN (4 KOLOM): REKAP TERSIMPAN TERAKHIR ==================== --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight mb-5">
                    Rekap tersimpan terakhir
                </h2>

                {{-- Grid 2x2 Statistik Kehadiran --}}
                <div class="grid grid-cols-2 gap-3.5">
                    {{-- Hadir --}}
                    <div class="bg-[#F8FAFC] rounded-xl p-4 flex flex-col justify-between min-h-[84px]">
                        <span class="text-xs font-medium text-slate-500">Hadir</span>
                        <span id="rekapHadirCount" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#16A34A] self-end mt-2">
                            33
                        </span>
                    </div>

                    {{-- Izin --}}
                    <div class="bg-[#F8FAFC] rounded-xl p-4 flex flex-col justify-between min-h-[84px]">
                        <span class="text-xs font-medium text-slate-500">Izin</span>
                        <span id="rekapIzinCount" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0066FF] self-end mt-2">
                            1
                        </span>
                    </div>

                    {{-- Sakit --}}
                    <div class="bg-[#F8FAFC] rounded-xl p-4 flex flex-col justify-between min-h-[84px]">
                        <span class="text-xs font-medium text-slate-500">Sakit</span>
                        <span id="rekapSakitCount" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#B45309] self-end mt-2">
                            1
                        </span>
                    </div>

                    {{-- Alpa --}}
                    <div class="bg-[#F8FAFC] rounded-xl p-4 flex flex-col justify-between min-h-[84px]">
                        <span class="text-xs font-medium text-slate-500">Alpa</span>
                        <span id="rekapAlpaCount" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#EF4444] self-end mt-2">
                            1
                        </span>
                    </div>
                </div>
            </div>

            {{-- Pernyataan & Tombol Simpan Presensi --}}
            <div class="pt-10 mt-6">
                <p class="text-[11px] text-slate-400 leading-relaxed mb-3.5">
                    Dengan menyimpan, saya menyatakan presensi sesuai kondisi pembelajaran.
                </p>

                <button
                    type="button"
                    onclick="saveStudentAttendance()"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-[13px] shadow-xs transition cursor-pointer"
                >
                    Simpan presensi
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== TOAST NOTIFIKASI TANDAI SEMUA HADIR ==================== --}}
    <div
        id="presensiToast"
        class="fixed bottom-5 right-5 z-50 hidden items-center gap-3 bg-slate-900 text-white text-xs font-medium px-4 py-3.5 rounded-2xl shadow-xl border border-slate-800"
    >
        <span class="w-6 h-6 rounded-xl bg-[#10B981]/20 text-[#10B981] flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </span>
        <span id="presensiToastText">Seluruh siswa telah ditandai Hadir.</span>
    </div>

    {{-- ==================== MODAL NOTIFIKASI PRESENSI BERHASIL DISIMPAN ==================== --}}
    <div
        id="presensiSavedModal"
        onclick="handleBackdropClick(event, 'presensiSavedModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[420px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('presensiSavedModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Presensi berhasil disimpan
            </h3>

            <p id="presensiSavedMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Catatan kehadiran 36 siswa kelas X IPA 1 telah tersimpan ke sistem.
            </p>

            {{-- Ringkasan Singkat di Dalam Modal --}}
            <div id="presensiModalSummaryPill" class="bg-[#F8FAFC] rounded-xl px-4 py-3 mt-4 flex items-center justify-between text-xs font-bold">
                <span class="text-[#16A34A]">33 Hadir</span>
                <span class="text-[#0066FF]">1 Izin</span>
                <span class="text-[#B45309]">1 Sakit</span>
                <span class="text-[#EF4444]">1 Alpa</span>
            </div>

            <div class="mt-7 flex flex-col sm:flex-row gap-2.5">
                <a
                    href="{{ url('/guru_pengajar/riwayat_agenda') }}"
                    class="w-full sm:w-44 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm text-center transition"
                >
                    Riwayat agenda
                </a>

                <button
                    type="button"
                    onclick="closeModal('presensiSavedModal')"
                    class="flex-1 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <script>
        const bulanIndoPresensi = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const baseStudentNames = [
            'Andi Pratama', 'Aulia Putri', 'Bima Saputra', 'Citra Lestari', 'Dimas Arya', 'Dinda Safitri',
            'Eka Prasetyo', 'Fajar Nugraha', 'Fitriani Rahma', 'Galih Permana', 'Gita Nirmala', 'Hadi Wijaya',
            'Hana Salsabila', 'Ilham Ramadhan', 'Indah Kusuma', 'Irfan Hakim', 'Jihan Aulia', 'Kevin Pratama',
            'Laila Khairunnisa', 'Lukmanul Hakim', 'Maya Anggraini', 'Muhammad Rizky', 'Nabila Zahra', 'Naufal Azhar',
            'Nurul Hidayah', 'Putra Mahendra', 'Putri Maharani', 'Rafi Akbar', 'Rahmat Hidayat', 'Rani Oktaviani',
            'Rendi Kurniawan', 'Rina Melati', 'Rizki Fadillah', 'Salsa Nadira', 'Taufik Hidayat', 'Zahra Amalia'
        ];

        function buildClassRoster(prefixCode, initialOverrides = {}) {
            return baseStudentNames.map((name, index) => {
                const nisn = `${prefixCode}${String(320 + index).padStart(3, '0')}`;
                return {
                    id: index + 1,
                    nama: name,
                    nisn: nisn,
                    status: initialOverrides[index] || 'H'
                };
            });
        }

        const classRosters = {
            'X IPA 1': buildClassRoster('0102456', { 3: 'I', 4: 'S', 5: 'A' }),
            'XI IPA 2': buildClassRoster('0102457', { 1: 'I', 8: 'S' }),
            'XII IPA 1': buildClassRoster('0102458', { 2: 'S' }),
            'X IPA 2': buildClassRoster('0102459', { 4: 'I', 11: 'A' }),
        };

        let currentStudentPage = 1;
        const studentsPerPage = 6;
        let presensiToastTimer = null;

        function getActiveRoster() {
            const className = document.getElementById('presensiClassSelect').value;
            return classRosters[className] || classRosters['X IPA 1'];
        }

        function openPresensiDatePicker() {
            const input = document.getElementById('presensiDateInput');
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncPresensiDate() {
            const val = document.getElementById('presensiDateInput').value;
            if (!val) return;
            const [y, m, d] = val.split('-');
            document.getElementById('presensiDateDisplay').textContent =
                `${parseInt(d, 10)} ${bulanIndoPresensi[parseInt(m, 10) - 1]} ${y}`;
        }

        function updatePresensiSubtitle() {
            const className = document.getElementById('presensiClassSelect').value;
            const slotRaw = document.getElementById('presensiSlotSelect').value.split('·')[0].trim();
            const subject = document.getElementById('presensiSubjectSelect').value || 'Matematika';

            document.getElementById('presensiPageSubtitle').textContent =
                `${subject} \u00B7 ${className} \u00B7 ${slotRaw} \u00B7 Siti Rahmawati`;
        }

        function handlePresensiClassChange() {
            currentStudentPage = 1;
            document.getElementById('searchStudentInput').value = '';
            updatePresensiSubtitle();
            renderStudentAttendanceTable();
            updateAttendanceSummaryCounters();
        }

        function handleStudentSearch() {
            currentStudentPage = 1;
            renderStudentAttendanceTable();
        }

        function changeStudentPage(delta) {
            currentStudentPage += delta;
            renderStudentAttendanceTable();
        }

        function setStudentAttendanceStatus(studentId, status) {
            const roster = getActiveRoster();
            const student = roster.find(s => s.id === studentId);
            if (!student) return;

            student.status = status;
            renderStudentAttendanceTable();
            updateAttendanceSummaryCounters();
        }

        function markAllStudentsPresent() {
            const className = document.getElementById('presensiClassSelect').value;
            const roster = getActiveRoster();
            roster.forEach(student => {
                student.status = 'H';
            });

            renderStudentAttendanceTable();
            updateAttendanceSummaryCounters();
            showPresensiToast(`Semua (${roster.length}) siswa kelas ${className} ditandai Hadir.`);
        }

        function getStatusButtonClass(currentStatus, targetStatus) {
            const base = 'w-13 sm:w-16 py-2 rounded-lg text-xs font-bold text-center transition cursor-pointer select-none';
            if (currentStatus !== targetStatus) {
                return `${base} bg-[#F4F7FB] text-slate-500 hover:bg-slate-200/70`;
            }

            if (targetStatus === 'H') return `${base} bg-[#16A34A] text-white shadow-2xs`;
            if (targetStatus === 'I') return `${base} bg-[#0066FF] text-white shadow-2xs`;
            if (targetStatus === 'S') return `${base} bg-[#B45309] text-white shadow-2xs`;
            return `${base} bg-[#EF4444] text-white shadow-2xs`;
        }

        function renderStudentAttendanceTable() {
            const roster = getActiveRoster();
            const keyword = document.getElementById('searchStudentInput').value.trim().toLowerCase();

            const filtered = roster.filter(student =>
                student.nama.toLowerCase().includes(keyword) ||
                student.nisn.toLowerCase().includes(keyword)
            );

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / studentsPerPage));
            if (currentStudentPage > totalPages) currentStudentPage = totalPages;
            if (currentStudentPage < 1) currentStudentPage = 1;

            const startIdx = (currentStudentPage - 1) * studentsPerPage;
            const visibleStudents = filtered.slice(startIdx, startIdx + studentsPerPage);

            const tbody = document.getElementById('studentAttendanceTableBody');
            if (visibleStudents.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="2" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada nama atau NISN siswa yang cocok.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleStudents.map(student => `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-slate-800">${student.nama}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">${student.nisn}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2 sm:gap-2.5">
                                ${['H', 'I', 'S', 'A'].map(code => `
                                    <button
                                        type="button"
                                        onclick="setStudentAttendanceStatus(${student.id}, '${code}')"
                                        class="${getStatusButtonClass(student.status, code)}"
                                    >
                                        ${code}
                                    </button>
                                `).join('')}
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIdx + 1;
            const rangeEnd = startIdx + visibleStudents.length;

            document.getElementById('totalStudentsCountLabel').textContent = `${roster.length} siswa`;
            document.getElementById('studentRangeLabel').innerHTML = `${rangeStart}&ndash;${rangeEnd} dari ${totalFiltered} siswa`;
            document.getElementById('studentPageIndicator').textContent = `${currentStudentPage} / ${totalPages}`;

            document.getElementById('btnPrevStudentPage').disabled = currentStudentPage <= 1;
            document.getElementById('btnNextStudentPage').disabled = currentStudentPage >= totalPages;
        }

        function updateAttendanceSummaryCounters() {
            const roster = getActiveRoster();
            const counts = { H: 0, I: 0, S: 0, A: 0 };

            roster.forEach(s => {
                if (counts[s.status] !== undefined) {
                    counts[s.status]++;
                }
            });

            document.getElementById('rekapHadirCount').textContent = counts.H;
            document.getElementById('rekapIzinCount').textContent = counts.I;
            document.getElementById('rekapSakitCount').textContent = counts.S;
            document.getElementById('rekapAlpaCount').textContent = counts.A;

            return counts;
        }

        function saveStudentAttendance() {
            const className = document.getElementById('presensiClassSelect').value;
            const dateText = document.getElementById('presensiDateDisplay').textContent;
            const slotRaw = document.getElementById('presensiSlotSelect').value.split('·')[0].trim();
            const counts = updateAttendanceSummaryCounters();
            const totalStudents = getActiveRoster().length;

            document.getElementById('presensiSavedMessage').textContent =
                `Rekap kehadiran ${totalStudents} siswa kelas ${className} (${slotRaw} \u00B7 ${dateText}) berhasil disimpan.`;

            document.getElementById('presensiModalSummaryPill').innerHTML = `
                <span class="text-[#16A34A]">${counts.H} Hadir</span>
                <span class="text-[#0066FF]">${counts.I} Izin</span>
                <span class="text-[#B45309]">${counts.S} Sakit</span>
                <span class="text-[#EF4444]">${counts.A} Alpa</span>
            `;

            const modal = document.getElementById('presensiSavedModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function showPresensiToast(message) {
            const toast = document.getElementById('presensiToast');
            document.getElementById('presensiToastText').textContent = message;
            toast.classList.remove('hidden');
            toast.classList.add('flex');

            if (presensiToastTimer) clearTimeout(presensiToastTimer);
            presensiToastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2800);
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
                closeModal('presensiSavedModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderStudentAttendanceTable();
            updateAttendanceSummaryCounters();
        });
    </script>
@endsection