@extends('guru_pengajar.layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
    {{-- ==================== HEADER DASHBOARD GURU ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Dashboard Guru
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Selamat pagi, Ibu Siti Rahmawati. Semangat mengajar hari ini!
            </p>
        </div>

        {{-- Tombol Pemilih Tanggal --}}
        <div class="relative self-start">
            <button
                type="button"
                onclick="openGuruDatePicker()"
                class="inline-flex items-center gap-2 bg-white border border-slate-200/80 hover:border-[#0066FF] rounded-full px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition cursor-pointer"
            >
                <span id="guruHeaderDateText">Selasa, 24 November 2026</span>
                <svg class="w-3 h-3 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 10l5 5 5-5z"/>
                </svg>
            </button>
            <input
                id="guruHeaderDateInput"
                type="date"
                value="2026-11-24"
                onchange="syncGuruHeaderDate()"
                class="sr-only"
            >
        </div>
    </div>

    {{-- ==================== BANNER BIRU PERINGATAN AGENDA ==================== --}}
    <div
        id="pendingAgendaBanner"
        class="bg-[#0066FF] rounded-2xl px-6 py-5 sm:px-7 sm:py-6 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs transition"
    >
        <div>
            <h2 id="bannerHeadline" class="font-heading text-lg sm:text-[20px] font-extrabold text-white tracking-tight">
                Ada 2 agenda yang perlu dilengkapi.
            </h2>
            <p id="bannerSubtext" class="text-xs sm:text-[13px] text-blue-100 mt-1">
                Matematika &middot; X IPA 1 dan XI IPA 2 &middot; Lengkapi agenda pembelajaran Anda.
            </p>
        </div>

        <button
            type="button"
            onclick="openFillAgendaModal()"
            class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 bg-white hover:bg-blue-50 active:scale-[0.99] text-[#0066FF] font-bold text-xs sm:text-[13px] px-5 py-3 rounded-xl shadow-2xs transition cursor-pointer shrink-0"
        >
            <span>Isi agenda sekarang</span>
            <span>&rarr;</span>
        </button>
    </div>

    {{-- ==================== 4 KARTU RINGKASAN ==================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Kartu 1: Kelas diajar --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Kelas diajar</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">4</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">Semester ini</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        {{-- Kartu 2: Jadwal hari ini --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Jadwal hari ini</p>
                <p class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">3</p>
                <p class="text-[11px] font-semibold text-[#10B981] mt-2.5">6 jam pelajaran</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>

        {{-- Kartu 3: Agenda belum diisi --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Agenda belum diisi</p>
                <p id="statAgendaBelumDiisi" class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">2</p>
                <p id="statAgendaSub" class="text-[11px] font-semibold text-[#10B981] mt-2.5">Perlu ditindaklanjuti</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#0066FF] shrink-0"></span>
        </div>

        {{-- Kartu 4: Menunggu konfirmasi --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Menunggu konfirmasi</p>
                <p id="statMenungguKonfirmasi" class="font-heading text-[26px] font-extrabold text-slate-900 mt-1.5 leading-none">1</p>
                <p id="statKonfirmasiSub" class="text-[11px] font-semibold text-[#10B981] mt-2.5">Dibuat ketua kelas</p>
            </div>
            <span class="w-1 h-6 rounded-full bg-[#06B6D4] shrink-0"></span>
        </div>
    </div>

    {{-- ==================== KONTEN UTAMA 2 KOLOM ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- Kolom Kiri (8 Kolom): Jadwal hari ini --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                        Jadwal hari ini
                    </h2>
                    <p id="scheduleCardDateSub" class="text-xs text-slate-400 mt-0.5">
                        Selasa, 24 November 2026
                    </p>
                </div>

                <a
                    href="{{ url('/guru_pengajar/jadwal_hari_ini') }}"
                    class="self-start sm:self-auto inline-flex items-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs px-4 py-2 rounded-xl transition"
                >
                    <span>Lihat semua</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[540px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                            <th class="py-3 px-4 rounded-l-xl">WAKTU</th>
                            <th class="py-3 px-4">MATA PELAJARAN / KELAS</th>
                            <th class="py-3 px-4 text-center rounded-r-xl">STATUS</th>
                        </tr>
                    </thead>
                    <tbody id="guruTodayScheduleBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan (4 Kolom): Perlu ditindaklanjuti --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-6">
            <div class="mb-5">
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                    Perlu ditindaklanjuti
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Prioritas pencatatan hari ini
                </p>
            </div>

            <div class="space-y-6">
                {{-- Prioritas 01 --}}
                <div id="followUpItem01">
                    <p class="text-xs sm:text-[13px] font-bold text-slate-900">
                        01 Agenda dari ketua kelas
                    </p>
                    <p id="followUp01Desc" class="text-xs text-slate-400 mt-1">
                        Andi mengisi agenda Matematika.
                    </p>
                    <button
                        id="btnTinjauAgenda"
                        type="button"
                        onclick="openReviewCaptainModal()"
                        class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-2.5 px-4 rounded-xl transition cursor-pointer"
                    >
                        <span>Tinjau agenda</span>
                        <span>&rarr;</span>
                    </button>
                </div>

                {{-- Prioritas 02 --}}
                <div>
                    <p class="text-xs sm:text-[13px] font-bold text-slate-900">
                        02 Catat presensi siswa
                    </p>
                    <p class="text-xs text-slate-400 mt-1">
                        X IPA 1 &middot; 36 siswa &middot; Jam ke-1&ndash;2
                    </p>
                    <a
                        href="{{ url('/guru_pengajar/presensi_siswa') }}"
                        class="w-full mt-3 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs py-2.5 px-4 rounded-xl transition"
                    >
                        <span>Buka presensi</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Prototype --}}
    <p class="text-[11px] text-slate-400 mt-5">
        Data contoh prototype &middot; Diperbarui 09.15 WIB
    </p>

    {{-- ==================== MODAL 1: ISI AGENDA PEMBELAJARAN ==================== --}}
    <div
        id="fillAgendaModal"
        onclick="handleBackdropClick(event, 'fillAgendaModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[600px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight mb-1">
                Isi agenda pembelajaran
            </h2>
            <p class="text-xs text-slate-400 mb-6">
                Lengkapi materi dan catatan kegiatan belajar mengajar hari ini.
            </p>

            <form onsubmit="submitTeacherAgenda(event)" class="space-y-4">
                <div>
                    <label for="agendaSelectSchedule" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Pilih jadwal kelas <span class="text-slate-700">*</span>
                    </label>
                    <div class="relative">
                        <select
                            id="agendaSelectSchedule"
                            required
                            class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 focus:border-[#0066FF] focus:outline-none cursor-pointer"
                        >
                            <option value="2">08.30–10.00 &middot; Matematika - XI IPA 2 (Jam ke-3–4)</option>
                            <option value="3">10.15–11.45 &middot; Matematika - XII IPA 1 (Jam ke-5–6)</option>
                            <option value="1">07.00–08.30 &middot; Matematika - X IPA 1 (Jam ke-1–2)</option>
                        </select>
                        <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M7 10l5 5 5-5z"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <label for="agendaTopicInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Topik / Materi pembelajaran <span class="text-slate-700">*</span>
                    </label>
                    <input
                        id="agendaTopicInput"
                        type="text"
                        required
                        placeholder="Contoh: Matriks dan Determinan Ordo 2x2"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="agendaNotesInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Catatan kegiatan kelas
                    </label>
                    <textarea
                        id="agendaNotesInput"
                        rows="3"
                        placeholder="Tuliskan ringkasan aktivitas siswa atau tugas yang diberikan..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:border-[#0066FF] focus:outline-none"
                    ></textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pt-3">
                    <button
                        type="button"
                        onclick="closeModal('fillAgendaModal')"
                        class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-56 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan agenda
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ==================== MODAL 2: TINJAU AGENDA KETUA KELAS ==================== --}}
    <div
        id="reviewCaptainModal"
        onclick="handleBackdropClick(event, 'reviewCaptainModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[560px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Tinjau agenda dari ketua kelas
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Dikirim oleh Andi Pratama (Ketua Kelas X IPA 1)
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">
                    Menunggu konfirmasi
                </span>
            </div>

            <div class="space-y-3 text-xs sm:text-sm mb-6">
                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Mata Pelajaran &amp; Waktu</p>
                    <p class="font-bold text-slate-800 mt-1">Matematika &middot; X IPA 1 (07.00&ndash;08.30 &middot; Jam ke-1&ndash;2)</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Materi yang Dicatat Ketua Kelas</p>
                    <p class="font-medium text-slate-700 mt-1">Sistem Persamaan Linear Tiga Variabel (SPLTV) dan latihan soal halaman 42.</p>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-3.5">
                    <p class="text-[11px] font-semibold text-slate-400">Status Kehadiran Guru</p>
                    <p class="font-bold text-[#10B981] mt-1">Hadir tepat waktu di Ruang 101</p>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button
                    type="button"
                    onclick="closeModal('reviewCaptainModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>

                <button
                    type="button"
                    onclick="confirmCaptainAgenda()"
                    class="w-full sm:w-56 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Konfirmasi &amp; setujui
                </button>
            </div>
        </div>
    </div>

    <script>
        const hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanIndo = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const todaySchedules = [
            {
                id: 1,
                waktu: '07.00–08.30',
                judul: 'Matematika - X IPA 1',
                sub: 'Ruang 101 · Jam ke-1–2',
                status: 'Hadir'
            },
            {
                id: 2,
                waktu: '08.30–10.00',
                judul: 'Matematika - XI IPA 2',
                sub: 'Ruang 202 · Jam ke-3–4',
                status: 'Belum diisi'
            },
            {
                id: 3,
                waktu: '10.15–11.45',
                judul: 'Matematika - XII IPA 1',
                sub: 'Ruang 301 · Jam ke-5–6',
                status: 'Belum diisi'
            }
        ];

        let pendingConfirmCount = 1;

        function openGuruDatePicker() {
            const input = document.getElementById('guruHeaderDateInput');
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncGuruHeaderDate() {
            const val = document.getElementById('guruHeaderDateInput').value;
            if (!val) return;
            const dateObj = new Date(val + 'T00:00:00');
            const dayName = hariIndo[dateObj.getDay()];
            const dayNum = dateObj.getDate();
            const monthName = bulanIndo[dateObj.getMonth()];
            const year = dateObj.getFullYear();

            const formatted = `${dayName}, ${dayNum} ${monthName} ${year}`;
            document.getElementById('guruHeaderDateText').textContent = formatted;
            document.getElementById('scheduleCardDateSub').textContent = formatted;
        }

        function getTodayStatusBadge(status) {
            if (status === 'Hadir') {
                return `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]">Hadir</span>`;
            }
            return `<span class="inline-flex items-center justify-center min-w-[82px] px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]">Belum diisi</span>`;
        }

        function renderGuruTodaySchedules() {
            const tbody = document.getElementById('guruTodayScheduleBody');
            tbody.innerHTML = todaySchedules.map(item => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap align-top">
                        ${item.waktu}
                    </td>
                    <td class="py-4 px-4 align-top">
                        <p class="font-bold text-slate-800">${item.judul}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">${item.sub}</p>
                    </td>
                    <td class="py-4 px-4 text-center whitespace-nowrap align-top">
                        ${getTodayStatusBadge(item.status)}
                    </td>
                </tr>
            `).join('');

            const unfilledCount = todaySchedules.filter(s => s.status === 'Belum diisi').length;
            document.getElementById('statAgendaBelumDiisi').textContent = unfilledCount;

            if (unfilledCount === 0) {
                document.getElementById('statAgendaSub').textContent = 'Semua agenda terisi';
                document.getElementById('bannerHeadline').textContent = 'Semua agenda hari ini telah dilengkapi.';
                document.getElementById('bannerSubtext').textContent = 'Terima kasih, seluruh catatan pembelajaran sudah tersimpan.';
            } else {
                document.getElementById('statAgendaSub').textContent = 'Perlu ditindaklanjuti';
                document.getElementById('bannerHeadline').textContent = `Ada ${unfilledCount} agenda yang perlu dilengkapi.`;
            }
        }

        function openFillAgendaModal() {
            const firstUnfilled = todaySchedules.find(s => s.status === 'Belum diisi');
            if (firstUnfilled) {
                document.getElementById('agendaSelectSchedule').value = String(firstUnfilled.id);
            }
            document.getElementById('agendaTopicInput').value = '';
            document.getElementById('agendaNotesInput').value = '';
            openModal('fillAgendaModal');
        }

        function submitTeacherAgenda(event) {
            event.preventDefault();
            const scheduleId = Number(document.getElementById('agendaSelectSchedule').value);
            const target = todaySchedules.find(s => s.id === scheduleId);
            if (target) {
                target.status = 'Hadir';
            }
            closeModal('fillAgendaModal');
            renderGuruTodaySchedules();
        }

        function openReviewCaptainModal() {
            openModal('reviewCaptainModal');
        }

        function confirmCaptainAgenda() {
            pendingConfirmCount = 0;
            document.getElementById('statMenungguKonfirmasi').textContent = pendingConfirmCount;
            document.getElementById('statKonfirmasiSub').textContent = 'Sudah dikonfirmasi';
            document.getElementById('followUp01Desc').textContent = 'Agenda Matematika dari Andi telah disetujui.';

            const btn = document.getElementById('btnTinjauAgenda');
            btn.innerHTML = '<span>Sudah dikonfirmasi</span>';
            btn.classList.remove('bg-[#EDF4FC]', 'text-[#0066FF]', 'hover:bg-blue-100/80');
            btn.classList.add('bg-[#ECFDF5]', 'text-[#10B981]');
            btn.disabled = true;

            closeModal('reviewCaptainModal');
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
                closeModal('fillAgendaModal');
                closeModal('reviewCaptainModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderGuruTodaySchedules();
        });
    </script>
@endsection