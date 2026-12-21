
@extends('ketua_kelas.layouts.app')

@section('title', 'Konfirmasi Kehadiran Guru')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-6">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Konfirmasi kehadiran guru
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            {{ $kelas->nama_kelas }} &middot; Ketua Kelas: {{ $siswa->nama_siswa }} &middot; Konfirmasi sesuai keadaan sebenarnya.
        </p>
    </div>

    {{-- ==================== LAYOUT 2 KOLOM ==================== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        {{-- KOLOM KIRI: FORM KONFIRMASI --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">

            <div class="mb-6">
                <span id="kfMapel">-</span>
                <p class="text-xs text-slate-400 mt-1">
                    <span id="kfInfo"></span>
                </p>

                <span
                    id="konfirmasiStatusBadge"
                    class="mt-3 inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]"
                >
                    Belum dikonfirmasi
                </span>
            </div>

            @if ($sesi->isEmpty())
                <p class="mb-4 rounded-xl bg-amber-50 text-amber-700 text-xs font-semibold px-4 py-3">
                    Tidak ada pelajaran untuk kelasmu pada hari ini ({{ $hariLabel }}).
                </p>
            @endif

            <div class="mb-6">
                <label for="kfJadwal" class="block text-xs font-bold text-slate-800 mb-2">
                    Pilih pelajaran
                </label>

                <select
                    id="kfJadwal"
                    onchange="pilihSesi()"
                    class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0066FF]"
                >
                    @foreach ($sesi->filter(fn($x) => !$x['status']) as $x)
                        <option value="{{ $x['idJadwal'] }}">
                            Jam ke-{{ $x['jam'] }} · {{ $x['mapel'] }} · {{ $x['guru'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <form onsubmit="submitTeacherConfirmation(event)" class="space-y-6">

                {{-- PILIHAN STATUS KEHADIRAN --}}
                <div>
                    <p class="text-xs font-bold text-[#0F172A] mb-3">
                        Bagaimana kehadiran guru di kelas?
                        <span class="text-slate-700">*</span>
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- HADIR --}}
                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="kehadiran_guru"
                                value="Hadir"
                                checked
                                onchange="syncConfirmationCardStyles(); toggleAlasan()"
                                class="peer sr-only"
                            >

                            <div
                                id="cardOptionHadir"
                                class="flex items-center gap-3.5 rounded-2xl border border-[#10B981] bg-[#ECFDF5]/40 p-4 transition"
                            >
                                <span
                                    id="radioDotHadir"
                                    class="w-5 h-5 rounded-full border-2 border-[#10B981] flex items-center justify-center shrink-0"
                                >
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span>
                                </span>

                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#047857]">Hadir</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Guru mengajar di kelas
                                    </p>
                                </div>
                            </div>
                        </label>

                        {{-- TIDAK HADIR --}}
                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="kehadiran_guru"
                                value="Belum hadir"
                                onchange="syncConfirmationCardStyles(); toggleAlasan()"
                                class="peer sr-only"
                            >

                            <div
                                id="cardOptionBelumHadir"
                                class="flex items-center gap-3.5 rounded-2xl border border-slate-200/90 bg-white hover:border-rose-300 p-4 transition"
                            >
                                <span
                                    id="radioDotBelumHadir"
                                    class="w-5 h-5 rounded-full border-2 border-[#EF4444] flex items-center justify-center shrink-0"
                                >
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#EF4444] hidden"></span>
                                </span>

                                <div>
                                    <p class="text-xs sm:text-sm font-bold text-[#DC2626]">Tidak hadir</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Guru tidak hadir di kelas
                                    </p>
                                </div>
                            </div>
                        </label>

                    </div>
                </div>

                {{-- ALASAN KETIDAKHADIRAN --}}
                <div id="alasanWrap" class="hidden">
                    <label for="alasanTidakHadir" class="block text-xs font-bold text-slate-800 mb-2">
                        Alasan ketidakhadiran
                    </label>

                    <select
                        id="alasanTidakHadir"
                        class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0066FF]"
                    >
                        <option value="Tidak Hadir">Tanpa keterangan</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Dinas/Tugas">Dinas / Tugas</option>
                    </select>
                </div>

                {{-- CATATAN TAMBAHAN --}}
                <div>
                    <label for="catatanKonfirmasiInput" class="block text-xs font-bold text-[#0F172A] mb-2">
                        Catatan tambahan
                    </label>

                    <textarea
                        id="catatanKonfirmasiInput"
                        rows="4"
                        placeholder="Guru hadir dan pembelajaran berlangsung sesuai jadwal."
                        class="w-full bg-white border border-slate-200/90 focus:border-[#0066FF] rounded-xl px-4 py-3 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
                    ></textarea>
                </div>

                {{-- TOMBOL KIRIM --}}
                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        id="btnKirimKonfirmasi"
                        class="w-full sm:w-auto inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl shadow-xs transition cursor-pointer"
                    >
                        Kirim konfirmasi kehadiran
                    </button>
                </div>

            </form>
        </div>

        {{-- KOLOM KANAN --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-5 sm:p-7">

            <h2 class="font-heading text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                Suaramu membantu sekolah
            </h2>

            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                Konfirmasi ketua kelas menjadi informasi penting bagi admin untuk memantau pembelajaran.
            </p>

            <ol class="mt-6 space-y-5 text-xs text-slate-600">
                <li class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-lg bg-[#EDF4FC] text-[#0066FF] font-bold flex items-center justify-center shrink-0">
                        01
                    </span>
                    <span>Periksa jadwal dan nama guru.</span>
                </li>

                <li class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-lg bg-[#EDF4FC] text-[#0066FF] font-bold flex items-center justify-center shrink-0">
                        02
                    </span>
                    <span>Pilih status yang sesuai kondisi kelas.</span>
                </li>

                <li class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-lg bg-[#EDF4FC] text-[#0066FF] font-bold flex items-center justify-center shrink-0">
                        03
                    </span>
                    <span>Kirim konfirmasi sekali per pelajaran.</span>
                </li>
            </ol>
        </div>
    </div>

    {{-- ==================== MODAL SUKSES ==================== --}}
    <div
        id="konfirmasiSuccessModal"
        onclick="handleBackdropClick(event, 'konfirmasiSuccessModal')"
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
                    onclick="closeModal('konfirmasiSuccessModal')"
                    aria-label="Tutup"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Kehadiran dikonfirmasi
            </h3>

            <div class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed space-y-0.5">
                <p id="kfModalInfo"></p>
                <p id="modalStatusResultText">Status: Hadir</p>
                <p>Dikonfirmasi oleh {{ $siswa->nama_siswa }}.</p>
            </div>

            <div class="mt-8 space-y-2.5">
                <a
                    href="{{ route('kelas.riwayat') }}"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm text-center block shadow-xs transition"
                >
                    Lihat riwayat konfirmasi
                </a>

                <button
                    type="button"
                    onclick="closeModal('konfirmasiSuccessModal')"
                    class="w-full py-2.5 px-5 rounded-xl text-slate-500 hover:text-slate-800 font-semibold text-xs sm:text-sm transition cursor-pointer"
                >
                    Kembali
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== JAVASCRIPT ==================== --}}
    <script>
        const SESI = @json($sesi);
        const KELAS = @json($kelas->nama_kelas);

        function syncConfirmationCardStyles() {
            const selected = document.querySelector('input[name="kehadiran_guru"]:checked')?.value;

            const cardHadir = document.getElementById('cardOptionHadir');
            const dotHadir = document.getElementById('radioDotHadir').querySelector('span');

            const cardBelum = document.getElementById('cardOptionBelumHadir');
            const dotBelum = document.getElementById('radioDotBelumHadir').querySelector('span');

            if (selected === 'Hadir') {
                cardHadir.className =
                    'flex items-center gap-3.5 rounded-2xl border border-[#10B981] bg-[#ECFDF5]/40 p-4 transition';

                dotHadir.classList.remove('hidden');

                cardBelum.className =
                    'flex items-center gap-3.5 rounded-2xl border border-slate-200/90 bg-white hover:border-rose-300 p-4 transition';

                dotBelum.classList.add('hidden');
            } else {
                cardBelum.className =
                    'flex items-center gap-3.5 rounded-2xl border border-[#EF4444] bg-[#FEF2F2]/40 p-4 transition';

                dotBelum.classList.remove('hidden');

                cardHadir.className =
                    'flex items-center gap-3.5 rounded-2xl border border-slate-200/90 bg-white hover:border-emerald-300 p-4 transition';

                dotHadir.classList.add('hidden');
            }
        }

        function toggleAlasan() {
            const selected = document.querySelector('input[name="kehadiran_guru"]:checked');

            const tidak = selected && selected.value !== 'Hadir';

            document.getElementById('alasanWrap').classList.toggle('hidden', !tidak);
        }

        function renderDaftarSesi() {
            const sel = document.getElementById('kfJadwal');
            const form = document.querySelector('form[onsubmit="submitTeacherConfirmation(event)"]');

            const belum = SESI.filter(s => !s.status);

            sel.innerHTML = '';

            if (belum.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = 'Semua pelajaran sudah dikonfirmasi';

                sel.appendChild(opt);
                sel.disabled = true;

                document.getElementById('kfMapel').textContent = 'Semua pelajaran selesai';
                document.getElementById('kfInfo').textContent =
                    'Tidak ada konfirmasi yang tertunda.';

                const badge = document.getElementById('konfirmasiStatusBadge');

                badge.textContent = 'Semua sudah dikonfirmasi';
                badge.className =
                    'mt-3 inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]';

                form.classList.add('hidden');

                return;
            }

            sel.disabled = false;
            form.classList.remove('hidden');

            belum.forEach(s => {
                const opt = document.createElement('option');

                opt.value = s.idJadwal;
                opt.textContent =
                    `Jam ke-${s.jam} · ${s.mapel} · ${s.guru}`;

                sel.appendChild(opt);
            });

            pilihSesi();
        }

        function pilihSesi() {
            const sel = document.getElementById('kfJadwal');

            if (!sel || !sel.value) return;

            const x = SESI.find(s => String(s.idJadwal) === sel.value);

            if (!x) return;

            document.getElementById('kfMapel').textContent = x.mapel;

            document.getElementById('kfInfo').textContent =
                `${x.guru} · Jam ke-${x.jam} · ${x.waktu}`;

            document.getElementById('kfModalInfo').textContent =
                `${x.guru} · ${x.mapel} · ${KELAS}`;

            const badge = document.getElementById('konfirmasiStatusBadge');

            badge.textContent = 'Belum dikonfirmasi';
            badge.className =
                'mt-3 inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#FEF3C7] text-[#D97706]';
        }

        async function submitTeacherConfirmation(event) {
            event.preventDefault();

            const id = Number(document.getElementById('kfJadwal').value);

            if (!id) {
                return alert('Tidak ada pelajaran untuk dikonfirmasi.');
            }

            const x = SESI.find(s => s.idJadwal === id);

            if (!x) {
                return alert('Data jadwal tidak ditemukan.');
            }

            const tombol = document.getElementById('btnKirimKonfirmasi');

            if (tombol.disabled) return;

            const pilih = document.querySelector('input[name="kehadiran_guru"]:checked').value;

            const status = pilih === 'Hadir'
                ? 'Hadir'
                : document.getElementById('alasanTidakHadir').value;

            const catatan = document.getElementById('catatanKonfirmasiInput').value.trim();

            tombol.disabled = true;
            tombol.textContent = 'Mengirim...';

            try {
                const res = await api(
                    @json(route('kelas.konfirmasi.store')),
                    'POST',
                    {
                        id_jadwal: id,
                        status: status,
                        catatan: catatan
                    }
                );

                if (!res.ok) {
                    alert(res.msg);
                    return;
                }

                // Simpan status terbaru pada data lokal.
                x.status = status;

                // Simpan informasi jadwal yang baru dikonfirmasi.
                document.getElementById('kfModalInfo').textContent =
                    `${x.guru} · ${x.mapel} · ${KELAS}`;

                document.getElementById('modalStatusResultText').textContent =
                    `Status: ${status}`;

                // Perbarui dropdown agar jadwal yang sudah dikonfirmasi hilang.
                renderDaftarSesi();

                // Tampilkan modal sukses.
                const modal = document.getElementById('konfirmasiSuccessModal');

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                // Reset catatan untuk konfirmasi berikutnya.
                document.getElementById('catatanKonfirmasiInput').value = '';

                // Kembalikan pilihan radio ke Hadir.
                document.querySelector('input[name="kehadiran_guru"][value="Hadir"]').checked = true;

                syncConfirmationCardStyles();
                toggleAlasan();

            } catch (error) {
                alert('Terjadi kesalahan saat mengirim konfirmasi.');
            } finally {
                tombol.disabled = false;
                tombol.textContent = 'Kirim konfirmasi kehadiran';
            }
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
                closeModal('konfirmasiSuccessModal');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            renderDaftarSesi();
            syncConfirmationCardStyles();
            toggleAlasan();
        });
    </script>
@endsection
