{{--
    Pop-up ekspor data: pilih format -> berkas dibuat dan diunduh -> "Ekspor siap".
    Dibuka oleh tombol ber-atribut data-ekspor (lihat partials/aksi-header).
--}}
<div id="modalEkspor" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4"
     role="dialog" aria-modal="true" aria-labelledby="eksporJudul">
    <div class="relative w-full max-w-[420px] max-h-[92vh] overflow-y-auto rounded-3xl bg-white p-7 shadow-2xl">
        <button type="button" data-ekspor-tutup aria-label="Tutup"
                class="absolute right-6 top-6 z-10 text-slate-400 hover:text-slate-700 cursor-pointer">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div id="eksporGalat" role="alert" class="hidden mb-5 mr-8 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold leading-relaxed text-red-700"></div>

        {{-- 1. pilih format --}}
        <section data-ekspor-langkah="pilih">
            <h2 id="eksporJudul" class="font-heading text-xl font-extrabold text-[#0F2A5C]">Format ekspor</h2>
            <p id="eksporKet" class="text-xs text-slate-500 mt-1 mb-5"></p>
            <div class="space-y-3">
                @foreach (['xlsx' => 'Excel (.xlsx)', 'csv' => 'CSV (.csv)', 'pdf' => 'PDF (.pdf)'] as $fmt => $label)
                    <button type="button" data-format="{{ $fmt }}"
                            class="w-full rounded-xl bg-[#E9F2FD] hover:bg-blue-100 py-3.5 text-xs sm:text-[13px] font-bold text-[#0066FF] transition cursor-pointer">{{ $label }}</button>
                @endforeach
            </div>
        </section>

        {{-- 2. sedang dibuat --}}
        <section data-ekspor-langkah="proses" class="hidden py-10 flex-col items-center gap-3">
            <svg class="w-8 h-8 animate-spin text-[#0066FF]" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <span class="text-xs font-semibold text-slate-600">Menyiapkan berkas…</span>
        </section>

        {{-- 3. siap --}}
        <section data-ekspor-langkah="siap" class="hidden">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 id="eksporSiapJudul" class="font-heading text-xl font-extrabold text-[#0F2A5C] mt-5"></h2>
            <p id="eksporSiapKet" class="text-xs sm:text-[13px] leading-relaxed text-slate-500 mt-4 mb-8 break-words"></p>
            <button type="button" data-ekspor-tutup
                    class="w-full rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Selesai</button>
            <button type="button" data-ekspor-kembali
                    class="mt-4 w-full text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">Kembali</button>
        </section>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modalEkspor');
        if (!modal || modal.dataset.siap) return;
        modal.dataset.siap = '1';
        const $ = (id) => document.getElementById(id);
        let cfg = null;
        let sibuk = false;

        function langkah(nama) {
            $('eksporGalat').classList.add('hidden');
            modal.querySelectorAll('[data-ekspor-langkah]').forEach((el) => {
                const aktif = el.dataset.eksporLangkah === nama;
                el.classList.toggle('hidden', !aktif);
                if (el.dataset.eksporLangkah === 'proses') el.classList.toggle('flex', aktif);
            });
        }

        function galat(pesan) {
            const g = $('eksporGalat');
            g.textContent = pesan;
            g.classList.remove('hidden');
        }

        function tutup() {
            if (sibuk) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function ekspor(format) {
            if (sibuk) return;
            sibuk = true;
            langkah('proses');

            const url = new URL(cfg.url, window.location.origin);
            url.searchParams.set('format', format);
            if (cfg.q) url.searchParams.set('q', cfg.q);

            try {
                let res;
                try {
                    res = await fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json, application/octet-stream;q=0.9, */*;q=0.8', 'X-Requested-With': 'XMLHttpRequest' } });
                } catch (e) {
                    throw new Error('Tidak dapat terhubung ke server. Periksa koneksi Anda, lalu coba lagi.');
                }

                if (!res.ok) {
                    let pesan = null;
                    try { pesan = (await res.json()).message; } catch (e) { /* bukan JSON */ }
                    if (res.status === 403) pesan = 'Anda tidak memiliki akses untuk mengekspor data ini.';
                    throw new Error(pesan || 'Berkas gagal dibuat. Silakan coba lagi.');
                }

                const blob = await res.blob();
                const disposisi = res.headers.get('Content-Disposition') || '';
                const cocok = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(disposisi);
                const nama = cocok ? decodeURIComponent(cocok[1]) : 'ekspor.' + format;

                const tautan = document.createElement('a');
                tautan.href = URL.createObjectURL(blob);
                tautan.download = nama;
                document.body.appendChild(tautan);
                tautan.click();
                tautan.remove();
                setTimeout(() => URL.revokeObjectURL(tautan.href), 10000);

                $('eksporSiapJudul').textContent = 'Ekspor ' + format.toUpperCase() + ' siap';
                $('eksporSiapKet').textContent = 'Berkas ' + nama + ' sedang diunduh. Periksa folder unduhan perangkat Anda.';
                langkah('siap');
            } catch (e) {
                langkah('pilih');
                galat(e.message);
            } finally {
                sibuk = false;
            }
        }

        document.addEventListener('click', function (e) {
            const t = e.target.closest('[data-ekspor]');
            if (!t) return;
            e.preventDefault();
            cfg = { url: t.dataset.url, q: t.dataset.q || '' };
            $('eksporJudul').textContent = 'Ekspor ' + (t.dataset.judul || 'data');
            $('eksporKet').textContent = cfg.q ? 'Hasil pencarian "' + cfg.q + '". Pilih format berkas.' : 'Pilih format berkas yang diinginkan.';
            langkah('pilih');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
        modal.querySelectorAll('[data-ekspor-tutup]').forEach((el) => el.addEventListener('click', tutup));
        modal.querySelectorAll('[data-ekspor-kembali]').forEach((el) => el.addEventListener('click', () => langkah('pilih')));
        modal.querySelectorAll('[data-format]').forEach((el) => el.addEventListener('click', () => ekspor(el.dataset.format)));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    })();
</script>
