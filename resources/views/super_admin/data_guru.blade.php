@extends('super_admin.layouts.app')

@section('title', 'Data Guru')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Data guru
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Data pengajar dan identitas akademik sekolah, dalam satu daftar.
            </p>
        </div>

        {{-- Tombol Aksi Kanan --}}
        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <button
                type="button"
                onclick="openModal('importModal')"
                class="inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
            >
                Import
            </button>

            <button
                type="button"
                onclick="openAddTeacherModal()"
                class="inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
            >
                <span>+</span>
                <span>Tambah guru</span>
            </button>
        </div>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]"><span id="summaryTotalTeachers">14</span> guru terdaftar</p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">12 hadir hari ini</p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">2 perlu perhatian</p>
        </div>
    </div>

    {{-- ==================== KARTU TABEL DATA GURU ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Baris Pencarian & Filter --}}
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
                        id="searchTeacherInput"
                        type="text"
                        onkeyup="handleFilterChange()"
                        placeholder="Cari data guru..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Kelas / Mata Pelajaran --}}
                <div class="relative">
                    <select
                        id="filterSubjectSelect"
                        onchange="handleFilterChange()"
                        aria-label="Filter kelas atau mata pelajaran"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="Matematika">Matematika</option>
                        <option value="Fisika">Fisika</option>
                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                        <option value="Biologi">Biologi</option>
                        <option value="Kimia">Kimia</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </div>

                {{-- Filter Dropdown: Periode Bulan --}}
                <div class="relative">
                    <select
                        aria-label="Filter periode"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="2026-11">November 2026</option>
                        <option value="2026-10">Oktober 2026</option>
                        <option value="2026-09">September 2026</option>
                    </select>
                    <svg class="w-3.5 h-3.5 text-[#0052CC] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </div>
            </div>

            {{-- Info Jumlah Data Kanan --}}
            <div class="text-xs text-slate-400 font-medium self-end lg:self-auto">
                <span id="visibleCount">6</span> dari <span id="totalDataCount">14</span> data
            </div>
        </div>

        {{-- Tabel Data Guru --}}
        <div class="overflow-x-auto">
            <table id="teachersTable" class="w-full min-w-[680px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA GURU</th>
                        <th class="py-3.5 px-4">NIP</th>
                        <th class="py-3.5 px-4">MATA PELAJARAN</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl pr-6">AKSI</th>
                    </tr>
                </thead>
                <tbody id="teachersTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @php
                        $teachers = [
                            ['nama' => 'Siti Rahmawati', 'nama_lengkap' => 'Siti Rahmawati, S.Pd.', 'nip' => '19860115201001', 'mapel' => 'Matematika', 'username' => 'siti.rahmawati', 'telepon' => '0812 2345 6780', 'status' => 'Aktif'],
                            ['nama' => 'Ahmad Fauzi', 'nama_lengkap' => 'Ahmad Fauzi, M.Pd.', 'nip' => '19860215201001', 'mapel' => 'Fisika', 'username' => 'ahmad.sekolah', 'telepon' => '0813 4567 8901', 'status' => 'Aktif'],
                            ['nama' => 'Maya Putri', 'nama_lengkap' => 'Maya Putri, S.Pd.', 'nip' => '19860315201001', 'mapel' => 'Bahasa Indonesia', 'username' => 'maya.sekolah', 'telepon' => '0812 9876 5432', 'status' => 'Aktif'],
                            ['nama' => 'Dedi Kurniawan', 'nama_lengkap' => 'Dedi Kurniawan, S.Pd.', 'nip' => '19860415201001', 'mapel' => 'Bahasa Indonesia', 'username' => 'dedi.sekolah', 'telepon' => '0857 1122 3344', 'status' => 'Aktif'],
                            ['nama' => 'Lestari', 'nama_lengkap' => 'Lestari, S.Si.', 'nip' => '19860515201001', 'mapel' => 'Biologi', 'username' => 'lestari.sekolah', 'telepon' => '0821 6677 8899', 'status' => 'Aktif'],
                            ['nama' => 'Agus Hidayat', 'nama_lengkap' => 'Agus Hidayat, S.Pd.', 'nip' => '19860615201001', 'mapel' => 'Kimia', 'username' => 'agus.sekolah', 'telepon' => '0819 3344 5566', 'status' => 'Aktif'],
                            ['nama' => 'Rina Marlina', 'nama_lengkap' => 'Rina Marlina, S.Pd.', 'nip' => '19870712201101', 'mapel' => 'Matematika', 'username' => 'rina.sekolah', 'telepon' => '0812 7788 9900', 'status' => 'Aktif'],
                            ['nama' => 'Hendra Wijaya', 'nama_lengkap' => 'Hendra Wijaya, M.Si.', 'nip' => '19850820200902', 'mapel' => 'Fisika', 'username' => 'hendra.sekolah', 'telepon' => '0813 1122 4455', 'status' => 'Aktif'],
                            ['nama' => 'Novi Anggraini', 'nama_lengkap' => 'Novi Anggraini, S.Pd.', 'nip' => '19880914201201', 'mapel' => 'Biologi', 'username' => 'novi.sekolah', 'telepon' => '0856 3322 1100', 'status' => 'Aktif'],
                            ['nama' => 'Bambang Sutrisno', 'nama_lengkap' => 'Bambang Sutrisno, S.Pd.', 'nip' => '19841005200801', 'mapel' => 'Kimia', 'username' => 'bambang.sekolah', 'telepon' => '0817 5566 7788', 'status' => 'Nonaktif'],
                            ['nama' => 'Dewi Sartika', 'nama_lengkap' => 'Dewi Sartika, M.Pd.', 'nip' => '19891122201401', 'mapel' => 'Bahasa Indonesia', 'username' => 'dewi.sekolah', 'telepon' => '0822 4433 2211', 'status' => 'Aktif'],
                            ['nama' => 'Fajar Nugroho', 'nama_lengkap' => 'Fajar Nugroho, S.Pd.', 'nip' => '19900118201501', 'mapel' => 'Matematika', 'username' => 'fajar.sekolah', 'telepon' => '0815 9988 7766', 'status' => 'Aktif'],
                            ['nama' => 'Sri Wahyuni', 'nama_lengkap' => 'Sri Wahyuni, S.Pd.', 'nip' => '19870329201102', 'mapel' => 'Biologi', 'username' => 'sri.sekolah', 'telepon' => '0818 2233 4455', 'status' => 'Aktif'],
                            ['nama' => 'Yusuf Maulana', 'nama_lengkap' => 'Yusuf Maulana, S.Si.', 'nip' => '19910510201601', 'mapel' => 'Kimia', 'username' => 'yusuf.sekolah', 'telepon' => '0812 6655 4433', 'status' => 'Aktif'],
                        ];
                    @endphp

                    @foreach ($teachers as $index => $teacher)
                        <tr
                            id="teacher-row-{{ $index }}"
                            class="teacher-row hover:bg-slate-50/80 transition"
                            data-subject="{{ $teacher['mapel'] }}"
                            data-fullname="{{ $teacher['nama_lengkap'] }}"
                            data-username="{{ $teacher['username'] }}"
                            data-phone="{{ $teacher['telepon'] }}"
                        >
                            <td class="col-nama py-4 px-4 font-bold text-slate-800">
                                {{ $teacher['nama'] }}
                            </td>
                            <td class="col-nip py-4 px-4 text-slate-500">
                                {{ $teacher['nip'] }}
                            </td>
                            <td class="col-mapel py-4 px-4 text-slate-600">
                                {{ $teacher['mapel'] }}
                            </td>
                            <td class="col-status py-4 px-4">
                                @if ($teacher['status'] === 'Aktif')
                                    <span class="inline-flex items-center justify-center bg-emerald-50 text-emerald-600 font-semibold text-[11px] px-3.5 py-1 rounded-lg">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center bg-slate-100 text-slate-500 font-semibold text-[11px] px-3 py-1 rounded-lg">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 pr-4">
                                <div class="flex items-center justify-end gap-1.5">
                                    {{-- Ikon Lihat Detail (Read-Only) --}}
                                    <button
                                        type="button"
                                        title="Lihat detail"
                                        onclick="openViewTeacherModal('teacher-row-{{ $index }}')"
                                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                    </button>

                                    {{-- Ikon Edit --}}
                                    <button
                                        type="button"
                                        title="Edit data guru"
                                        onclick="openEditTeacherModal('teacher-row-{{ $index }}')"
                                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                    </button>

                                    {{-- Ikon Hapus --}}
                                    <button
                                        type="button"
                                        title="Hapus data guru"
                                        onclick="openDeleteTeacherModal('teacher-row-{{ $index }}')"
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
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer Tabel & Pagination Otomatis --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 mt-2 border-t border-slate-100">
            <p class="text-xs text-slate-400">
                Menampilkan <span id="footerRangeText">1&ndash;6</span> dari <span id="footerTotalCount">14</span> data
            </p>

            {{-- Tombol Nomor Halaman (otomatis bertambah/berkurang setiap 6 data) --}}
            <div id="paginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Keterangan Bawah Halaman --}}
    <p class="text-[11px] text-slate-400 mt-4 px-1">
        Data tahun ajaran 2026/2027 &bull; Semester Ganjil
    </p>

    {{-- ==================== POP-UP MODAL: DETAIL (READ-ONLY), TAMBAH & EDIT DATA GURU ==================== --}}
    <div
        id="teacherFormModal"
        onclick="handleBackdropClick(event, 'teacherFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="teacherModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi data guru
            </h2>

            <form id="teacherForm" onsubmit="saveTeacherForm(event)" class="space-y-5">
                <input type="hidden" id="editingRowId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="inputNamaLengkap" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama lengkap <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputNamaLengkap"
                            type="text"
                            required
                            placeholder="Contoh: Siti Rahmawati, S.Pd."
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- NIP --}}
                    <div>
                        <label for="inputNip" class="block text-xs font-bold text-[#0F172A] mb-2">
                            NIP <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputNip"
                            type="text"
                            required
                            placeholder="Contoh: 198604152010012008"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Mata Pelajaran --}}
                    <div>
                        <label for="inputMataPelajaran" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputMataPelajaran"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Matematika">Matematika</option>
                                <option value="Fisika">Fisika</option>
                                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                <option value="Biologi">Biologi</option>
                                <option value="Kimia">Kimia</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Username Akun --}}
                    <div>
                        <label for="inputUsernameAkun" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Username akun <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputUsernameAkun"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="siti.rahmawati">siti.rahmawati</option>
                                <option value="ahmad.sekolah">ahmad.sekolah</option>
                                <option value="maya.sekolah">maya.sekolah</option>
                                <option value="dedi.sekolah">dedi.sekolah</option>
                                <option value="lestari.sekolah">lestari.sekolah</option>
                                <option value="agus.sekolah">agus.sekolah</option>
                                <option value="rina.sekolah">rina.sekolah</option>
                                <option value="hendra.sekolah">hendra.sekolah</option>
                                <option value="novi.sekolah">novi.sekolah</option>
                                <option value="bambang.sekolah">bambang.sekolah</option>
                                <option value="dewi.sekolah">dewi.sekolah</option>
                                <option value="fajar.sekolah">fajar.sekolah</option>
                                <option value="sri.sekolah">sri.sekolah</option>
                                <option value="yusuf.sekolah">yusuf.sekolah</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div>
                        <label for="inputNomorTelepon" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nomor telepon
                        </label>
                        <input
                            id="inputNomorTelepon"
                            type="text"
                            placeholder="Contoh: 0812 2345 6780"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Status Guru --}}
                    <div>
                        <label for="inputStatusGuru" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status guru <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputStatusGuru"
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
                        id="teacherCancelBtn"
                        onclick="closeModal('teacherFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="teacherSubmitBtn"
                        class="w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan data
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: UNGGAH DATA (IMPORT) ==================== --}}
    <div
        id="importModal"
        onclick="handleBackdropClick(event, 'importModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Unggah Data
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Lengkapi informasi bertanda <span class="text-slate-700">*</span>
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('importModal')"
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
                    class="mt-6 mb-7 min-h-[250px] sm:min-h-[320px] rounded-2xl border-2 border-dashed border-[#C7DCFA] hover:border-[#0066FF] bg-[#F5F9FF] hover:bg-[#EEF5FF] flex flex-col items-center justify-center p-6 text-center cursor-pointer transition"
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

    {{-- ==================== POP-UP MODAL: HAPUS DATA INI? ==================== --}}
    <div
        id="deleteModal"
        onclick="handleBackdropClick(event, 'deleteModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <input type="hidden" id="deletingRowId" value="">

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

            <p class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Data yang dipilih akan dihapus. Periksa kembali keterkaitan dengan jadwal, agenda, atau presensi.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="confirmDeleteTeacher()"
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

    {{-- ==================== POP-UP MODAL: DATA BERHASIL DISIMPAN / DIHAPUS ==================== --}}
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
                Perubahan guru telah tercatat.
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

    {{-- ==================== POP-UP MODAL: IMPORT DATA GAGAL ==================== --}}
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
        const rowsPerPage = 6;
        let currentPage = 1;
        let newTeacherRowCounter = 100;

        function handleFilterChange() {
            currentPage = 1;
            updateTeachersPagination();
        }

        function goToPage(page) {
            currentPage = page;
            updateTeachersPagination();
        }

        function updateTeachersPagination() {
            const keyword = document.getElementById('searchTeacherInput').value.toLowerCase();
            const subjectFilter = document.getElementById('filterSubjectSelect').value;
            const allRows = Array.from(document.querySelectorAll('#teachersTableBody .teacher-row'));

            // Perbarui kartu ringkasan total guru
            document.getElementById('summaryTotalTeachers').textContent = allRows.length;

            // Saring baris berdasarkan kata kunci dan dropdown mata pelajaran
            const filteredRows = allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                const subject = row.getAttribute('data-subject');
                const matchKeyword = text.includes(keyword);
                const matchSubject = !subjectFilter || subject === subjectFilter;
                return matchKeyword && matchSubject;
            });

            const totalFiltered = filteredRows.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerPage));

            if (currentPage > totalPages) {
                currentPage = totalPages;
            }
            if (currentPage < 1) {
                currentPage = 1;
            }

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;

            // Sembunyikan semua baris, lalu tampilkan 6 baris sesuai halaman aktif
            allRows.forEach(row => {
                row.style.display = 'none';
            });

            const visibleSlice = filteredRows.slice(startIndex, endIndex);
            visibleSlice.forEach(row => {
                row.style.display = '';
            });

            // Perbarui teks informasi jumlah data
            const rangeStart = totalFiltered === 0 ? 0 : startIndex + 1;
            const rangeEnd = startIndex + visibleSlice.length;

            document.getElementById('visibleCount').textContent = visibleSlice.length;
            document.getElementById('totalDataCount').textContent = totalFiltered;
            document.getElementById('footerRangeText').innerHTML = `${rangeStart}&ndash;${rangeEnd}`;
            document.getElementById('footerTotalCount').textContent = totalFiltered;

            renderPaginationButtons(totalPages);
        }

        function renderPaginationButtons(totalPages) {
            const container = document.getElementById('paginationControls');
            if (!container) return;

            let buttonsHtml = '';

            // Tombol Sebelumnya (<)
            const prevDisabled = currentPage === 1;
            buttonsHtml += `
                <button
                    type="button"
                    onclick="goToPage(${currentPage - 1})"
                    ${prevDisabled ? 'disabled' : ''}
                    aria-label="Halaman sebelumnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${prevDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >
                    &lsaquo;
                </button>
            `;

            // Tombol Angka Halaman (1, 2, 3, ...)
            for (let page = 1; page <= totalPages; page++) {
                if (page === currentPage) {
                    buttonsHtml += `
                        <button
                            type="button"
                            onclick="goToPage(${page})"
                            class="w-8 h-8 rounded-lg bg-[#0066FF] text-white font-semibold flex items-center justify-center text-xs shadow-2xs cursor-pointer"
                        >
                            ${page}
                        </button>
                    `;
                } else {
                    buttonsHtml += `
                        <button
                            type="button"
                            onclick="goToPage(${page})"
                            class="w-8 h-8 rounded-lg bg-[#F4F7FB] text-[#0052CC] font-semibold hover:bg-blue-100/70 flex items-center justify-center text-xs transition cursor-pointer"
                        >
                            ${page}
                        </button>
                    `;
                }
            }

            // Tombol Berikutnya (>)
            const nextDisabled = currentPage === totalPages;
            buttonsHtml += `
                <button
                    type="button"
                    onclick="goToPage(${currentPage + 1})"
                    ${nextDisabled ? 'disabled' : ''}
                    aria-label="Halaman berikutnya"
                    class="w-8 h-8 rounded-lg bg-[#F4F7FB] ${nextDisabled ? 'text-slate-300 cursor-not-allowed' : 'text-[#0052CC] hover:bg-blue-100/70 cursor-pointer'} flex items-center justify-center text-xs transition"
                >
                    &rsaquo;
                </button>
            `;

            container.innerHTML = buttonsHtml;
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

            if (id === 'importModal') {
                resetImportDropzone();
            }
        }

        function handleBackdropClick(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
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

        function retryImportModal() {
            closeModal('errorModal');
            openModal('importModal');
        }

        function openDeleteTeacherModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('deletingRowId').value = rowId;
            openModal('deleteModal');
        }

        function confirmDeleteTeacher() {
            const rowId = document.getElementById('deletingRowId').value;
            const row = document.getElementById(rowId);

            if (row) {
                row.remove();
                closeModal('deleteModal');
                updateTeachersPagination();
                openSuccessModal('Data guru yang dipilih telah dihapus.', 'Data berhasil dihapus');
            } else {
                closeModal('deleteModal');
            }
        }

        function setTeacherFormReadOnly(isReadOnly) {
            const fields = [
                'inputNamaLengkap',
                'inputNip',
                'inputMataPelajaran',
                'inputUsernameAkun',
                'inputNomorTelepon',
                'inputStatusGuru',
            ];

            fields.forEach(id => {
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

            const submitBtn = document.getElementById('teacherSubmitBtn');
            const cancelBtn = document.getElementById('teacherCancelBtn');

            if (isReadOnly) {
                submitBtn.classList.add('hidden');
                cancelBtn.textContent = 'Tutup';
            } else {
                submitBtn.classList.remove('hidden');
                cancelBtn.textContent = 'Batal';
            }
        }

        function populateTeacherFormFields(row) {
            const nama = row.getAttribute('data-fullname') || row.querySelector('.col-nama').textContent.trim();
            const nip = row.querySelector('.col-nip').textContent.trim();
            const mapel = row.querySelector('.col-mapel').textContent.trim();
            const username = row.getAttribute('data-username') || 'siti.rahmawati';
            const telepon = row.getAttribute('data-phone') || '';
            const status = row.querySelector('.col-status span').textContent.trim();

            document.getElementById('inputNamaLengkap').value = nama;
            document.getElementById('inputNip').value = nip;
            document.getElementById('inputMataPelajaran').value = mapel;
            document.getElementById('inputUsernameAkun').value = username;
            document.getElementById('inputNomorTelepon').value = telepon;
            document.getElementById('inputStatusGuru').value = status;
        }

        function openViewTeacherModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('teacherModalTitle').textContent = 'Detail data guru';
            document.getElementById('editingRowId').value = '';

            populateTeacherFormFields(row);
            if (!document.getElementById('inputNomorTelepon').value) {
                document.getElementById('inputNomorTelepon').value = '-';
            }

            setTeacherFormReadOnly(true);
            openModal('teacherFormModal');
        }

        function openEditTeacherModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('teacherModalTitle').textContent = 'Informasi data guru';
            document.getElementById('teacherSubmitBtn').textContent = 'Simpan data';
            document.getElementById('editingRowId').value = rowId;

            populateTeacherFormFields(row);
            setTeacherFormReadOnly(false);
            openModal('teacherFormModal');
        }

        function openAddTeacherModal() {
            document.getElementById('teacherModalTitle').textContent = 'Tambah data guru';
            document.getElementById('teacherSubmitBtn').textContent = 'Simpan data';
            document.getElementById('editingRowId').value = '';

            document.getElementById('inputNamaLengkap').value = '';
            document.getElementById('inputNip').value = '';
            document.getElementById('inputMataPelajaran').value = 'Matematika';
            document.getElementById('inputUsernameAkun').value = 'siti.rahmawati';
            document.getElementById('inputNomorTelepon').value = '';
            document.getElementById('inputStatusGuru').value = 'Aktif';

            setTeacherFormReadOnly(false);
            openModal('teacherFormModal');
        }

        function renderStatusBadge(status) {
            if (status === 'Aktif') {
                return '<span class="inline-flex items-center justify-center bg-emerald-50 text-emerald-600 font-semibold text-[11px] px-3.5 py-1 rounded-lg">Aktif</span>';
            }
            return '<span class="inline-flex items-center justify-center bg-slate-100 text-slate-500 font-semibold text-[11px] px-3 py-1 rounded-lg">Nonaktif</span>';
        }

        function saveTeacherForm(event) {
            event.preventDefault();

            const rowId = document.getElementById('editingRowId').value;
            const namaLengkap = document.getElementById('inputNamaLengkap').value.trim();
            const namaSingkat = namaLengkap.split(',')[0].trim();
            const nip = document.getElementById('inputNip').value.trim();
            const mapel = document.getElementById('inputMataPelajaran').value;
            const username = document.getElementById('inputUsernameAkun').value;
            const telepon = document.getElementById('inputNomorTelepon').value.trim();
            const status = document.getElementById('inputStatusGuru').value;

            if (rowId !== '') {
                const row = document.getElementById(rowId);
                row.querySelector('.col-nama').textContent = namaSingkat;
                row.querySelector('.col-nip').textContent = nip;
                row.querySelector('.col-mapel').textContent = mapel;
                row.setAttribute('data-subject', mapel);
                row.setAttribute('data-fullname', namaLengkap);
                row.setAttribute('data-username', username);
                row.setAttribute('data-phone', telepon);
                row.querySelector('.col-status').innerHTML = renderStatusBadge(status);

                closeModal('teacherFormModal');
                updateTeachersPagination();
                openSuccessModal('Perubahan guru telah tercatat.');
            } else {
                newTeacherRowCounter++;
                const newId = 'teacher-row-' + newTeacherRowCounter;
                const tbody = document.getElementById('teachersTableBody');

                const tr = document.createElement('tr');
                tr.id = newId;
                tr.className = 'teacher-row hover:bg-slate-50/80 transition';
                tr.setAttribute('data-subject', mapel);
                tr.setAttribute('data-fullname', namaLengkap);
                tr.setAttribute('data-username', username);
                tr.setAttribute('data-phone', telepon);
                tr.innerHTML = `
                    <td class="col-nama py-4 px-4 font-bold text-slate-800">${namaSingkat}</td>
                    <td class="col-nip py-4 px-4 text-slate-500">${nip}</td>
                    <td class="col-mapel py-4 px-4 text-slate-600">${mapel}</td>
                    <td class="col-status py-4 px-4">${renderStatusBadge(status)}</td>
                    <td class="py-4 px-4 pr-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" title="Lihat detail" onclick="openViewTeacherModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                            <button type="button" title="Edit data guru" onclick="openEditTeacherModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                            <button type="button" title="Hapus data guru" onclick="openDeleteTeacherModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                `;

                tbody.prepend(tr);
                currentPage = 1;

                closeModal('teacherFormModal');
                updateTeachersPagination();
                openSuccessModal('Data guru baru telah tercatat.');
            }
        }

        function handleDragOver(event) {
            event.preventDefault();
            const dropzone = document.getElementById('excelDropzone');
            dropzone.classList.add('border-[#0066FF]', 'bg-[#E6F0FF]');
        }

        function handleDragLeave(event) {
            event.preventDefault();
            const dropzone = document.getElementById('excelDropzone');
            dropzone.classList.remove('border-[#0066FF]', 'bg-[#E6F0FF]');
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
                closeModal('importModal');
                openErrorModal('Belum ada file Excel yang dipilih. Unggah file berformat .xlsx atau .xls terlebih dahulu.');
                return;
            }

            const file = input.files[0];
            const fileName = file.name.toLowerCase();
            const isValidExtension = fileName.endsWith('.xlsx') || fileName.endsWith('.xls');
            const isValidSize = file.size <= 10 * 1024 * 1024;

            if (!isValidExtension || !isValidSize) {
                closeModal('importModal');
                openErrorModal('Format file tidak didukung atau ukuran file melebihi batas maksimal 10 MB.');
                return;
            }

            closeModal('importModal');
            openSuccessModal('Data impor guru telah tercatat.');
        }

        function simulateFailedImport() {
            closeModal('importModal');
            openErrorModal('Format file tidak sesuai atau terdapat kolom wajib yang kosong. Periksa kembali file Excel Anda.');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('teacherFormModal');
                closeModal('importModal');
                closeModal('deleteModal');
                closeModal('successModal');
                closeModal('errorModal');
            }
        });

        // Inisialisasi tampilan halaman 1 saat halaman dibuka
        document.addEventListener('DOMContentLoaded', function () {
            updateTeachersPagination();
        });
    </script>
@endsection