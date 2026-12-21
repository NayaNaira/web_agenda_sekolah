@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Dashboard Admin
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Selamat pagi, Pak Agus Hidayat. Pantau pembelajaran secara langsung.
            </p>
        </div>

        {{-- Selector Tanggal Kanan --}}
        <div class="relative self-start sm:self-auto">
            <select
                id="dashboardDateSelect"
                onchange="handleDashboardDateChange(this.value)"
                aria-label="Pilih tanggal dashboard"
                class="appearance-none bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-600 font-medium text-xs sm:text-[13px] rounded-xl pl-4 pr-9 py-2.5 shadow-2xs focus:border-[#0066FF] focus:outline-none cursor-pointer transition"
            >
                <option value="Selasa, 24 November 2026" selected>Selasa, 24 November 2026</option>
                <option value="Senin, 23 November 2026">Senin, 23 November 2026</option>
                <option value="Sabtu, 21 November 2026">Sabtu, 21 November 2026</option>
            </select>
            <svg class="w-3 h-3 text-slate-500 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 10l5 5 5-5z"/>
            </svg>
        </div>
    </div>

    {{-- ==================== BANNER PERHATIAN UTAMA ==================== --}}
    <div id="attentionBanner" class="bg-[#0066FF] rounded-2xl p-6 sm:p-7 text-white shadow-xs mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 id="attentionBannerTitle" class="font-heading text-lg sm:text-[22px] font-extrabold tracking-tight">
                2 kelas membutuhkan perhatian Anda.
            </h2>
            <p id="attentionBannerSubtitle" class="text-xs sm:text-sm text-blue-100 mt-1.5">
                1 guru belum terkonfirmasi &bull; 1 kelas membutuhkan guru pengganti.
            </p>
        </div>

        <button
            type="button"
            onclick="openModal('monitorClassesModal')"
            class="self-start sm:self-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-blue-50 active:scale-[0.99] text-[#0066FF] font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-2xs transition cursor-pointer shrink-0"
        >
            <span>Pantau seluruh kelas</span>
            <span>&rarr;</span>
        </button>
    </div>

    {{-- ==================== 4 KARTU RINGKASAN KEHADIRAN GURU ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Kartu 1: Guru Hadir --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">
                    Guru hadir
                </p>
                <p id="statGuruHadir" class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F172A] mt-2 leading-none">
                    60
                </p>
                <p class="text-xs font-semibold text-[#10B981] mt-2">
                    Dari 64 guru
                </p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        {{-- Kartu 2: Izin Tugas --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">
                    Izin tugas
                </p>
                <p id="statIzinTugas" class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F172A] mt-2 leading-none">
                    2
                </p>
                <p class="text-xs font-semibold text-[#06B6D4] mt-2">
                    Tercatat hari ini
                </p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>

        {{-- Kartu 3: Sakit Tugas --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">
                    Sakit tugas
                </p>
                <p id="statSakitTugas" class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F172A] mt-2 leading-none">
                    1
                </p>
                <p id="statSakitSubtext" class="text-xs font-semibold text-[#0066FF] mt-2">
                    Perlu pengganti
                </p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        {{-- Kartu 4: Belum Konfirmasi --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">
                    Belum konfirmasi
                </p>
                <p id="statBelumKonfirmasi" class="font-heading text-2xl sm:text-[28px] font-extrabold text-[#0F172A] mt-2 leading-none">
                    1
                </p>
                <p id="statBelumKonfirmasiSubtext" class="text-xs font-semibold text-[#06B6D4] mt-2">
                    Tindak lanjuti
                </p>
            </div>
            <span class="w-1.5 h-7 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>
    </div>

    {{-- ==================== KONTEN UTAMA BAWAH (2 KOLOM) ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6 items-start">

        {{-- ==================== KARTU KIRI: JADWAL HARI INI ==================== --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                        Jadwal hari ini
                    </h2>
                    <p id="todayScheduleDateSubtitle" class="text-xs text-slate-400 mt-0.5">
                        Selasa, 24 November 2026
                    </p>
                </div>

                <button
                    type="button"
                    onclick="openModal('monitorClassesModal')"
                    class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs px-4 py-2 rounded-xl transition cursor-pointer"
                >
                    <span>Lihat semua</span>
                    <span>&rarr;</span>
                </button>
            </div>

            {{-- Tabel Jadwal Hari Ini --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[540px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                            <th class="py-3 px-4 rounded-l-xl">WAKTU</th>
                            <th class="py-3 px-4">MATA PELAJARAN / KELAS</th>
                            <th class="py-3 px-4 rounded-r-xl">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-[13px]">
                        {{-- Baris 1 --}}
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">
                                07.00&ndash;08.30
                            </td>
                            <td class="py-4 px-4 align-top">
                                <p class="font-bold text-slate-800">
                                    Matematika &bull; X IPA 1
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Siti Rahmawati
                                </p>
                            </td>
                            <td class="py-4 px-4 align-top whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">
                                    Hadir
                                </span>
                            </td>
                        </tr>

                        {{-- Baris 2 --}}
                        <tr id="row-xi-ips-1" class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">
                                08.30&ndash;10.00
                            </td>
                            <td class="py-4 px-4 align-top">
                                <p class="font-bold text-slate-800">
                                    Bahasa Indonesia &bull; XI IPS 1
                                </p>
                                <p id="teacher-xi-ips-1" class="text-xs text-slate-400 mt-0.5">
                                    Maya Putri &bull; Perlu pengganti
                                </p>
                            </td>
                            <td id="status-xi-ips-1" class="py-4 px-4 align-top whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">
                                    Sakit tugas
                                </span>
                            </td>
                        </tr>

                        {{-- Baris 3 --}}
                        <tr id="row-x-ipa-2" class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">
                                10.15&ndash;11.45
                            </td>
                            <td class="py-4 px-4 align-top">
                                <p class="font-bold text-slate-800">
                                    Fisika &bull; X IPA 2
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    Ahmad Fauzi
                                </p>
                            </td>
                            <td id="status-x-ipa-2" class="py-4 px-4 align-top whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">
                                    Belum konfirmasi
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ==================== KARTU KANAN: PERLU DITINDAKLANJUTI ==================== --}}
        <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                Perlu ditindaklanjuti
            </h2>
            <p class="text-xs text-slate-400 mt-0.5 mb-5">
                Prioritas pencatatan hari ini
            </p>

            <div class="space-y-6">
                {{-- Prioritas 01 --}}
                <div>
                    <p id="priority1Title" class="text-xs sm:text-[13px] font-bold text-[#0F172A]">
                        01 &nbsp;XI IPS 1 butuh pengganti
                    </p>
                    <p id="priority1Subtitle" class="text-xs text-slate-400 mt-1">
                        Maya Putri &bull; Sakit tugas
                    </p>

                    <button
                        type="button"
                        id="assignSubstituteBtn"
                        onclick="openModal('substituteModal')"
                        class="w-full mt-3 py-2.5 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs flex items-center justify-center gap-1.5 transition cursor-pointer"
                    >
                        <span>Tugaskan pengganti</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                {{-- Prioritas 02 --}}
                <div>
                    <p class="text-xs sm:text-[13px] font-bold text-[#0F172A]">
                        02 &nbsp;Agenda belum diisi
                    </p>
                    <p class="text-xs text-slate-400 mt-1">
                        6 agenda perlu ditindaklanjuti
                    </p>

                    <button
                        type="button"
                        onclick="openModal('unfilledAgendasModal')"
                        class="w-full mt-3 py-2.5 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs flex items-center justify-center gap-1.5 transition cursor-pointer"
                    >
                        <span>Lihat pemantauan</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Keterangan Bawah Halaman --}}
    <p class="text-[11px] text-slate-400 mt-4 px-1">
        Data contoh prototipe &bull; Diperbarui 09.15 WIB
    </p>

    {{-- ==================== POP-UP MODAL: TUGASKAN GURU PENGGANTI ==================== --}}
    <div
        id="substituteModal"
        onclick="handleBackdropClick(event, 'substituteModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[600px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Tugaskan guru pengganti
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Tetapkan guru pengganti sementara untuk menjaga kelangsungan pembelajaran.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('substituteModal')"
                    aria-label="Tutup modal"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form onsubmit="submitSubstituteTeacher(event)" class="space-y-4 sm:space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas &amp; Jam
                        </label>
                        <input
                            type="text"
                            disabled
                            value="XI IPS 1 (08.30–10.00)"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran
                        </label>
                        <input
                            type="text"
                            disabled
                            value="Bahasa Indonesia"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed"
                        >
                    </div>
                </div>

                <div>
                    <label for="selectSubstituteTeacher" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Pilih guru pengganti <span class="text-slate-700">*</span>
                    </label>
                    <div class="relative">
                        <select
                            id="selectSubstituteTeacher"
                            required
                            class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                        >
                            <option value="Lestari">Lestari (Guru Bahasa Indonesia)</option>
                            <option value="Dedi Kurniawan">Dedi Kurniawan (Guru Bahasa Indonesia)</option>
                            <option value="Sri Wahyuni">Sri Wahyuni (Sosiologi)</option>
                            <option value="Nurul Hidayah">Nurul Hidayah (Guru Bahasa Sunda)</option>
                        </select>
                        <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="inputSubstituteNote" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Catatan instruksi kelas
                    </label>
                    <textarea
                        id="inputSubstituteNote"
                        rows="2"
                        placeholder="Contoh: Lanjutkan materi teks argumentasi halaman 74–78."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition resize-none"
                    ></textarea>
                </div>

                <div class="bg-[#EDF4FC] rounded-xl px-4 py-3.5 flex items-center gap-2.5 text-[#0066FF]">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                    <p class="text-xs font-medium leading-relaxed">
                        Guru pengganti dapat langsung mengisi agenda dan presensi kelas pada jam terpilih.
                    </p>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                    <button
                        type="button"
                        onclick="closeModal('substituteModal')"
                        class="w-full sm:w-40 py-3 px-6 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-60 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: PANTAU SELURUH KELAS ==================== --}}
    <div
        id="monitorClassesModal"
        onclick="handleBackdropClick(event, 'monitorClassesModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[680px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Pemantauan kelas langsung
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Status kehadiran guru dan keterlaksanaan kelas hari ini.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('monitorClassesModal')"
                    aria-label="Tutup modal"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-x-auto border border-slate-100 rounded-xl">
                <table class="w-full min-w-[520px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                            <th class="py-3 px-4">KELAS</th>
                            <th class="py-3 px-4">MAPEL &amp; GURU</th>
                            <th class="py-3 px-4">STATUS</th>
                            <th class="py-3 px-4 text-right">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-800">X IPA 1</td>
                            <td class="py-3.5 px-4 text-slate-600">Matematika &bull; Siti Rahmawati</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>
                            </td>
                            <td class="py-3.5 px-4 text-right text-slate-400">Terpantau</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-800">XI IPS 1</td>
                            <td id="modal-teacher-xi-ips-1" class="py-3.5 px-4 text-slate-600">Bahasa Indonesia &bull; Maya Putri</td>
                            <td id="modal-status-xi-ips-1" class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Sakit tugas</span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <button
                                    type="button"
                                    onclick="closeModal('monitorClassesModal'); openModal('substituteModal');"
                                    class="text-[#0066FF] font-semibold hover:underline cursor-pointer"
                                >
                                    Atur pengganti
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-800">X IPA 2</td>
                            <td class="py-3.5 px-4 text-slate-600">Fisika &bull; Ahmad Fauzi</td>
                            <td id="modal-status-x-ipa-2" class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum konfirmasi</span>
                            </td>
                            <td id="modal-action-x-ipa-2" class="py-3.5 px-4 text-right">
                                <button
                                    type="button"
                                    onclick="confirmTeacherPresence()"
                                    class="text-[#0066FF] font-semibold hover:underline cursor-pointer"
                                >
                                    Konfirmasi hadir
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end mt-6">
                <button
                    type="button"
                    onclick="closeModal('monitorClassesModal')"
                    class="w-full sm:w-40 py-2.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: AGENDA BELUM DIISI ==================== --}}
    <div
        id="unfilledAgendasModal"
        onclick="handleBackdropClick(event, 'unfilledAgendasModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[600px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Agenda belum diisi (6)
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Daftar sesi pembelajaran yang catatan agendanya belum dilengkapi guru.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeModal('unfilledAgendasModal')"
                    aria-label="Tutup modal"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl px-4 text-xs">
                <div class="py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">XI IPS 1 &bull; Kimia</p>
                        <p class="text-slate-400 mt-0.5">Agus Hidayat &bull; 10.15&ndash;11.45</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>
                </div>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">XII IPA 2 &bull; Seni Budaya</p>
                        <p class="text-slate-400 mt-0.5">Dewi Sartika &bull; 08.30&ndash;10.00</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>
                </div>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">XII IPS 3 &bull; Bimbingan Konseling</p>
                        <p class="text-slate-400 mt-0.5">Indah Permata &bull; 08.30&ndash;10.00</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>
                </div>
                <div class="py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">X IPS 4 &bull; Bahasa Indonesia</p>
                        <p class="text-slate-400 mt-0.5">Lestari &bull; 10.15&ndash;11.45</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7]/80 text-[#D97706]">Belum diisi</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 mt-6">
                <button
                    type="button"
                    onclick="closeModal('unfilledAgendasModal')"
                    class="w-full sm:w-36 py-2.5 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>

                <button
                    type="button"
                    onclick="sendAgendaReminder()"
                    class="w-full sm:w-auto py-2.5 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Kirim pengingat ke guru
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: NOTIFIKASI SUKSES ==================== --}}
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
                Tindakan berhasil disimpan
            </h3>

            <p id="successModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Perubahan status pembelajaran hari ini telah diperbarui.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('successModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Kembali ke dashboard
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
        let needsSubstituteCount = 1;
        let unconfirmedCount = 1;

        function handleDashboardDateChange(selectedDate) {
            document.getElementById('todayScheduleDateSubtitle').textContent = selectedDate;
        }

        function updateAttentionBanner() {
            const totalAttention = needsSubstituteCount + unconfirmedCount;
            const titleEl = document.getElementById('attentionBannerTitle');
            const subtitleEl = document.getElementById('attentionBannerSubtitle');

            if (totalAttention === 0) {
                titleEl.textContent = 'Seluruh kelas terpantau kondusif.';
                subtitleEl.textContent = 'Semua guru telah terkonfirmasi dan tidak ada kelas tanpa pengajar.';
            } else {
                titleEl.textContent = `${totalAttention} kelas membutuhkan perhatian Anda.`;
                subtitleEl.textContent = `${unconfirmedCount} guru belum terkonfirmasi • ${needsSubstituteCount} kelas membutuhkan guru pengganti.`;
            }
        }

        function submitSubstituteTeacher(event) {
            event.preventDefault();
            const substituteName = document.getElementById('selectSubstituteTeacher').value;

            document.getElementById('teacher-xi-ips-1').textContent =
                `Maya Putri • Digantikan oleh ${substituteName}`;
            document.getElementById('status-xi-ips-1').innerHTML =
                `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Digantikan</span>`;

            document.getElementById('modal-teacher-xi-ips-1').textContent =
                `Bahasa Indonesia • ${substituteName} (Pengganti)`;
            document.getElementById('modal-status-xi-ips-1').innerHTML =
                `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Digantikan</span>`;

            document.getElementById('priority1Title').textContent = '01  XI IPS 1 sudah ditangani';
            document.getElementById('priority1Subtitle').textContent = `Digantikan oleh ${substituteName}`;
            document.getElementById('statSakitSubtext').textContent = 'Sudah ada pengganti';

            if (needsSubstituteCount > 0) {
                needsSubstituteCount = 0;
                updateAttentionBanner();
            }

            closeModal('substituteModal');
            openSuccessModal(
                'Guru pengganti ditugaskan',
                `${substituteName} telah ditugaskan menggantikan Maya Putri pada kelas XI IPS 1.`
            );
        }

        function confirmTeacherPresence() {
            document.getElementById('status-x-ipa-2').innerHTML =
                `<span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>`;
            document.getElementById('modal-status-x-ipa-2').innerHTML =
                `<span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>`;
            document.getElementById('modal-action-x-ipa-2').innerHTML =
                `<span class="text-slate-400">Terpantau</span>`;

            if (unconfirmedCount > 0) {
                unconfirmedCount = 0;
                document.getElementById('statBelumKonfirmasi').textContent = '0';
                document.getElementById('statBelumKonfirmasiSubtext').textContent = 'Semua terkonfirmasi';
                document.getElementById('statGuruHadir').textContent = '61';
                updateAttentionBanner();
            }

            closeModal('monitorClassesModal');
            openSuccessModal(
                'Kehadiran dikonfirmasi',
                'Status kehadiran Ahmad Fauzi pada kelas X IPA 2 telah diperbarui menjadi Hadir.'
            );
        }

        function sendAgendaReminder() {
            closeModal('unfilledAgendasModal');
            openSuccessModal(
                'Pengingat terkirim',
                'Notifikasi pengisian agenda pembelajaran telah dikirimkan kepada 6 guru terkait.'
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

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('substituteModal');
                closeModal('monitorClassesModal');
                closeModal('unfilledAgendasModal');
                closeModal('successModal');
            }
        });
    </script>
@endsection