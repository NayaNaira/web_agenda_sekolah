@extends('ketua_kelas.layouts.app')

@section('title', 'Presensi')

@include('partials.favicon')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Presensi
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Pilih status kehadiran setiap siswa: Hadir, Izin, Sakit, Alpa, atau Dispen.
        </p>
    </div>

    {{-- ==================== KARTU TABEL PRESENSI ==================== --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-2xs p-4 sm:p-6">
        {{-- Input Pencarian --}}
        <div class="relative w-full sm:w-72 mb-5">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
            </span>
            <input
                id="searchKetuaStudentInput"
                type="text"
                onkeyup="renderKetuaPresensiTable()"
                placeholder="Cari nama atau NISN siswa..."
                class="w-full bg-[#F8FAFC] border border-slate-200/80 focus:border-[#0066FF] focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none transition"
            >
        </div>

        {{-- Tabel 2 Pasang Kolom --}}
        <div class="overflow-x-auto">
            <div class="px-5 pt-4 pb-2">
                <label for="ketuaSesiSelect" class="block text-xs font-bold text-slate-800 mb-2">Pelajaran</label>
                <select id="ketuaSesiSelect" onchange="ubahSesi()" class="w-full sm:w-96 rounded-xl border border-slate-200/90 bg-white px-3 py-2.5 text-sm">
                    @forelse ($sesiList as $x)<option value="{{ $x['idJadwal'] }}">{{ $x['label'] }}{{ $x['punyaAgenda'] ? '' : ' (agenda belum diisi guru)' }}</option>@empty<option value="">Tidak ada pelajaran hari ini</option>@endforelse
                </select>
            </div>
            <table class="w-full min-w-[720px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] text-[10px] sm:text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl w-[30%]">NAMA / NISN SISWA</th>
                        <th class="py-3.5 px-4 text-center w-[20%]">STATUS KEHADIRAN</th>
                        <th class="py-3.5 px-4 w-[30%]">NAMA / NISN SISWA</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl w-[20%]">STATUS KEHADIRAN</th>
                    </tr>
                </thead>
                <tbody id="ketuaPresensiTableBody" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
            </table>
        </div>

        {{-- Footer Tabel & Tombol Simpan --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-6 mt-2">
            <p id="ketuaStudentRangeLabel" class="text-xs text-slate-400">
                1&ndash;6 dari {{ $daftarSiswa->count() }} siswa
            </p>

            <button
                type="button"
                onclick="saveKetuaPresensi()"
                class="w-full sm:w-52 py-3 px-6 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
            >
                Simpan presensi
            </button>
        </div>
    </div>

    {{-- ==================== MODAL NOTIFIKASI PRESENSI TERSIMPAN ==================== --}}
    <div
        id="ketuaPresensiSavedModal"
        onclick="handleBackdropClick(event, 'ketuaPresensiSavedModal')"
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
                    onclick="closeModal('ketuaPresensiSavedModal')"
                    aria-label="Tutup"
                    class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-6">
                Presensi kelas tercatat
            </h3>

            <p id="ketuaPresensiSavedText" class="text-xs sm:text-[13px] text-slate-500 mt-3 leading-relaxed">
                Presensi {{ $daftarSiswa->count() }} siswa kelas {{ $kelas->nama_kelas }} tersimpan.
            </p>

            <div class="mt-8">
                <button
                    type="button"
                    onclick="closeModal('ketuaPresensiSavedModal')"
                    class="w-full py-3.5 px-5 rounded-xl bg-[#0066FF] hover:bg-[#0052CC] active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-xs transition cursor-pointer"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>

    <script>
        const ketuaStudents = @json($daftarSiswa);
        const KELAS_NAMA = @json($kelas->nama_kelas);

        const OPSI = @json($opsiStatus);
        const SESI = @json($sesiList);
        const TERSIMPAN = @json((object) $tersimpan);
        const PRESENSI_URL = @json(route('kelas.presensi.store'));
        let sesiAktif = SESI.length ? SESI[0].idJadwal : null;
        const esc = t => String(t ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        function muatStatus() {
            const tersimpan = TERSIMPAN[sesiAktif] || {};
            ketuaStudents.forEach(s => { const t = tersimpan[s.id]; s.status = t ? t.status : 'Hadir'; s.ket = t ? (t.ket || '') : ''; });
            renderKetuaPresensiTable();
        }
        function ubahSesi() { sesiAktif = Number(document.getElementById('ketuaSesiSelect').value) || null; muatStatus(); }
        function ubahStatus(id, v) { const s = ketuaStudents.find(x => x.id === id); s.status = v; if (v === 'Hadir') s.ket = ''; renderKetuaPresensiTable(); }
        function ubahKet(id, v) { ketuaStudents.find(x => x.id === id).ket = v; }

        function sel(s) {
            const warna = s.status === 'Hadir' ? 'border-slate-200' : 'border-amber-300 bg-amber-50/50';
            return `<select onchange="ubahStatus(${s.id}, this.value)" aria-label="Status ${esc(s.nama)}" class="rounded-lg border ${warna} px-2 py-1.5 text-xs font-semibold text-slate-700 focus:outline-none">
                    ${OPSI.map(o => `<option value="${esc(o)}" ${o === s.status ? 'selected' : ''}>${esc(o)}</option>`).join('')}
                </select>
                ${s.status !== 'Hadir' ? `<input type="text" value="${esc(s.ket)}" oninput="ubahKet(${s.id}, this.value)" placeholder="Keterangan (opsional)" class="mt-2 block w-full rounded-lg border border-slate-200 px-2 py-1.5 text-xs focus:outline-none focus:border-[#0066FF]">` : ''}`;
        }
        function sel2(s) {
            return `<td class="py-3.5 px-4"><p class="font-bold text-slate-800">${esc(s.nama)}</p><p class="text-[11px] text-slate-400 mt-0.5">${esc(s.nisn)}</p></td>
                    <td class="py-3.5 px-4">${sel(s)}</td>`;
        }

        function renderKetuaPresensiTable() {
            const kw = document.getElementById('searchKetuaStudentInput').value.trim().toLowerCase();
            const filtered = ketuaStudents.filter(s => s.nama.toLowerCase().includes(kw) || s.nisn.toLowerCase().includes(kw));
            const tbody = document.getElementById('ketuaPresensiTableBody');
            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="py-10 text-center text-xs text-slate-400">Tidak ada nama atau NISN siswa yang cocok.</td></tr>';
                document.getElementById('ketuaStudentRangeLabel').textContent = '0 dari ' + ketuaStudents.length + ' siswa';
                return;
            }
            const half = Math.ceil(filtered.length / 2);
            let rows = '';
            for (let i = 0; i < half; i++) {
                const l = filtered[i], r = filtered[half + i];
                rows += `<tr class="hover:bg-slate-50/70 transition align-top">${sel2(l)}${r ? sel2(r) : '<td></td><td></td>'}</tr>`;
            }
            tbody.innerHTML = rows;
            document.getElementById('ketuaStudentRangeLabel').innerHTML = `1&ndash;${filtered.length} dari ${ketuaStudents.length} siswa`;
        }

        async function saveKetuaPresensi() {
            if (!sesiAktif) return alert('Tidak ada pelajaran hari ini.');
            const res = await api(PRESENSI_URL, 'POST', { id_jadwal: sesiAktif,
                presensi: ketuaStudents.map(s => ({ id_siswa: s.id, status: s.status, keterangan: s.ket || null })) });
            if (!res.ok) return alert(res.msg);
            TERSIMPAN[sesiAktif] = Object.fromEntries(ketuaStudents.map(s => [s.id, { status: s.status, ket: s.ket }]));
            const hitung = OPSI.map(o => [o, ketuaStudents.filter(s => s.status === o).length]).filter(x => x[1]).map(x => `${x[1]} ${x[0].toLowerCase()}`).join(', ');
            document.getElementById('ketuaPresensiSavedText').textContent = `Tersimpan di kelas ${KELAS_NAMA}: ${hitung}.`;
            const modal = document.getElementById('ketuaPresensiSavedModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.addEventListener('DOMContentLoaded', muatStatus);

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
                closeModal('ketuaPresensiSavedModal');
            }
        });

        document.addEventListener('DOMContentLoaded', renderKetuaPresensiTable);
    </script>
@endsection