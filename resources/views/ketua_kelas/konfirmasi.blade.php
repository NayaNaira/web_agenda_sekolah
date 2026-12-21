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

        {{-- ==================== KOLOM KIRI (8 KOLOM): FORM KONFIRMASI ==================== --}}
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
                <p class="mb-4 rounded-xl bg-amber-50 text-amber-700 text-xs font-semibold px-4 py-3">Tidak ada pelajaran untuk kelasmu pada hari ini ({{ $hariLabel }}).</p>
            @endif
            <div class="mb-6">
                <label for="kfJadwal" class="block text-xs font-bold text-slate-800 mb-2">Pilih pelajaran</label>
                <select id="kfJadwal" onchange="pilihSesi()" class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0066FF]">
                    @foreach ($sesi as $x)<option value="{{ $x['idJadwal'] }}">Jam ke-{{ $x['jam'] }} · {{ $x['mapel'] }} · {{ $x['guru'] }}</option>@endforeach
                </select>
            </div>
            <form onsubmit="submitTeacherConfirmation(event)" class="space-y-6">
                {{-- Pilihan Status Kehadiran --}}
                <div>
                    <p class="text-xs font-bold text-[#0F172A] mb-3">
                        Bagaimana kehadiran guru di kelas? <span class="text-slate-700">*</span>
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Opsi Hadir --}}
                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="kehadiran_guru"
                                value="Hadir"
                                checked
                                onchange="syncConfirmationCardStyles()"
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
                                    <p class="text-[11px] text-slate-500 mt-0.5">Guru mengajar di kelas</p>
                                </div>
                            </div>
                        </label>

                        {{-- Opsi Belum Hadir --}}
                        <label class="block cursor-pointer">
                            <input
                                type="radio"
                                name="kehadiran_guru"
                                value="Belum hadir"
                                onchange="syncConfirmationCardStyles()"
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
                                    <p class="text-[11px] text-slate-500 mt-0.5">Guru tidak hadir di kelas</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Catatan Tambahan --}}
                <div id="alasanWrap" class="hidden">
                    <label for="alasanTidakHadir" class="block text-xs font-bold text-slate-800 mb-2">Alasan ketidakhadiran</label>
                    <select id="alasanTidakHadir" class="w-full rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0066FF]">
                        <option value="Tidak Hadir">Tanpa keterangan</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Dinas/Tugas">Dinas / Tugas</option>
                    </select>
                </div>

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

                {{-- Tombol Kirim --}}
                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-[13px] px-6 py-3 rounded-xl shadow-xs transition cursor-pointer"
                    >
                        Kirim konfirmasi kehadiran
                    </button>
                </div>
            </form>
        </div>

        {{-- ==================== KOLOM KANAN (4 KOLOM): SUARAMU MEMBANTU SEKOLAH ==================== --}}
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

    {{-- ==================== MODAL: KEHADIRAN DIKONFIRMASI (HALAMAN 4 PDF) ==================== --}}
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

    <script>
        function syncConfirmationCardStyles() {
            const selected = document.querySelector('input[name="kehadiran_guru"]:checked').value;
            const cardHadir = document.getElementById('cardOptionHadir');
            const dotHadir = document.getElementById('radioDotHadir').querySelector('span');
            const cardBelum = document.getElementById('cardOptionBelumHadir');
            const dotBelum = document.getElementById('radioDotBelumHadir').querySelector('span');

            if (selected === 'Hadir') {
                cardHadir.className = 'flex items-center gap-3.5 rounded-2xl border border-[#10B981] bg-[#ECFDF5]/40 p-4 transition';
                dotHadir.classList.remove('hidden');

                cardBelum.className = 'flex items-center gap-3.5 rounded-2xl border border-slate-200/90 bg-white hover:border-rose-300 p-4 transition';
                dotBelum.classList.add('hidden');
            } else {
                cardBelum.className = 'flex items-center gap-3.5 rounded-2xl border border-[#EF4444] bg-[#FEF2F2]/40 p-4 transition';
                dotBelum.classList.remove('hidden');

                cardHadir.className = 'flex items-center gap-3.5 rounded-2xl border border-slate-200/90 bg-white hover:border-emerald-300 p-4 transition';
                dotHadir.classList.add('hidden');
            }
        }

        function tampilkanKonfirmasiLokal(event) {
            event.preventDefault();
            const selected = document.querySelector('input[name="kehadiran_guru"]:checked').value;

            const badge = document.getElementById('konfirmasiStatusBadge');
            badge.textContent = 'Dikonfirmasi (' + selected + ')';
            badge.className = 'mt-3 inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold bg-[#ECFDF5] text-[#10B981]';

            document.getElementById('modalStatusResultText').textContent = `Status: ${selected}`;

            const modal = document.getElementById('konfirmasiSuccessModal');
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
                closeModal('konfirmasiSuccessModal');
            }
        });
    </script>
    <script>
const SESI = @json($sesi);
const KELAS = @json($kelas->nama_kelas);
function pilihSesi() {
    const sel = document.getElementById('kfJadwal'); if (!sel) return;
    const x = SESI.find(s => String(s.idJadwal) === sel.value);
    if (!x) return;
    document.getElementById('kfMapel').textContent = x.mapel;
    document.getElementById('kfInfo').textContent = `${x.guru} · Jam ke-${x.jam} · ${x.waktu}`;
    document.getElementById('kfModalInfo').textContent = `${x.guru} · ${x.mapel} · ${KELAS}`;
    const b = document.getElementById('konfirmasiStatusBadge');
    b.textContent = x.status ? `Dikonfirmasi (${x.status})` : 'Belum dikonfirmasi';
}
async function submitTeacherConfirmation(event) {
    event.preventDefault();
    const pilih = document.querySelector('input[name="kehadiran_guru"]:checked').value;
    const id = Number(document.getElementById('kfJadwal').value);
    if (!id) return alert('Tidak ada pelajaran untuk dikonfirmasi.');
    const res = await api(@json(route('kelas.konfirmasi.store')), 'POST', { id_jadwal: id,
        status: pilih === 'Hadir' ? 'Hadir' : document.getElementById('alasanTidakHadir').value, catatan: document.getElementById('catatanKonfirmasiInput').value.trim() });
    if (!res.ok) return alert(res.msg);
    const x = SESI.find(s => s.idJadwal === id); if (x) x.status = pilih === 'Hadir' ? 'Hadir' : document.getElementById('alasanTidakHadir').value;
    tampilkanKonfirmasiLokal(event);
}
function toggleAlasan() {
    const tidak = document.querySelector('input[name="kehadiran_guru"]:checked').value !== 'Hadir';
    document.getElementById('alasanWrap').classList.toggle('hidden', !tidak);
}
document.querySelectorAll('input[name="kehadiran_guru"]').forEach(r => r.addEventListener('change', toggleAlasan));
document.addEventListener('DOMContentLoaded', () => { pilihSesi(); toggleAlasan(); });
    </script>
@endsection