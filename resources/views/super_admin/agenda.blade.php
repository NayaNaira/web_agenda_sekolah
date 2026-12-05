@extends('super_admin.layouts.app')

@section('title', 'Semua Agenda')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Semua agenda guru
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau keterisian agenda pembelajaran di seluruh sekolah.
            </p>
        </div>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryWeeklyAgendas">166</span> agenda minggu ini
            </p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryUnfilledAgendas">6</span> belum diisi
            </p>
        </div>

        <div class="bg-[#EDF4FC] border border-blue-100/80 rounded-xl px-5 py-3.5">
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryPendingAgendas">3</span> menunggu konfirmasi
            </p>
        </div>
    </div>

    {{-- ==================== KARTU TABEL SEMUA AGENDA GURU ==================== --}}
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
                        id="searchAgendaInput"
                        type="text"
                        onkeyup="handleFilterChange()"
                        placeholder="Cari semua agenda guru..."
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
                        id="filterPeriodSelect"
                        onchange="handleFilterChange()"
                        aria-label="Filter periode"
                        class="w-full sm:w-auto appearance-none bg-[#EDF4FC] hover:bg-blue-100/70 text-[#0052CC] font-semibold text-xs sm:text-sm rounded-xl pl-4 pr-9 py-2.5 focus:outline-none cursor-pointer transition"
                    >
                        <option value="Nov 2026">November 2026</option>
                        <option value="Okt 2026">Oktober 2026</option>
                        <option value="Sep 2026">September 2026</option>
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

        {{-- Tabel Semua Agenda Guru --}}
        <div class="overflow-x-auto">
            <table id="agendasTable" class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">TANGGAL</th>
                        <th class="py-3.5 px-4">GURU</th>
                        <th class="py-3.5 px-4">KELAS</th>
                        <th class="py-3.5 px-4">MATERI PEMBELAJARAN</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl pr-6">AKSI</th>
                    </tr>
                </thead>
                <tbody id="agendasTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                    @php
                        $agendas = [
                            ['tanggal' => '24 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Siti Rahmawati', 'kelas' => 'X IPA 1', 'tingkat' => 'Kelas X', 'mapel' => 'Matematika', 'materi' => 'Sistem persamaan linear', 'status' => 'Tersimpan', 'catatan' => 'Pembahasan konsep SPLDV dan latihan soal kelompok berjalan kondusif.'],
                            ['tanggal' => '24 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Ahmad Fauzi', 'kelas' => 'X IPA 2', 'tingkat' => 'Kelas X', 'mapel' => 'Fisika', 'materi' => 'Gerak lurus beraturan', 'status' => 'Tersimpan', 'catatan' => 'Praktikum pengukuran kecepatan rata-rata menggunakan ticker timer.'],
                            ['tanggal' => '24 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Maya Putri', 'kelas' => 'X IPS 1', 'tingkat' => 'Kelas X', 'mapel' => 'Bahasa Indonesia', 'materi' => 'Teks eksposisi', 'status' => 'Menunggu', 'catatan' => 'Siswa menyusun kerangka paragraf argumentasi dalam teks eksposisi.'],
                            ['tanggal' => '24 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Dedi Kurniawan', 'kelas' => 'XI IPA 1', 'tingkat' => 'Kelas XI', 'mapel' => 'Bahasa Indonesia', 'materi' => 'Teks argumentasi', 'status' => 'Tersimpan', 'catatan' => 'Analisis struktur dan kaidah kebahasaan artikel opini surat kabar.'],
                            ['tanggal' => '24 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Lestari', 'kelas' => 'XI IPA 2', 'tingkat' => 'Kelas XI', 'mapel' => 'Biologi', 'materi' => 'Struktur sel', 'status' => 'Tersimpan', 'catatan' => 'Pengamatan preparat sel tumbuhan dan hewan menggunakan mikroskop.'],
                            ['tanggal' => '24 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Agus Hidayat', 'kelas' => 'XI IPS 1', 'tingkat' => 'Kelas XI', 'mapel' => 'Kimia', 'materi' => 'Ikatan kimia', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Rina Marlina', 'kelas' => 'X IPA 3', 'tingkat' => 'Kelas X', 'mapel' => 'Kimia', 'materi' => 'Struktur atom dan tabel periodik', 'status' => 'Tersimpan', 'catatan' => 'Latihan menentukan konfigurasi elektron berdasarkan nomor atom.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Novi Anggraini', 'kelas' => 'X IPA 4', 'tingkat' => 'Kelas X', 'mapel' => 'Biologi', 'materi' => 'Keanekaragaman hayati', 'status' => 'Tersimpan', 'catatan' => 'Identifikasi flora endemik Indonesia melalui studi literatur.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Hendra Wijaya', 'kelas' => 'X IPS 2', 'tingkat' => 'Kelas X', 'mapel' => 'Sejarah Indonesia', 'materi' => 'Kerajaan Hindu-Buddha di Nusantara', 'status' => 'Menunggu', 'catatan' => 'Presentasi kelompok mengenai peninggalan Kerajaan Sriwijaya dan Majapahit.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '13.00–14.30', 'guru' => 'Sri Wahyuni', 'kelas' => 'XI IPS 2', 'tingkat' => 'Kelas XI', 'mapel' => 'Sosiologi', 'materi' => 'Kelompok sosial di masyarakat', 'status' => 'Tersimpan', 'catatan' => 'Diskusi studi kasus dinamika kelompok sosial di lingkungan sekitar.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Bambang Sutrisno', 'kelas' => 'XII IPA 1', 'tingkat' => 'Kelas XII', 'mapel' => 'Pendidikan Pancasila', 'materi' => 'Hak dan kewajiban warga negara', 'status' => 'Tersimpan', 'catatan' => 'Telaah pasal-pasal UUD NRI Tahun 1945 terkait hak asasi manusia.'],
                            ['tanggal' => '23 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Dewi Sartika', 'kelas' => 'XII IPA 2', 'tingkat' => 'Kelas XII', 'mapel' => 'Seni Budaya', 'materi' => 'Apresiasi karya seni rupa modern', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                            ['tanggal' => '21 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Fajar Nugroho', 'kelas' => 'XII IPA 3', 'tingkat' => 'Kelas XII', 'mapel' => 'Informatika', 'materi' => 'Algoritma dan pemrograman dasar', 'status' => 'Tersimpan', 'catatan' => 'Praktik membuat fungsi perulangan dan percabangan di laboratorium komputer.'],
                            ['tanggal' => '21 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Yusuf Maulana', 'kelas' => 'XII IPS 1', 'tingkat' => 'Kelas XII', 'mapel' => 'Pendidikan Agama Islam', 'materi' => 'Berpikir kritis dan demokratis', 'status' => 'Tersimpan', 'catatan' => 'Tadarus bersama dilanjutkan analisis kandungan Q.S. Ali Imran ayat 190–191.'],
                            ['tanggal' => '21 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Ratna Sari', 'kelas' => 'XI IPS 3', 'tingkat' => 'Kelas XI', 'mapel' => 'Prakarya & Kewirausahaan', 'materi' => 'Perencanaan usaha kerajinan lokal', 'status' => 'Menunggu', 'catatan' => 'Penyusunan proposal analisis SWOT dan estimasi biaya produksi.'],
                            ['tanggal' => '21 Nov 2026', 'jam' => '13.00–14.30', 'guru' => 'Eko Prasetyo', 'kelas' => 'XI IPS 4', 'tingkat' => 'Kelas XI', 'mapel' => 'Pendidikan Jasmani', 'materi' => 'Permainan bola besar (bola voli)', 'status' => 'Tersimpan', 'catatan' => 'Latihan teknik dasar passing bawah dan servis atas di lapangan utama.'],
                            ['tanggal' => '20 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Nurul Hidayah', 'kelas' => 'XII IPS 2', 'tingkat' => 'Kelas XII', 'mapel' => 'Bahasa Sunda', 'materi' => 'Carita pondok (Carpon)', 'status' => 'Tersimpan', 'catatan' => 'Menganalisis unsur intrinsik carpon Sunda kontemporer.'],
                            ['tanggal' => '20 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Indah Permata', 'kelas' => 'XII IPS 3', 'tingkat' => 'Kelas XII', 'mapel' => 'Bimbingan Konseling', 'materi' => 'Perencanaan studi lanjut perguruan tinggi', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                            ['tanggal' => '20 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Siti Rahmawati', 'kelas' => 'XI IPA 3', 'tingkat' => 'Kelas XI', 'mapel' => 'Matematika', 'materi' => 'Matriks dan determinan', 'status' => 'Tersimpan', 'catatan' => 'Latihan operasi perkalian matriks berordo 2x2 dan 3x3.'],
                            ['tanggal' => '20 Nov 2026', 'jam' => '13.00–14.30', 'guru' => 'Ahmad Fauzi', 'kelas' => 'XII IPA 4', 'tingkat' => 'Kelas XII', 'mapel' => 'Fisika', 'materi' => 'Induksi elektromagnetik', 'status' => 'Tersimpan', 'catatan' => 'Simulasi hukum Faraday dan penerapan transformator.'],
                            ['tanggal' => '19 Nov 2026', 'jam' => '07.00–08.30', 'guru' => 'Maya Putri', 'kelas' => 'XII IPS 4', 'tingkat' => 'Kelas XII', 'mapel' => 'Bahasa Inggris', 'materi' => 'Application letter & job interview', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                            ['tanggal' => '19 Nov 2026', 'jam' => '08.30–10.00', 'guru' => 'Dedi Kurniawan', 'kelas' => 'X IPS 3', 'tingkat' => 'Kelas X', 'mapel' => 'Ekonomi', 'materi' => 'Permintaan, penawaran, dan harga pasar', 'status' => 'Tersimpan', 'catatan' => 'Menggambar kurva keseimbangan pasar berdasarkan tabel studi kasus.'],
                            ['tanggal' => '19 Nov 2026', 'jam' => '10.15–11.45', 'guru' => 'Lestari', 'kelas' => 'X IPS 4', 'tingkat' => 'Kelas X', 'mapel' => 'Bahasa Indonesia', 'materi' => 'Teks laporan hasil observasi', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                            ['tanggal' => '19 Nov 2026', 'jam' => '13.00–14.30', 'guru' => 'Agus Hidayat', 'kelas' => 'XI IPA 4', 'tingkat' => 'Kelas XI', 'mapel' => 'Geografi', 'materi' => 'Sebaran flora dan fauna di Indonesia', 'status' => 'Belum diisi', 'catatan' => 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'],
                        ];
                    @endphp

                    @foreach ($agendas as $index => $agenda)
                        <tr
                            id="agenda-row-{{ $index }}"
                            class="agenda-row hover:bg-slate-50/80 transition"
                            data-grade="{{ $agenda['tingkat'] }}"
                            data-time="{{ $agenda['jam'] }}"
                            data-subject="{{ $agenda['mapel'] }}"
                            data-status="{{ $agenda['status'] }}"
                            data-notes="{{ $agenda['catatan'] }}"
                        >
                            <td class="col-tanggal py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                {{ $agenda['tanggal'] }}
                            </td>
                            <td class="col-guru py-4 px-4 text-slate-500 whitespace-nowrap">
                                {{ $agenda['guru'] }}
                            </td>
                            <td class="col-kelas py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $agenda['kelas'] }}
                            </td>
                            <td class="col-materi py-4 px-4 text-slate-600">
                                {{ $agenda['materi'] }}
                            </td>
                            <td class="col-status py-4 px-4 whitespace-nowrap">
                                @if ($agenda['status'] === 'Tersimpan')
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">
                                        Tersimpan
                                    </span>
                                @elseif ($agenda['status'] === 'Menunggu')
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">
                                        Menunggu
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">
                                        Belum diisi
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 pr-4">
                                <div class="flex items-center justify-end">
                                    {{-- Ikon Lihat Detail (Read-Only) --}}
                                    <button
                                        type="button"
                                        title="Lihat detail agenda"
                                        onclick="openViewAgendaModal('agenda-row-{{ $index }}')"
                                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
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

    {{-- ==================== POP-UP MODAL: DETAIL AGENDA GURU (READ-ONLY) ==================== --}}
    <div
        id="agendaDetailModal"
        onclick="handleBackdropClick(event, 'agendaDetailModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Detail agenda guru
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Rincian keterisian agenda pembelajaran guru.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('agendaDetailModal')"
                    aria-label="Tutup detail agenda"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <input type="hidden" id="viewingAgendaRowId" value="">

            <div class="space-y-4 sm:space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Tanggal --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal
                        </label>
                        <input
                            id="detailTanggalAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    {{-- Jam Pelajaran --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jam pelajaran
                        </label>
                        <input
                            id="detailJamAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    {{-- Guru Pengajar --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru
                        </label>
                        <input
                            id="detailGuruAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    {{-- Kelas --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas
                        </label>
                        <input
                            id="detailKelasAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    {{-- Mata Pelajaran --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran
                        </label>
                        <input
                            id="detailMapelAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status
                        </label>
                        <input
                            id="detailStatusAgenda"
                            type="text"
                            disabled
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm font-semibold text-slate-600 cursor-not-allowed"
                        >
                    </div>
                </div>

                {{-- Materi Pembelajaran --}}
                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-2">
                        Materi pembelajaran
                    </label>
                    <input
                        id="detailMateriAgenda"
                        type="text"
                        disabled
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                    >
                </div>

                {{-- Catatan Kegiatan --}}
                <div>
                    <label class="block text-xs font-bold text-[#0F172A] mb-2">
                        Catatan kegiatan pembelajaran
                    </label>
                    <textarea
                        id="detailCatatanAgenda"
                        rows="3"
                        disabled
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed resize-none"
                    ></textarea>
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
                        onclick="closeModal('agendaDetailModal')"
                        class="w-full sm:w-44 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Tutup
                    </button>

                    <button
                        type="button"
                        id="confirmAgendaBtn"
                        onclick="confirmPendingAgenda()"
                        class="hidden w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Konfirmasi agenda
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: KONFIRMASI BERHASIL ==================== --}}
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

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Agenda dikonfirmasi
            </h3>

            <p class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Status agenda guru telah diperbarui menjadi tersimpan.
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

    <script>
        const rowsPerPage = 6;
        let currentPage = 1;

        function handleFilterChange() {
            currentPage = 1;
            updateAgendasPagination();
        }

        function goToPage(page) {
            currentPage = page;
            updateAgendasPagination();
        }

        function updateSummaryCounters() {
            const allRows = Array.from(document.querySelectorAll('#agendasTableBody .agenda-row'));
            let unfilledCount = 0;
            let pendingCount = 0;

            allRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (status === 'Belum diisi') unfilledCount++;
                if (status === 'Menunggu') pendingCount++;
            });

            document.getElementById('summaryUnfilledAgendas').textContent = unfilledCount;
            document.getElementById('summaryPendingAgendas').textContent = pendingCount;
        }

        function updateAgendasPagination() {
            const keyword = document.getElementById('searchAgendaInput').value.toLowerCase();
            const gradeFilter = document.getElementById('filterGradeSelect').value;
            const periodFilter = document.getElementById('filterPeriodSelect').value;
            const allRows = Array.from(document.querySelectorAll('#agendasTableBody .agenda-row'));

            updateSummaryCounters();

            // Saring baris berdasarkan kata kunci, kelas, dan periode bulan
            const filteredRows = allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                const grade = row.getAttribute('data-grade');
                const tanggal = row.querySelector('.col-tanggal').textContent.trim();

                const matchKeyword = text.includes(keyword);
                const matchGrade = !gradeFilter || grade === gradeFilter;
                const matchPeriod = !periodFilter || tanggal.includes(periodFilter);

                return matchKeyword && matchGrade && matchPeriod;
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

        function getStatusBadgeHtml(status) {
            if (status === 'Tersimpan') {
                return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Tersimpan</span>`;
            }
            if (status === 'Menunggu') {
                return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Menunggu</span>`;
            }
            return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>`;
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

        function openViewAgendaModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            const tanggal = row.querySelector('.col-tanggal').textContent.trim();
            const jam = row.getAttribute('data-time') || '-';
            const guru = row.querySelector('.col-guru').textContent.trim();
            const kelas = row.querySelector('.col-kelas').textContent.trim();
            const mapel = row.getAttribute('data-subject') || '-';
            const materi = row.querySelector('.col-materi').textContent.trim();
            const status = row.getAttribute('data-status') || 'Tersimpan';
            const catatan = row.getAttribute('data-notes') || '-';

            document.getElementById('viewingAgendaRowId').value = rowId;
            document.getElementById('detailTanggalAgenda').value = tanggal;
            document.getElementById('detailJamAgenda').value = jam;
            document.getElementById('detailGuruAgenda').value = guru;
            document.getElementById('detailKelasAgenda').value = kelas;
            document.getElementById('detailMapelAgenda').value = mapel;
            document.getElementById('detailStatusAgenda').value = status;
            document.getElementById('detailMateriAgenda').value = materi;
            document.getElementById('detailCatatanAgenda').value = catatan;

            const confirmBtn = document.getElementById('confirmAgendaBtn');
            if (status === 'Menunggu') {
                confirmBtn.classList.remove('hidden');
            } else {
                confirmBtn.classList.add('hidden');
            }

            openModal('agendaDetailModal');
        }

        function confirmPendingAgenda() {
            const rowId = document.getElementById('viewingAgendaRowId').value;
            const row = document.getElementById(rowId);

            if (row) {
                row.setAttribute('data-status', 'Tersimpan');
                row.querySelector('.col-status').innerHTML = getStatusBadgeHtml('Tersimpan');
                updateAgendasPagination();
            }

            closeModal('agendaDetailModal');
            openModal('successModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('agendaDetailModal');
                closeModal('successModal');
            }
        });

        // Inisialisasi tampilan halaman 1 saat halaman dibuka
        document.addEventListener('DOMContentLoaded', function () {
            updateAgendasPagination();
        });
    </script>
@endsection