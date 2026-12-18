@extends('super_admin.layouts.app')

@section('title', 'Semua Agenda')

@section('content')
    {{-- Animasi halus ringan berbasis GPU untuk modal --}}
    <style>
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes modalScaleIn {
            from { opacity: 0; transform: translateY(10px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-modal-backdrop {
            animation: modalFadeIn 0.18s ease-out forwards;
        }
        .animate-modal-card {
            animation: modalScaleIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>

    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Semua agenda guru
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Buat form agenda baru dan pantau keterisian agenda pembelajaran di seluruh sekolah.
            </p>
        </div>

        <button
            type="button"
            onclick="openCreateAgendaFormModal()"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.98] text-white font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-xs transition cursor-pointer shrink-0"
        >
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span>Buat form agenda</span>
        </button>
    </div>

    {{-- ==================== 3 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
        <button
            type="button"
            onclick="setAgendaTab('all')"
            class="text-left bg-[#EDF4FC] hover:bg-blue-100/70 border border-blue-100/80 rounded-xl px-5 py-3.5 transition cursor-pointer"
        >
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryWeeklyAgendas">24</span> agenda minggu ini
            </p>
        </button>

        <button
            type="button"
            onclick="setAgendaTab('empty')"
            class="text-left bg-[#EDF4FC] hover:bg-blue-100/70 border border-blue-100/80 rounded-xl px-5 py-3.5 transition cursor-pointer"
        >
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryUnfilledAgendas">6</span> belum diisi
            </p>
        </button>

        <button
            type="button"
            onclick="setAgendaTab('filled')"
            class="text-left bg-[#EDF4FC] hover:bg-blue-100/70 border border-blue-100/80 rounded-xl px-5 py-3.5 transition cursor-pointer"
        >
            <p class="text-xs sm:text-[13px] font-bold text-[#0052CC]">
                <span id="summaryPendingAgendas">3</span> menunggu konfirmasi
            </p>
        </button>
    </div>

    {{-- ==================== KARTU TABEL SEMUA AGENDA GURU ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">

        {{-- Tombol Tab Filter: Semua / Sudah diisi / Agenda kosong --}}
        <div class="flex flex-wrap items-center gap-2 pb-4 mb-5 border-b border-slate-100" role="tablist" aria-label="Filter status pengisian agenda">
            <button
                type="button"
                id="tabBtnAll"
                data-tab="all"
                role="tab"
                aria-selected="true"
                onclick="setAgendaTab('all')"
                class="agenda-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-[13px] font-semibold bg-[#0066FF] text-white shadow-2xs transition cursor-pointer"
            >
                <span>Semua</span>
                <span id="tabCountAll" class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-white/20 text-white">24</span>
            </button>

            <button
                type="button"
                id="tabBtnFilled"
                data-tab="filled"
                role="tab"
                aria-selected="false"
                onclick="setAgendaTab('filled')"
                class="agenda-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-[13px] font-semibold bg-[#F4F7FB] text-slate-600 hover:bg-[#ECFDF5] hover:text-[#10B981] transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>Sudah diisi</span>
                <span id="tabCountFilled" class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-slate-200/80 text-slate-600">18</span>
            </button>

            <button
                type="button"
                id="tabBtnEmpty"
                data-tab="empty"
                role="tab"
                aria-selected="false"
                onclick="setAgendaTab('empty')"
                class="agenda-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-[13px] font-semibold bg-[#F4F7FB] text-slate-600 hover:bg-[#FEF3C7]/70 hover:text-[#D97706] transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Agenda kosong</span>
                <span id="tabCountEmpty" class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-bold bg-slate-200/80 text-slate-600">6</span>
            </button>
        </div>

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
                        <option value="">Semua periode</option>
                        <option value="Des 2026">Desember 2026</option>
                        <option value="Nov 2026" selected>November 2026</option>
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
            $guruSuggestions = array_values(array_unique(array_column($agendas, 'guru')));
            $kelasSuggestions = array_values(array_unique(array_column($agendas, 'kelas')));
            $mapelSuggestions = array_values(array_unique(array_column($agendas, 'mapel')));
            sort($guruSuggestions);
            sort($kelasSuggestions);
            sort($mapelSuggestions);
        @endphp

        {{-- Tabel Semua Agenda Guru --}}
        <div id="agendasTableWrapper" class="overflow-x-auto">
            <table id="agendasTable" class="w-full min-w-[820px] text-left border-collapse">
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
                            <td class="col-aksi py-4 px-4 pr-4">
                                <div class="flex items-center justify-end gap-1">
                                    {{-- Lihat Detail --}}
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

                                    {{-- Edit / Ubah Status Agenda --}}
                                    <button
                                        type="button"
                                        title="Edit / ubah status agenda"
                                        onclick="openEditAgendaModal('agenda-row-{{ $index }}')"
                                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#D97706] hover:bg-amber-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                        </svg>
                                    </button>

                                    @if ($agenda['status'] === 'Belum diisi')
                                        {{-- Hapus Agenda Kosong --}}
                                        <button
                                            type="button"
                                            title="Hapus agenda kosong"
                                            onclick="openDeleteAgendaModal('agenda-row-{{ $index }}')"
                                            class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                                        >
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                                <line x1="10" y1="11" x2="10" y2="17"/>
                                                <line x1="14" y1="11" x2="14" y2="17"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Empty State jika filter / tab tidak memiliki data --}}
        <div id="emptyAgendasState" class="hidden py-12 px-4 text-center rounded-2xl bg-[#F8FAFC] border border-dashed border-slate-200">
            <div class="w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center mx-auto mb-3.5">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="15" x2="15" y2="15"/>
                </svg>
            </div>
            <h3 id="emptyStateTitle" class="font-heading text-sm sm:text-base font-extrabold text-slate-800">
                Tidak ada data agenda ditemukan
            </h3>
            <p id="emptyStateDesc" class="text-xs sm:text-[13px] text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                Coba ubah kata kunci pencarian, tingkat kelas, atau periode bulan yang dipilih.
            </p>
            <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5">
                <button
                    type="button"
                    onclick="resetAgendaFilters()"
                    class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition cursor-pointer"
                >
                    Reset filter
                </button>
                <button
                    type="button"
                    onclick="openCreateAgendaFormModal()"
                    class="px-4 py-2 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white text-xs font-semibold transition cursor-pointer"
                >
                    + Buat form agenda
                </button>
            </div>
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

    {{-- Datalist saran dipakai bersama oleh Modal Buat & Modal Edit --}}
    <datalist id="guruSuggestionsList">
        @foreach ($guruSuggestions as $guruItem)
            <option value="{{ $guruItem }}"></option>
        @endforeach
    </datalist>
    <datalist id="kelasSuggestionsList">
        @foreach ($kelasSuggestions as $kelasItem)
            <option value="{{ $kelasItem }}"></option>
        @endforeach
    </datalist>
    <datalist id="mapelSuggestionsList">
        @foreach ($mapelSuggestions as $mapelItem)
            <option value="{{ $mapelItem }}"></option>
        @endforeach
    </datalist>

    {{-- ==================== POP-UP MODAL: BUAT FORM AGENDA BARU (KOSONG) ==================== --}}
    <div
        id="createAgendaFormModal"
        onclick="handleBackdropClick(event, 'createAgendaFormModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="createAgendaModalTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#EDF4FC] text-[#0052CC] text-[10px] font-bold uppercase tracking-wider mb-2">
                        Agenda Kosong untuk Guru
                    </span>
                    <h2 id="createAgendaModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Buat form agenda baru
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Siapkan tempat agenda kosong agar guru pengampu dapat langsung mengisinya.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('createAgendaFormModal')"
                    aria-label="Tutup form pembuatan agenda"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form
                id="createAgendaForm"
                method="POST"
                action="#"
                data-demo="1"
                onsubmit="handleCreateAgendaFormSubmit(event)"
                class="space-y-4 sm:space-y-5"
            >
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="newTanggalAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="newTanggalAgenda"
                            name="tanggal"
                            type="date"
                            value="2026-11-25"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jam pelajaran <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input
                                id="newJamMulai"
                                name="jam_mulai"
                                type="time"
                                value="07:00"
                                required
                                oninput="hideElement('createTimeError')"
                                aria-label="Jam mulai"
                                class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                            >
                            <input
                                id="newJamSelesai"
                                name="jam_selesai"
                                type="time"
                                value="08:30"
                                required
                                oninput="hideElement('createTimeError')"
                                aria-label="Jam selesai"
                                class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                            >
                        </div>
                        <p id="createTimeError" class="hidden mt-1.5 text-[11px] font-medium text-red-600">
                            Jam selesai harus lebih akhir dari jam mulai.
                        </p>
                    </div>

                    <div>
                        <label for="newGuruAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengampu <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="newGuruAgenda"
                            name="guru"
                            type="text"
                            list="guruSuggestionsList"
                            placeholder="Contoh: Siti Rahmawati"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="newKelasAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="newKelasAgenda"
                            name="kelas"
                            type="text"
                            list="kelasSuggestionsList"
                            oninput="autoDetectGradeLevel(this.value, 'newTingkatAgenda')"
                            placeholder="Contoh: X IPA 1"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="newTingkatAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat kelas <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="newTingkatAgenda"
                                name="tingkat"
                                required
                                class="w-full appearance-none px-4 py-2.5 sm:py-3 pr-9 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Kelas X">Kelas X</option>
                                <option value="Kelas XI">Kelas XI</option>
                                <option value="Kelas XII">Kelas XII</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="newMapelAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="newMapelAgenda"
                            name="mapel"
                            type="text"
                            list="mapelSuggestionsList"
                            placeholder="Contoh: Matematika"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="newMateriAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Judul / topik materi <span class="font-normal text-slate-400">(opsional — bisa dikosongkan)</span>
                    </label>
                    <input
                        id="newMateriAgenda"
                        name="materi"
                        type="text"
                        placeholder="Biarkan kosong jika guru yang menentukan materi pembelajaran"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                <div>
                    <span class="block text-xs font-bold text-[#0F172A] mb-2.5">
                        Kolom yang wajib diisi guru
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Materi pembelajaran" checked class="create-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Materi pembelajaran</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Catatan kegiatan" checked class="create-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Catatan kegiatan kelas</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Presensi siswa" checked class="create-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Presensi siswa</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Lampiran / foto" class="create-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Lampiran / dokumentasi</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="newCatatanAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Petunjuk untuk guru <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea
                        id="newCatatanAgenda"
                        name="catatan"
                        rows="2"
                        placeholder="Contoh: Mohon isi agenda maksimal pukul 15.00 WIB setelah jam pelajaran selesai."
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none resize-none transition"
                    ></textarea>
                </div>

                <div class="bg-[#EDF4FC] rounded-xl px-4 py-3 flex items-start gap-2.5 text-[#0052CC]">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <p class="text-[11px] sm:text-xs font-medium leading-relaxed">
                        Form yang dibuat akan berstatus <span class="font-bold">Belum diisi</span> dan masuk ke tab <span class="font-bold">Agenda kosong</span> sampai guru melengkapinya.
                    </p>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
                    <button
                        type="button"
                        onclick="closeModal('createAgendaFormModal')"
                        class="w-full sm:w-40 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-60 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan &amp; buat form
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: EDIT AGENDA & STATUS ==================== --}}
    <div
        id="editAgendaFormModal"
        onclick="handleBackdropClick(event, 'editAgendaFormModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="editAgendaModalTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#FEF3C7]/80 text-[#D97706] text-[10px] font-bold uppercase tracking-wider mb-2">
                        Edit Agenda
                    </span>
                    <h2 id="editAgendaModalTitle" class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Perbarui agenda
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Ubah jadwal, guru pengampu, kelas, materi, atau status pengisian agenda.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('editAgendaFormModal')"
                    aria-label="Tutup form edit agenda"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form
                id="editAgendaForm"
                method="POST"
                action="#"
                data-demo="1"
                onsubmit="handleEditAgendaFormSubmit(event)"
                class="space-y-4 sm:space-y-5"
            >
                @csrf
                @method('PUT')

                <input type="hidden" id="editingAgendaRowId" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label for="editTanggalAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="editTanggalAgenda"
                            name="tanggal"
                            type="date"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Jam pelajaran <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <input
                                id="editJamMulai"
                                name="jam_mulai"
                                type="time"
                                required
                                oninput="hideElement('editTimeError')"
                                aria-label="Jam mulai"
                                class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                            >
                            <input
                                id="editJamSelesai"
                                name="jam_selesai"
                                type="time"
                                required
                                oninput="hideElement('editTimeError')"
                                aria-label="Jam selesai"
                                class="w-full px-3 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none transition"
                            >
                        </div>
                        <p id="editTimeError" class="hidden mt-1.5 text-[11px] font-medium text-red-600">
                            Jam selesai harus lebih akhir dari jam mulai.
                        </p>
                    </div>

                    <div>
                        <label for="editGuruAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengampu <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="editGuruAgenda"
                            name="guru"
                            type="text"
                            list="guruSuggestionsList"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="editKelasAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="editKelasAgenda"
                            name="kelas"
                            type="text"
                            list="kelasSuggestionsList"
                            oninput="autoDetectGradeLevel(this.value, 'editTingkatAgenda')"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <label for="editTingkatAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tingkat kelas <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="editTingkatAgenda"
                                name="tingkat"
                                required
                                class="w-full appearance-none px-4 py-2.5 sm:py-3 pr-9 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Kelas X">Kelas X</option>
                                <option value="Kelas XI">Kelas XI</option>
                                <option value="Kelas XII">Kelas XII</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="editMapelAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="editMapelAgenda"
                            name="mapel"
                            type="text"
                            list="mapelSuggestionsList"
                            required
                            class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="editStatusAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Status pengisian <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select
                            id="editStatusAgenda"
                            name="status"
                            required
                            class="w-full appearance-none px-4 py-2.5 sm:py-3 pr-9 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 focus:outline-none cursor-pointer transition"
                        >
                            <option value="Belum diisi">Belum diisi (Agenda kosong)</option>
                            <option value="Menunggu">Menunggu konfirmasi</option>
                            <option value="Tersimpan">Tersimpan (Sudah diisi)</option>
                        </select>
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="editMateriAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Judul / topik materi <span class="font-normal text-slate-400">(opsional — bisa dikosongkan)</span>
                    </label>
                    <input
                        id="editMateriAgenda"
                        name="materi"
                        type="text"
                        placeholder="Biarkan kosong jika guru yang menentukan materi pembelajaran"
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                <div>
                    <span class="block text-xs font-bold text-[#0F172A] mb-2.5">
                        Kolom yang wajib diisi guru
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Materi pembelajaran" class="edit-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Materi pembelajaran</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Catatan kegiatan" class="edit-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Catatan kegiatan kelas</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Presensi siswa" class="edit-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Presensi siswa</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-slate-200/80 bg-[#F8FAFC] hover:border-blue-200 cursor-pointer select-none transition">
                            <input type="checkbox" name="kolom_wajib[]" value="Lampiran / foto" class="edit-required-field w-4 h-4 rounded accent-[#0066FF]">
                            <span class="text-xs font-medium text-slate-700">Lampiran / dokumentasi</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="editCatatanAgenda" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Petunjuk / catatan untuk guru <span class="font-normal text-slate-400">(opsional)</span>
                    </label>
                    <textarea
                        id="editCatatanAgenda"
                        name="catatan"
                        rows="2"
                        placeholder="Tambahkan keterangan atau batas waktu pengisian bila perlu."
                        class="w-full px-4 py-2.5 sm:py-3 rounded-xl border border-slate-200 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/15 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none resize-none transition"
                    ></textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
                    <button
                        type="button"
                        onclick="closeModal('editAgendaFormModal')"
                        class="w-full sm:w-40 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-60 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: KONFIRMASI HAPUS AGENDA KOSONG ==================== --}}
    <div
        id="deleteAgendaModal"
        onclick="handleBackdropClick(event, 'deleteAgendaModal')"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteAgendaModalTitle"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-3xl max-w-[420px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                        <line x1="10" y1="11" x2="10" y2="17"/>
                        <line x1="14" y1="11" x2="14" y2="17"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('deleteAgendaModal')"
                    aria-label="Tutup konfirmasi hapus"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="deleteAgendaModalTitle" class="font-heading text-xl font-extrabold text-[#0F172A] tracking-tight mt-5">
                Hapus agenda kosong?
            </h3>

            <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">
                Slot agenda kosong berikut akan dihapus dari daftar dan tidak lagi muncul untuk guru pengampu:
            </p>

            <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs space-y-1">
                <p id="deletePreviewTitle" class="font-bold text-slate-800"></p>
                <p id="deletePreviewSubtitle" class="text-slate-500"></p>
            </div>

            <form
                id="deleteAgendaForm"
                method="POST"
                action="#"
                data-demo="1"
                onsubmit="handleDeleteAgendaSubmit(event)"
                class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 mt-6"
            >
                @csrf
                @method('DELETE')

                <input type="hidden" id="deletingAgendaRowId" value="">

                <button
                    type="button"
                    onclick="closeModal('deleteAgendaModal')"
                    class="flex-1 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0052CC] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="flex-1 py-3 px-4 rounded-xl bg-red-600 hover:bg-red-700 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Ya, hapus
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: DETAIL AGENDA GURU (READ-ONLY) ==================== --}}
    <div
        id="agendaDetailModal"
        onclick="handleBackdropClick(event, 'agendaDetailModal')"
        role="dialog"
        aria-modal="true"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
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

                {{-- Kolom yang wajib diisi guru (otomatis tampil untuk agenda kosong yang dikonfigurasi) --}}
                <div id="detailRequiredFieldsWrapper" class="hidden">
                    <label class="block text-xs font-bold text-[#0F172A] mb-2">
                        Kolom form yang diminta dari guru
                    </label>
                    <div id="detailRequiredFieldsList" class="flex flex-wrap gap-2"></div>
                </div>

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

                <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <p id="detailInfoText" class="text-xs font-medium leading-relaxed">
                        Data digunakan pada agenda, jadwal, dan laporan periode aktif.
                    </p>
                </div>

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
                        id="editFromDetailBtn"
                        onclick="openEditFromDetail()"
                        class="hidden w-full sm:w-64 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Edit agenda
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

    {{-- ==================== POP-UP MODAL: NOTIFIKASI BERHASIL ==================== --}}
    <div
        id="successModal"
        onclick="handleBackdropClick(event, 'successModal')"
        role="dialog"
        aria-modal="true"
        class="animate-modal-backdrop fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="animate-modal-card bg-white rounded-3xl max-w-[400px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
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
                Agenda dikonfirmasi
            </h3>

            <p id="successModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Status agenda guru telah diperbarui menjadi tersimpan.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    id="successModalPrimaryBtn"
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
        let activeTab = 'all'; // 'all' | 'filled' | 'empty'
        let dynamicRowCounter = 0;

        const allModalIds = [
            'createAgendaFormModal',
            'editAgendaFormModal',
            'deleteAgendaModal',
            'agendaDetailModal',
            'successModal'
        ];
        const defaultRequiredFields = ['Materi pembelajaran', 'Catatan kegiatan', 'Presensi siswa'];
        const monthShortNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const monthFullNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function hideElement(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        }

        function showElement(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('hidden');
        }

        function parseDisplayDateToISO(displayDate) {
            const parts = (displayDate || '').trim().split(/\s+/);
            if (parts.length !== 3) return '';
            const day = parseInt(parts[0], 10);
            const monthIdx = monthShortNames.findIndex(m => m.toLowerCase() === parts[1].toLowerCase());
            const year = parts[2];
            if (isNaN(day) || monthIdx === -1 || !/^\d{4}$/.test(year)) return '';
            return `${year}-${String(monthIdx + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        }

        function formatISOToDisplayDate(rawDate) {
            const [year, month, day] = rawDate.split('-');
            const monthIdx = Math.max(0, parseInt(month, 10) - 1);
            return {
                tanggalText: `${parseInt(day, 10)} ${monthShortNames[monthIdx]} ${year}`,
                periodKey: `${monthShortNames[monthIdx]} ${year}`,
                periodFull: `${monthFullNames[monthIdx]} ${year}`
            };
        }

        function parseDisplayTimeRange(displayTime) {
            const parts = (displayTime || '').split(/\s*[–-]\s*/);
            const normalize = val => {
                if (!val) return '';
                const clean = val.trim().replace('.', ':');
                const [h, m] = clean.split(':');
                if (h === undefined || m === undefined) return '';
                const formatted = `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
                return /^\d{2}:\d{2}$/.test(formatted) ? formatted : '';
            };
            return {
                start: normalize(parts[0]) || '07:00',
                end: normalize(parts[1]) || '08:30'
            };
        }

        function handleFilterChange() {
            currentPage = 1;
            updateAgendasPagination();
        }

        function goToPage(page) {
            currentPage = page;
            updateAgendasPagination();
        }

        function setAgendaTab(tab) {
            activeTab = tab;
            currentPage = 1;
            updateTabButtonStyles();
            updateAgendasPagination();
        }

        function resetAgendaFilters() {
            document.getElementById('searchAgendaInput').value = '';
            document.getElementById('filterGradeSelect').value = '';
            document.getElementById('filterPeriodSelect').value = '';
            setAgendaTab('all');
        }

        function updateTabButtonStyles() {
            const buttons = document.querySelectorAll('.agenda-tab-btn');
            buttons.forEach(btn => {
                const tab = btn.getAttribute('data-tab');
                const badge = btn.querySelector('span:last-child');
                const isActive = tab === activeTab;

                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                btn.classList.remove(
                    'bg-[#0066FF]', 'bg-[#10B981]', 'bg-[#D97706]',
                    'text-white', 'shadow-2xs', 'bg-[#F4F7FB]', 'text-slate-600'
                );

                if (badge) {
                    badge.classList.remove('bg-white/20', 'text-white', 'bg-slate-200/80', 'text-slate-600');
                }

                if (isActive) {
                    if (tab === 'filled') {
                        btn.classList.add('bg-[#10B981]', 'text-white', 'shadow-2xs');
                    } else if (tab === 'empty') {
                        btn.classList.add('bg-[#D97706]', 'text-white', 'shadow-2xs');
                    } else {
                        btn.classList.add('bg-[#0066FF]', 'text-white', 'shadow-2xs');
                    }
                    if (badge) {
                        badge.classList.add('bg-white/20', 'text-white');
                    }
                } else {
                    btn.classList.add('bg-[#F4F7FB]', 'text-slate-600');
                    if (badge) {
                        badge.classList.add('bg-slate-200/80', 'text-slate-600');
                    }
                }
            });
        }

        function updateSummaryCounters(rows) {
            const sourceRows = rows || Array.from(document.querySelectorAll('#agendasTableBody .agenda-row'));
            let unfilledCount = 0;
            let pendingCount = 0;

            sourceRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (status === 'Belum diisi') unfilledCount++;
                if (status === 'Menunggu') pendingCount++;
            });

            document.getElementById('summaryWeeklyAgendas').textContent = sourceRows.length;
            document.getElementById('summaryUnfilledAgendas').textContent = unfilledCount;
            document.getElementById('summaryPendingAgendas').textContent = pendingCount;
        }

        function updateAgendasPagination() {
            const keyword = document.getElementById('searchAgendaInput').value.toLowerCase();
            const gradeFilter = document.getElementById('filterGradeSelect').value;
            const periodFilter = document.getElementById('filterPeriodSelect').value;
            const allRows = Array.from(document.querySelectorAll('#agendasTableBody .agenda-row'));

            const baseFilteredRows = allRows.filter(row => {
                const text = row.textContent.toLowerCase();
                const grade = row.getAttribute('data-grade');
                const tanggal = row.querySelector('.col-tanggal').textContent.trim();

                const matchKeyword = text.includes(keyword);
                const matchGrade = !gradeFilter || grade === gradeFilter;
                const matchPeriod = !periodFilter || tanggal.includes(periodFilter);

                return matchKeyword && matchGrade && matchPeriod;
            });

            updateSummaryCounters(baseFilteredRows);

            const filledCount = baseFilteredRows.filter(row => {
                const status = row.getAttribute('data-status');
                return status === 'Tersimpan' || status === 'Menunggu';
            }).length;

            const emptyCount = baseFilteredRows.filter(row => {
                return row.getAttribute('data-status') === 'Belum diisi';
            }).length;

            document.getElementById('tabCountAll').textContent = baseFilteredRows.length;
            document.getElementById('tabCountFilled').textContent = filledCount;
            document.getElementById('tabCountEmpty').textContent = emptyCount;

            const filteredRows = baseFilteredRows.filter(row => {
                const status = row.getAttribute('data-status');
                if (activeTab === 'filled') {
                    return status === 'Tersimpan' || status === 'Menunggu';
                }
                if (activeTab === 'empty') {
                    return status === 'Belum diisi';
                }
                return true;
            });

            const totalFiltered = filteredRows.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / rowsPerPage));

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;

            allRows.forEach(row => {
                row.style.display = 'none';
            });

            const visibleSlice = filteredRows.slice(startIndex, endIndex);
            visibleSlice.forEach(row => {
                row.style.display = '';
            });

            const tableWrapper = document.getElementById('agendasTableWrapper');
            const emptyState = document.getElementById('emptyAgendasState');

            if (totalFiltered === 0) {
                tableWrapper.classList.add('hidden');
                emptyState.classList.remove('hidden');

                const titleEl = document.getElementById('emptyStateTitle');
                const descEl = document.getElementById('emptyStateDesc');
                if (activeTab === 'empty') {
                    titleEl.textContent = 'Tidak ada agenda kosong';
                    descEl.textContent = 'Semua agenda pada filter ini sudah diisi, atau Anda dapat membuat agenda kosong baru untuk guru.';
                } else if (activeTab === 'filled') {
                    titleEl.textContent = 'Belum ada agenda yang sudah diisi';
                    descEl.textContent = 'Belum ada guru yang mengirimkan agenda pada filter kelas atau periode ini.';
                } else {
                    titleEl.textContent = 'Tidak ada data agenda ditemukan';
                    descEl.textContent = 'Coba ubah kata kunci pencarian, tingkat kelas, atau periode bulan yang dipilih.';
                }
            } else {
                tableWrapper.classList.remove('hidden');
                emptyState.classList.add('hidden');
            }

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

        function getStatusBadgeHtml(status, isNew = false) {
            if (status === 'Tersimpan') {
                return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Tersimpan</span>`;
            }
            if (status === 'Menunggu') {
                return `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Menunggu</span>`;
            }
            const newTag = isNew
                ? `<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#EDF4FC] text-[#0052CC] uppercase tracking-wide">Baru</span>`
                : '';
            return `
                <div class="inline-flex items-center gap-1.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>
                    ${newTag}
                </div>
            `;
        }

        function buildEmptyAgendaActionsHtml(rowId, status = 'Belum diisi') {
            const deleteBtnHtml = status === 'Belum diisi'
                ? `
                    <button
                        type="button"
                        title="Hapus agenda kosong"
                        onclick="openDeleteAgendaModal('${rowId}')"
                        class="p-1.5 rounded-lg text-slate-600 hover:text-red-600 hover:bg-red-50 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18"/>
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                            <line x1="10" y1="11" x2="10" y2="17"/>
                            <line x1="14" y1="11" x2="14" y2="17"/>
                        </svg>
                    </button>`
                : '';

            return `
                <div class="flex items-center justify-end gap-1">
                    <button
                        type="button"
                        title="Lihat detail agenda"
                        onclick="openViewAgendaModal('${rowId}')"
                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#0066FF] hover:bg-blue-50 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        title="Edit / ubah status agenda"
                        onclick="openEditAgendaModal('${rowId}')"
                        class="p-1.5 rounded-lg text-slate-600 hover:text-[#D97706] hover:bg-amber-50 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                        </svg>
                    </button>
                    ${deleteBtnHtml}
                </div>
            `;
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            const hasOpenModal = allModalIds.some(modalId => {
                const el = document.getElementById(modalId);
                return el && el.classList.contains('flex');
            });
            if (!hasOpenModal) {
                document.body.classList.remove('overflow-hidden');
            }
        }

        function handleBackdropClick(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
        }

        function showSuccessModal(title, message, primaryLabel) {
            document.getElementById('successModalTitle').textContent = title;
            document.getElementById('successModalMessage').textContent = message;
            document.getElementById('successModalPrimaryBtn').textContent = primaryLabel || 'Lihat daftar data';
            openModal('successModal');
        }

        function autoDetectGradeLevel(kelasValue, selectId) {
            const select = document.getElementById(selectId);
            if (!select) return;
            const trimmed = (kelasValue || '').trim();
            if (/^XII\b/i.test(trimmed)) {
                select.value = 'Kelas XII';
            } else if (/^XI\b/i.test(trimmed)) {
                select.value = 'Kelas XI';
            } else if (/^X\b/i.test(trimmed)) {
                select.value = 'Kelas X';
            }
        }

        function ensurePeriodOptionExists(periodKey, periodFullLabel) {
            const select = document.getElementById('filterPeriodSelect');
            const exists = Array.from(select.options).some(opt => opt.value === periodKey);
            if (!exists) {
                const option = document.createElement('option');
                option.value = periodKey;
                option.textContent = periodFullLabel;
                select.insertBefore(option, select.options[1] || null);
            }
        }

        // ==================== CREATE AGENDA KOSONG ====================
        function openCreateAgendaFormModal() {
            const form = document.getElementById('createAgendaForm');
            form.reset();
            hideElement('createTimeError');

            document.getElementById('newTanggalAgenda').value = '2026-11-25';
            document.getElementById('newJamMulai').value = '07:00';
            document.getElementById('newJamSelesai').value = '08:30';

            openModal('createAgendaFormModal');
            setTimeout(() => document.getElementById('newGuruAgenda').focus(), 50);
        }

        function handleCreateAgendaFormSubmit(event) {
            const form = event.currentTarget;
            const rawStart = document.getElementById('newJamMulai').value;
            const rawEnd = document.getElementById('newJamSelesai').value;

            if (rawEnd <= rawStart) {
                event.preventDefault();
                showElement('createTimeError');
                return;
            }
            hideElement('createTimeError');

            if (form.dataset.demo !== '1') {
                return;
            }
            event.preventDefault();

            const rawDate = document.getElementById('newTanggalAgenda').value;
            const guru = document.getElementById('newGuruAgenda').value.trim();
            const kelas = document.getElementById('newKelasAgenda').value.trim();
            const tingkat = document.getElementById('newTingkatAgenda').value;
            const mapel = document.getElementById('newMapelAgenda').value.trim();
            const materiRaw = document.getElementById('newMateriAgenda').value.trim();
            const catatanRaw = document.getElementById('newCatatanAgenda').value.trim();

            const checkedFields = Array.from(form.querySelectorAll('.create-required-field:checked'))
                .map(cb => cb.value);

            const { tanggalText, periodKey, periodFull } = formatISOToDisplayDate(rawDate);
            const jamFormatted = `${rawStart.replace(':', '.')}–${rawEnd.replace(':', '.')}`;
            const notesText = catatanRaw || 'Form baru dibuat oleh Super Admin — menunggu diisi oleh guru pengampu.';

            dynamicRowCounter++;
            const rowId = `agenda-row-new-${dynamicRowCounter}`;

            const tr = document.createElement('tr');
            tr.id = rowId;
            tr.className = 'agenda-row hover:bg-slate-50/80 transition bg-blue-50/20';
            tr.setAttribute('data-grade', tingkat);
            tr.setAttribute('data-time', jamFormatted);
            tr.setAttribute('data-subject', mapel);
            tr.setAttribute('data-status', 'Belum diisi');
            tr.setAttribute('data-notes', notesText);
            tr.setAttribute('data-origin', 'baru');
            tr.setAttribute('data-materi-empty', materiRaw ? '0' : '1');
            tr.setAttribute('data-required-fields', checkedFields.join(', '));

            const materiCellHtml = materiRaw
                ? escapeHtml(materiRaw)
                : `<span class="italic text-slate-400">Menunggu diisi guru...</span>`;

            tr.innerHTML = `
                <td class="col-tanggal py-4 px-4 font-bold text-slate-800 whitespace-nowrap">${escapeHtml(tanggalText)}</td>
                <td class="col-guru py-4 px-4 text-slate-500 whitespace-nowrap">${escapeHtml(guru)}</td>
                <td class="col-kelas py-4 px-4 text-slate-600 whitespace-nowrap">${escapeHtml(kelas)}</td>
                <td class="col-materi py-4 px-4 text-slate-600">${materiCellHtml}</td>
                <td class="col-status py-4 px-4 whitespace-nowrap">${getStatusBadgeHtml('Belum diisi', true)}</td>
                <td class="col-aksi py-4 px-4 pr-4">${buildEmptyAgendaActionsHtml(rowId, 'Belum diisi')}</td>
            `;

            document.getElementById('agendasTableBody').prepend(tr);

            ensurePeriodOptionExists(periodKey, periodFull);
            const periodSelect = document.getElementById('filterPeriodSelect');
            if (periodSelect.value !== '' && periodSelect.value !== periodKey) {
                periodSelect.value = periodKey;
            }
            const gradeSelect = document.getElementById('filterGradeSelect');
            if (gradeSelect.value !== '' && gradeSelect.value !== tingkat) {
                gradeSelect.value = '';
            }
            document.getElementById('searchAgendaInput').value = '';

            activeTab = 'empty';
            currentPage = 1;
            updateTabButtonStyles();
            updateAgendasPagination();

            closeModal('createAgendaFormModal');
            showSuccessModal(
                'Agenda kosong dibuat',
                `Slot agenda kosong untuk ${guru} (${kelas} — ${mapel}) berhasil dibuat dan siap diisi guru.`,
                'Lihat agenda kosong'
            );
        }

        // ==================== EDIT AGENDA & UBAH STATUS ====================
        function openEditAgendaModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            hideElement('editTimeError');

            const tanggalText = row.querySelector('.col-tanggal').textContent.trim();
            const jamText = row.getAttribute('data-time') || '';
            const guru = row.querySelector('.col-guru').textContent.trim();
            const kelas = row.querySelector('.col-kelas').textContent.trim();
            const tingkat = row.getAttribute('data-grade') || 'Kelas X';
            const mapel = row.getAttribute('data-subject') || '';
            const rawMateriText = row.querySelector('.col-materi').textContent.trim();
            const isMateriEmpty = row.getAttribute('data-materi-empty') === '1';
            const materi = (isMateriEmpty || rawMateriText === '-') ? '' : rawMateriText;
            const status = row.getAttribute('data-status') || 'Belum diisi';
            const catatan = row.getAttribute('data-notes') || '';

            const { start, end } = parseDisplayTimeRange(jamText);

            document.getElementById('editingAgendaRowId').value = rowId;
            document.getElementById('editTanggalAgenda').value = parseDisplayDateToISO(tanggalText) || '2026-11-24';
            document.getElementById('editJamMulai').value = start;
            document.getElementById('editJamSelesai').value = end;
            document.getElementById('editGuruAgenda').value = guru;
            document.getElementById('editKelasAgenda').value = kelas;
            document.getElementById('editTingkatAgenda').value = tingkat;
            document.getElementById('editMapelAgenda').value = mapel;
            document.getElementById('editStatusAgenda').value = status;
            document.getElementById('editMateriAgenda').value = materi;
            document.getElementById('editCatatanAgenda').value = catatan;

            const savedFields = row.hasAttribute('data-required-fields')
                ? row.getAttribute('data-required-fields').split(',').map(s => s.trim()).filter(Boolean)
                : defaultRequiredFields;

            document.querySelectorAll('.edit-required-field').forEach(cb => {
                cb.checked = savedFields.includes(cb.value);
            });

            openModal('editAgendaFormModal');
            setTimeout(() => document.getElementById('editGuruAgenda').focus(), 50);
        }

        function openEditFromDetail() {
            const rowId = document.getElementById('viewingAgendaRowId').value;
            closeModal('agendaDetailModal');
            if (rowId) {
                openEditAgendaModal(rowId);
            }
        }

        function handleEditAgendaFormSubmit(event) {
            const form = event.currentTarget;
            const rawStart = document.getElementById('editJamMulai').value;
            const rawEnd = document.getElementById('editJamSelesai').value;

            if (rawEnd <= rawStart) {
                event.preventDefault();
                showElement('editTimeError');
                return;
            }
            hideElement('editTimeError');

            if (form.dataset.demo !== '1') {
                return;
            }
            event.preventDefault();

            const rowId = document.getElementById('editingAgendaRowId').value;
            const row = document.getElementById(rowId);
            if (!row) return;

            const rawDate = document.getElementById('editTanggalAgenda').value;
            const guru = document.getElementById('editGuruAgenda').value.trim();
            const kelas = document.getElementById('editKelasAgenda').value.trim();
            const tingkat = document.getElementById('editTingkatAgenda').value;
            const mapel = document.getElementById('editMapelAgenda').value.trim();
            const status = document.getElementById('editStatusAgenda').value;
            const materiRaw = document.getElementById('editMateriAgenda').value.trim();
            const catatanRaw = document.getElementById('editCatatanAgenda').value.trim();
            const checkedFields = Array.from(form.querySelectorAll('.edit-required-field:checked'))
                .map(cb => cb.value);

            const { tanggalText, periodKey, periodFull } = formatISOToDisplayDate(rawDate);
            const jamFormatted = `${rawStart.replace(':', '.')}–${rawEnd.replace(':', '.')}`;
            const notesText = catatanRaw || (status === 'Belum diisi'
                ? 'Agenda pembelajaran belum dilengkapi oleh guru pengampu.'
                : 'Agenda pembelajaran telah diisi.');
            const isNew = row.getAttribute('data-origin') === 'baru';

            row.setAttribute('data-grade', tingkat);
            row.setAttribute('data-time', jamFormatted);
            row.setAttribute('data-subject', mapel);
            row.setAttribute('data-status', status);
            row.setAttribute('data-notes', notesText);
            row.setAttribute('data-materi-empty', materiRaw ? '0' : '1');
            row.setAttribute('data-required-fields', checkedFields.join(', '));

            row.querySelector('.col-tanggal').textContent = tanggalText;
            row.querySelector('.col-guru').textContent = guru;
            row.querySelector('.col-kelas').textContent = kelas;

            const materiCell = row.querySelector('.col-materi');
            if (materiRaw) {
                materiCell.textContent = materiRaw;
            } else if (status === 'Belum diisi') {
                materiCell.innerHTML = `<span class="italic text-slate-400">Menunggu diisi guru...</span>`;
            } else {
                materiCell.textContent = '-';
            }

            row.querySelector('.col-status').innerHTML = getStatusBadgeHtml(status, status === 'Belum diisi' && isNew);
            row.querySelector('.col-aksi').innerHTML = buildEmptyAgendaActionsHtml(rowId, status);

            ensurePeriodOptionExists(periodKey, periodFull);
            const periodSelect = document.getElementById('filterPeriodSelect');
            if (periodSelect.value !== '' && periodSelect.value !== periodKey) {
                periodSelect.value = periodKey;
            }
            const gradeSelect = document.getElementById('filterGradeSelect');
            if (gradeSelect.value !== '' && gradeSelect.value !== tingkat) {
                gradeSelect.value = '';
            }

            updateAgendasPagination();
            closeModal('editAgendaFormModal');
            showSuccessModal(
                'Agenda diperbarui',
                `Data agenda ${guru} (${kelas} — ${mapel}) disimpan dengan status "${status}".`,
                'Lihat daftar data'
            );
        }

        // ==================== HAPUS AGENDA KOSONG ====================
        function openDeleteAgendaModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            const tanggal = row.querySelector('.col-tanggal').textContent.trim();
            const jam = row.getAttribute('data-time') || '-';
            const guru = row.querySelector('.col-guru').textContent.trim();
            const kelas = row.querySelector('.col-kelas').textContent.trim();
            const mapel = row.getAttribute('data-subject') || '-';

            document.getElementById('deletingAgendaRowId').value = rowId;
            document.getElementById('deletePreviewTitle').textContent = `${guru} • ${kelas} (${mapel})`;
            document.getElementById('deletePreviewSubtitle').textContent = `${tanggal} | ${jam} WIB`;

            openModal('deleteAgendaModal');
        }

        function handleDeleteAgendaSubmit(event) {
            const form = event.currentTarget;
            if (form.dataset.demo !== '1') {
                return;
            }
            event.preventDefault();

            const rowId = document.getElementById('deletingAgendaRowId').value;
            const row = document.getElementById(rowId);
            if (!row) {
                closeModal('deleteAgendaModal');
                return;
            }

            const guru = row.querySelector('.col-guru').textContent.trim();
            const kelas = row.querySelector('.col-kelas').textContent.trim();

            row.remove();

            updateAgendasPagination();
            closeModal('deleteAgendaModal');
            showSuccessModal(
                'Agenda kosong dihapus',
                `Slot agenda kosong untuk ${guru} (${kelas}) telah dihapus dari daftar.`,
                'Kembali ke daftar'
            );
        }

        // ==================== LIHAT DETAIL & KONFIRMASI ====================
        function openViewAgendaModal(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            const tanggal = row.querySelector('.col-tanggal').textContent.trim();
            const jam = row.getAttribute('data-time') || '-';
            const guru = row.querySelector('.col-guru').textContent.trim();
            const kelas = row.querySelector('.col-kelas').textContent.trim();
            const mapel = row.getAttribute('data-subject') || '-';
            const status = row.getAttribute('data-status') || 'Tersimpan';
            const isMateriEmpty = row.getAttribute('data-materi-empty') === '1';
            const materi = isMateriEmpty
                ? (status === 'Belum diisi' ? 'Belum diisi oleh guru' : '-')
                : row.querySelector('.col-materi').textContent.trim();
            const catatan = row.getAttribute('data-notes') || '-';
            const requiredFieldsRaw = row.getAttribute('data-required-fields') || '';

            document.getElementById('viewingAgendaRowId').value = rowId;
            document.getElementById('detailTanggalAgenda').value = tanggal;
            document.getElementById('detailJamAgenda').value = jam;
            document.getElementById('detailGuruAgenda').value = guru;
            document.getElementById('detailKelasAgenda').value = kelas;
            document.getElementById('detailMapelAgenda').value = mapel;
            document.getElementById('detailStatusAgenda').value = status;
            document.getElementById('detailMateriAgenda').value = materi;
            document.getElementById('detailCatatanAgenda').value = catatan;

            const reqWrapper = document.getElementById('detailRequiredFieldsWrapper');
            const reqList = document.getElementById('detailRequiredFieldsList');
            if (status === 'Belum diisi' && requiredFieldsRaw.trim() !== '') {
                reqList.innerHTML = requiredFieldsRaw
                    .split(',')
                    .map(item => item.trim())
                    .filter(Boolean)
                    .map(item => `<span class="inline-flex items-center px-3 py-1 rounded-lg bg-[#EDF4FC] text-[#0052CC] text-[11px] font-semibold">${escapeHtml(item)}</span>`)
                    .join('');
                reqWrapper.classList.remove('hidden');
            } else {
                reqList.innerHTML = '';
                reqWrapper.classList.add('hidden');
            }

            const infoText = document.getElementById('detailInfoText');
            const confirmBtn = document.getElementById('confirmAgendaBtn');
            const editFromDetailBtn = document.getElementById('editFromDetailBtn');

            confirmBtn.classList.add('hidden');
            editFromDetailBtn.classList.add('hidden');

            if (status === 'Belum diisi') {
                infoText.textContent = 'Agenda ini masih kosong dan menunggu pengisian oleh guru pengampu.';
                editFromDetailBtn.classList.remove('hidden');
            } else if (status === 'Menunggu') {
                infoText.textContent = 'Data digunakan pada agenda, jadwal, dan laporan periode aktif.';
                confirmBtn.classList.remove('hidden');
            } else {
                infoText.textContent = 'Data digunakan pada agenda, jadwal, dan laporan periode aktif.';
                editFromDetailBtn.classList.remove('hidden');
            }

            openModal('agendaDetailModal');
        }

        function confirmPendingAgenda() {
            const rowId = document.getElementById('viewingAgendaRowId').value;
            const row = document.getElementById(rowId);

            if (row) {
                row.setAttribute('data-status', 'Tersimpan');
                row.querySelector('.col-status').innerHTML = getStatusBadgeHtml('Tersimpan');
                row.querySelector('.col-aksi').innerHTML = buildEmptyAgendaActionsHtml(rowId, 'Tersimpan');
                updateAgendasPagination();
            }

            closeModal('agendaDetailModal');
            showSuccessModal(
                'Agenda dikonfirmasi',
                'Status agenda guru telah diperbarui menjadi tersimpan.',
                'Lihat daftar data'
            );
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const openOrder = [
                    'successModal',
                    'deleteAgendaModal',
                    'editAgendaFormModal',
                    'createAgendaFormModal',
                    'agendaDetailModal'
                ];
                const topModal = openOrder.find(id => {
                    const el = document.getElementById(id);
                    return el && el.classList.contains('flex');
                });
                if (topModal) {
                    closeModal(topModal);
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            updateTabButtonStyles();
            updateAgendasPagination();
        });
    </script>
@endsection