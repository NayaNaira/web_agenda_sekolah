@extends('guru_pengajar.layouts.app')

@section('title', 'Agenda Mengajar')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Isi agenda mengajar
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Catat pembelajaran berdasarkan jadwal dan kegiatan yang berlangsung.
        </p>
    </div>

    {{-- ==================== LAYOUT 2 KOLOM ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- ==================== KOLOM KIRI (8 KOLOM): DETAIL PEMBELAJARAN ==================== --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">
            {{-- Header Kartu Kiri --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-6">
                <div>
                    <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                        Detail pembelajaran
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Lengkapi informasi bertanda <span class="text-slate-600 font-semibold">*</span>
                    </p>
                </div>

                <span id="teacherAttendanceStatusLabel" class="text-xs font-medium text-slate-400">
                    Guru Hadir Sesuai Jadwal
                </span>
            </div>

            <form id="teachingAgendaForm" onsubmit="handleSaveAndNextPresensi(event)" class="space-y-5">
                {{-- Baris 1: Tanggal & Kelas / Jam Pelajaran --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Tanggal * --}}
                    <div>
                        <label for="agendaDateInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Tanggal <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <button
                                type="button"
                                onclick="openAgendaDatePicker()"
                                class="w-full text-left bg-white hover:bg-slate-50/70 border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                            >
                                <span id="agendaDateDisplay">{{ $tglPendek }}</span>
                            </button>
                            <input
                                id="agendaDateInput"
                                type="date"
                                value="{{ $tanggal }}"
                                required
                                onchange="location.href='?tanggal='+this.value"
                                class="sr-only"
                            >
                            <svg class="w-3 h-3 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Kelas / jam pelajaran * --}}
                    <div>
                        <label for="agendaClassSlotSelect" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Kelas / jam pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <div class="relative">
                            <select
                                id="agendaClassSlotSelect"
                                onchange="pilihJadwal()"
                                class="w-full appearance-none bg-white hover:bg-slate-50/70 border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 pr-10 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none cursor-pointer transition"
                            >@php $pilih = $opsiJadwal->firstWhere('id', $jadwalDipilih) ?? $opsiJadwal->firstWhere('hari', $hariTanggal); @endphp
@forelse ($opsiJadwal as $o)<option value="{{ $o['id'] }}" data-hari="{{ $o['hari'] }}" data-mapel="{{ $o['mapel'] }}" @selected($pilih && $pilih['id'] === $o['id'])>{{ $o['kelas'] }}/ Jam ke-{{ $o['jam'] }}</option>@empty<option value="">Belum ada jadwal aktif</option>@endforelse</select>
                            <svg class="w-3 h-3 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M7 10l5 5 5-5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Baris 2: Mata Pelajaran & Guru Pengajar --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    {{-- Mata pelajaran * --}}
                    <div>
                        <label for="agendaSubjectInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Mata pelajaran <span class="text-slate-700">*</span>
                        </label>
                        <input
                            id="agendaSubjectInput"
                            type="text"
                            value="{{ $pilih["mapel"] ?? "" }}"
                            required
                            class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none transition"
                        >
                    </div>

                    {{-- Guru pengajar --}}
                    <div>
                        <label for="agendaTeacherInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                            Guru pengajar
                        </label>
                        <input
                            id="agendaTeacherInput"
                            type="text"
                            value="{{ $guru->nama_guru }}"
                            oninput="syncTeacherSummary()"
                            class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 font-medium focus:outline-none transition"
                        >
                    </div>
                </div>

                {{-- Baris 3: Materi Pembelajaran * --}}
                <div>
                    <label for="agendaTopicInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Materi pembelajaran <span class="text-slate-700">*</span>
                    </label>
                    <input
                        id="agendaTopicInput"
                        type="text"
                        value=""
                        placeholder="Tuliskan materi pembelajaran yang diajarkan..."
                        required
                        class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-600 placeholder:text-slate-400 focus:outline-none transition"
                    >
                </div>

                {{-- Baris 4: Kehadiran Dan Jam Mengajar --}}
                <div>
                    <p class="text-xs font-bold text-[#0F172A] mb-2">
                        Kehadiran Dan Jam Mengajar
                    </p>

                    <div class="border border-dashed border-slate-200 rounded-2xl p-3.5 sm:p-4 flex flex-col xl:flex-row items-stretch xl:items-center gap-3">
                        {{-- Kotak Checkbox Kehadiran Guru --}}
                        <label class="flex items-center gap-3 bg-white border border-slate-200/80 hover:border-[#0066FF]/50 rounded-xl px-4 py-3 cursor-pointer transition select-none">
                            <input
                                id="teacherPresentCheckbox"
                                type="checkbox"
                                checked
                                onchange="syncAttendanceCheckbox()"
                                class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                            >
                            <span class="text-xs font-semibold text-slate-700">
                                Guru Hadir Mengajar Sesuai Dengan Jadwal
                            </span>
                        </label>

                        {{-- Kotak Pilihan Jam Mengajar --}}
                        <div class="flex flex-wrap items-center justify-between sm:justify-start gap-4 bg-white border border-slate-200/80 rounded-xl px-4 py-3 flex-1">
                            @foreach ([1, 2, 3, 4] as $hour)
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        name="teaching_hours"
                                        value="{{ $hour }}"
                                        {{ $hour === 2 ? 'checked' : '' }}
                                        onchange="selectSingleHourCheckbox(this)"
                                        class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                                    >
                                    <span>{{ $hour }} jam</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Baris 5: Unggah Foto atau Materi --}}
                <div>
                    <input
                        id="agendaAttachmentInput"
                        type="file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        onchange="handleAttachmentUpload(event)"
                        class="hidden"
                    >

                    <div
                        id="uploadDropzone"
                        onclick="document.getElementById('agendaAttachmentInput').click()"
                        class="bg-[#F8FAFC] hover:bg-[#EDF4FC]/60 border border-dashed border-slate-200 hover:border-[#0066FF]/50 rounded-2xl py-6 px-4 text-center cursor-pointer transition"
                    >
                        <div id="uploadPlaceholder" class="inline-flex flex-wrap items-center justify-center gap-1.5 text-xs font-semibold text-[#0066FF]">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" y1="19" x2="12" y2="5"/>
                                <polyline points="5 12 12 5 19 12"/>
                            </svg>
                            <span>Unggah foto atau materi &middot; JPG, PNG, PDF &middot; Maks. 10 MB</span>
                        </div>

                        <div id="uploadSelectedPreview" class="hidden items-center justify-center gap-3 text-xs">
                            <span class="inline-flex items-center gap-1.5 font-bold text-[#0066FF] bg-white px-3.5 py-1.5 rounded-lg border border-blue-100">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                                <span id="uploadedFileName">materi.pdf</span>
                            </span>
                            <button
                                type="button"
                                onclick="removeUploadedAttachment(event)"
                                class="text-slate-400 hover:text-red-500 font-semibold underline cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Baris 6: Tombol Aksi Bawah --}}
                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-2">
                    <button
                        type="button"
                        onclick="handleSaveDraft()"
                        class="w-full sm:w-auto inline-flex items-center justify-center bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl transition cursor-pointer"
                    >
                        Simpan draf
                    </button>

                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl shadow-xs transition cursor-pointer"
                    >
                        Simpan &amp; lanjut presensi
                    </button>
                </div>
            </form>
        </div>

        {{-- ==================== KOLOM KANAN (4 KOLOM): RINGKASAN ==================== --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">
            <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight mb-5">
                Ringkasan
            </h2>

            <div class="space-y-4 text-xs sm:text-[13px]">
                <div>
                    <p id="summaryClassTitle" class="font-bold text-slate-900">
                        Kelas X IPA 1
                    </p>
                    <p id="summaryClassMeta" class="text-xs text-slate-400 mt-1">
                        36 siswa &middot; Ruang 101
                    </p>
                </div>

                <div>
                    <p id="summaryDateTitle" class="font-bold text-slate-900">
                        {{ $hariIni }}
                    </p>
                    <p id="summaryTimeMeta" class="text-xs text-slate-400 mt-1">
                        07.00&ndash;08.30 WIB &middot; 2 jam pelajaran
                    </p>
                </div>

                <div>
                    <p class="font-bold text-slate-900">
                        Pencatat agenda
                    </p>
                    <p id="summaryTeacherMeta" class="text-xs text-slate-400 mt-1">
                        {{ $guru->nama_guru }} &middot; Guru Pengajar
                    </p>
                </div>
            </div>

            {{-- Kotak Biru Muda: Alur agenda --}}
            <div class="bg-[#EDF4FC] rounded-xl p-4 mt-6">
                <p class="text-xs font-bold text-[#0066FF]">
                    Alur agenda
                </p>
                <ol class="text-xs text-[#0066FF]/90 space-y-1.5 mt-2">
                    <li>1. Lengkapi catatan pembelajaran</li>
                    <li>2. Catat presensi siswa</li>
                    <li>3. Bubuhkan tanda tangan digital</li>
                </ol>
            </div>

            {{-- Tombol Lihat Agenda Terkait --}}
            <button
                type="button"
                onclick="openRelatedAgendaModal()"
                class="w-full mt-6 inline-flex items-center justify-center gap-1.5 bg-[#EDF4FC] hover:bg-blue-100/80 active:scale-[0.99] text-[#0066FF] font-semibold text-xs py-3 px-4 rounded-xl transition cursor-pointer"
            >
                <span>Lihat agenda terkait</span>
                <span>&rarr;</span>
            </button>
        </div>
    </div>

    {{-- ==================== MODAL 1: NOTIFIKASI SIMPAN AGENDA / DRAF ==================== --}}
    <div
        id="agendaNotifyModal"
        onclick="handleBackdropClick(event, 'agendaNotifyModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-3xl max-w-[420px] w-full p-7 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between">
                <div id="notifyIconBadge" class="w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>

                <button
                    type="button"
                    onclick="closeModal('agendaNotifyModal')"
                    aria-label="Tutup notifikasi"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 id="notifyModalTitle" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Agenda berhasil disimpan
            </h3>

            <p id="notifyModalMessage" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Catatan pembelajaran telah tersimpan. Anda dapat melanjutkan ke pencatatan presensi siswa.
            </p>

            <div id="notifyModalActions" class="mt-8 flex flex-col sm:flex-row gap-2.5">
                <button
                    type="button"
                    onclick="closeModal('agendaNotifyModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL 2: LIHAT AGENDA TERKAIT ==================== --}}
    <div
        id="relatedAgendaModal"
        onclick="handleBackdropClick(event, 'relatedAgendaModal')"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-2xs p-4 overflow-y-auto"
    >
        <div class="bg-white rounded-2xl max-w-[580px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <h2 class="font-heading text-lg sm:text-xl font-extrabold text-[#0F172A] tracking-tight">
                        Agenda pembelajaran terkait
                    </h2>
                    <p id="relatedAgendaSub" class="text-xs text-slate-400 mt-1">
                        Riwayat pertemuan sebelumnya di Kelas X IPA 1
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#EDF4FC] text-[#0066FF]">
                    Matematika
                </span>
            </div>

            <div class="space-y-3 text-xs sm:text-sm mb-6">
                <div class="bg-[#F8FAFC] rounded-xl p-4 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">Pertemuan 11 &middot; 17 November 2026</p>
                        <p class="text-xs text-slate-500 mt-1">Materi: Konsep Dasar Sistem Persamaan Linear Dua Variabel (Metode Grafik)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981] shrink-0">Selesai</span>
                </div>

                <div class="bg-[#F8FAFC] rounded-xl p-4 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-800">Pertemuan 10 &middot; 10 November 2026</p>
                        <p class="text-xs text-slate-500 mt-1">Materi: Pertidaksamaan Linear Dua Variabel dan Daerah Penyelesaian</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981] shrink-0">Selesai</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3">
                <button
                    type="button"
                    onclick="closeModal('relatedAgendaModal')"
                    class="w-full sm:w-40 py-3 px-5 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Tutup
                </button>

                <a
                    href="{{ route('guru.riwayat') }}"
                    class="w-full sm:w-56 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm text-center shadow-xs transition"
                >
                    Buka riwayat agenda &rarr;
                </a>
            </div>
        </div>
    </div>

    <script>
        const hariIndoList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanIndoList = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const classSlotMap = @json((object) $slots->all());

        let selectedHoursCount = 2;

        function openAgendaDatePicker() {
            const input = document.getElementById('agendaDateInput');
            if (typeof input.showPicker === 'function') {
                input.showPicker();
            } else {
                input.focus();
                input.click();
            }
        }

        function syncAgendaDateSummary() {
            const iso = document.getElementById('agendaDateInput').value;
            if (!iso) return;

            const d = new Date(iso + 'T00:00:00');
            const dayName = hariIndoList[d.getDay()];
            const dayNum = d.getDate();
            const monthName = bulanIndoList[d.getMonth()];
            const year = d.getFullYear();

            document.getElementById('agendaDateDisplay').textContent = `${dayNum} ${monthName} ${year}`;
            document.getElementById('summaryDateTitle').textContent = `${dayName}, ${dayNum} ${monthName} ${year}`;
        }

        function syncAgendaClassSummary() {
            const key = document.getElementById('agendaClassSlotSelect').value;
            const info = classSlotMap[key] || { kelas: '-', meta: '-', waktu: '-' };

            document.getElementById('summaryClassTitle').textContent = info.kelas;
            document.getElementById('summaryClassMeta').textContent = info.meta;
            document.getElementById('summaryTimeMeta').textContent = `${info.waktu} \u00B7 ${selectedHoursCount} jam pelajaran`;
            document.getElementById('relatedAgendaSub').textContent = `Riwayat pertemuan sebelumnya di ${info.kelas}`;
        }

        function syncTeacherSummary() {
            const teacher = document.getElementById('agendaTeacherInput').value.trim() || '{{ $guru->nama_guru }}';
            document.getElementById('summaryTeacherMeta').textContent = `${teacher} \u00B7 Guru Pengajar`;
        }

        function syncAttendanceCheckbox() {
            const checked = document.getElementById('teacherPresentCheckbox').checked;
            const label = document.getElementById('teacherAttendanceStatusLabel');
            if (checked) {
                label.textContent = 'Guru Hadir Sesuai Jadwal';
                label.classList.remove('text-amber-600');
                label.classList.add('text-slate-400');
            } else {
                label.textContent = 'Kehadiran Belum Dicentang';
                label.classList.remove('text-slate-400');
                label.classList.add('text-amber-600');
            }
        }

        function selectSingleHourCheckbox(el) {
            const boxes = document.querySelectorAll('input[name="teaching_hours"]');
            boxes.forEach(box => {
                if (box !== el) box.checked = false;
            });

            if (!el.checked) {
                el.checked = true;
            }

            selectedHoursCount = Number(el.value);
            syncAgendaClassSummary();
        }

        function handleAttachmentUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const maxSizeBytes = 10 * 1024 * 1024;
            if (file.size > maxSizeBytes) {
                event.target.value = '';
                showNotificationModal({
                    type: 'warning',
                    title: 'Ukuran file terlalu besar',
                    message: 'Maksimal ukuran file lampiran foto atau materi adalah 10 MB.',
                    showNextPresensi: false
                });
                return;
            }

            document.getElementById('uploadedFileName').textContent = file.name;
            document.getElementById('uploadPlaceholder').classList.add('hidden');
            document.getElementById('uploadSelectedPreview').classList.remove('hidden');
            document.getElementById('uploadSelectedPreview').classList.add('inline-flex');
        }

        function removeUploadedAttachment(event) {
            event.stopPropagation();
            document.getElementById('agendaAttachmentInput').value = '';
            document.getElementById('uploadSelectedPreview').classList.add('hidden');
            document.getElementById('uploadSelectedPreview').classList.remove('inline-flex');
            document.getElementById('uploadPlaceholder').classList.remove('hidden');
        }

        function showDraftSavedModal() {
            const classTitle = document.getElementById('summaryClassTitle').textContent;
            const topic = document.getElementById('agendaTopicInput').value.trim() || 'Materi belum diisi';

            showNotificationModal({
                type: 'draft',
                title: 'Draf agenda tersimpan',
                message: `Draf agenda untuk ${classTitle} ("${topic}") telah disimpan dan dapat dilanjutkan kembali.`,
                showNextPresensi: false
            });
        }

        function showAgendaSavedModal(event) {
            event.preventDefault();
            const classTitle = document.getElementById('summaryClassTitle').textContent;
            const dateTitle = document.getElementById('summaryDateTitle').textContent;

            showNotificationModal({
                type: 'success',
                title: 'Agenda mengajar berhasil disimpan',
                message: `Catatan pembelajaran ${classTitle} pada ${dateTitle} telah tersimpan. Lanjutkan untuk mencatat presensi siswa.`,
                showNextPresensi: true
            });
        }

        function showNotificationModal({ type, title, message, showNextPresensi }) {
            const iconBadge = document.getElementById('notifyIconBadge');
            const actionsBox = document.getElementById('notifyModalActions');

            if (type === 'warning') {
                iconBadge.className = 'w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#D97706] flex items-center justify-center shrink-0';
                iconBadge.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                `;
            } else if (type === 'draft') {
                iconBadge.className = 'w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0066FF] flex items-center justify-center shrink-0';
                iconBadge.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                `;
            } else {
                iconBadge.className = 'w-12 h-12 rounded-2xl bg-[#ECFDF5] text-[#10B981] flex items-center justify-center shrink-0';
                iconBadge.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                `;
            }

            document.getElementById('notifyModalTitle').textContent = title;
            document.getElementById('notifyModalMessage').textContent = message;

            if (showNextPresensi) {
                actionsBox.innerHTML = `
                    <button
                        type="button"
                        onclick="closeModal('agendaNotifyModal')"
                        class="w-full sm:w-36 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0066FF] font-semibold text-xs sm:text-sm transition cursor-pointer"
                    >
                        Tutup
                    </button>
                    <a
                        href="{{ route('guru.presensi') }}"
                        class="flex-1 py-3 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] text-white font-semibold text-xs sm:text-sm text-center shadow-xs transition"
                    >
                        Lanjut presensi &rarr;
                    </a>
                `;
            } else {
                actionsBox.innerHTML = `
                    <button
                        type="button"
                        onclick="closeModal('agendaNotifyModal')"
                        class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                    >
                        Selesai
                    </button>
                `;
            }

            openModal('agendaNotifyModal');
        }

        function openRelatedAgendaModal() {
            openModal('relatedAgendaModal');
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

        document.addEventListener('DOMContentLoaded', () => { pilihJadwal(); });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('agendaNotifyModal');
                closeModal('relatedAgendaModal');
            }
        });
    </script>
    <script>
const TANGGAL = "{{ $tanggal }}";

async function simpanAgendaServer(draf) {
    const sel = document.getElementById('agendaClassSlotSelect').value;
    const slot = classSlotMap[sel] || {};
    const body = { tanggal: document.getElementById('agendaDateInput').value,
        materi: document.getElementById('agendaTopicInput').value.trim(), draf };
    const res = slot.agendaId
        ? await api(AGENDA_URL + '/' + slot.agendaId, 'PUT', body)
        : await api(AGENDA_URL, 'POST', { ...body, id_jadwal: Number(sel) });
    if (res.ok && !slot.agendaId) { slot.agendaId = res.data.id; classSlotMap[sel] = slot; }
    const f = document.getElementById('agendaAttachmentInput').files[0];
    if (res.ok && f) {
        const fd = new FormData(); fd.append('file', f);
        const up = await apiForm(AGENDA_URL + '/' + slot.agendaId + '/lampiran', fd);
        if (!up.ok) return { ok: false, msg: 'Agenda tersimpan, tapi lampiran gagal: ' + up.msg };
    }
    return res;
}
async function handleSaveDraft() {
    const res = await simpanAgendaServer(true);
    if (!res.ok) return showNotificationModal({ type: 'warning', title: 'Draf belum tersimpan', message: res.msg, showNextPresensi: false });
    showDraftSavedModal();
}
async function handleSaveAndNextPresensi(event) {
    event.preventDefault();
    const res = await simpanAgendaServer(false);
    if (!res.ok) return showNotificationModal({ type: 'warning', title: 'Agenda belum tersimpan', message: res.msg, showNextPresensi: false });
    showAgendaSavedModal(event);
}
    </script>
    <script>
const HARI_NAMA = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
function pilihJadwal() {
    const opt = document.getElementById('agendaClassSlotSelect').selectedOptions[0];
    if (!opt || !opt.value) return;
    const d = new Date(document.getElementById('agendaDateInput').value + 'T00:00:00');
    if (HARI_NAMA[d.getDay()] !== opt.dataset.hari) {
        // lompat ke tanggal terakhir (hari ini atau sebelumnya) yang harinya cocok dengan jadwal
        const t = new Date(); t.setHours(0, 0, 0, 0);
        while (HARI_NAMA[t.getDay()] !== opt.dataset.hari) t.setDate(t.getDate() - 1);
        const p = n => String(n).padStart(2, '0');
        location.href = `?tanggal=${t.getFullYear()}-${p(t.getMonth() + 1)}-${p(t.getDate())}&jadwal=${opt.value}`;
        return;
    }
    document.getElementById('agendaSubjectInput').value = opt.dataset.mapel;
    syncAgendaClassSummary();
}
    </script>
@endsection