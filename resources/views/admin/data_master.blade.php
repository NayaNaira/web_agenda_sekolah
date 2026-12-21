@extends('admin.layouts.app')

@section('title', 'Data Master')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Data Master
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Mengolah data Guru, Siswa, Kelas, dan Mata Pelajaran
            </p>
        </div>
    </div>

    {{-- ==================== BAR NAVIGASI TAB DATA MASTER ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-2.5 sm:px-4 sm:py-3 mb-6">
        <div class="flex flex-wrap items-center gap-2 sm:gap-4">
            <button
                type="button"
                id="tab-btn-guru"
                onclick="switchMasterTab('guru')"
                class="master-tab-btn px-4 py-2 rounded-xl text-xs sm:text-[13px] font-bold bg-[#EDF4FC] text-[#0066FF] transition cursor-pointer"
            >
                Data Guru
            </button>

            <button
                type="button"
                id="tab-btn-siswa"
                onclick="switchMasterTab('siswa')"
                class="master-tab-btn px-4 py-2 rounded-xl text-xs sm:text-[13px] font-bold text-[#0066FF] hover:bg-slate-50 transition cursor-pointer"
            >
                Data Siswa
            </button>

            <button
                type="button"
                id="tab-btn-kelas"
                onclick="switchMasterTab('kelas')"
                class="master-tab-btn px-4 py-2 rounded-xl text-xs sm:text-[13px] font-bold text-[#0066FF] hover:bg-slate-50 transition cursor-pointer"
            >
                Data Kelas
            </button>

            <button
                type="button"
                id="tab-btn-mapel"
                onclick="switchMasterTab('mapel')"
                class="master-tab-btn px-4 py-2 rounded-xl text-xs sm:text-[13px] font-bold text-[#0066FF] hover:bg-slate-50 transition cursor-pointer"
            >
                Data Mata Pelajaran
            </button>
        </div>
    </div>

    {{-- ==================== KARTU TABEL UTAMA ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian & Tombol Aksi --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            {{-- Input Pencarian --}}
            <div class="relative w-full sm:w-80">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                </span>
                <input
                    id="masterSearchInput"
                    type="text"
                    onkeyup="handleMasterSearch()"
                    placeholder="Cari data guru..."
                    class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                >
            </div>

            {{-- Tombol Import & Tambah --}}
            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <button
                    type="button"
                    onclick="openModal('importTypeModal')"
                    class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
                >
                    Import
                </button>

                <button
                    type="button"
                    id="masterAddBtn"
                    onclick="openAddMasterModal()"
                    class="inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
                >
                    <span>+</span>
                    <span id="masterAddBtnLabel">Tambah guru</span>
                </button>
            </div>
        </div>

        {{-- Tabel Dinamis --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left border-collapse">
                <thead id="masterTableHead"></thead>
                <tbody id="masterTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2 border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="masterRangeText">1&ndash;6</span> dari <span id="masterTotalCount">6</span> data
            </p>

            <div id="masterPaginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- ==================== MODAL 1: INFORMASI DATA GURU ==================== --}}
    <div
        id="guruFormModal"
        onclick="handleBackdropClick(event, 'guruFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="guruModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi data guru
            </h2>

            <form id="guruForm" onsubmit="saveGuruForm(event)" class="space-y-5">
                <input type="hidden" id="editingGuruId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="guruNamaInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama lengkap <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="guruNamaInput"
                            type="text"
                            required
                            placeholder="Siti Rahmawati, S.Pd."
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- NIP --}}
                    <div>
                        <label for="guruNipInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            NIP <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="guruNipInput"
                            type="text"
                            required
                            placeholder="198604152010012008"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Mata Pelajaran --}}
                    <div>
                        <label for="guruMapelInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="guruMapelInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Matematika">Matematika</option>
                                <option value="Fisika">Fisika</option>
                                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                <option value="Biologi">Biologi</option>
                                <option value="Kimia">Kimia</option>
                                <option value="Bahasa Inggris">Bahasa Inggris</option>
                                <option value="Ekonomi">Ekonomi</option>
                                <option value="Geografi">Geografi</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Username Akun --}}
                    <div>
                        <label for="guruUsernameInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Username akun <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="guruUsernameInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="siti.rahmawati">siti.rahmawati</option>
                                <option value="ahmad.fauzi">ahmad.fauzi</option>
                                <option value="maya.putri">maya.putri</option>
                                <option value="dedi.kurniawan">dedi.kurniawan</option>
                                <option value="lestari.guru">lestari.guru</option>
                                <option value="agus.hidayat">agus.hidayat</option>
                                <option value="rina.marlina">rina.marlina</option>
                                <option value="novi.anggraini">novi.anggraini</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div>
                        <label for="guruTeleponInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nomor telepon
                        </label>
                        <input
                            id="guruTeleponInput"
                            type="text"
                            placeholder="0812 2345 6780"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Status Guru --}}
                    <div>
                        <label for="guruStatusInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status guru <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="guruStatusInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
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
                        id="guruCancelBtn"
                        onclick="closeModal('guruFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="guruSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 2: INFORMASI DATA SISWA ==================== --}}
    <div
        id="siswaFormModal"
        onclick="handleBackdropClick(event, 'siswaFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="siswaModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi data siswa
            </h2>

            <form id="siswaForm" onsubmit="saveSiswaForm(event)" class="space-y-5">
                <input type="hidden" id="editingSiswaId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="siswaNamaInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama lengkap <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="siswaNamaInput"
                            type="text"
                            required
                            placeholder="Andi Pratama"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- NISN --}}
                    <div>
                        <label for="siswaNisnInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            NISN <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="siswaNisnInput"
                            type="text"
                            required
                            placeholder="0102456320"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label for="siswaKelasInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="siswaKelasInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="X IPA 1">X IPA 1</option>
                                <option value="X IPA 2">X IPA 2</option>
                                <option value="X IPS 1">X IPS 1</option>
                                <option value="XI IPA 1">XI IPA 1</option>
                                <option value="XI IPS 1">XI IPS 1</option>
                                <option value="XII IPA 1">XII IPA 1</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label for="siswaGenderInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jenis kelamin <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="siswaGenderInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Username Akun --}}
                    <div>
                        <label for="siswaUsernameInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Username akun
                        </label>
                        <input
                            id="siswaUsernameInput"
                            type="text"
                            placeholder="andi.pratama"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Status Siswa --}}
                    <div>
                        <label for="siswaStatusInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status siswa <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="siswaStatusInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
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
                        id="siswaCancelBtn"
                        onclick="closeModal('siswaFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="siswaSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 3: INFORMASI DATA KELAS ==================== --}}
    <div
        id="kelasFormModal"
        onclick="handleBackdropClick(event, 'kelasFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="kelasModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi data kelas
            </h2>

            <form id="kelasForm" onsubmit="saveKelasForm(event)" class="space-y-5">
                <input type="hidden" id="editingKelasId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Kelas --}}
                    <div>
                        <label for="kelasNamaInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama kelas <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="kelasNamaInput"
                            type="text"
                            required
                            placeholder="X IPA 1"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Tingkat --}}
                    <div>
                        <label for="kelasTingkatInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="kelasTingkatInput"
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

                    {{-- Wali Kelas --}}
                    <div>
                        <label for="kelasWaliInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Wali kelas <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="kelasWaliInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Lestari">Lestari</option>
                                <option value="Siti Rahmawati">Siti Rahmawati</option>
                                <option value="Ahmad Fauzi">Ahmad Fauzi</option>
                                <option value="Maya Putri">Maya Putri</option>
                                <option value="Dedi Kurniawan">Dedi Kurniawan</option>
                                <option value="Agus Hidayat">Agus Hidayat</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Ruang Kelas --}}
                    <div>
                        <label for="kelasRuangInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Ruang kelas <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="kelasRuangInput"
                            type="text"
                            required
                            placeholder="101"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Tahun Ajaran --}}
                    <div>
                        <label for="kelasTahunInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tahun ajaran <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="kelasTahunInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="2026/2027">2026/2027</option>
                                <option value="2025/2026">2025/2026</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Ketua Kelas --}}
                    <div>
                        <label for="kelasKetuaInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Ketua kelas
                        </label>
                        <div class="relative">
                            <select
                                id="kelasKetuaInput"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Andi Pratama">Andi Pratama</option>
                                <option value="Nabila Putri">Nabila Putri</option>
                                <option value="Rizky Ramadhan">Rizky Ramadhan</option>
                                <option value="Salsabila Zahra">Salsabila Zahra</option>
                                <option value="Dimas Saputra">Dimas Saputra</option>
                                <option value="Aulia Rahma">Aulia Rahma</option>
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
                        id="kelasCancelBtn"
                        onclick="closeModal('kelasFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="kelasSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 4: INFORMASI MATA PELAJARAN ==================== --}}
    <div
        id="mapelFormModal"
        onclick="handleBackdropClick(event, 'mapelFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="mapelModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi mata pelajaran
            </h2>

            <form id="mapelForm" onsubmit="saveMapelForm(event)" class="space-y-5">
                <input type="hidden" id="editingMapelId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Mata Pelajaran --}}
                    <div>
                        <label for="mapelNamaInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="mapelNamaInput"
                            type="text"
                            required
                            placeholder="Matematika"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Kode Mata Pelajaran --}}
                    <div>
                        <label for="mapelKodeInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kode mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="mapelKodeInput"
                            type="text"
                            required
                            placeholder="MTK-01"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Guru Pengampu --}}
                    <div>
                        <label for="mapelGuruInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengampu <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="mapelGuruInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Siti Rahmawati">Siti Rahmawati</option>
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
                        <label for="mapelTingkatInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="mapelTingkatInput"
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
                        <label for="mapelSemesterInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Semester <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="mapelSemesterInput"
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
                        <label for="mapelStatusInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="mapelStatusInput"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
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
                        id="mapelCancelBtn"
                        onclick="closeModal('mapelFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="mapelSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 5: JENIS DATA IMPOR ==================== --}}
    <div
        id="importTypeModal"
        onclick="handleBackdropClick(event, 'importTypeModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[420px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-center justify-between gap-4 mb-6">
                <h2 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight">
                    Jenis data impor
                </h2>

                <button
                    type="button"
                    onclick="closeModal('importTypeModal')"
                    aria-label="Tutup jenis data impor"
                    class="p-1.5 -mr-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="space-y-3">
                <button
                    type="button"
                    onclick="selectImportType('Data guru')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-sm text-center transition cursor-pointer"
                >
                    Data guru
                </button>

                <button
                    type="button"
                    onclick="selectImportType('Data siswa')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-sm text-center transition cursor-pointer"
                >
                    Data siswa
                </button>

                <button
                    type="button"
                    onclick="selectImportType('Data kelas')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-sm text-center transition cursor-pointer"
                >
                    Data kelas
                </button>

                <button
                    type="button"
                    onclick="selectImportType('Jadwal pelajaran')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-sm text-center transition cursor-pointer"
                >
                    Jadwal pelajaran
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 6: UNGGAH DATA EXCEL ==================== --}}
    <div
        id="importUploadModal"
        onclick="handleBackdropClick(event, 'importUploadModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="importUploadTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Unggah Data &bull; Data guru
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Lengkapi informasi bertanda <span class="text-slate-700">*</span>
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('importUploadModal')"
                    aria-label="Tutup unggah data"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="importExcelForm" onsubmit="submitImportForm(event)">
                <div
                    id="excelDropzone"
                    onclick="document.getElementById('excelFileInput').click()"
                    ondragover="handleDragOver(event)"
                    ondragleave="handleDragLeave(event)"
                    ondrop="handleFileDrop(event)"
                    class="mt-6 mb-7 min-h-[240px] sm:min-h-[300px] rounded-2xl border-2 border-dashed border-[#C7DCFA] hover:border-[#0066FF] bg-[#F5F9FF] hover:bg-[#EEF5FF] flex flex-col items-center justify-center p-6 text-center cursor-pointer transition"
                >
                    <input
                        id="excelFileInput"
                        type="file"
                        accept=".xlsx,.xls"
                        onchange="handleFileSelect(this)"
                        class="hidden"
                    >

                    <div id="dropzoneDefault" class="flex flex-col items-center">
                        <div class="text-[#0066FF] mb-3">
                            <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="19" x2="12" y2="5"/>
                                <polyline points="5 12 12 5 19 12"/>
                            </svg>
                        </div>
                        <p class="text-sm sm:text-[15px] font-bold text-[#0F172A]">
                            Pilih atau seret file Excel ke sini
                        </p>
                        <p class="text-xs text-slate-400 mt-1.5">
                            .xlsx / .xls &bull; Maksimal 10 MB
                        </p>
                    </div>

                    <div id="dropzoneSelected" class="hidden flex-col items-center">
                        <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <polyline points="9 15 11 17 15 13"/>
                            </svg>
                        </div>
                        <p id="selectedFileName" class="text-sm font-bold text-[#0F172A] break-all max-w-md"></p>
                        <p id="selectedFileSize" class="text-xs text-slate-400 mt-1"></p>
                        <span class="mt-3 text-xs font-semibold text-[#0066FF] hover:underline">
                            Klik untuk mengganti file
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                        <a
                            href="#"
                            onclick="event.preventDefault();"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl transition"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="5" x2="12" y2="19"/>
                                <polyline points="19 12 12 19 5 12"/>
                            </svg>
                            <span>Unduh template Excel</span>
                        </a>
                        <p class="text-[11px] text-slate-400 mt-2">
                            Template berisi kolom wajib dan contoh data.
                        </p>
                    </div>

                    <div class="flex flex-col items-stretch sm:items-end gap-2">
                        <button
                            type="submit"
                            class="w-full sm:w-auto bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-8 py-3 rounded-xl shadow-xs transition cursor-pointer"
                        >
                            Import
                        </button>

                        <button
                            type="button"
                            onclick="simulateFailedImport()"
                            class="text-[11px] font-medium text-slate-400 hover:text-red-500 transition cursor-pointer"
                        >
                            Simulasi impor gagal
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 7: HAPUS DATA INI? ==================== --}}
    <div
        id="deleteModal"
        onclick="handleBackdropClick(event, 'deleteModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <input type="hidden" id="deletingItemId" value="">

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
                    onclick="closeModal('deleteModal')"
                    aria-label="Tutup konfirmasi hapus"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Hapus data ini?
            </h3>

            <p id="deleteModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Data master yang dipilih akan dihapus. Periksa kembali keterkaitan dengan jadwal atau agenda aktif.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="confirmDeleteMasterItem()"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Ya, hapus data
                </button>

                <button
                    type="button"
                    onclick="closeModal('deleteModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 8: NOTIFIKASI BERHASIL ==================== --}}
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
                Data berhasil disimpan
            </h3>

            <p id="successModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Perubahan data master telah tercatat.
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

    {{-- ==================== MODAL 9: IMPORT DATA GAGAL ==================== --}}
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

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Import data gagal
            </h3>

            <p id="errorModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Format file tidak sesuai atau terdapat kolom wajib yang kosong. Periksa kembali file Excel Anda.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="retryImportModal()"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Coba lagi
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
        let activeMasterTab = 'guru';
        let currentPage = 1;
        const rowsPerPage = 6;
        let selectedImportCategory = 'Data guru';

        const masterDataStore = {
            guru: [
                { id: 1, nama: 'Siti Rahmawati', nip: '19860115201001', mapel: 'Matematika', username: 'siti.rahmawati', telepon: '0812 2345 6780', status: 'Aktif' },
                { id: 2, nama: 'Ahmad Fauzi', nip: '19860215201001', mapel: 'Fisika', username: 'ahmad.fauzi', telepon: '0812 3456 7891', status: 'Aktif' },
                { id: 3, nama: 'Maya Putri', nip: '19860315201001', mapel: 'Bahasa Indonesia', username: 'maya.putri', telepon: '0813 4567 8902', status: 'Aktif' },
                { id: 4, nama: 'Dedi Kurniawan', nip: '19860415201001', mapel: 'Bahasa Indonesia', username: 'dedi.kurniawan', telepon: '0813 5678 9013', status: 'Aktif' },
                { id: 5, nama: 'Lestari', nip: '19860515201001', mapel: 'Biologi', username: 'lestari.guru', telepon: '0814 6789 0124', status: 'Aktif' },
                { id: 6, nama: 'Agus Hidayat', nip: '19860615201001', mapel: 'Kimia', username: 'agus.hidayat', telepon: '0815 7890 1235', status: 'Aktif' },
                { id: 7, nama: 'Rina Marlina', nip: '19870112201101', mapel: 'Kimia', username: 'rina.marlina', telepon: '0816 8901 2346', status: 'Aktif' },
                { id: 8, nama: 'Novi Anggraini', nip: '19880318201201', mapel: 'Biologi', username: 'novi.anggraini', telepon: '0817 9012 3457', status: 'Nonaktif' },
            ],
            siswa: [
                { id: 1, nama: 'Andi Pratama', nisn: '0102456320', kelas: 'X IPA 1', gender: 'Laki-laki', username: 'andi.pratama', status: 'Aktif' },
                { id: 2, nama: 'Nabila Putri', nisn: '0102456321', kelas: 'X IPA 1', gender: 'Perempuan', username: 'nabila.putri', status: 'Aktif' },
                { id: 3, nama: 'Rizky Ramadhan', nisn: '0102456322', kelas: 'X IPA 2', gender: 'Laki-laki', username: 'rizky.ramadhan', status: 'Aktif' },
                { id: 4, nama: 'Salsabila Zahra', nisn: '0102456323', kelas: 'X IPS 1', gender: 'Perempuan', username: 'salsabila.zahra', status: 'Aktif' },
                { id: 5, nama: 'Dimas Saputra', nisn: '0102456324', kelas: 'XI IPA 1', gender: 'Laki-laki', username: 'dimas.saputra', status: 'Aktif' },
                { id: 6, nama: 'Aulia Rahma', nisn: '0102456325', kelas: 'XI IPS 1', gender: 'Perempuan', username: 'aulia.rahma', status: 'Aktif' },
                { id: 7, nama: 'Farel Alfiansyah', nisn: '0102456326', kelas: 'XII IPA 1', gender: 'Laki-laki', username: 'farel.alfiansyah', status: 'Nonaktif' },
            ],
            kelas: [
                { id: 1, nama: 'X IPA 1', tingkat: 'X', wali: 'Lestari', ruang: '101', tahun: '2026/2027', ketua: 'Andi Pratama' },
                { id: 2, nama: 'X IPA 2', tingkat: 'X', wali: 'Ahmad Fauzi', ruang: '102', tahun: '2026/2027', ketua: 'Rizky Ramadhan' },
                { id: 3, nama: 'X IPS 1', tingkat: 'X', wali: 'Maya Putri', ruang: '103', tahun: '2026/2027', ketua: 'Salsabila Zahra' },
                { id: 4, nama: 'XI IPA 1', tingkat: 'XI', wali: 'Siti Rahmawati', ruang: '201', tahun: '2026/2027', ketua: 'Dimas Saputra' },
                { id: 5, nama: 'XI IPS 1', tingkat: 'XI', wali: 'Dedi Kurniawan', ruang: '202', tahun: '2026/2027', ketua: 'Aulia Rahma' },
                { id: 6, nama: 'XII IPA 1', tingkat: 'XII', wali: 'Agus Hidayat', ruang: '301', tahun: '2026/2027', ketua: 'Nabila Putri' },
            ],
            mapel: [
                { id: 1, kode: 'MTK-01', nama: 'Matematika', pengampu: 'Siti Rahmawati', tingkat: 'X', semester: 'Ganjil', status: 'Aktif' },
                { id: 2, kode: 'FIS-01', nama: 'Fisika', pengampu: 'Ahmad Fauzi', tingkat: 'X', semester: 'Ganjil', status: 'Aktif' },
                { id: 3, kode: 'BIN-01', nama: 'Bahasa Indonesia', pengampu: 'Maya Putri', tingkat: 'X', semester: 'Ganjil', status: 'Aktif' },
                { id: 4, kode: 'BIO-02', nama: 'Biologi', pengampu: 'Lestari', tingkat: 'XI', semester: 'Ganjil', status: 'Aktif' },
                { id: 5, kode: 'KIM-02', nama: 'Kimia', pengampu: 'Agus Hidayat', tingkat: 'XI', semester: 'Ganjil', status: 'Aktif' },
                { id: 6, kode: 'BIN-03', nama: 'Bahasa Indonesia Lanjut', pengampu: 'Dedi Kurniawan', tingkat: 'XII', semester: 'Ganjil', status: 'Nonaktif' },
            ]
        };

        const tabConfig = {
            guru: {
                searchPlaceholder: 'Cari data guru...',
                addLabel: 'Tambah guru',
                headers: ['NAMA GURU', 'NIP', 'MATA PELAJARAN', 'STATUS', 'AKSI'],
            },
            siswa: {
                searchPlaceholder: 'Cari data siswa...',
                addLabel: 'Tambah siswa',
                headers: ['NAMA SISWA', 'NISN', 'KELAS', 'JENIS KELAMIN', 'STATUS', 'AKSI'],
            },
            kelas: {
                searchPlaceholder: 'Cari data kelas...',
                addLabel: 'Tambah kelas',
                headers: ['NAMA KELAS', 'TINGKAT', 'WALI KELAS', 'RUANG KELAS', 'TAHUN AJARAN', 'AKSI'],
            },
            mapel: {
                searchPlaceholder: 'Cari data mata pelajaran...',
                addLabel: 'Tambah mapel',
                headers: ['KODE', 'MATA PELAJARAN', 'PENGAMPU', 'TINGKAT', 'STATUS', 'AKSI'],
            }
        };

        function switchMasterTab(tab) {
            activeMasterTab = tab;
            currentPage = 1;
            document.getElementById('masterSearchInput').value = '';

            // Perbarui gaya tab aktif
            document.querySelectorAll('.master-tab-btn').forEach(btn => {
                btn.classList.remove('bg-[#EDF4FC]');
                btn.classList.add('hover:bg-slate-50');
            });
            const activeBtn = document.getElementById(`tab-btn-${tab}`);
            activeBtn.classList.add('bg-[#EDF4FC]');
            activeBtn.classList.remove('hover:bg-slate-50');

            // Perbarui placeholder pencarian dan label tombol tambah
            document.getElementById('masterSearchInput').placeholder = tabConfig[tab].searchPlaceholder;
            document.getElementById('masterAddBtnLabel').textContent = tabConfig[tab].addLabel;

            renderMasterTable();
        }

        function handleMasterSearch() {
            currentPage = 1;
            renderMasterTable();
        }

        function goToMasterPage(page) {
            currentPage = page;
            renderMasterTable();
        }

        function getStatusBadgeHtml(status) {
            if (status === 'Aktif') {
                return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Aktif</span>`;
            }
            return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-500">Nonaktif</span>`;
        }

        function getActionButtonsHtml(id) {
            return `
                <div class="flex items-center justify-end gap-1.5">
                    <button type="button" title="Lihat detail" onclick="openViewMasterModal(${id})" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                    <button type="button" title="Edit data" onclick="openEditMasterModal(${id})" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                    </button>
                    <button type="button" title="Hapus data" onclick="openDeleteMasterModal(${id})" class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            <line x1="10" y1="11" x2="10" y2="17"/>
                            <line x1="14" y1="11" x2="14" y2="17"/>
                        </svg>
                    </button>
                </div>
            `;
        }

        function renderMasterTable() {
            const keyword = document.getElementById('masterSearchInput').value.toLowerCase();
            const headers = tabConfig[activeMasterTab].headers;
            const dataset = masterDataStore[activeMasterTab] || [];

            // Render Header
            const thead = document.getElementById('masterTableHead');
            thead.innerHTML = `
                <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    ${headers.map((h, idx) => {
                        const roundedClass = idx === 0 ? 'rounded-l-xl' : (idx === headers.length - 1 ? 'rounded-r-xl text-right pr-6' : '');
                        return `<th class="py-3.5 px-4 ${roundedClass}">${h}</th>`;
                    }).join('')}
                </tr>
            `;

            // Filter data
            const filtered = dataset.filter(item =>
                Object.values(item).some(val => String(val).toLowerCase().includes(keyword))
            );

            const totalFiltered = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const visibleSlice = filtered.slice(startIndex, startIndex + rowsPerPage);

            // Render Rows
            const tbody = document.getElementById('masterTableBody');
            if (visibleSlice.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="${headers.length}" class="py-8 text-center text-xs text-slate-400">
                            Tidak ada data yang cocok dengan pencarian Anda.
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = visibleSlice.map(item => {
                    if (activeMasterTab === 'guru') {
                        return `
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-4 font-bold text-slate-800">${item.nama}</td>
                                <td class="py-4 px-4 text-slate-500">${item.nip}</td>
                                <td class="py-4 px-4 text-slate-500">${item.mapel}</td>
                                <td class="py-4 px-4">${getStatusBadgeHtml(item.status)}</td>
                                <td class="py-4 px-4 pr-4">${getActionButtonsHtml(item.id)}</td>
                            </tr>
                        `;
                    }
                    if (activeMasterTab === 'siswa') {
                        return `
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-4 font-bold text-slate-800">${item.nama}</td>
                                <td class="py-4 px-4 text-slate-500">${item.nisn}</td>
                                <td class="py-4 px-4 text-slate-500">${item.kelas}</td>
                                <td class="py-4 px-4 text-slate-500">${item.gender}</td>
                                <td class="py-4 px-4">${getStatusBadgeHtml(item.status)}</td>
                                <td class="py-4 px-4 pr-4">${getActionButtonsHtml(item.id)}</td>
                            </tr>
                        `;
                    }
                    if (activeMasterTab === 'kelas') {
                        return `
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-4 font-bold text-slate-800">${item.nama}</td>
                                <td class="py-4 px-4 text-slate-500">${item.tingkat}</td>
                                <td class="py-4 px-4 text-slate-500">${item.wali}</td>
                                <td class="py-4 px-4 text-slate-500">${item.ruang}</td>
                                <td class="py-4 px-4 text-slate-500">${item.tahun}</td>
                                <td class="py-4 px-4 pr-4">${getActionButtonsHtml(item.id)}</td>
                            </tr>
                        `;
                    }
                    return `
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800">${item.kode}</td>
                            <td class="py-4 px-4 text-slate-600">${item.nama}</td>
                            <td class="py-4 px-4 text-slate-500">${item.pengampu}</td>
                            <td class="py-4 px-4 text-slate-500">${item.tingkat}</td>
                            <td class="py-4 px-4">${getStatusBadgeHtml(item.status)}</td>
                            <td class="py-4 px-4 pr-4">${getActionButtonsHtml(item.id)}</td>
                        </tr>
                    `;
                }).join('');
            }

            // Perbarui teks footer & pagination
            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;
            document.getElementById('masterRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('masterTotalCount').textContent = totalFiltered;

            renderMasterPagination(totalPages);
        }

        function renderMasterPagination(totalPages) {
            const container = document.getElementById('masterPaginationControls');
            const prevDisabled = currentPage === 1;
            const nextDisabled = currentPage === totalPages;

            let html = `
                <button
                    type="button"
                    onclick="goToMasterPage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&lsaquo;</button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                html += p === currentPage
                    ? `<button type="button" onclick="goToMasterPage(${p})" class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer">${p}</button>`
                    : `<button type="button" onclick="goToMasterPage(${p})" class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer">${p}</button>`;
            }

            html += `
                <button
                    type="button"
                    onclick="goToMasterPage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >&rsaquo;</button>
            `;

            container.innerHTML = html;
        }

        function toggleFormReadOnly(fieldIds, submitBtnId, cancelBtnId, isReadOnly) {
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

            const submitBtn = document.getElementById(submitBtnId);
            const cancelBtn = document.getElementById(cancelBtnId);
            if (isReadOnly) {
                submitBtn.classList.add('hidden');
                cancelBtn.textContent = 'Tutup';
            } else {
                submitBtn.classList.remove('hidden');
                cancelBtn.textContent = 'Batal';
            }
        }

        // ==================== AKSI TAMBAH / LIHAT / EDIT PER TAB ====================
        function openAddMasterModal() {
            if (activeMasterTab === 'guru') {
                document.getElementById('guruModalTitle').textContent = 'Tambah data guru';
                document.getElementById('editingGuruId').value = '';
                document.getElementById('guruNamaInput').value = '';
                document.getElementById('guruNipInput').value = '';
                document.getElementById('guruMapelInput').value = 'Matematika';
                document.getElementById('guruUsernameInput').value = 'siti.rahmawati';
                document.getElementById('guruTeleponInput').value = '';
                document.getElementById('guruStatusInput').value = 'Aktif';
                toggleFormReadOnly(['guruNamaInput', 'guruNipInput', 'guruMapelInput', 'guruUsernameInput', 'guruTeleponInput', 'guruStatusInput'], 'guruSubmitBtn', 'guruCancelBtn', false);
                openModal('guruFormModal');
            } else if (activeMasterTab === 'siswa') {
                document.getElementById('siswaModalTitle').textContent = 'Tambah data siswa';
                document.getElementById('editingSiswaId').value = '';
                document.getElementById('siswaNamaInput').value = '';
                document.getElementById('siswaNisnInput').value = '';
                document.getElementById('siswaKelasInput').value = 'X IPA 1';
                document.getElementById('siswaGenderInput').value = 'Laki-laki';
                document.getElementById('siswaUsernameInput').value = '';
                document.getElementById('siswaStatusInput').value = 'Aktif';
                toggleFormReadOnly(['siswaNamaInput', 'siswaNisnInput', 'siswaKelasInput', 'siswaGenderInput', 'siswaUsernameInput', 'siswaStatusInput'], 'siswaSubmitBtn', 'siswaCancelBtn', false);
                openModal('siswaFormModal');
            } else if (activeMasterTab === 'kelas') {
                document.getElementById('kelasModalTitle').textContent = 'Tambah data kelas';
                document.getElementById('editingKelasId').value = '';
                document.getElementById('kelasNamaInput').value = '';
                document.getElementById('kelasTingkatInput').value = 'X';
                document.getElementById('kelasWaliInput').value = 'Lestari';
                document.getElementById('kelasRuangInput').value = '';
                document.getElementById('kelasTahunInput').value = '2026/2027';
                document.getElementById('kelasKetuaInput').value = 'Andi Pratama';
                toggleFormReadOnly(['kelasNamaInput', 'kelasTingkatInput', 'kelasWaliInput', 'kelasRuangInput', 'kelasTahunInput', 'kelasKetuaInput'], 'kelasSubmitBtn', 'kelasCancelBtn', false);
                openModal('kelasFormModal');
            } else {
                document.getElementById('mapelModalTitle').textContent = 'Tambah mata pelajaran';
                document.getElementById('editingMapelId').value = '';
                document.getElementById('mapelNamaInput').value = '';
                document.getElementById('mapelKodeInput').value = '';
                document.getElementById('mapelGuruInput').value = 'Siti Rahmawati';
                document.getElementById('mapelTingkatInput').value = 'X';
                document.getElementById('mapelSemesterInput').value = 'Ganjil';
                document.getElementById('mapelStatusInput').value = 'Aktif';
                toggleFormReadOnly(['mapelNamaInput', 'mapelKodeInput', 'mapelGuruInput', 'mapelTingkatInput', 'mapelSemesterInput', 'mapelStatusInput'], 'mapelSubmitBtn', 'mapelCancelBtn', false);
                openModal('mapelFormModal');
            }
        }

        function openViewMasterModal(id) {
            populateMasterModal(id, true);
        }

        function openEditMasterModal(id) {
            populateMasterModal(id, false);
        }

        function populateMasterModal(id, isReadOnly) {
            const item = masterDataStore[activeMasterTab].find(row => row.id === id);
            if (!item) return;

            if (activeMasterTab === 'guru') {
                document.getElementById('guruModalTitle').textContent = isReadOnly ? 'Detail data guru' : 'Informasi data guru';
                document.getElementById('editingGuruId').value = isReadOnly ? '' : item.id;
                document.getElementById('guruNamaInput').value = item.nama;
                document.getElementById('guruNipInput').value = item.nip;
                document.getElementById('guruMapelInput').value = item.mapel;
                document.getElementById('guruUsernameInput').value = item.username || 'siti.rahmawati';
                document.getElementById('guruTeleponInput').value = item.telepon || '';
                document.getElementById('guruStatusInput').value = item.status;
                toggleFormReadOnly(['guruNamaInput', 'guruNipInput', 'guruMapelInput', 'guruUsernameInput', 'guruTeleponInput', 'guruStatusInput'], 'guruSubmitBtn', 'guruCancelBtn', isReadOnly);
                openModal('guruFormModal');
            } else if (activeMasterTab === 'siswa') {
                document.getElementById('siswaModalTitle').textContent = isReadOnly ? 'Detail data siswa' : 'Informasi data siswa';
                document.getElementById('editingSiswaId').value = isReadOnly ? '' : item.id;
                document.getElementById('siswaNamaInput').value = item.nama;
                document.getElementById('siswaNisnInput').value = item.nisn;
                document.getElementById('siswaKelasInput').value = item.kelas;
                document.getElementById('siswaGenderInput').value = item.gender;
                document.getElementById('siswaUsernameInput').value = item.username || '';
                document.getElementById('siswaStatusInput').value = item.status;
                toggleFormReadOnly(['siswaNamaInput', 'siswaNisnInput', 'siswaKelasInput', 'siswaGenderInput', 'siswaUsernameInput', 'siswaStatusInput'], 'siswaSubmitBtn', 'siswaCancelBtn', isReadOnly);
                openModal('siswaFormModal');
            } else if (activeMasterTab === 'kelas') {
                document.getElementById('kelasModalTitle').textContent = isReadOnly ? 'Detail data kelas' : 'Informasi data kelas';
                document.getElementById('editingKelasId').value = isReadOnly ? '' : item.id;
                document.getElementById('kelasNamaInput').value = item.nama;
                document.getElementById('kelasTingkatInput').value = item.tingkat;
                document.getElementById('kelasWaliInput').value = item.wali;
                document.getElementById('kelasRuangInput').value = item.ruang;
                document.getElementById('kelasTahunInput').value = item.tahun;
                document.getElementById('kelasKetuaInput').value = item.ketua || 'Andi Pratama';
                toggleFormReadOnly(['kelasNamaInput', 'kelasTingkatInput', 'kelasWaliInput', 'kelasRuangInput', 'kelasTahunInput', 'kelasKetuaInput'], 'kelasSubmitBtn', 'kelasCancelBtn', isReadOnly);
                openModal('kelasFormModal');
            } else {
                document.getElementById('mapelModalTitle').textContent = isReadOnly ? 'Detail mata pelajaran' : 'Informasi mata pelajaran';
                document.getElementById('editingMapelId').value = isReadOnly ? '' : item.id;
                document.getElementById('mapelNamaInput').value = item.nama;
                document.getElementById('mapelKodeInput').value = item.kode;
                document.getElementById('mapelGuruInput').value = item.pengampu;
                document.getElementById('mapelTingkatInput').value = item.tingkat;
                document.getElementById('mapelSemesterInput').value = item.semester || 'Ganjil';
                document.getElementById('mapelStatusInput').value = item.status;
                toggleFormReadOnly(['mapelNamaInput', 'mapelKodeInput', 'mapelGuruInput', 'mapelTingkatInput', 'mapelSemesterInput', 'mapelStatusInput'], 'mapelSubmitBtn', 'mapelCancelBtn', isReadOnly);
                openModal('mapelFormModal');
            }
        }

        // ==================== SIMPAN FORM PER TAB ====================
        function saveGuruForm(event) {
            event.preventDefault();
            const idVal = document.getElementById('editingGuruId').value;
            const payload = {
                nama: document.getElementById('guruNamaInput').value.trim(),
                nip: document.getElementById('guruNipInput').value.trim(),
                mapel: document.getElementById('guruMapelInput').value,
                username: document.getElementById('guruUsernameInput').value,
                telepon: document.getElementById('guruTeleponInput').value.trim(),
                status: document.getElementById('guruStatusInput').value,
            };

            if (idVal) {
                const idx = masterDataStore.guru.findIndex(r => r.id === Number(idVal));
                if (idx !== -1) masterDataStore.guru[idx] = { ...masterDataStore.guru[idx], ...payload };
                closeModal('guruFormModal');
                renderMasterTable();
                openSuccessModal('Perubahan data guru telah tercatat.');
            } else {
                const newId = Date.now();
                masterDataStore.guru.unshift({ id: newId, ...payload });
                currentPage = 1;
                closeModal('guruFormModal');
                renderMasterTable();
                openSuccessModal('Data guru baru telah tercatat.');
            }
        }

        function saveSiswaForm(event) {
            event.preventDefault();
            const idVal = document.getElementById('editingSiswaId').value;
            const payload = {
                nama: document.getElementById('siswaNamaInput').value.trim(),
                nisn: document.getElementById('siswaNisnInput').value.trim(),
                kelas: document.getElementById('siswaKelasInput').value,
                gender: document.getElementById('siswaGenderInput').value,
                username: document.getElementById('siswaUsernameInput').value.trim(),
                status: document.getElementById('siswaStatusInput').value,
            };

            if (idVal) {
                const idx = masterDataStore.siswa.findIndex(r => r.id === Number(idVal));
                if (idx !== -1) masterDataStore.siswa[idx] = { ...masterDataStore.siswa[idx], ...payload };
                closeModal('siswaFormModal');
                renderMasterTable();
                openSuccessModal('Perubahan data siswa telah tercatat.');
            } else {
                const newId = Date.now();
                masterDataStore.siswa.unshift({ id: newId, ...payload });
                currentPage = 1;
                closeModal('siswaFormModal');
                renderMasterTable();
                openSuccessModal('Data siswa baru telah tercatat.');
            }
        }

        function saveKelasForm(event) {
            event.preventDefault();
            const idVal = document.getElementById('editingKelasId').value;
            const payload = {
                nama: document.getElementById('kelasNamaInput').value.trim(),
                tingkat: document.getElementById('kelasTingkatInput').value,
                wali: document.getElementById('kelasWaliInput').value,
                ruang: document.getElementById('kelasRuangInput').value.trim(),
                tahun: document.getElementById('kelasTahunInput').value,
                ketua: document.getElementById('kelasKetuaInput').value,
            };

            if (idVal) {
                const idx = masterDataStore.kelas.findIndex(r => r.id === Number(idVal));
                if (idx !== -1) masterDataStore.kelas[idx] = { ...masterDataStore.kelas[idx], ...payload };
                closeModal('kelasFormModal');
                renderMasterTable();
                openSuccessModal('Perubahan data kelas telah tercatat.');
            } else {
                const newId = Date.now();
                masterDataStore.kelas.unshift({ id: newId, ...payload });
                currentPage = 1;
                closeModal('kelasFormModal');
                renderMasterTable();
                openSuccessModal('Data kelas baru telah tercatat.');
            }
        }

        function saveMapelForm(event) {
            event.preventDefault();
            const idVal = document.getElementById('editingMapelId').value;
            const payload = {
                nama: document.getElementById('mapelNamaInput').value.trim(),
                kode: document.getElementById('mapelKodeInput').value.trim().toUpperCase(),
                pengampu: document.getElementById('mapelGuruInput').value,
                tingkat: document.getElementById('mapelTingkatInput').value,
                semester: document.getElementById('mapelSemesterInput').value,
                status: document.getElementById('mapelStatusInput').value,
            };

            if (idVal) {
                const idx = masterDataStore.mapel.findIndex(r => r.id === Number(idVal));
                if (idx !== -1) masterDataStore.mapel[idx] = { ...masterDataStore.mapel[idx], ...payload };
                closeModal('mapelFormModal');
                renderMasterTable();
                openSuccessModal('Perubahan data mata pelajaran telah tercatat.');
            } else {
                const newId = Date.now();
                masterDataStore.mapel.unshift({ id: newId, ...payload });
                currentPage = 1;
                closeModal('mapelFormModal');
                renderMasterTable();
                openSuccessModal('Data mata pelajaran baru telah tercatat.');
            }
        }

        // ==================== HAPUS DATA ====================
        function openDeleteMasterModal(id) {
            document.getElementById('deletingItemId').value = id;
            openModal('deleteModal');
        }

        function confirmDeleteMasterItem() {
            const id = Number(document.getElementById('deletingItemId').value);
            masterDataStore[activeMasterTab] = masterDataStore[activeMasterTab].filter(row => row.id !== id);
            closeModal('deleteModal');
            renderMasterTable();
            openSuccessModal('Data yang dipilih telah dihapus.', 'Data berhasil dihapus');
        }

        // ==================== IMPOR DATA EXCEL ====================
        function selectImportType(typeLabel) {
            selectedImportCategory = typeLabel;
            closeModal('importTypeModal');
            document.getElementById('importUploadTitle').innerHTML = `Unggah Data &bull; ${typeLabel}`;
            openModal('importUploadModal');
        }

        function handleDragOver(event) {
            event.preventDefault();
            document.getElementById('excelDropzone').classList.add('border-[#0066FF]', 'bg-[#E6F0FF]');
        }

        function handleDragLeave(event) {
            event.preventDefault();
            document.getElementById('excelDropzone').classList.remove('border-[#0066FF]', 'bg-[#E6F0FF]');
        }

        function handleFileDrop(event) {
            event.preventDefault();
            handleDragLeave(event);
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                const input = document.getElementById('excelFileInput');
                input.files = files;
                handleFileSelect(input);
            }
        }

        function handleFileSelect(input) {
            if (!input.files || input.files.length === 0) return;
            const file = input.files[0];
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);

            document.getElementById('selectedFileName').textContent = file.name;
            document.getElementById('selectedFileSize').textContent = sizeInMB + ' MB';

            document.getElementById('dropzoneDefault').classList.add('hidden');
            document.getElementById('dropzoneSelected').classList.remove('hidden');
            document.getElementById('dropzoneSelected').classList.add('flex');
        }

        function resetImportDropzone() {
            const input = document.getElementById('excelFileInput');
            if (input) input.value = '';
            document.getElementById('dropzoneDefault').classList.remove('hidden');
            document.getElementById('dropzoneSelected').classList.add('hidden');
            document.getElementById('dropzoneSelected').classList.remove('flex');
        }

        function submitImportForm(event) {
            event.preventDefault();
            const input = document.getElementById('excelFileInput');

            if (!input.files || input.files.length === 0) {
                closeModal('importUploadModal');
                openErrorModal('Belum ada file Excel yang dipilih. Unggah file berformat .xlsx atau .xls terlebih dahulu.');
                return;
            }

            const file = input.files[0];
            const fileName = file.name.toLowerCase();
            const isValidExtension = fileName.endsWith('.xlsx') || fileName.endsWith('.xls');
            const isValidSize = file.size <= 10 * 1024 * 1024;

            if (!isValidExtension || !isValidSize) {
                closeModal('importUploadModal');
                openErrorModal('Format file tidak didukung atau ukuran file melebihi batas maksimal 10 MB.');
                return;
            }

            closeModal('importUploadModal');
            openSuccessModal(`Impor ${selectedImportCategory} telah tercatat.`);
        }

        function simulateFailedImport() {
            closeModal('importUploadModal');
            openErrorModal('Format file tidak sesuai atau terdapat kolom wajib yang kosong. Periksa kembali file Excel Anda.');
        }

        function retryImportModal() {
            closeModal('errorModal');
            openModal('importUploadModal');
        }

        // ==================== UTILITAS MODAL ====================
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            if (id === 'importUploadModal') resetImportDropzone();
        }

        function handleBackdropClick(event, id) {
            if (event.target.id === id) closeModal(id);
        }

        function openSuccessModal(message, title = 'Data berhasil disimpan') {
            document.getElementById('successModalTitle').textContent = title;
            document.getElementById('successModalMessage').textContent = message;
            openModal('successModal');
        }

        function openErrorModal(message) {
            document.getElementById('errorModalMessage').textContent = message;
            openModal('errorModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('guruFormModal');
                closeModal('siswaFormModal');
                closeModal('kelasFormModal');
                closeModal('mapelFormModal');
                closeModal('importTypeModal');
                closeModal('importUploadModal');
                closeModal('deleteModal');
                closeModal('successModal');
                closeModal('errorModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderMasterTable();
        });
    </script>
@endsection