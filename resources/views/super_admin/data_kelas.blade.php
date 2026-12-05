@extends('super_admin.layouts.app')

@section('title', 'Data Kelas')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Data kelas
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Atur rombongan belajar, ruang, dan wali kelas.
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
                onclick="openAddClassModal()"
                class="inline-flex items-center justify-center gap-1.5 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-xs transition cursor-pointer"
            >
                <span>+</span>
                <span>Tambah kelas</span>
            </button>
        </div>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryTotalClasses">24</span> kelas aktif
            </p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryTotalStudents">864</span> siswa
            </p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryAvgStudents">36</span> siswa per kelas
            </p>
        </div>
    </div>

    {{-- ==================== KARTU TABEL DATA KELAS ==================== --}}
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
                        id="searchClassInput"
                        type="text"
                        onkeyup="handleFilterChange()"
                        placeholder="Cari data kelas..."
                        class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Filter Dropdown: Semua Kelas --}}
                <div class="relative">
                    <select
                        id="filterGradeSelect"
                        onchange="handleFilterChange()"
                        aria-label="Filter tingkat kelas"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="">Semua kelas</option>
                        <option value="Kelas X">Kelas X</option>
                        <option value="Kelas XI">Kelas XI</option>
                        <option value="Kelas XII">Kelas XII</option>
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
                <span id="visibleCount">6</span> dari <span id="totalDataCount">24</span> data
            </div>
        </div>

        {{-- Tabel Data Kelas --}}
        <div class="overflow-x-auto">
            <table id="classesTable" class="w-full min-w-[680px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA KELAS</th>
                        <th class="py-3.5 px-4">WALI KELAS</th>
                        <th class="py-3.5 px-4">JUMLAH SISWA</th>
                        <th class="py-3.5 px-4">RUANG</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl pr-6">AKSI</th>
                    </tr>
                </thead>
                <tbody id="classesTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @php
                        $classes = [
                            ['nama' => 'X IPA 1', 'tingkat' => 'Kelas X', 'wali' => 'Lestari', 'ketua' => 'Andi Pratama', 'jumlah' => 36, 'ruang' => '101'],
                            ['nama' => 'X IPA 2', 'tingkat' => 'Kelas X', 'wali' => 'Siti Rahmawati', 'ketua' => 'Nabila Azzahra', 'jumlah' => 36, 'ruang' => '102'],
                            ['nama' => 'X IPA 3', 'tingkat' => 'Kelas X', 'wali' => 'Ahmad Fauzi', 'ketua' => 'Rizky Ramadhan', 'jumlah' => 36, 'ruang' => '103'],
                            ['nama' => 'X IPA 4', 'tingkat' => 'Kelas X', 'wali' => 'Maya Putri', 'ketua' => 'Salsa Putri Maharani', 'jumlah' => 36, 'ruang' => '104'],
                            ['nama' => 'X IPS 1', 'tingkat' => 'Kelas X', 'wali' => 'Dedi Kurniawan', 'ketua' => 'Reza Mahendra', 'jumlah' => 36, 'ruang' => '105'],
                            ['nama' => 'X IPS 2', 'tingkat' => 'Kelas X', 'wali' => 'Agus Hidayat', 'ketua' => 'Tari Wulandari', 'jumlah' => 36, 'ruang' => '106'],
                            ['nama' => 'X IPS 3', 'tingkat' => 'Kelas X', 'wali' => 'Rina Marlina', 'ketua' => 'Ilham Saputra', 'jumlah' => 36, 'ruang' => '107'],
                            ['nama' => 'X IPS 4', 'tingkat' => 'Kelas X', 'wali' => 'Hendra Wijaya', 'ketua' => 'Anisa Fitria', 'jumlah' => 36, 'ruang' => '108'],
                            ['nama' => 'XI IPA 1', 'tingkat' => 'Kelas XI', 'wali' => 'Novi Anggraini', 'ketua' => 'Dimas Saputra', 'jumlah' => 36, 'ruang' => '201'],
                            ['nama' => 'XI IPA 2', 'tingkat' => 'Kelas XI', 'wali' => 'Bambang Sutrisno', 'ketua' => 'Aulia Rahma', 'jumlah' => 36, 'ruang' => '202'],
                            ['nama' => 'XI IPA 3', 'tingkat' => 'Kelas XI', 'wali' => 'Dewi Sartika', 'ketua' => 'Farhan Maulana', 'jumlah' => 36, 'ruang' => '203'],
                            ['nama' => 'XI IPA 4', 'tingkat' => 'Kelas XI', 'wali' => 'Fajar Nugroho', 'ketua' => 'Putri Melati', 'jumlah' => 36, 'ruang' => '204'],
                            ['nama' => 'XI IPS 1', 'tingkat' => 'Kelas XI', 'wali' => 'Sri Wahyuni', 'ketua' => 'Fadhil Akbar', 'jumlah' => 36, 'ruang' => '205'],
                            ['nama' => 'XI IPS 2', 'tingkat' => 'Kelas XI', 'wali' => 'Yusuf Maulana', 'ketua' => 'Citra Dewi Lestari', 'jumlah' => 36, 'ruang' => '206'],
                            ['nama' => 'XI IPS 3', 'tingkat' => 'Kelas XI', 'wali' => 'Ratna Sari', 'ketua' => 'Raka Pratama', 'jumlah' => 36, 'ruang' => '207'],
                            ['nama' => 'XI IPS 4', 'tingkat' => 'Kelas XI', 'wali' => 'Eko Prasetyo', 'ketua' => 'Dina Amalia', 'jumlah' => 36, 'ruang' => '208'],
                            ['nama' => 'XII IPA 1', 'tingkat' => 'Kelas XII', 'wali' => 'Nurul Hidayah', 'ketua' => 'Bagas Prakoso', 'jumlah' => 36, 'ruang' => '301'],
                            ['nama' => 'XII IPA 2', 'tingkat' => 'Kelas XII', 'wali' => 'Arief Budiman', 'ketua' => 'Intan Permatasari', 'jumlah' => 36, 'ruang' => '302'],
                            ['nama' => 'XII IPA 3', 'tingkat' => 'Kelas XII', 'wali' => 'Indah Permata', 'ketua' => 'Zahra Khairunnisa', 'jumlah' => 36, 'ruang' => '303'],
                            ['nama' => 'XII IPA 4', 'tingkat' => 'Kelas XII', 'wali' => 'Wahyu Hidayat', 'ketua' => 'Kevin Setiawan', 'jumlah' => 36, 'ruang' => '304'],
                            ['nama' => 'XII IPS 1', 'tingkat' => 'Kelas XII', 'wali' => 'Fitriani', 'ketua' => 'Galih Permana', 'jumlah' => 36, 'ruang' => '305'],
                            ['nama' => 'XII IPS 2', 'tingkat' => 'Kelas XII', 'wali' => 'Taufik Ismail', 'ketua' => 'Keysha Ananda', 'jumlah' => 36, 'ruang' => '306'],
                            ['nama' => 'XII IPS 3', 'tingkat' => 'Kelas XII', 'wali' => 'Sulastri', 'ketua' => 'Bayu Nugraha', 'jumlah' => 36, 'ruang' => '307'],
                            ['nama' => 'XII IPS 4', 'tingkat' => 'Kelas XII', 'wali' => 'Ridwan Kamil', 'ketua' => 'Nadia Safitri', 'jumlah' => 36, 'ruang' => '308'],
                        ];
                    @endphp

                    @foreach ($classes as $index => $class)
                        <tr
                            id="class-row-{{ $index }}"
                            class="class-row hover:bg-slate-50/80 transition"
                            data-grade="{{ $class['tingkat'] }}"
                            data-leader="{{ $class['ketua'] }}"
                            data-count="{{ $class['jumlah'] }}"
                        >
                            <td class="col-nama py-4 px-4 font-bold text-slate-800">
                                {{ $class['nama'] }}
                            </td>
                            <td class="col-wali py-4 px-4 text-slate-500">
                                {{ $class['wali'] }}
                            </td>
                            <td class="col-jumlah py-4 px-4 text-slate-600">
                                {{ $class['jumlah'] }} siswa
                            </td>
                            <td class="col-ruang py-4 px-4 text-slate-600">
                                {{ $class['ruang'] }}
                            </td>
                            <td class="py-4 px-4 pr-4">
                                <div class="flex items-center justify-end gap-1.5">
                                    {{-- Ikon Lihat Detail (Read-Only) --}}
                                    <button
                                        type="button"
                                        title="Lihat detail"
                                        onclick="openViewClassModal('class-row-{{ $index }}')"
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
                                        title="Edit data kelas"
                                        onclick="openEditClassModal('class-row-{{ $index }}')"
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
                                        title="Hapus data kelas"
                                        onclick="openDeleteClassModal('class-row-{{ $index }}')"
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
                Menampilkan <span id="footerRangeText">1&ndash;6</span> dari <span id="footerTotalCount">24</span> data
            </p>

            {{-- Tombol Nomor Halaman (otomatis bertambah/berkurang setiap 6 data) --}}
            <div id="paginationControls" class="flex items-center gap-1.5 self-end sm:self-auto"></div>
        </div>
    </div>

    {{-- Keterangan Bawah Halaman --}}
    <p class="text-[11px] text-slate-400 mt-4 px-1">
        Data tahun ajaran 2026/2027 &bull; Semester Ganjil
    </p>

    {{-- ==================== POP-UP MODAL: DETAIL (READ-ONLY), TAMBAH & EDIT DATA KELAS ==================== --}}
    <div
        id="classFormModal"
        onclick="handleBackdropClick(event, 'classFormModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 id="classModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-6">
                Informasi data kelas
            </h2>

            <form id="classForm" onsubmit="saveClassForm(event)" class="space-y-5">
                <input type="hidden" id="editingRowId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Nama Kelas --}}
                    <div>
                        <label for="inputNamaKelas" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Nama kelas <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputNamaKelas"
                            type="text"
                            required
                            placeholder="Contoh: X IPA 1"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Tingkat Kelas --}}
                    <div>
                        <label for="inputTingkatKelas" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputTingkatKelas"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Kelas X">Kelas X</option>
                                <option value="Kelas XI">Kelas XI</option>
                                <option value="Kelas XII">Kelas XII</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Wali Kelas --}}
                    <div>
                        <label for="inputWaliKelas" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Wali kelas <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputWaliKelas"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Lestari">Lestari</option>
                                <option value="Siti Rahmawati">Siti Rahmawati</option>
                                <option value="Ahmad Fauzi">Ahmad Fauzi</option>
                                <option value="Maya Putri">Maya Putri</option>
                                <option value="Dedi Kurniawan">Dedi Kurniawan</option>
                                <option value="Agus Hidayat">Agus Hidayat</option>
                                <option value="Rina Marlina">Rina Marlina</option>
                                <option value="Hendra Wijaya">Hendra Wijaya</option>
                                <option value="Novi Anggraini">Novi Anggraini</option>
                                <option value="Bambang Sutrisno">Bambang Sutrisno</option>
                                <option value="Dewi Sartika">Dewi Sartika</option>
                                <option value="Fajar Nugroho">Fajar Nugroho</option>
                                <option value="Sri Wahyuni">Sri Wahyuni</option>
                                <option value="Yusuf Maulana">Yusuf Maulana</option>
                                <option value="Ratna Sari">Ratna Sari</option>
                                <option value="Eko Prasetyo">Eko Prasetyo</option>
                                <option value="Nurul Hidayah">Nurul Hidayah</option>
                                <option value="Arief Budiman">Arief Budiman</option>
                                <option value="Indah Permata">Indah Permata</option>
                                <option value="Wahyu Hidayat">Wahyu Hidayat</option>
                                <option value="Fitriani">Fitriani</option>
                                <option value="Taufik Ismail">Taufik Ismail</option>
                                <option value="Sulastri">Sulastri</option>
                                <option value="Ridwan Kamil">Ridwan Kamil</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Ketua Kelas --}}
                    <div>
                        <label for="inputKetuaKelas" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Ketua kelas <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputKetuaKelas"
                            type="text"
                            required
                            placeholder="Contoh: Andi Pratama"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
                    </div>

                    {{-- Jumlah Siswa (Berapa Orang) --}}
                    <div>
                        <label for="inputJumlahSiswa" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jumlah siswa <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <input
                                id="inputJumlahSiswa"
                                type="number"
                                min="1"
                                max="100"
                                required
                                placeholder="Contoh: 36"
                                class="w-full pl-4 pr-16 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                            >
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400 pointer-events-none">
                                orang
                            </span>
                        </div>
                    </div>

                    {{-- Ruang Kelas --}}
                    <div>
                        <label for="inputRuangKelas" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Ruang <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputRuangKelas"
                            type="text"
                            required
                            placeholder="Contoh: 101"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                        >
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
                        id="classCancelBtn"
                        onclick="closeModal('classFormModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="classSubmitBtn"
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
                Data kelas yang dipilih akan dihapus. Periksa kembali keterkaitan dengan siswa, jadwal, atau agenda.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="confirmDeleteClass()"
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
                Perubahan data kelas telah tercatat.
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
        let newClassRowCounter = 100;

        function handleFilterChange() {
            currentPage = 1;
            updateClassesPagination();
        }

        function goToPage(page) {
            currentPage = page;
            updateClassesPagination();
        }

        function updateClassesPagination() {
            const keyword = document.getElementById('searchClassInput').value.toLowerCase();
            const gradeFilter = document.getElementById('filterGradeSelect').value;
            const allRows = Array.from(document.querySelectorAll('#classesTableBody .class-row'));

            // Hitung total kelas, total siswa, dan rata-rata siswa per kelas untuk kartu ringkasan atas
            let totalStudentsSum = 0;

            allRows.forEach(row => {
                const count = parseInt(row.getAttribute('data-count'), 10) || 0;
                totalStudentsSum += count;
            });

            const totalClasses = allRows.length;
            const avgStudents = totalClasses > 0 ? Math.round(totalStudentsSum / totalClasses) : 0;

            document.getElementById('summaryTotalClasses').textContent = totalClasses;
            document.getElementById('summaryTotalStudents').textContent = totalStudentsSum;
            document.getElementById('summaryAvgStudents').textContent = avgStudents;

            // Saring baris berdasarkan kata kunci dan dropdown tingkat kelas
            const filteredRows = allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                const grade = row.getAttribute('data-grade');
                const matchKeyword = text.includes(keyword);
                const matchGrade = !gradeFilter || grade === gradeFilter;
                return matchKeyword && matchGrade;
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

            // Sembunyikan semua baris lalu tampilkan 6 baris sesuai halaman aktif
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

        function openDeleteClassModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('deletingRowId').value = rowId;
            openModal('deleteModal');
        }

        function confirmDeleteClass() {
            const rowId = document.getElementById('deletingRowId').value;
            const row = document.getElementById(rowId);

            if (row) {
                row.remove();
                closeModal('deleteModal');
                updateClassesPagination();
                openSuccessModal('Data kelas yang dipilih telah dihapus.', 'Data berhasil dihapus');
            } else {
                closeModal('deleteModal');
            }
        }

        function setClassFormReadOnly(isReadOnly) {
            const fields = [
                'inputNamaKelas',
                'inputTingkatKelas',
                'inputWaliKelas',
                'inputKetuaKelas',
                'inputJumlahSiswa',
                'inputRuangKelas',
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

            const submitBtn = document.getElementById('classSubmitBtn');
            const cancelBtn = document.getElementById('classCancelBtn');

            if (isReadOnly) {
                submitBtn.classList.add('hidden');
                cancelBtn.textContent = 'Tutup';
            } else {
                submitBtn.classList.remove('hidden');
                cancelBtn.textContent = 'Batal';
            }
        }

        function populateClassFormFields(row) {
            const nama = row.querySelector('.col-nama').textContent.trim();
            const wali = row.querySelector('.col-wali').textContent.trim();
            const ketua = row.getAttribute('data-leader') || '';
            const jumlah = row.getAttribute('data-count') || '36';
            const ruang = row.querySelector('.col-ruang').textContent.trim();
            const tingkat = row.getAttribute('data-grade') || 'Kelas X';

            document.getElementById('inputNamaKelas').value = nama;
            document.getElementById('inputTingkatKelas').value = tingkat;
            document.getElementById('inputWaliKelas').value = wali;
            document.getElementById('inputKetuaKelas').value = ketua;
            document.getElementById('inputJumlahSiswa').value = jumlah;
            document.getElementById('inputRuangKelas').value = ruang;
        }

        // Mode Lihat Detail (Read-Only)
        function openViewClassModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('classModalTitle').textContent = 'Detail data kelas';
            document.getElementById('editingRowId').value = '';

            populateClassFormFields(row);
            if (!document.getElementById('inputKetuaKelas').value) {
                document.getElementById('inputKetuaKelas').value = '-';
            }

            setClassFormReadOnly(true);
            openModal('classFormModal');
        }

        // Mode Edit Data
        function openEditClassModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            document.getElementById('classModalTitle').textContent = 'Informasi data kelas';
            document.getElementById('classSubmitBtn').textContent = 'Simpan data';
            document.getElementById('editingRowId').value = rowId;

            populateClassFormFields(row);
            setClassFormReadOnly(false);
            openModal('classFormModal');
        }

        // Mode Tambah Kelas
        function openAddClassModal() {
            document.getElementById('classModalTitle').textContent = 'Tambah data kelas';
            document.getElementById('classSubmitBtn').textContent = 'Simpan data';
            document.getElementById('editingRowId').value = '';

            document.getElementById('inputNamaKelas').value = '';
            document.getElementById('inputTingkatKelas').value = 'Kelas X';
            document.getElementById('inputWaliKelas').value = 'Lestari';
            document.getElementById('inputKetuaKelas').value = '';
            document.getElementById('inputJumlahSiswa').value = '';
            document.getElementById('inputRuangKelas').value = '';

            setClassFormReadOnly(false);
            openModal('classFormModal');
        }

        function saveClassForm(event) {
            event.preventDefault();

            const rowId = document.getElementById('editingRowId').value;
            const nama = document.getElementById('inputNamaKelas').value.trim();
            const tingkat = document.getElementById('inputTingkatKelas').value;
            const wali = document.getElementById('inputWaliKelas').value;
            const ketua = document.getElementById('inputKetuaKelas').value.trim();
            const jumlah = parseInt(document.getElementById('inputJumlahSiswa').value, 10) || 0;
            const ruang = document.getElementById('inputRuangKelas').value.trim();

            if (rowId !== '') {
                const row = document.getElementById(rowId);
                row.querySelector('.col-nama').textContent = nama;
                row.querySelector('.col-wali').textContent = wali;
                row.querySelector('.col-jumlah').textContent = jumlah + ' siswa';
                row.querySelector('.col-ruang').textContent = ruang;
                row.setAttribute('data-grade', tingkat);
                row.setAttribute('data-leader', ketua);
                row.setAttribute('data-count', jumlah);

                closeModal('classFormModal');
                updateClassesPagination();
                openSuccessModal('Perubahan data kelas telah tercatat.');
            } else {
                newClassRowCounter++;
                const newId = 'class-row-' + newClassRowCounter;
                const tbody = document.getElementById('classesTableBody');

                const tr = document.createElement('tr');
                tr.id = newId;
                tr.className = 'class-row hover:bg-slate-50/80 transition';
                tr.setAttribute('data-grade', tingkat);
                tr.setAttribute('data-leader', ketua);
                tr.setAttribute('data-count', jumlah);
                tr.innerHTML = `
                    <td class="col-nama py-4 px-4 font-bold text-slate-800">${nama}</td>
                    <td class="col-wali py-4 px-4 text-slate-500">${wali}</td>
                    <td class="col-jumlah py-4 px-4 text-slate-600">${jumlah} siswa</td>
                    <td class="col-ruang py-4 px-4 text-slate-600">${ruang}</td>
                    <td class="py-4 px-4 pr-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" title="Lihat detail" onclick="openViewClassModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                            <button type="button" title="Edit data kelas" onclick="openEditClassModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                            <button type="button" title="Hapus data kelas" onclick="openDeleteClassModal('${newId}')" class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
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

                closeModal('classFormModal');
                updateClassesPagination();
                openSuccessModal('Data kelas baru telah tercatat.');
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
            openSuccessModal('Data impor kelas telah tercatat.');
        }

        function simulateFailedImport() {
            closeModal('importModal');
            openErrorModal('Format file tidak sesuai atau terdapat kolom wajib yang kosong. Periksa kembali file Excel Anda.');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('classFormModal');
                closeModal('importModal');
                closeModal('deleteModal');
                closeModal('successModal');
                closeModal('errorModal');
            }
        });

        // Inisialisasi tampilan halaman 1 saat halaman dibuka
        document.addEventListener('DOMContentLoaded', function () {
            updateClassesPagination();
        });
    </script>
@endsection