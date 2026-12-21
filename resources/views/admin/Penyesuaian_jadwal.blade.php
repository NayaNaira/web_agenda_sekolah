@extends('admin.layouts.app')

@section('title', 'Penyesuaian Jadwal Pelajaran')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Penyesuaian Jadwal Pelajaran
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pastikan pembelajaran tetap berjalan saat guru berhalangan.
            </p>
        </div>
    </div>

    {{-- ==================== BANNER PERINGATAN BENTROK JADWAL ==================== --}}
    <div
        id="conflictAlertBanner"
        class="bg-[#FDECEC] border border-red-200/80 rounded-xl px-4 py-3.5 mb-6 flex items-start sm:items-center gap-3 transition"
    >
        <div class="w-5 h-5 rounded-full border-2 border-[#DC2626] text-[#DC2626] flex items-center justify-center shrink-0 mt-0.5 sm:mt-0">
            <span class="text-xs font-extrabold leading-none">!</span>
        </div>
        <div id="conflictBannerList" class="text-xs sm:text-[13px] text-slate-700 leading-relaxed space-y-1"></div>
    </div>

    {{-- ==================== KARTU UTAMA PENYESUAIAN JADWAL ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian, Filter & Tombol Tambah --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-5">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                {{-- Input Pencarian --}}
                <div class="relative w-full sm:w-72">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                    </span>
                    <input
                        id="searchScheduleInput"
                        type="text"
                        onkeyup="handleScheduleFilter()"
                        placeholder="Cari mata pelajaran..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Semua Kelas --}}
                <div class="relative">
                    <select
                        id="filterScheduleClass"
                        onchange="handleScheduleFilter()"
                        aria-label="Filter kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="X IPA 1">X IPA 1</option>
                        <option value="X IPA 2">X IPA 2</option>
                        <option value="X IPS 1">X IPS 1</option>
                        <option value="XI IPA 1">XI IPA 1</option>
                        <option value="XI IPS 1">XI IPS 1</option>
                        <option value="XII RPL 1">XII RPL 1</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Jam Ke --}}
                <div class="relative">
                    <select
                        id="filterScheduleSlot"
                        onchange="handleScheduleFilter()"
                        aria-label="Filter jam ke"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Jam Ke</option>
                        <option value="Jam Ke-1">Jam Ke-1</option>
                        <option value="Jam Ke-2">Jam Ke-2</option>
                        <option value="Jam Ke-3">Jam Ke-3</option>
                        <option value="Jam Ke-4">Jam Ke-4</option>
                    </select>
                    <svg class="w-3 h-3 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                </div>
            </div>

            {{-- Tombol + Tambah Jadwal --}}
            <button
                type="button"
                onclick="openAddScheduleModal()"
                class="self-start lg:self-auto inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
            >
                <span>+</span>
                <span>Tambah jadwal</span>
            </button>
        </div>

        {{-- Tabel Penyesuaian Jadwal --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE</th>
                        <th class="py-3.5 px-4">MATA PELAJARAN</th>
                        <th class="py-3.5 px-4">PENGAMPU</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl pr-6">AKSI</th>
                    </tr>
                </thead>
                <tbody id="scheduleTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2 border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="scheduleRangeText">1&ndash;6</span> dari <span id="scheduleTotalCount">12</span> data
            </p>

            <div id="schedulePaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- ==================== MODAL 1: INFORMASI MATA PELAJARAN / JADWAL ==================== --}}
    <div
        id="scheduleFormModal"
        onclick="handleBackdropClick(event, 'scheduleFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="scheduleModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi mata pelajaran
            </h2>

            {{-- Kotak Peringatan Bentrok di Dalam Modal --}}
            <div
                id="modalConflictBox"
                class="hidden mb-5 bg-[#FDECEC] border border-red-200/80 rounded-xl px-4 py-3.5 flex items-start gap-2.5 text-[#DC2626]"
            >
                <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <p id="modalConflictText" class="text-xs font-medium leading-relaxed"></p>
            </div>

            <form id="scheduleForm" onsubmit="saveScheduleForm(event)" class="space-y-5">
                <input type="hidden" id="editingScheduleId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Mata Pelajaran --}}
                    <div>
                        <label for="schedMapelInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="schedMapelInput"
                            type="text"
                            required
                            placeholder="Matematika"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Kode Mata Pelajaran --}}
                    <div>
                        <label for="schedKodeInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kode mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="schedKodeInput"
                            type="text"
                            required
                            placeholder="MTK-01"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Guru Pengampu --}}
                    <div>
                        <label for="schedGuruInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengampu <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedGuruInput"
                                required
                                onchange="previewFormConflict()"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Siti Rahmawati">Siti Rahmawati</option>
                                <option value="Asep">Asep</option>
                                <option value="Ahmad Fauzi">Ahmad Fauzi</option>
                                <option value="Maya Putri">Maya Putri</option>
                                <option value="Dedi Kurniawan">Dedi Kurniawan</option>
                                <option value="Lestari">Lestari</option>
                                <option value="Agus Hidayat">Agus Hidayat</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Tingkat --}}
                    <div>
                        <label for="schedTingkatInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedTingkatInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Semester --}}
                    <div>
                        <label for="schedSemesterInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Semester <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedSemesterInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="schedStatusInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedStatusInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Sesuai">Sesuai (Aktif)</option>
                                <option value="Bentrok">Bentrok</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label for="schedKelasInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedKelasInput"
                                required
                                onchange="previewFormConflict()"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="X IPA 1">X IPA 1</option>
                                <option value="X IPA 2">X IPA 2</option>
                                <option value="X IPS 1">X IPS 1</option>
                                <option value="XI IPA 1">XI IPA 1</option>
                                <option value="XI IPS 1">XI IPS 1</option>
                                <option value="XII RPL 1">XII RPL 1</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Jam Ke --}}
                    <div>
                        <label for="schedJamInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jam ke <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="schedJamInput"
                                required
                                onchange="previewFormConflict()"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Jam Ke-1">Jam Ke-1 (07.00&ndash;08.30)</option>
                                <option value="Jam Ke-2">Jam Ke-2 (08.30&ndash;10.00)</option>
                                <option value="Jam Ke-3">Jam Ke-3 (10.15&ndash;11.45)</option>
                                <option value="Jam Ke-4">Jam Ke-4 (13.00&ndash;14.30)</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Kotak Informasi Biru Muda --}}
                <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <p class="text-xs font-medium leading-relaxed">
                        Data digunakan pada agenda, jadwal, dan laporan periode aktif.
                    </p>
                </div>

                {{-- Tombol Footer Modal --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <button
                        type="button"
                        id="schedCancelBtn"
                        onclick="closeModal('scheduleFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="schedSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 2: HAPUS JADWAL INI? ==================== --}}
    <div
        id="deleteScheduleModal"
        onclick="handleBackdropClick(event, 'deleteScheduleModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <input type="hidden" id="deletingScheduleId" value="">

            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#FEF3C7]/80 text-[#D97706] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('deleteScheduleModal')"
                    aria-label="Tutup konfirmasi hapus"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Hapus jadwal ini?
            </h3>

            <p id="deleteScheduleMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Jadwal pelajaran yang dipilih akan dihapus dari daftar penyesuaian periode aktif.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="confirmDeleteSchedule()"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Ya, hapus jadwal
                </button>

                <button
                    type="button"
                    onclick="closeModal('deleteScheduleModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 3: NOTIFIKASI BERHASIL ==================== --}}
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
                Jadwal berhasil disimpan
            </h3>

            <p id="successModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Penyesuaian jadwal pelajaran telah diperbarui pada periode aktif.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('successModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Lihat daftar data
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

    {{-- ==================== MODAL 4: NOTIFIKASI PERINGATAN BENTROK ==================== --}}
    <div
        id="conflictNoticeModal"
        onclick="handleBackdropClick(event, 'conflictNoticeModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-[#FEF2F2] text-[#EF4444] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('conflictNoticeModal')"
                    aria-label="Tutup peringatan"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Terdeteksi bentrok jadwal
            </h3>

            <p id="conflictNoticeMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed"></p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('conflictNoticeModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentPage = 1;
        const rowsPerPage = 6;

        let scheduleDataStore = [
            { id: 1, kode: 'MTK-01', mapel: 'Matematika', pengampu: 'Siti Rahmawati', tingkat: 'X', kelas: 'X IPA 1', jam: 'Jam Ke-1', semester: 'Ganjil', status: 'Bentrok', conflictDetail: '', conflictShort: '' },
            { id: 2, kode: 'PBO-01', mapel: 'Pemrograman Berbasis Object', pengampu: 'Asep', tingkat: 'XII', kelas: 'XII RPL 1', jam: 'Jam Ke-1', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 3, kode: 'MTK-02', mapel: 'Matematika Peminatan', pengampu: 'Siti Rahmawati', tingkat: 'X', kelas: 'X IPA 2', jam: 'Jam Ke-1', semester: 'Ganjil', status: 'Bentrok', conflictDetail: '', conflictShort: '' },
            { id: 4, kode: 'FIS-01', mapel: 'Fisika', pengampu: 'Ahmad Fauzi', tingkat: 'X', kelas: 'X IPA 2', jam: 'Jam Ke-2', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 5, kode: 'BIN-01', mapel: 'Bahasa Indonesia', pengampu: 'Maya Putri', tingkat: 'X', kelas: 'X IPS 1', jam: 'Jam Ke-2', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 6, kode: 'BIO-02', mapel: 'Biologi', pengampu: 'Lestari', tingkat: 'XI', kelas: 'XI IPA 1', jam: 'Jam Ke-3', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 7, kode: 'KIM-02', mapel: 'Kimia', pengampu: 'Agus Hidayat', tingkat: 'XI', kelas: 'XI IPS 1', jam: 'Jam Ke-3', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 8, kode: 'BIN-02', mapel: 'Teks Argumentasi', pengampu: 'Dedi Kurniawan', tingkat: 'XI', kelas: 'XI IPA 1', jam: 'Jam Ke-1', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 9, kode: 'BDT-01', mapel: 'Basis Data', pengampu: 'Asep', tingkat: 'XII', kelas: 'XII RPL 1', jam: 'Jam Ke-2', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 10, kode: 'FIS-02', mapel: 'Dinamika Gerak', pengampu: 'Ahmad Fauzi', tingkat: 'XI', kelas: 'XI IPA 1', jam: 'Jam Ke-4', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 11, kode: 'BIO-01', mapel: 'Keanekaragaman Hayati', pengampu: 'Lestari', tingkat: 'X', kelas: 'X IPA 1', jam: 'Jam Ke-4', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
            { id: 12, kode: 'KIM-01', mapel: 'Struktur Atom', pengampu: 'Agus Hidayat', tingkat: 'X', kelas: 'X IPA 2', jam: 'Jam Ke-3', semester: 'Ganjil', status: 'Sesuai', conflictDetail: '', conflictShort: '' },
        ];

        /**
         * Cek bentrok untuk 1 item terhadap jadwal lain:
         * 1. Guru sama di jam yang sama (mengajar di kelas berbeda)
         * 2. Kelas yang dipakai sama di jam yang sama
         */
        function detectConflictsForItem(target, excludeId = null) {
            const rowDetails = [];
            const shortDetails = [];

            scheduleDataStore.forEach(other => {
                if (excludeId !== null && other.id === excludeId) return;
                if (other.id === target.id) return;

                const sameSlot = other.jam === target.jam;
                if (!sameSlot) return;

                const sameTeacher = other.pengampu === target.pengampu;
                const sameClass = other.kelas === target.kelas;

                if (sameTeacher && !sameClass) {
                    rowDetails.push(`Bentrok dengan kelas ${other.kelas} (guru sama)`);
                    shortDetails.push(`Kelas ${target.kelas} bentrok dengan kelas ${other.kelas}`);
                } else if (sameClass) {
                    rowDetails.push(`Bentrok di kelas ${target.kelas} (jam sama)`);
                    shortDetails.push(`Kelas ${target.kelas} bentrok di ${target.jam}`);
                }
            });

            return {
                hasConflict: shortDetails.length > 0,
                rowText: [...new Set(rowDetails)].join(' • '),
                shortText: [...new Set(shortDetails)].join(' • '),
            };
        }

        function recalculateConflicts() {
            const bannerPairs = [];
            const seenPairKeys = new Set();

            scheduleDataStore.forEach(item => {
                const result = detectConflictsForItem(item, item.id);

                if (result.hasConflict) {
                    item.status = 'Bentrok';
                    item.conflictDetail = result.rowText;
                    item.conflictShort = result.shortText;

                    scheduleDataStore.forEach(other => {
                        if (other.id === item.id || other.jam !== item.jam) return;

                        if (other.pengampu === item.pengampu && other.kelas !== item.kelas) {
                            const pairKey = ['guru', item.pengampu, item.jam, ...[item.id, other.id].sort()].join('|');
                            if (!seenPairKeys.has(pairKey)) {
                                seenPairKeys.add(pairKey);
                                bannerPairs.push(`Kelas ${item.kelas} bentrok dengan kelas ${other.kelas}`);
                            }
                        } else if (other.kelas === item.kelas) {
                            const pairKey = ['kelas', item.kelas, item.jam, ...[item.id, other.id].sort()].join('|');
                            if (!seenPairKeys.has(pairKey)) {
                                seenPairKeys.add(pairKey);
                                bannerPairs.push(`Kelas ${item.kelas} bentrok di ${item.jam}`);
                            }
                        }
                    });
                } else {
                    item.status = 'Sesuai';
                    item.conflictDetail = '';
                    item.conflictShort = '';
                }
            });

            const banner = document.getElementById('conflictAlertBanner');
            const bannerList = document.getElementById('conflictBannerList');

            if (bannerPairs.length === 0) {
                banner.classList.add('hidden');
                bannerList.innerHTML = '';
            } else {
                banner.classList.remove('hidden');
                bannerList.innerHTML = bannerPairs.map(text => `
                    <p>
                        <span class="font-bold text-[#DC2626]">Peringatan Bentrok Jadwal:</span>
                        <span>${text}</span>
                    </p>
                `).join('');
            }
        }

        function previewFormConflict() {
            const idVal = document.getElementById('editingScheduleId').value;
            const excludeId = idVal ? Number(idVal) : null;

            const candidate = {
                id: excludeId || -1,
                pengampu: document.getElementById('schedGuruInput').value,
                kelas: document.getElementById('schedKelasInput').value,
                jam: document.getElementById('schedJamInput').value,
            };

            const check = detectConflictsForItem(candidate, excludeId);
            const conflictBox = document.getElementById('modalConflictBox');
            const statusSelect = document.getElementById('schedStatusInput');

            if (check.hasConflict) {
                document.getElementById('modalConflictText').textContent = check.shortText;
                conflictBox.classList.remove('hidden');
                statusSelect.value = 'Bentrok';
            } else {
                conflictBox.classList.add('hidden');
                statusSelect.value = 'Sesuai';
            }
        }

        function getScheduleStatusBadgeHtml(status) {
            if (status === 'Bentrok') {
                return `<span class="inline-flex items-center px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#EF4444] text-white">Bentrok</span>`;
            }
            return `<span class="inline-flex items-center px-3.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Sesuai</span>`;
        }

        function handleScheduleFilter() {
            currentPage = 1;
            renderScheduleTable();
        }

        function goToSchedulePage(page) {
            currentPage = page;
            renderScheduleTable();
        }

        function renderScheduleTable() {
            recalculateConflicts();

            const keyword = document.getElementById('searchScheduleInput').value.toLowerCase();
            const classFilter = document.getElementById('filterScheduleClass').value;
            const slotFilter = document.getElementById('filterScheduleSlot').value;

            const filtered = scheduleDataStore.filter(item => {
                const matchKeyword =
                    item.kode.toLowerCase().includes(keyword) ||
                    item.mapel.toLowerCase().includes(keyword) ||
                    item.pengampu.toLowerCase().includes(keyword) ||
                    item.kelas.toLowerCase().includes(keyword);
                const matchClass = !classFilter || item.kelas === classFilter;
                const matchSlot = !slotFilter || item.jam === slotFilter;

                return matchKeyword && matchClass && matchSlot;
            });

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const visibleSlice = filtered.slice(startIndex, startIndex + rowsPerPage);

            const tbody = document.getElementById('scheduleTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-400">
                            Tidak ada jadwal pelajaran yang sesuai dengan filter.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">
                            ${item.kode}
                        </td>
                        <td class="py-4 px-4 align-top">
                            <p class="text-slate-700 font-medium">${item.mapel}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">${item.kelas} &bull; ${item.jam}</p>
                        </td>
                        <td class="py-4 px-4 align-top">
                            <p class="text-slate-600">${item.pengampu}</p>
                            ${item.status === 'Bentrok'
                                ? `<p class="text-[11px] font-medium text-[#DC2626] mt-0.5">${item.conflictDetail}</p>`
                                : ''
                            }
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap align-top">
                            ${getScheduleStatusBadgeHtml(item.status)}
                        </td>
                        <td class="py-4 px-4 pr-4 whitespace-nowrap align-top">
                            <div class="flex items-center justify-end gap-1.5">
                                <button
                                    type="button"
                                    title="Lihat detail jadwal"
                                    onclick="openViewScheduleModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    title="Edit penyesuaian jadwal"
                                    onclick="openEditScheduleModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    title="Hapus jadwal"
                                    onclick="openDeleteScheduleModal(${item.id})"
                                    class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        <line x1="10" y1="11" x2="10" y2="17"/>
                                        <line x1="14" y1="11" x2="14" y2="17"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;
            document.getElementById('scheduleRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('scheduleTotalCount').textContent = totalFiltered;

            renderSchedulePagination(totalPages);
        }

        function renderSchedulePagination(totalPages) {
            const container = document.getElementById('schedulePaginationControls');
            const prevDisabled = currentPage === 1;
            const nextDisabled = currentPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToSchedulePage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentPage
                    ? `<button type="button" onclick="goToSchedulePage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToSchedulePage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToSchedulePage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function setScheduleModalReadOnly(isReadOnly) {
            const fieldIds = [
                'schedMapelInput',
                'schedKodeInput',
                'schedGuruInput',
                'schedTingkatInput',
                'schedSemesterInput',
                'schedStatusInput',
                'schedKelasInput',
                'schedJamInput',
            ];

            fieldIds.forEach(id => {
                const el = document.getElementById(id);
                el.disabled = isReadOnly;
                if (isReadOnly) {
                    el.classList.add('bg-slate-50', 'text-slate-500', 'cursor-not-allowed');
                    el.classList.remove('bg-white', 'text-slate-700');
                } else {
                    el.classList.remove('bg-slate-50', 'text-slate-500', 'cursor-not-allowed');
                    el.classList.add('bg-white', 'text-slate-700');
                }
            });

            const submitBtn = document.getElementById('schedSubmitBtn');
            const cancelBtn = document.getElementById('schedCancelBtn');
            if (isReadOnly) {
                submitBtn.classList.add('hidden');
                cancelBtn.textContent = 'Tutup';
            } else {
                submitBtn.classList.remove('hidden');
                cancelBtn.textContent = 'Batal';
            }
        }

        function openAddScheduleModal() {
            document.getElementById('scheduleModalTitle').textContent = 'Informasi mata pelajaran';
            document.getElementById('editingScheduleId').value = '';
            document.getElementById('schedMapelInput').value = '';
            document.getElementById('schedKodeInput').value = '';
            document.getElementById('schedGuruInput').value = 'Ahmad Fauzi';
            document.getElementById('schedTingkatInput').value = 'X';
            document.getElementById('schedSemesterInput').value = 'Ganjil';
            document.getElementById('schedStatusInput').value = 'Sesuai';
            document.getElementById('schedKelasInput').value = 'X IPS 1';
            document.getElementById('schedJamInput').value = 'Jam Ke-1';

            setScheduleModalReadOnly(false);
            previewFormConflict();
            openModal('scheduleFormModal');
        }

        function openViewScheduleModal(id) {
            populateScheduleModal(id, true);
        }

        function openEditScheduleModal(id) {
            populateScheduleModal(id, false);
        }

        function populateScheduleModal(id, isReadOnly) {
            const item = scheduleDataStore.find(row => row.id === id);
            if (!item) return;

            document.getElementById('scheduleModalTitle').textContent = isReadOnly
                ? 'Detail mata pelajaran'
                : 'Informasi mata pelajaran';
            document.getElementById('editingScheduleId').value = isReadOnly ? '' : item.id;
            document.getElementById('schedMapelInput').value = item.mapel;
            document.getElementById('schedKodeInput').value = item.kode;
            document.getElementById('schedGuruInput').value = item.pengampu;
            document.getElementById('schedTingkatInput').value = item.tingkat;
            document.getElementById('schedSemesterInput').value = item.semester;
            document.getElementById('schedStatusInput').value = item.status;
            document.getElementById('schedKelasInput').value = item.kelas;
            document.getElementById('schedJamInput').value = item.jam;

            const conflictBox = document.getElementById('modalConflictBox');
            if (item.status === 'Bentrok' && item.conflictShort) {
                document.getElementById('modalConflictText').textContent = item.conflictShort;
                conflictBox.classList.remove('hidden');
            } else {
                conflictBox.classList.add('hidden');
            }

            setScheduleModalReadOnly(isReadOnly);
            openModal('scheduleFormModal');
        }

        function saveScheduleForm(event) {
            event.preventDefault();

            const idVal = document.getElementById('editingScheduleId').value;
            const mapel = document.getElementById('schedMapelInput').value.trim();
            const kode = document.getElementById('schedKodeInput').value.trim().toUpperCase();
            const pengampu = document.getElementById('schedGuruInput').value;
            const tingkat = document.getElementById('schedTingkatInput').value;
            const semester = document.getElementById('schedSemesterInput').value;
            const status = document.getElementById('schedStatusInput').value;
            const kelas = document.getElementById('schedKelasInput').value;
            const jam = document.getElementById('schedJamInput').value;

            const payload = {
                kode,
                mapel,
                pengampu,
                tingkat,
                kelas,
                jam,
                semester,
                status,
                conflictDetail: '',
                conflictShort: '',
            };

            let targetId = Number(idVal);

            if (idVal) {
                const idx = scheduleDataStore.findIndex(r => r.id === targetId);
                if (idx !== -1) {
                    scheduleDataStore[idx] = { ...scheduleDataStore[idx], ...payload };
                }
            } else {
                targetId = Date.now();
                scheduleDataStore.unshift({ id: targetId, ...payload });
                currentPage = 1;
            }

            closeModal('scheduleFormModal');
            renderScheduleTable();

            const savedItem = scheduleDataStore.find(r => r.id === targetId);
            if (savedItem && savedItem.status === 'Bentrok') {
                document.getElementById('conflictNoticeMessage').textContent = `${savedItem.conflictShort}.`;
                openModal('conflictNoticeModal');
            } else {
                openSuccessModal(
                    idVal ? 'Penyesuaian jadwal telah diperbarui.' : 'Jadwal pelajaran baru berhasil ditambahkan.',
                    'Jadwal berhasil disimpan'
                );
            }
        }

        function openDeleteScheduleModal(id) {
            const item = scheduleDataStore.find(r => r.id === id);
            document.getElementById('deletingScheduleId').value = id;
            if (item) {
                document.getElementById('deleteScheduleMessage').textContent =
                    `Jadwal ${item.mapel} (${item.kode}) di kelas ${item.kelas} akan dihapus.`;
            }
            openModal('deleteScheduleModal');
        }

        function confirmDeleteSchedule() {
            const id = Number(document.getElementById('deletingScheduleId').value);
            scheduleDataStore = scheduleDataStore.filter(row => row.id !== id);
            closeModal('deleteScheduleModal');
            renderScheduleTable();
            openSuccessModal('Jadwal pelajaran yang dipilih telah dihapus.', 'Jadwal berhasil dihapus');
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

        function openSuccessModal(message, title = 'Jadwal berhasil disimpan') {
            document.getElementById('successModalTitle').textContent = title;
            document.getElementById('successModalMessage').textContent = message;
            openModal('successModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('scheduleFormModal');
                closeModal('deleteScheduleModal');
                closeModal('successModal');
                closeModal('conflictNoticeModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderScheduleTable();
        });
    </script>
@endsection 