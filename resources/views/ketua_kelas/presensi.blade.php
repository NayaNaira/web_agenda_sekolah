@extends('ketua_kelas.layouts.app')

@section('title', 'Presensi')

@section('content')
    {{-- ==================== HEADER HALAMAN ==================== --}}
    <div class="mb-5">
        <h1 class="font-heading text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
            Presensi
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Ceklis Siswa Yang Tidak Hadir Di Kelas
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
                1&ndash;6 dari 36 siswa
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
                Data kehadiran 36 siswa kelas X IPA 1 telah disimpan.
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
        const ketuaStudents = [
            { id: 1, nama: 'Andi Pratama', nisn: '0102456320', absent: false },
            { id: 2, nama: 'Aulia Putri', nisn: '0102456321', absent: false },
            { id: 3, nama: 'Bima Saputra', nisn: '0102456322', absent: false },
            { id: 4, nama: 'Citra Lestari', nisn: '0102456323', absent: false },
            { id: 5, nama: 'Dimas Arya', nisn: '0102456324', absent: false },
            { id: 6, nama: 'Dinda Safitri', nisn: '0102456325', absent: false },
            { id: 7, nama: 'Eka Prasetyo', nisn: '0102456326', absent: false },
            { id: 8, nama: 'Fajar Nugraha', nisn: '0102456327', absent: false },
            { id: 9, nama: 'Fitriani Rahma', nisn: '0102456328', absent: false },
            { id: 10, nama: 'Galih Permana', nisn: '0102456329', absent: false },
            { id: 11, nama: 'Gita Nirmala', nisn: '0102456330', absent: false },
            { id: 12, nama: 'Hadi Wijaya', nisn: '0102456331', absent: false }
        ];

        function toggleStudentAbsent(id) {
            const student = ketuaStudents.find(s => s.id === id);
            if (student) {
                student.absent = !student.absent;
            }
        }

        function renderKetuaPresensiTable() {
            const keyword = document.getElementById('searchKetuaStudentInput').value.trim().toLowerCase();
            const filtered = ketuaStudents.filter(s =>
                s.nama.toLowerCase().includes(keyword) || s.nisn.toLowerCase().includes(keyword)
            );

            const tbody = document.getElementById('ketuaPresensiTableBody');
            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="py-10 text-center text-xs text-slate-400">
                            Tidak ada nama atau NISN siswa yang cocok.
                        </td>
                    </tr>
                `;
                document.getElementById('ketuaStudentRangeLabel').textContent = '0 dari 36 siswa';
                return;
            }

            const half = Math.ceil(filtered.length / 2);
            const leftCol = filtered.slice(0, half);
            const rightCol = filtered.slice(half);

            let rowsHtml = '';
            for (let i = 0; i < leftCol.length; i++) {
                const left = leftCol[i];
                const right = rightCol[i];

                rowsHtml += `
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-slate-800">${left.nama}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">${left.nisn}</p>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <input
                                type="checkbox"
                                ${left.absent ? 'checked' : ''}
                                onchange="toggleStudentAbsent(${left.id})"
                                aria-label="Tandai ${left.nama} tidak hadir"
                                class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                            >
                        </td>
                        ${right ? `
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-800">${right.nama}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">${right.nisn}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <input
                                    type="checkbox"
                                    ${right.absent ? 'checked' : ''}
                                    onchange="toggleStudentAbsent(${right.id})"
                                    aria-label="Tandai ${right.nama} tidak hadir"
                                    class="w-4 h-4 rounded border-slate-300 text-[#0066FF] focus:ring-[#0066FF] cursor-pointer"
                                >
                            </td>
                        ` : `
                            <td class="py-3.5 px-4"></td>
                            <td class="py-3.5 px-4"></td>
                        `}
                    </tr>
                `;
            }

            tbody.innerHTML = rowsHtml;
            document.getElementById('ketuaStudentRangeLabel').innerHTML = `1&ndash;${filtered.length} dari 36 siswa`;
        }

        function saveKetuaPresensi() {
            const absentCount = ketuaStudents.filter(s => s.absent).length;
            const presentCount = 36 - absentCount;

            document.getElementById('ketuaPresensiSavedText').textContent =
                `Tercatat ${presentCount} siswa hadir dan ${absentCount} siswa tidak hadir di kelas X IPA 1.`;

            const modal = document.getElementById('ketuaPresensiSavedModal');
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
                closeModal('ketuaPresensiSavedModal');
            }
        });

        document.addEventListener('DOMContentLoaded', renderKetuaPresensiTable);
    </script>
@endsection