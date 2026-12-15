{{--
    Pop-up impor data (Excel/CSV) — alur mengikuti desain E-Agenda:
      1. Unggah Data        → pilih / seret berkas
      2. File Excel dipilih → nama berkas · jumlah baris → "Validasi file"
      3. Hasil pemeriksaan  → "N baris data valid" → "Impor N data"
                              atau "Detail pemeriksaan" (baris bermasalah) → "Unggah ulang file"
      4. Data berhasil disimpan

    Dibuka oleh tombol apa pun ber-atribut data-impor (lihat partials/aksi-header dan admin/impor).
    Hanya dimuat sekali per halaman.
--}}
<div id="modalImpor" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4"
     role="dialog" aria-modal="true" aria-labelledby="imporJudulUnggah">
    <div id="imporKartu" class="relative w-full max-w-[560px] max-h-[92vh] overflow-y-auto rounded-3xl bg-white p-7 shadow-2xl">

        <button type="button" data-impor-tutup aria-label="Tutup"
                class="absolute right-6 top-6 z-10 text-slate-400 hover:text-slate-700 cursor-pointer">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        {{-- Pesan galat (berkas ditolak, koneksi, dsb.) --}}
        <div id="imporGalat" role="alert"
             class="hidden mb-5 mr-8 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold leading-relaxed text-red-700"></div>

        {{-- ================= 1. UNGGAH DATA ================= --}}
        <section data-langkah="unggah">
            <h2 id="imporJudulUnggah" class="font-heading text-xl font-extrabold text-[#0F2A5C]">Unggah Data</h2>
            <p class="text-xs text-slate-500 mt-1 mb-6">Lengkapi informasi bertanda *</p>

            <label for="imporBerkas" id="imporZona"
                   class="flex flex-col items-center justify-center gap-2 rounded-3xl border-2 border-dashed border-[#BFD7F7] bg-[#F5F9FF] hover:bg-[#EDF4FC] px-6 py-14 text-center cursor-pointer transition">
                <svg class="w-6 h-6 text-[#0066FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                <span class="text-sm font-bold text-[#0F2A5C]">Pilih atau seret file Excel ke sini</span>
                <span class="text-[11px] text-slate-400">.xlsx / .csv &middot; Maksimal 5 MB &middot; <span id="imporMaks">2.000</span> baris</span>
                <input id="imporBerkas" type="file" accept=".xlsx,.csv" class="sr-only">
            </label>

            <div class="mt-6 grid grid-cols-3 gap-4">
                <a id="imporTemplate" href="#"
                   class="col-span-1 inline-flex items-center justify-center bg-[#E9F2FD] hover:bg-blue-100 text-[#0066FF] font-bold text-xs sm:text-[13px] py-3.5 px-3 rounded-xl text-center transition">&darr; Unduh template Excel</a>
                <button type="button" id="imporMulai"
                        class="col-span-2 inline-flex items-center justify-center bg-[#0066FF] hover:bg-[#0052CC] text-white font-bold text-xs sm:text-[13px] py-3.5 rounded-xl transition cursor-pointer">Import</button>
            </div>
            <p class="mt-3 text-[11px] text-slate-400">Template berisi kolom wajib dan petunjuk pengisian. Baris pertama berisi nama kolom.</p>
        </section>

        {{-- ================= 2. FILE DIPILIH ================= --}}
        <section data-langkah="dipilih" class="hidden">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5">File Excel dipilih</h2>
            <p class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8">
                <span class="font-semibold text-slate-700 break-all"><span id="imporNamaBerkas"></span> &middot; <span id="imporJumlah">0</span> baris</span><br>
                Lanjutkan validasi untuk memeriksa format dan duplikasi.
            </p>
            <button type="button" id="imporValidasi"
                    class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Validasi file</button>
            <button type="button" data-impor-ke-unggah
                    class="mt-4 w-full text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Kembali</button>
        </section>

        {{-- ================= 3a. DATA VALID ================= --}}
        <section data-langkah="valid" class="hidden">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 id="imporJudulValid" class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5"></h2>
            <p class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8">
                File siap diimpor. Tidak ditemukan data duplikat atau isian yang tidak sesuai.
                <span id="imporRincianValid" class="block mt-1"></span>
            </p>
            <button type="button" id="imporSimpan"
                    class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer"></button>
            <button type="button" data-impor-ke-unggah
                    class="mt-4 w-full text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Kembali</button>
        </section>

        {{-- ================= 3b. DETAIL PEMERIKSAAN ================= --}}
        <section data-langkah="detail" class="hidden">
            <h2 class="font-heading text-xl font-extrabold text-[#0F2A5C]">Detail pemeriksaan</h2>

            <div class="mt-4 rounded-2xl border border-amber-100 bg-amber-50 px-5 py-3.5">
                <p id="imporRingkas" class="text-sm font-extrabold text-amber-800"></p>
                <p class="text-xs text-amber-700 mt-0.5">Data belum diimpor. Perbaiki baris bermasalah, lalu unggah ulang.</p>
            </div>

            <div class="mt-5 max-h-[320px] overflow-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[10px] font-bold tracking-wider text-slate-500 uppercase">
                            <th class="py-3 pr-4 w-20">Baris</th>
                            <th id="imporKolomNama" class="py-3 pr-4">Nama</th>
                            <th class="py-3">Hasil validasi</th>
                        </tr>
                    </thead>
                    <tbody id="imporMasalah" class="divide-y divide-slate-100 text-xs sm:text-[13px]"></tbody>
                </table>
            </div>
            <p id="imporCatatan" class="hidden mt-3 text-[11px] text-slate-400"></p>

            <div class="mt-6 flex justify-end">
                <button type="button" data-impor-ke-unggah
                        class="rounded-xl bg-[#0066FF] hover:bg-[#0052CC] px-7 py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Unggah ulang file</button>
            </div>
        </section>

        {{-- ================= 4. BERHASIL DISIMPAN ================= --}}
        <section data-langkah="sukses" class="hidden">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5">Data berhasil disimpan</h2>
            <p id="imporPesanSukses" class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8"></p>
            <button type="button" id="imporLihat"
                    class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Lihat daftar data</button>
            <button type="button" data-impor-tutup
                    class="mt-4 w-full text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Kembali</button>
        </section>

        {{-- Penanda proses berjalan --}}
        <div id="imporMuat" class="hidden absolute inset-0 z-20 items-center justify-center rounded-3xl bg-white/80 backdrop-blur-[1px]">
            <div class="flex flex-col items-center gap-3">
                <svg class="w-7 h-7 animate-spin text-[#0066FF]" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                <span id="imporMuatTeks" class="text-xs font-semibold text-slate-600">Memproses…</span>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modalImpor');
        if (!modal || modal.dataset.siap) return;
        modal.dataset.siap = '1';

        const kartu = document.getElementById('imporKartu');
        const input = document.getElementById('imporBerkas');
        const zona = document.getElementById('imporZona');
        const csrf = @json(csrf_token());
        const MAKS_BYTE = 5 * 1024 * 1024;
        const angka = (n) => new Intl.NumberFormat('id-ID').format(n);
        const $ = (id) => document.getElementById(id);

        let cfg = null;
        let berkas = null;
        let sibuk = false;
        let adaPerubahan = false;

        function galat(pesan) {
            const kotak = $('imporGalat');
            kotak.textContent = pesan || '';
            kotak.classList.toggle('hidden', !pesan);
        }

        function langkah(nama) {
            galat(null);
            modal.querySelectorAll('[data-langkah]').forEach((el) => el.classList.toggle('hidden', el.dataset.langkah !== nama));
            kartu.classList.toggle('max-w-[720px]', nama === 'detail');
            kartu.classList.toggle('max-w-[560px]', nama === 'unggah');
            kartu.classList.toggle('max-w-[420px]', nama !== 'detail' && nama !== 'unggah');
        }

        function setSibuk(aktif, teks) {
            sibuk = aktif;
            const lapis = $('imporMuat');
            $('imporMuatTeks').textContent = teks || 'Memproses…';
            lapis.classList.toggle('hidden', !aktif);
            lapis.classList.toggle('flex', aktif);
        }

        function buka(d) {
            cfg = d;
            berkas = null;
            input.value = '';
            adaPerubahan = false;
            $('imporTemplate').href = d.templateUrl || '#';
            $('imporMaks').textContent = angka(d.maks || 2000);
            langkah('unggah');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutup() {
            if (sibuk) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            // Setelah ada data yang disimpan, daftar perlu dimuat ulang.
            if (adaPerubahan && cfg) window.location.href = cfg.daftarUrl;
        }

        function keUnggah() {
            berkas = null;
            input.value = '';
            langkah('unggah');
        }

        async function kirim(url, tambahan) {
            const fd = new FormData();
            fd.append('berkas', berkas);
            fd.append('_token', csrf);
            Object.keys(tambahan || {}).forEach((k) => fd.append(k, tambahan[k]));

            let res;
            try {
                res = await fetch(url, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
                });
            } catch (e) {
                throw new Error('Tidak dapat terhubung ke server. Periksa koneksi Anda, lalu coba lagi.');
            }

            let data = null;
            try { data = await res.json(); } catch (e) { /* bukan JSON */ }

            if (!res.ok || !data || data.ok === false) {
                let pesan = null;
                if (data) pesan = (data.errors && data.errors.berkas && data.errors.berkas[0]) || data.message;
                if (res.status === 419) pesan = 'Sesi Anda sudah berakhir. Muat ulang halaman, lalu coba lagi.';
                if (res.status === 413) pesan = 'Ukuran berkas terlalu besar. Maksimal 5 MB.';
                if (res.status === 403) pesan = 'Anda tidak memiliki akses untuk mengimpor data ini.';
                throw new Error(pesan || 'Terjadi kesalahan pada server. Silakan coba lagi.');
            }
            return data;
        }

        // Tahap 1 -> 2: berkas dipilih, cek kolom dan hitung baris.
        async function pilih(f) {
            if (!f || sibuk) return;

            const ext = f.name.split('.').pop().toLowerCase();
            if (ext !== 'xlsx' && ext !== 'csv') { keUnggah(); return galat('Berkas harus berformat .xlsx atau .csv.'); }
            if (f.size > MAKS_BYTE) { keUnggah(); return galat('Ukuran berkas maksimal 5 MB.'); }

            berkas = f;
            setSibuk(true, 'Memeriksa berkas…');
            try {
                const d = await kirim(cfg.periksaUrl, { tahap: 'hitung' });
                if (!d.total) {
                    keUnggah();
                    return galat('Berkas tidak berisi baris data. Isi data mulai dari baris ke-2.');
                }
                $('imporNamaBerkas').textContent = f.name;
                $('imporJumlah').textContent = angka(d.total);
                langkah('dipilih');
            } catch (e) {
                keUnggah();
                galat(e.message);
            } finally {
                setSibuk(false);
            }
        }

        // Tahap 2 -> 3: validasi semua baris tanpa menyimpan.
        async function validasi() {
            if (!berkas || sibuk) return;
            setSibuk(true, 'Memvalidasi data…');
            try {
                tampilHasil(await kirim(cfg.periksaUrl, { tahap: 'validasi' }));
            } catch (e) {
                galat(e.message);
            } finally {
                setSibuk(false);
            }
        }

        function tampilHasil(d) {
            const nama = (cfg.judul || 'data').toLowerCase();

            if (d.gagal === 0 && d.valid > 0) {
                $('imporJudulValid').textContent = angka(d.valid) + ' baris data valid';
                $('imporSimpan').textContent = 'Impor ' + angka(d.valid) + ' data ' + nama;
                $('imporRincianValid').textContent = angka(d.baru) + ' data baru · ' + angka(d.diperbarui) + ' diperbarui.';
                langkah('valid');
                return;
            }

            $('imporRingkas').textContent = angka(d.valid) + ' baris valid · ' + angka(d.gagal) + ' baris perlu diperbaiki';
            $('imporKolomNama').textContent = d.kolom_nama || 'Nama';

            const tbody = $('imporMasalah');
            tbody.textContent = '';
            (d.masalah || []).forEach((m) => {
                const tr = document.createElement('tr');
                [[m.baris, 'py-3.5 pr-4 text-slate-500 align-top'], [m.nama || '—', 'py-3.5 pr-4 text-slate-700 align-top'], [m.pesan, 'py-3.5 text-red-600 align-top']].forEach((c) => {
                    const td = document.createElement('td');
                    td.className = c[1];
                    td.textContent = c[0];
                    tr.appendChild(td);
                });
                tbody.appendChild(tr);
            });

            const catatan = $('imporCatatan');
            const terpotong = d.gagal > (d.masalah || []).length;
            catatan.textContent = terpotong ? 'Hanya ' + angka(d.masalah.length) + ' masalah pertama yang ditampilkan.' : '';
            catatan.classList.toggle('hidden', !terpotong);
            langkah('detail');
        }

        // Tahap 3 -> 4: simpan.
        async function simpan() {
            if (!berkas || sibuk) return;
            setSibuk(true, 'Menyimpan data…');
            try {
                const d = await kirim(cfg.simpanUrl, {});
                adaPerubahan = d.valid > 0;

                if (d.gagal > 0) { tampilHasil(d); return; }

                const nama = (cfg.judul || 'data').toLowerCase();
                $('imporPesanSukses').textContent = 'Perubahan ' + nama + ' telah tercatat: '
                    + angka(d.baru) + ' data baru, ' + angka(d.diperbarui) + ' diperbarui.';
                langkah('sukses');
            } catch (e) {
                galat(e.message);
            } finally {
                setSibuk(false);
            }
        }

        // ---- pemicu ----
        document.addEventListener('click', function (e) {
            const pemicu = e.target.closest('[data-impor]');
            if (!pemicu) return;
            e.preventDefault();
            buka({
                judul: pemicu.dataset.judul,
                periksaUrl: pemicu.dataset.periksaUrl,
                simpanUrl: pemicu.dataset.simpanUrl,
                templateUrl: pemicu.dataset.templateUrl,
                daftarUrl: pemicu.dataset.daftarUrl,
                maks: parseInt(pemicu.dataset.maks, 10) || 2000,
            });
        });

        modal.addEventListener('click', function (e) { if (e.target === modal) tutup(); });
        modal.querySelectorAll('[data-impor-tutup]').forEach((el) => el.addEventListener('click', tutup));
        modal.querySelectorAll('[data-impor-ke-unggah]').forEach((el) => el.addEventListener('click', keUnggah));
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup();
        });

        input.addEventListener('change', () => pilih(input.files[0]));
        $('imporMulai').addEventListener('click', () => input.click());
        $('imporValidasi').addEventListener('click', validasi);
        $('imporSimpan').addEventListener('click', simpan);
        $('imporLihat').addEventListener('click', () => { window.location.href = cfg.daftarUrl; });

        ['dragenter', 'dragover'].forEach((n) => zona.addEventListener(n, (ev) => { ev.preventDefault(); zona.classList.add('bg-[#EDF4FC]'); }));
        ['dragleave', 'drop'].forEach((n) => zona.addEventListener(n, (ev) => { ev.preventDefault(); zona.classList.remove('bg-[#EDF4FC]'); }));
        zona.addEventListener('drop', (ev) => { if (ev.dataTransfer.files.length) pilih(ev.dataTransfer.files[0]); });
    })();
</script>
