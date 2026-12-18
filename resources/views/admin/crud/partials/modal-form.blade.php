{{--
    Pop-up tambah/ubah data (semua resource; matikan per resource dengan 'form_popup' => false di config/crud.php).
    Dibuka oleh tautan ber-atribut data-form-popup (href-nya halaman create/edit); isian form
    dimuat lewat fetch (JSON) dan disimpan lewat fetch juga. Tanpa JavaScript, tautan tetap
    membuka halaman form biasa.
--}}
<div id="modalForm" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4"
     role="dialog" aria-modal="true" aria-labelledby="formJudul">
    <form id="formPopup" method="POST" novalidate
          style="max-width: 720px; max-height: 92vh"
          class="relative w-full overflow-y-auto rounded-3xl bg-white p-7 shadow-2xl">
        @csrf
        <button type="button" data-form-tutup aria-label="Tutup"
                class="absolute right-6 top-6 text-slate-400 hover:text-slate-700 cursor-pointer">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <h2 id="formJudul" class="font-heading text-xl font-extrabold text-[#0F2A5C] pr-8">Tambah</h2>
        <p id="formSub" class="text-xs text-slate-500 mt-1 mb-6"></p>

        <div id="formMuat" class="py-12 flex flex-col items-center gap-3">
            <svg class="w-7 h-7 animate-spin text-[#0066FF]" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <span class="text-xs font-semibold text-slate-500">Memuat form…</span>
        </div>

        <div id="formGalat" role="alert" class="hidden mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700"></div>

        <div id="formIsi" class="hidden"></div>

        <div class="mt-2 flex gap-4">
            <button type="button" data-form-tutup
                    class="flex-1 inline-flex items-center justify-center rounded-xl bg-[#E9F2FD] hover:bg-blue-100 py-3.5 text-xs sm:text-[13px] font-bold text-[#0066FF] transition cursor-pointer">Batal</button>
            <button type="submit" id="formSimpan" disabled
                    style="flex: 2 1 0%"
                    class="inline-flex items-center justify-center rounded-xl bg-[#0066FF] hover:bg-[#0052CC] py-3.5 text-xs sm:text-[13px] font-bold text-white transition cursor-pointer">Simpan data</button>
        </div>
    </form>
</div>

<style>
    /* Ditulis di sini agar tidak bergantung pada hasil build Tailwind. */
    #formSimpan:disabled { opacity: .6; cursor: not-allowed; }
    #modalForm svg.animate-spin { animation: formputar 1s linear infinite; }
    @keyframes formputar { to { transform: rotate(360deg); } }
</style>

<script>
    (function () {
        const modal = document.getElementById('modalForm');
        if (!modal || modal.dataset.siap) return;
        modal.dataset.siap = '1';
        const $ = (id) => document.getElementById(id);
        const form = $('formPopup');
        const header = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
        let nomor = 0; // abaikan respons lama bila pop-up dibuka ulang

        function tutup() {
            nomor++;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function tampilGalat(pesan) {
            const g = $('formGalat');
            g.textContent = pesan;
            g.classList.remove('hidden');
        }

        function bersihGalat() {
            $('formGalat').classList.add('hidden');
            form.querySelectorAll('[data-galat]').forEach((el) => { el.textContent = ''; el.classList.add('hidden'); });
        }

        async function buka(url) {
            const saya = ++nomor;
            $('formJudul').textContent = 'Memuat…';
            $('formSub').textContent = '';
            $('formIsi').classList.add('hidden');
            $('formIsi').textContent = '';
            $('formSimpan').disabled = true;
            bersihGalat();
            $('formMuat').classList.remove('hidden');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            try {
                const res = await fetch(url, { credentials: 'same-origin', headers: header });
                if (!res.ok) throw new Error(res.status === 403 ? 'Anda tidak memiliki akses untuk mengubah data ini.' : 'Form tidak dapat dimuat. Silakan coba lagi.');
                const d = await res.json();
                if (saya !== nomor) return;

                $('formJudul').textContent = d.judul;
                $('formSub').textContent = d.subjudul || '';
                form.dataset.aksi = d.aksi;
                form.dataset.metode = d.metode;
                $('formIsi').innerHTML = d.html; // HTML sudah di-escape oleh server (Blade)
                $('formIsi').classList.remove('hidden');
                $('formSimpan').disabled = false;

                const pertama = $('formIsi').querySelector('input:not([type=hidden]), select, textarea');
                if (pertama) pertama.focus();
            } catch (e) {
                if (saya !== nomor) return;
                tampilGalat(e.message || 'Form tidak dapat dimuat.');
            } finally {
                if (saya === nomor) $('formMuat').classList.add('hidden');
            }
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!form.dataset.aksi) return;

            const saya = ++nomor;
            bersihGalat();
            const tombol = $('formSimpan');
            const label = tombol.textContent;
            tombol.disabled = true;
            tombol.textContent = 'Menyimpan…';

            try {
                const fd = new FormData(form);
                if (form.dataset.metode === 'PUT') fd.append('_method', 'PUT');

                const res = await fetch(form.dataset.aksi, { method: 'POST', body: fd, credentials: 'same-origin', headers: header });
                let d = {};
                try { d = await res.json(); } catch (_) {}
                if (saya !== nomor) return;

                if (res.ok && d.redirect) {
                    window.location.href = d.redirect; // halaman daftar menampilkan pesan sukses
                    return;
                }

                if (res.status === 422 && d.errors) {
                    let ada = false;
                    Object.entries(d.errors).forEach(([kunci, pesan]) => {
                        const el = form.querySelector('[data-galat="' + kunci.split('.')[0] + '"]');
                        if (el && !el.textContent) {
                            el.textContent = [].concat(pesan)[0];
                            el.classList.remove('hidden');
                            ada = true;
                        }
                    });
                    tampilGalat(ada ? 'Periksa kembali isian yang ditandai.' : (d.message || 'Data tidak valid.'));
                } else if (res.status === 403) {
                    tampilGalat('Anda tidak memiliki akses untuk menyimpan data ini.');
                } else if (res.status === 419) {
                    tampilGalat('Sesi habis. Muat ulang halaman lalu coba lagi.');
                } else {
                    tampilGalat(d.message || 'Data tidak dapat disimpan. Silakan coba lagi.');
                }
            } catch (_) {
                if (saya === nomor) tampilGalat('Tidak dapat terhubung ke server. Silakan coba lagi.');
            } finally {
                if (saya === nomor) {
                    tombol.disabled = false;
                    tombol.textContent = label;
                }
            }
        });

        document.addEventListener('click', function (e) {
            const a = e.target.closest('[data-form-popup]');
            if (!a) return;
            e.preventDefault();
            buka(a.getAttribute('href'));
        });
        modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
        modal.querySelectorAll('[data-form-tutup]').forEach((el) => el.addEventListener('click', tutup));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    })();
</script>
