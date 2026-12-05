@extends('super_admin.layouts.app')

@section('title', 'Tahun Ajaran & Semester')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Tahun ajaran &amp; semester
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Tetapkan periode akademik yang digunakan pada seluruh modul.
            </p>
        </div>
    </div>

    {{-- ==================== KONTEN UTAMA (2 KOLOM) ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6 items-start">

        {{-- ==================== KARTU KIRI: PERIODE AKADEMIK AKTIF ==================== --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">
            <div class="mb-6">
                <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight">
                    Periode akademik aktif
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Lengkapi informasi bertanda <span class="text-slate-600">*</span>
                </p>
            </div>

            <form id="academicPeriodForm" onsubmit="saveAcademicPeriod(event)" class="space-y-5">
                {{-- Tahun Ajaran --}}
                <div>
                    <label for="inputTahunAjaran" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Tahun ajaran <span class="text-slate-700">*</span>
                    </label>
                    <input
                        id="inputTahunAjaran"
                        type="text"
                        required
                        value="2026/2027"
                        placeholder="Contoh: 2026/2027"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-600 placeholder:text-slate-400 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none transition"
                    >
                </div>

                {{-- Baris Semester Aktif & Status Periode --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Semester Aktif --}}
                    <div>
                        <label for="inputSemesterAktif" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Semester aktif <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="inputSemesterAktif"
                                required
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-600 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Ganjil" selected>Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Status Periode --}}
                    <div>
                        <label for="inputStatusPeriode" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Status periode
                        </label>
                        <div class="relative">
                            <select
                                id="inputStatusPeriode"
                                class="w-full appearance-none px-4 py-3 pr-10 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-600 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                            >
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                            <svg class="w-3 h-3 text-slate-500 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Baris Tanggal Mulai & Tanggal Selesai --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Tanggal Mulai --}}
                    <div>
                        <label for="inputTanggalMulai" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal mulai <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputTanggalMulai"
                            type="date"
                            required
                            value="2026-07-13"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-600 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                        >
                    </div>

                    {{-- Tanggal Selesai --}}
                    <div>
                        <label for="inputTanggalSelesai" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal selesai <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="inputTanggalSelesai"
                            type="date"
                            required
                            value="2026-12-18"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200/90 bg-white text-xs sm:text-sm text-slate-600 focus:border-[#0066FF] focus:ring-3 focus:ring-[#0066FF]/10 focus:outline-none cursor-pointer transition"
                        >
                    </div>
                </div>

                {{-- Kotak Informasi Biru Muda --}}
                <div class="bg-[#EDF4FC] rounded-xl px-4 py-4">
                    <p class="text-xs font-bold text-[#0066FF]">
                        Perubahan berlaku pada seluruh modul
                    </p>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Pastikan jadwal dan data kelas sesuai dengan semester terpilih.
                    </p>
                </div>

                {{-- Tombol Simpan Pengaturan --}}
                <div class="flex justify-end pt-3">
                    <button
                        type="submit"
                        class="w-full sm:w-auto sm:min-w-[200px] py-3 px-7 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Simpan pengaturan
                    </button>
                </div>
            </form>
        </div>

        {{-- ==================== KARTU KANAN: RINGKASAN ==================== --}}
        <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">
            <h2 class="font-heading text-base sm:text-lg font-extrabold text-[#0F172A] tracking-tight mb-6">
                Ringkasan
            </h2>

            <div class="space-y-6">
                {{-- Periode Aktif Saat Ini --}}
                <div>
                    <h3 class="text-xs font-bold text-[#0F172A]">
                        Periode aktif saat ini
                    </h3>
                    <p id="summaryActivePeriod" class="text-xs text-slate-500 mt-1.5">
                        2026/2027 - Semester Ganjil
                    </p>
                </div>

                {{-- Cakupan Pengaturan --}}
                <div>
                    <h3 class="text-xs font-bold text-[#0F172A]">
                        Cakupan pengaturan
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Agenda, jadwal, presensi, dan laporan menggunakan periode aktif ini.
                    </p>
                </div>

                {{-- Riwayat Periode --}}
                <div>
                    <h3 class="text-xs font-bold text-[#0F172A]">
                        Riwayat periode
                    </h3>
                    <ul id="periodHistoryList" class="text-xs text-slate-500 mt-1.5 space-y-1">
                        <li>2025/2026 - Genap</li>
                        <li>2025/2026 - Ganjil</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: PERIODE DIPERBARUI (SUKSES) ==================== --}}
    <div
        id="periodSuccessModal"
        onclick="handleBackdropClick(event, 'periodSuccessModal')"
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
                    onclick="closeModal('periodSuccessModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Periode diperbarui
            </h3>

            <p id="periodSuccessMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Tahun ajaran 2026/2027 - Semester Ganjil menjadi periode aktif pada seluruh modul.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('periodSuccessModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Kembali ke pengaturan
                </button>

                <button
                    type="button"
                    onclick="closeModal('periodSuccessModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== POP-UP MODAL: VALIDASI GAGAL ==================== --}}
    <div
        id="periodErrorModal"
        onclick="handleBackdropClick(event, 'periodErrorModal')"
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
                    onclick="closeModal('periodErrorModal')"
                    aria-label="Tutup peringatan"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Pengaturan tidak valid
            </h3>

            <p id="periodErrorMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Tanggal mulai tidak boleh lebih akhir daripada tanggal selesai. Periksa kembali rentang tanggal periode akademik.
            </p>

            <div class="mt-9">
                <button
                    type="button"
                    onclick="closeModal('periodErrorModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Perbaiki pengaturan
                </button>

                <button
                    type="button"
                    onclick="closeModal('periodErrorModal')"
                    class="w-full mt-3.5 py-2 text-center text-xs sm:text-[13px] font-medium text-slate-500 hover:text-slate-800 transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    <script>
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

        function saveAcademicPeriod(event) {
            event.preventDefault();

            const tahunAjaran = document.getElementById('inputTahunAjaran').value.trim();
            const semesterAktif = document.getElementById('inputSemesterAktif').value;
            const statusPeriode = document.getElementById('inputStatusPeriode').value;
            const tanggalMulai = document.getElementById('inputTanggalMulai').value;
            const tanggalSelesai = document.getElementById('inputTanggalSelesai').value;

            if (!tahunAjaran) {
                document.getElementById('periodErrorMessage').textContent =
                    'Tahun ajaran wajib diisi terlebih dahulu sebelum menyimpan pengaturan.';
                openModal('periodErrorModal');
                return;
            }

            if (tanggalMulai && tanggalSelesai && tanggalMulai > tanggalSelesai) {
                document.getElementById('periodErrorMessage').textContent =
                    'Tanggal mulai tidak boleh lebih akhir daripada tanggal selesai. Periksa kembali rentang tanggal periode akademik.';
                openModal('periodErrorModal');
                return;
            }

            const newPeriodLabel = `${tahunAjaran} - Semester ${semesterAktif}`;
            const summaryEl = document.getElementById('summaryActivePeriod');
            const previousPeriodLabel = summaryEl.textContent.trim();

            // Jika periode berubah, simpan periode sebelumnya ke daftar riwayat
            if (previousPeriodLabel && previousPeriodLabel !== newPeriodLabel) {
                const historyList = document.getElementById('periodHistoryList');
                const formattedPrev = previousPeriodLabel.replace('Semester ', '');
                const exists = Array.from(historyList.children).some(
                    li => li.textContent.trim() === formattedPrev
                );

                if (!exists) {
                    const li = document.createElement('li');
                    li.textContent = formattedPrev;
                    historyList.prepend(li);
                }
            }

            summaryEl.textContent = statusPeriode === 'Aktif'
                ? newPeriodLabel
                : `${newPeriodLabel} (Nonaktif)`;

            document.getElementById('periodSuccessMessage').textContent = statusPeriode === 'Aktif'
                ? `Tahun ajaran ${tahunAjaran} - Semester ${semesterAktif} menjadi periode aktif pada seluruh modul.`
                : `Pengaturan tahun ajaran ${tahunAjaran} - Semester ${semesterAktif} telah disimpan dengan status Nonaktif.`;

            openModal('periodSuccessModal');
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('periodSuccessModal');
                closeModal('periodErrorModal');
            }
        });
    </script>
@endsection