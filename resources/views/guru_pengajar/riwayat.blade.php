@extends('guru_pengajar.layouts.app')

@section('title', 'Riwayat Agenda')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Riwayat agenda
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Arsip pembelajaran Siti Rahmawati pada semester ganjil 2026/2027.
        </p>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p id="statAgendaMonthLabel" class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                18 agenda November
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                4 kelas
            </p>
        </div>

        <div class="bg-[#EDF4FC]/85 rounded-xl px-5 py-3.5 flex items-center">
            <p class="text-xs sm:text-[13px] font-bold text-[#0066FF]">
                Semester ganjil
            </p>
        </div>
    </div>

    {{-- ==================== KARTU UTAMA TABEL RIWAYAT AGENDA ==================== --}}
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
                        id="searchHistoryInput"
                        type="text"
                        onkeyup="handleHistoryFilter()"
                        placeholder="Cari riwayat agenda..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Semua Kelas --}}
                <div class="relative">
                    <select
                        id="filterHistoryClass"
                        onchange="handleHistoryFilter()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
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
                        id="filterHistoryMonth"
                        onchange="handleHistoryFilter()"
                        aria-label="Filter bulan"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="November 2026" selected>November 2026</option>
                        <option value="Oktober 2026">Oktober 2026</option>
                        <option value="September 2026">September 2026</option>
                        <option value="">Semua bulan</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Info Jumlah Data Kanan Atas --}}
            <p class="text-xs text-slate-400 self-end lg:self-auto">
                <span id="historyTopVisibleCount">6</span> dari <span id="historyTopTotalCount">24</span> data
            </p>
        </div>

        {{-- Tabel Riwayat Agenda --}}
        <div class="overflow-x-auto min-h-[380px]">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">TANGGAL</th>
                        <th class="py-3.5 px-4">KELAS</th>
                        <th class="py-3.5 px-4">JAM</th>
                        <th class="py-3.5 px-4">MATERI PEMBELAJARAN</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody id="historyTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="historyRangeText">1&ndash;6</span> dari <span id="historyTotalCount">24</span> data
            </p>

            <div id="historyPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Footer Tahun Ajaran --}}
    <p class="text-[11px] text-slate-400 mt-4">
        Data tahun ajaran 2026/2027 &middot; Semester Ganjil
    </p>

    {{-- ==================== MODAL 1: LIHAT DETAIL RIWAYAT (IKON MATA) ==================== --}}
    <div
        id="viewHistoryDetailModal"
        onclick="handleBackdropClick(event, 'viewHistoryDetailModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[600px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail riwayat agenda
                    </h2>
                    <p id="viewDetailSub" class="text-xs text-slate-400 mt-1">
                        24 Nov 2026 &middot; X IPA 1 &middot; Jam 1&ndash;2
                    </p>
                </div>
                <span id="viewDetailBadge"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm mb-5">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran</p>
                    <p id="viewDetailMapel" class="font-bold text-slate-800 mt-1">Matematika</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Guru Pengajar</p>
                    <p id="viewDetailGuru" class="font-bold text-slate-800 mt-1">Siti Rahmawati</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Kehadiran &amp; Durasi</p>
                    <p id="viewDetailKehadiran" class="font-bold text-slate-800 mt-1">Hadir Sesuai Jadwal &middot; 2 jam</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Lampiran Materi</p>
                    <p id="viewDetailLampiran" class="font-bold text-[#0066FF] mt-1">Modul_SPLDV.pdf</p>
                </div>

                <div class="sm:col-span-2 bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Materi Pembelajaran</p>
                    <p id="viewDetailMateri" class="font-medium text-slate-700 mt-1 leading-relaxed">-</p>
                </div>
            </div>

            <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF] mb-6">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <p id="viewDetailPresensi" class="text-xs font-medium leading-relaxed">
                    Rekap presensi siswa: 35 hadir, 1 izin, 0 sakit, 0 alpa.
                </p>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button
                    type="button"
                    onclick="closeModal('viewHistoryDetailModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>

                <button
                    id="btnSwitchToEditFromView"
                    type="button"
                    class="w-full sm:w-52 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Edit detail pembelajaran
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 2: DETAIL PEMBELAJARAN (EDIT - SESUAI PANEL KANAN GAMBAR) ==================== --}}
    <div
        id="editHistoryDetailModal"
        onclick="handleBackdropClick(event, 'editHistoryDetailModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            {{-- Header Modal --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-6">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail pembelajaran
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Lengkapi informasi bertanda <span class="text-slate-600 font-semibold">*</span>
                    </p>
                </div>

                <span id="editAttendanceHeaderLabel" class="text-xs font-medium text-slate-400">
                    Guru Hadir Sesuai Jadwal
                </span>
            </div>

            <form id="editHistoryDetailForm" onsubmit="saveEditedHistoryAndNext(event)" class="space-y-4">
                <input type="hidden" id="editHistoryId">

                {{-- Baris 1: Tanggal * & Kelas / jam pelajaran * --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editTanggalInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <button
                                type="button"
                                onclick="openEditDatePicker()"
                                class="w-full text-left bg-white hover:bg-slate-50/70 border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                            >
                                <span id="editTanggalDisplay">24 November 2026</span>
                            </button>
                            <input
                                id="editTanggalInput"
                                type="date"
                                value="2026-11-24"
                                required
                                onchange="syncEditDateDisplay()"
                                class="sr-only"
                            >
                            <svg class="w-3 h-3 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="editKelasJamSelect" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas / jam pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="editKelasJamSelect"
                                class="w-full appearance-none bg-white hover:bg-slate-50/70 border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                            >
                                <option value="X IPA 1|1–2">X IPA 1 &middot; Jam ke-1&ndash;2</option>
                                <option value="XI IPA 1|1–2">XI IPA 1 &middot; Jam ke-1&ndash;2</option>
                                <option value="XI IPA 2|3–4">XI IPA 2 &middot; Jam ke-3&ndash;4</option>
                                <option value="XII IPA 1|5–6">XII IPA 1 &middot; Jam ke-5&ndash;6</option>
                                <option value="X IPA 2|3–4">X IPA 2 &middot; Jam ke-3&ndash;4</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Baris 2: Mata pelajaran * & Guru pengajar --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editMapelInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="editMapelInput"
                            type="text"
                            value="Matematika"
                            required
                            class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="editGuruInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengajar
                        </label>
                        <input
                            id="editGuruInput"
                            type="text"
                            value="Siti Rahmawati"
                            class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none transition"
                        >
                    </div>
                </div>

                {{-- Baris 3: Materi pembelajaran * --}}
                <div>
                    <label for="editMateriInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Materi pembelajaran <span class="text-slate-700">*</span>
                    </label>
                    <input
                        id="editMateriInput"
                        type="text"
                        required
                        placeholder="Sistem persamaan linear dua variabel"
                        class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Baris 4: Kehadiran Dan Jam Mengajar --}}
                <div>
                    <p class="text-xs font-bold text-[#0F172A] mb-2">
                        Kehadiran Dan Jam Mengajar
                    </p>

                    <div class="border border-dashed border-slate-200 rounded-2xl p-3.5 flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
                        <label class="flex items-center gap-2.5 bg-white border border-slate-200/80 hover:border-[#0066FF]/50 rounded-xl px-3.5 py-2.5 cursor-pointer transition select-none">
                            <input
                                id="editTeacherPresentCheckbox"
                                type="checkbox"
                                checked
                                onchange="syncEditAttendanceHeader()"
                                class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                            >
                            <span class="text-xs font-semibold text-slate-700">
                                Guru Hadir Mengajar Sesuai Dengan Jadwal
                            </span>
                        </label>

                        <div class="flex flex-wrap items-center justify-between sm:justify-start gap-3.5 bg-white border border-slate-200/80 rounded-xl px-3.5 py-2.5 flex-1">
                            @foreach ([1, 2, 3, 4] as $hour)
                                <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        name="edit_teaching_hours"
                                        value="{{ $hour }}"
                                        {{ $hour === 2 ? 'checked' : '' }}
                                        onchange="selectSingleEditHour(this)"
                                        class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                                    >
                                    <span>{{ $hour }} jam</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Baris 5: Unggah foto atau materi --}}
                <div>
                    <input
                        id="editAttachmentInput"
                        type="file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        onchange="handleEditFileUpload(event)"
                        class="hidden"
                    >

                    <div
                        onclick="document.getElementById('editAttachmentInput').click()"
                        class="bg-[#F8FAFC] hover:bg-[#EDF4FC]/60 border border-dashed border-slate-200 hover:border-[#0066FF]/50 rounded-2xl py-5 px-4 text-center cursor-pointer transition"
                    >
                        <div id="editUploadPlaceholder" class="inline-flex flex-wrap items-center justify-center gap-1.5 text-xs font-semibold text-[#0066FF]">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="19" x2="12" y2="5"/>
                                <polyline points="5 12 12 5 19 12"/>
                            </svg>
                            <span>Unggah foto atau materi &middot; JPG, PNG, PDF &middot; Maks. 10 MB</span>
                        </div>

                        <div id="editUploadSelected" class="hidden items-center justify-center gap-3 text-xs">
                            <span class="inline-flex items-center gap-1.5 font-bold text-[#0066FF] bg-white px-3.5 py-1.5 rounded-lg border border-blue-100">
                                <span id="editUploadedFileName">lampiran.pdf</span>
                            </span>
                            <button
                                type="button"
                                onclick="clearEditUploadedFile(event)"
                                class="text-slate-400 hover:text-red-500 font-semibold underline cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Baris 6: Tombol Simpan draf & Simpan & lanjut presensi --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <button
                        type="button"
                        onclick="closeModal('editHistoryDetailModal')"
                        class="text-xs font-semibold text-slate-400 hover:text-slate-600 transition cursor-pointer self-center sm:self-auto"
                    >
                        Batal
                    </button>

                    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5">
                        <button
                            type="button"
                            onclick="saveEditedHistoryDraft()"
                            class="inline-flex items-center justify-center bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl transition cursor-pointer"
                        >
                            Simpan draf
                        </button>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl shadow-xs transition cursor-pointer"
                        >
                            Simpan &amp; lanjut presensi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 3: KONFIRMASI HAPUS RIWAYAT (IKON SAMPAH) ==================== --}}
    <div
        id="deleteHistoryConfirmModal"
        onclick="handleBackdropClick(event, 'deleteHistoryConfirmModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#FEF2F2] text-[#EF4444] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('deleteHistoryConfirmModal')"
                    aria-label="Tutup"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Hapus riwayat agenda?
            </h3>

            <p id="deleteHistoryDesc" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Data agenda pembelajaran yang dihapus tidak dapat dikembalikan lagi.
            </p>

            <input type="hidden" id="deletingHistoryId">

            <div class="mt-8 flex items-center gap-3">
                <button
                    type="button"
                    onclick="closeModal('deleteHistoryConfirmModal')"
                    class="flex-1 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Batal
                </button>

                <button
                    type="button"
                    onclick="confirmDeleteHistory()"
                    class="flex-1 py-3 px-4 rounded-xl bg-[#EF4444] hover:bg-red-600 text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Ya, hapus
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 4: NOTIFIKASI AKSI RIWAYAT AGENDA ==================== --}}
    <div
        id="historyNotifyModal"
        onclick="handleBackdropClick(event, 'historyNotifyModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[420px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div id="historyNotifIcon" class="w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('historyNotifyModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="historyNotifTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Agenda berhasil diperbarui
            </h3>

            <p id="historyNotifMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Perubahan riwayat pembelajaran telah tersimpan.
            </p>

            <div id="historyNotifActions" class="mt-8 flex flex-col sm:flex-row gap-2.5">
                <button
                    type="button"
                    onclick="closeModal('historyNotifyModal')"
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

        const bulanPendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const bulanPanjang = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        let agendaHistoryList = [
            { id: 1, isoDate: '2026-11-24', tanggal: '24 Nov 2026', kelas: 'XI IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Sistem persamaan linear', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'Modul_SPLDV.pdf', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 2, isoDate: '2026-11-24', tanggal: '24 Nov 2026', kelas: 'X IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Sistem persamaan linear dua variabel', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'Latihan_SPLDV.pdf', presensi: '34 hadir, 1 izin, 1 sakit, 0 alpa' },
            { id: 3, isoDate: '2026-11-23', tanggal: '23 Nov 2026', kelas: 'XI IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Matriks dan determinan ordo 2x2', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'Slide_Matriks.pdf', presensi: '35 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 4, isoDate: '2026-11-21', tanggal: '21 Nov 2026', kelas: 'XII IPA 1', jam: '5–6', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Limit fungsi aljabar bentuk tak tentu', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'Soal_Limit.pdf', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 5, isoDate: '2026-11-20', tanggal: '20 Nov 2026', kelas: 'X IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Pertidaksamaan nilai mutlak linear', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'Ringkasan_Bab1.pdf', presensi: '33 hadir, 1 izin, 1 sakit, 0 alpa' },
            { id: 6, isoDate: '2026-11-19', tanggal: '19 Nov 2026', kelas: 'X IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Fungsi komposisi dan invers', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: 'LKS_Fungsi.pdf', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },

            { id: 7, isoDate: '2026-11-18', tanggal: '18 Nov 2026', kelas: 'XI IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Invers matriks persegi', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 8, isoDate: '2026-11-17', tanggal: '17 Nov 2026', kelas: 'XI IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Transformasi geometri translasi', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '34 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 9, isoDate: '2026-11-16', tanggal: '16 Nov 2026', kelas: 'XII IPA 1', jam: '5–6', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Turunan pertama fungsi aljabar', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 10, isoDate: '2026-11-14', tanggal: '14 Nov 2026', kelas: 'X IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Persamaan kuadrat dan diskriminan', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 11, isoDate: '2026-11-13', tanggal: '13 Nov 2026', kelas: 'X IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Barisan dan deret aritmatika', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 12, isoDate: '2026-11-12', tanggal: '12 Nov 2026', kelas: 'XI IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Program linear dua variabel', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },

            { id: 13, isoDate: '2026-11-11', tanggal: '11 Nov 2026', kelas: 'XI IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Barisan dan deret geometri', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '34 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 14, isoDate: '2026-11-10', tanggal: '10 Nov 2026', kelas: 'XII IPA 1', jam: '5–6', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Aplikasi turunan gradien garis singgung', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 15, isoDate: '2026-11-09', tanggal: '09 Nov 2026', kelas: 'X IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Eksponen dan sifat bilangan berpangkat', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '34 hadir, 1 izin, 0 sakit, 0 alpa' },
            { id: 16, isoDate: '2026-11-07', tanggal: '07 Nov 2026', kelas: 'X IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Logaritma dan sifat-sifatnya', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 17, isoDate: '2026-11-06', tanggal: '06 Nov 2026', kelas: 'XI IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Induksi matematika sederhana', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 18, isoDate: '2026-11-05', tanggal: '05 Nov 2026', kelas: 'XII IPA 1', jam: '5–6', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Integral tak tentu fungsi aljabar', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 1 izin, 0 sakit, 0 alpa' },

            { id: 19, isoDate: '2026-11-04', tanggal: '04 Nov 2026', kelas: 'XI IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Polinomial dan pembagian suku banyak', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 20, isoDate: '2026-11-03', tanggal: '03 Nov 2026', kelas: 'X IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Bentuk akar dan merasionalkan penyebut', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '33 hadir, 2 izin, 0 sakit, 0 alpa' },
            { id: 21, isoDate: '2026-11-02', tanggal: '02 Nov 2026', kelas: 'X IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Vektor pada bidang datar R2', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 22, isoDate: '2026-11-01', tanggal: '01 Nov 2026', kelas: 'XI IPA 1', jam: '1–2', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Lingkaran dan garis singgung', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '35 hadir, 0 izin, 1 sakit, 0 alpa' },
            { id: 23, isoDate: '2026-11-01', tanggal: '01 Nov 2026', kelas: 'XII IPA 1', jam: '5–6', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Kaidah pencacahan dan faktorial', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '36 hadir, 0 izin, 0 sakit, 0 alpa' },
            { id: 24, isoDate: '2026-11-01', tanggal: '01 Nov 2026', kelas: 'XI IPA 2', jam: '3–4', mapel: 'Matematika', guru: 'Siti Rahmawati', materi: 'Teorema sisa dan teorema faktor', status: 'Tersimpan', bulan: 'November 2026', hadirJadwal: true, durasiJam: 2, lampiran: '-', presensi: '34 hadir, 1 izin, 0 sakit, 0 alpa' },
        ];

        function getHistoryStatusBadge(status) {
            if (status === 'Tersimpan') {
                return `<span class="inline-flex items-center justify-center min-w-[84px] px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Tersimpan</span>`;
            }
            return `<span class="inline-flex items-center justify-center min-w-[84px] px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">Draf</span>`;
        }

        function handleHistoryFilter() {
            currentPage = 1;
            renderHistoryTable();
        }

        function goToHistoryPage(page) {
            currentPage = page;
            renderHistoryTable();
        }

        function renderHistoryTable() {
            const keyword = document.getElementById('searchHistoryInput').value.toLowerCase();
            const classFilter = document.getElementById('filterHistoryClass').value;
            const monthFilter = document.getElementById('filterHistoryMonth').value;

            const filtered = agendaHistoryList.filter(item => {
                const matchKeyword =
                    item.tanggal.toLowerCase().includes(keyword) ||
                    item.kelas.toLowerCase().includes(keyword) ||
                    item.jam.toLowerCase().includes(keyword) ||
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

            const tbody = document.getElementById('historyTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada riwayat agenda pembelajaran yang cocok.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                            ${item.tanggal}
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.kelas}
                        </td>
                        <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                            ${item.jam}
                        </td>
                        <td class="py-4 px-4 text-slate-500">
                            ${item.materi}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            ${getHistoryStatusBadge(item.status)}
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                {{-- Ikon Mata: Lihat Detail --}}
                                <button
                                    type="button"
                                    title="Lihat detail riwayat"
                                    onclick="openViewHistoryModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-700 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>

                                {{-- Ikon Edit: Detail Pembelajaran --}}
                                <button
                                    type="button"
                                    title="Edit detail pembelajaran"
                                    onclick="openEditHistoryModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-700 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"/>
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                    </svg>
                                </button>

                                {{-- Ikon Sampah: Hapus --}}
                                <button
                                    type="button"
                                    title="Hapus riwayat agenda"
                                    onclick="openDeleteHistoryModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-700 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;

            document.getElementById('historyTopVisibleCount').textContent = visibleSlice.length;
            document.getElementById('historyTopTotalCount').textContent = totalFiltered;
            document.getElementById('historyRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('historyTotalCount').textContent = totalFiltered;

            renderHistoryPagination(totalPages);
        }

        function renderHistoryPagination(totalPages) {
            const container = document.getElementById('historyPaginationControls');
            const prevDisabled = currentPage === 1;
            const nextDisabled = currentPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToHistoryPage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentPage
                    ? `<button type="button" onclick="goToHistoryPage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToHistoryPage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToHistoryPage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function openViewHistoryModal(id) {
            const item = agendaHistoryList.find(r => r.id === id);
            if (!item) return;

            document.getElementById('viewDetailSub').textContent =
                `${item.tanggal} \u00B7 ${item.kelas} \u00B7 Jam ${item.jam}`;
            document.getElementById('viewDetailBadge').innerHTML = getHistoryStatusBadge(item.status);
            document.getElementById('viewDetailMapel').textContent = item.mapel;
            document.getElementById('viewDetailGuru').textContent = item.guru;
            document.getElementById('viewDetailKehadiran').textContent =
                `${item.hadirJadwal ? 'Hadir Sesuai Jadwal' : 'Penyesuaian Jadwal'} \u00B7 ${item.durasiJam} jam`;
            document.getElementById('viewDetailLampiran').textContent = item.lampiran || '-';
            document.getElementById('viewDetailMateri').textContent = item.materi;
            document.getElementById('viewDetailPresensi').textContent = `Rekap presensi siswa: ${item.presensi}.`;

            document.getElementById('btnSwitchToEditFromView').onclick = function () {
                closeModal('viewHistoryDetailModal');
                openEditHistoryModal(item.id);
            };

            openModal('viewHistoryDetailModal');
        }

        function openEditDatePicker() {
            const input = document.getElementById('editTanggalInput');
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncEditDateDisplay() {
            const val = document.getElementById('editTanggalInput').value;
            if (!val) return;
            const [y, m, d] = val.split('-');
            document.getElementById('editTanggalDisplay').textContent =
                `${parseInt(d, 10)} ${bulanPanjang[parseInt(m, 10) - 1]} ${y}`;
        }

        function syncEditAttendanceHeader() {
            const checked = document.getElementById('editTeacherPresentCheckbox').checked;
            document.getElementById('editAttendanceHeaderLabel').textContent =
                checked ? 'Guru Hadir Sesuai Jadwal' : 'Kehadiran Belum Dicentang';
        }

        function selectSingleEditHour(el) {
            document.querySelectorAll('input[name="edit_teaching_hours"]').forEach(cb => {
                if (cb !== el) cb.checked = false;
            });
            if (!el.checked) el.checked = true;
        }

        function handleEditFileUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.size > 10 * 1024 * 1024) {
                event.target.value = '';
                showHistoryNotification({
                    type: 'warning',
                    title: 'Ukuran file terlalu besar',
                    message: 'Maksimal ukuran file lampiran foto atau materi adalah 10 MB.',
                    showNextPresensi: false
                });
                return;
            }

            document.getElementById('editUploadedFileName').textContent = file.name;
            document.getElementById('editUploadPlaceholder').classList.add('hidden');
            document.getElementById('editUploadSelected').classList.remove('hidden');
            document.getElementById('editUploadSelected').classList.add('inline-flex');
        }

        function clearEditUploadedFile(event) {
            event.stopPropagation();
            document.getElementById('editAttachmentInput').value = '';
            document.getElementById('editUploadSelected').classList.add('hidden');
            document.getElementById('editUploadSelected').classList.remove('inline-flex');
            document.getElementById('editUploadPlaceholder').classList.remove('hidden');
        }

        function openEditHistoryModal(id) {
            const item = agendaHistoryList.find(r => r.id === id);
            if (!item) return;

            document.getElementById('editHistoryId').value = item.id;
            document.getElementById('editTanggalInput').value = item.isoDate || '2026-11-24';
            syncEditDateDisplay();

            const comboVal = `${item.kelas}|${item.jam}`;
            const selectEl = document.getElementById('editKelasJamSelect');
            if ([...selectEl.options].some(o => o.value === comboVal)) {
                selectEl.value = comboVal;
            } else {
                selectEl.selectedIndex = 0;
            }

            document.getElementById('editMapelInput').value = item.mapel;
            document.getElementById('editGuruInput').value = item.guru;
            document.getElementById('editMateriInput').value = item.materi;

            document.getElementById('editTeacherPresentCheckbox').checked = item.hadirJadwal;
            syncEditAttendanceHeader();

            document.querySelectorAll('input[name="edit_teaching_hours"]').forEach(cb => {
                cb.checked = Number(cb.value) === Number(item.durasiJam);
            });

            document.getElementById('editAttachmentInput').value = '';
            if (item.lampiran && item.lampiran !== '-') {
                document.getElementById('editUploadedFileName').textContent = item.lampiran;
                document.getElementById('editUploadPlaceholder').classList.add('hidden');
                document.getElementById('editUploadSelected').classList.remove('hidden');
                document.getElementById('editUploadSelected').classList.add('inline-flex');
            } else {
                document.getElementById('editUploadSelected').classList.add('hidden');
                document.getElementById('editUploadSelected').classList.remove('inline-flex');
                document.getElementById('editUploadPlaceholder').classList.remove('hidden');
            }

            openModal('editHistoryDetailModal');
        }

        function applyEditChangesToItem(statusValue) {
            const id = Number(document.getElementById('editHistoryId').value);
            const item = agendaHistoryList.find(r => r.id === id);
            if (!item) return null;

            const iso = document.getElementById('editTanggalInput').value;
            const [y, m, d] = iso.split('-');
            const shortDate = `${String(parseInt(d, 10)).padStart(2, '0')} ${bulanPendek[parseInt(m, 10) - 1]} ${y}`;
            const monthYear = `${bulanPanjang[parseInt(m, 10) - 1]} ${y}`;

            const [kelasVal, jamVal] = document.getElementById('editKelasJamSelect').value.split('|');
            const selectedHourBox = document.querySelector('input[name="edit_teaching_hours"]:checked');
            const uploadedFile = document.getElementById('editAttachmentInput').files[0];

            item.isoDate = iso;
            item.tanggal = shortDate;
            item.bulan = monthYear;
            item.kelas = kelasVal;
            item.jam = jamVal;
            item.mapel = document.getElementById('editMapelInput').value.trim();
            item.guru = document.getElementById('editGuruInput').value.trim();
            item.materi = document.getElementById('editMateriInput').value.trim();
            item.hadirJadwal = document.getElementById('editTeacherPresentCheckbox').checked;
            item.durasiJam = selectedHourBox ? Number(selectedHourBox.value) : 2;
            item.status = statusValue;

            if (uploadedFile) {
                item.lampiran = uploadedFile.name;
            } else if (document.getElementById('editUploadSelected').classList.contains('hidden')) {
                item.lampiran = '-';
            }

            renderHistoryTable();
            return item;
        }

        function saveEditedHistoryDraft() {
            const updated = applyEditChangesToItem('Draf');
            if (!updated) return;

            closeModal('editHistoryDetailModal');
            showHistoryNotification({
                type: 'draft',
                title: 'Draf agenda tersimpan',
                message: `Perubahan detail pembelajaran ${updated.kelas} (${updated.tanggal}) disimpan sebagai Draf.`,
                showNextPresensi: false
            });
        }

        function saveEditedHistoryAndNext(event) {
            event.preventDefault();
            const updated = applyEditChangesToItem('Tersimpan');
            if (!updated) return;

            closeModal('editHistoryDetailModal');
            showHistoryNotification({
                type: 'success',
                title: 'Detail pembelajaran diperbarui',
                message: `Riwayat agenda kelas ${updated.kelas} pada ${updated.tanggal} berhasil disimpan. Lanjutkan ke presensi siswa jika diperlukan.`,
                showNextPresensi: true
            });
        }

        function openDeleteHistoryModal(id) {
            const item = agendaHistoryList.find(r => r.id === id);
            if (!item) return;

            document.getElementById('deletingHistoryId').value = item.id;
            document.getElementById('deleteHistoryDesc').textContent =
                `Hapus riwayat agenda "${item.materi}" untuk kelas ${item.kelas} tanggal ${item.tanggal}?`;

            openModal('deleteHistoryConfirmModal');
        }

        function confirmDeleteHistory() {
            const id = Number(document.getElementById('deletingHistoryId').value);
            const target = agendaHistoryList.find(r => r.id === id);
            agendaHistoryList = agendaHistoryList.filter(r => r.id !== id);

            closeModal('deleteHistoryConfirmModal');
            renderHistoryTable();

            showHistoryNotification({
                type: 'deleted',
                title: 'Riwayat agenda dihapus',
                message: target
                    ? `Agenda ${target.kelas} (${target.tanggal}) telah dihapus dari arsip.`
                    : 'Riwayat agenda berhasil dihapus.',
                showNextPresensi: false
            });
        }

        function showHistoryNotification({ type, title, message, showNextPresensi }) {
            const iconBox = document.getElementById('historyNotifIcon');
            const actionsBox = document.getElementById('historyNotifActions');

            if (type === 'warning') {
                iconBox.className = 'w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#D97706] flex items-center justify-center shrink-0';
                iconBox.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                `;
            } else if (type === 'draft') {
                iconBox.className = 'w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0';
                iconBox.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                `;
            } else if (type === 'deleted') {
                iconBox.className = 'w-12 h-12 rounded-2xl bg-[#FEF2F2] text-[#EF4444] flex items-center justify-center shrink-0';
                iconBox.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                `;
            } else {
                iconBox.className = 'w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0';
                iconBox.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                `;
            }

            document.getElementById('historyNotifTitle').textContent = title;
            document.getElementById('historyNotifMessage').textContent = message;

            if (showNextPresensi) {
                actionsBox.innerHTML = `
                    <button
                        type="button"
                        onclick="closeModal('historyNotifyModal')"
                        class="w-full sm:w-36 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Tutup
                    </button>
                    <a
                        href="{{ url('/guru_pengajar/presensi_siswa') }}"
                        class="flex-1 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm text-center shadow-xs transition"
                    >
                        Lanjut presensi &rarr;
                    </a>
                `;
            } else {
                actionsBox.innerHTML = `
                    <button
                        type="button"
                        onclick="closeModal('historyNotifyModal')"
                        class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Selesai
                    </button>
                `;
            }

            openModal('historyNotifyModal');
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
                closeModal('viewHistoryDetailModal');
                closeModal('editHistoryDetailModal');
                closeModal('deleteHistoryConfirmModal');
                closeModal('historyNotifyModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderHistoryTable();
        });
    </script>
@endsection