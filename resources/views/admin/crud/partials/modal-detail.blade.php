{{--
    Pop-up detail data (ikon mata di kolom Aksi). Dibuka oleh tautan ber-atribut data-detail
    yang href-nya halaman detail; datanya dimuat lewat fetch (JSON). Tanpa JavaScript,
    tautan tetap membuka halaman detail biasa.
--}}
<div id="modalDetail" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4"
     role="dialog" aria-modal="true" aria-labelledby="detailJudul">
    <div class="relative w-full max-w-[560px] max-h-[92vh] overflow-y-auto rounded-3xl bg-white p-7 shadow-2xl">
        <button type="button" data-detail-tutup aria-label="Tutup"
                class="absolute right-6 top-6 text-slate-400 hover:text-slate-700 cursor-pointer">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <h2 id="detailJudul" class="font-heading text-xl font-extrabold text-[#0F2A5C] pr-8">Detail</h2>
        <p id="detailSub" class="text-xs text-slate-500 mt-1 mb-6"></p>

        <div id="detailMuat" class="py-12 flex flex-col items-center gap-3">
            <svg class="w-7 h-7 animate-spin text-[#0066FF]" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <span class="text-xs font-semibold text-slate-500">Memuat detail…</span>
        </div>

        <div id="detailGalat" role="alert" class="hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700"></div>

        <dl id="detailIsi" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-x-5"></dl>

        <div class="mt-4 grid grid-cols-3 gap-4">
            <button type="button" data-detail-tutup id="detailTutup"
                    style="grid-column: 1 / -1"
                    class="inline-flex items-center justify-center rounded-xl bg-[#E9F2FD] hover:bg-blue-100 py-3.5 text-xs sm:text-[13px] font-bold text-[#0066FF] transition cursor-pointer">Tutup</button>
            <a id="detailUbah" href="#"
               class="hidden col-span-2 items-center justify-center rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition">Ubah data</a>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modalDetail');
        if (!modal || modal.dataset.siap) return;
        modal.dataset.siap = '1';
        const $ = (id) => document.getElementById(id);
        let nomor = 0; // abaikan respons lama bila pop-up dibuka ulang

        function tutup() {
            nomor++;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function buka(url) {
            const saya = ++nomor;
            $('detailJudul').textContent = 'Detail';
            $('detailSub').textContent = '';
            $('detailIsi').classList.add('hidden');
            $('detailIsi').textContent = '';
            $('detailGalat').classList.add('hidden');
            $('detailMuat').classList.remove('hidden');
            $('detailUbah').classList.remove('inline-flex');
            $('detailUbah').classList.add('hidden');
            $('detailTutup').style.gridColumn = '1 / -1';
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            try {
                const res = await fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error(res.status === 403 ? 'Anda tidak memiliki akses untuk melihat data ini.' : 'Data tidak dapat dimuat. Silakan coba lagi.');
                const d = await res.json();
                if (saya !== nomor) return;

                $('detailJudul').textContent = d.judul;
                $('detailSub').textContent = d.subjudul || '';

                const isi = $('detailIsi');
                (d.rows || []).forEach((r) => {
                    const wrap = document.createElement('div');
                    wrap.className = 'mb-5' + (r.wide ? ' sm:col-span-2' : '');
                    const dt = document.createElement('dt');
                    dt.className = 'block text-xs font-bold text-[#0F2A5C] mb-2';
                    dt.textContent = r.label;
                    const dd = document.createElement('dd');
                    dd.className = 'w-full bg-[#F5F9FF] rounded-2xl px-4 py-3 text-xs sm:text-sm text-slate-700 break-words';
                    dd.innerHTML = r.html; // HTML sudah di-escape oleh server
                    wrap.append(dt, dd);
                    isi.appendChild(wrap);
                });
                isi.classList.remove('hidden');

                if (d.ubah) {
                    $('detailUbah').href = d.ubah;
                    $('detailUbah').toggleAttribute('data-form-popup', !!d.popup);
                    $('detailUbah').classList.replace('hidden', 'inline-flex');
                    $('detailTutup').style.gridColumn = 'span 1';
                }
            } catch (e) {
                if (saya !== nomor) return;
                const g = $('detailGalat');
                g.textContent = e.message || 'Data tidak dapat dimuat.';
                g.classList.remove('hidden');
            } finally {
                if (saya === nomor) $('detailMuat').classList.add('hidden');
            }
        }

        document.addEventListener('click', function (e) {
            const a = e.target.closest('[data-detail]');
            if (!a) return;
            e.preventDefault();
            buka(a.getAttribute('href'));
        });
        // Ubah lewat pop-up: tutup pop-up detail, pop-up form dibuka oleh modal-form.
        $('detailUbah').addEventListener('click', () => { if ($('detailUbah').hasAttribute('data-form-popup')) tutup(); });
        modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
        modal.querySelectorAll('[data-detail-tutup]').forEach((el) => el.addEventListener('click', tutup));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    })();
</script>
