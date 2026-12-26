{{--
    Pop-up tiket bantuan (dari siapa + apa masalahnya). Gayanya sama dengan pop-up Google/lupa password.

    Variabel:
      $tiketTujuan : 'admin sekolah' (halaman login) atau 'Super Admin' (panel Admin)
      $tiketUser   : Pengguna yang sedang masuk, atau null untuk tamu

    Dibuka dengan: bukaTiket(event) pada tombol/tautan apa pun. Tiket dikirim ke POST /tiket-bantuan.
--}}
@php($tiketUser = $tiketUser ?? null)
<style>
    @keyframes tiketFadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes tiketScaleIn { from { opacity: 0; transform: translateY(10px) scale(.96); } to { opacity: 1; transform: none; } }
    #modalTiket { animation: tiketFadeIn .18s ease-out forwards; }
    #modalTiket > div { animation: tiketScaleIn .22s cubic-bezier(.16, 1, .3, 1) forwards; }
</style>

<div id="modalTiket" role="dialog" aria-modal="true" aria-labelledby="tiketJudul"
     class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-[440px] w-full p-6 sm:p-8 shadow-2xl border border-slate-100 my-auto">

        {{-- ====== FORM ====== --}}
        <div id="tiketForm">
            <div class="flex items-start justify-between gap-3">
                <div class="w-12 h-12 rounded-2xl bg-[#EDF4FC] text-[#0047AB] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <button type="button" data-tiket-tutup aria-label="Tutup pop-up"
                        class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <h3 id="tiketJudul" class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Hubungi {{ $tiketTujuan }}</h3>
            <p class="text-xs sm:text-[13px] text-slate-500 mt-2 leading-relaxed">
                Ceritakan masalah Anda. Pesan ini dibuat sebagai tiket dan dikirim ke email {{ $tiketTujuan }}.
            </p>

            <div id="tiketGalat" role="alert" class="hidden mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold leading-relaxed text-red-700"></div>

            <div class="mt-5 space-y-4">
                @if ($tiketUser)
                    <div class="rounded-xl bg-[#EDF4FC]/80 px-4 py-3 text-xs text-[#0047AB]">
                        <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Dari</span>
                        <span class="font-bold">{{ $tiketUser->nama_lengkap }}</span> &middot; {{ $tiketUser->email }}
                    </div>
                @else
                    <div>
                        <label for="tiketNama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Anda</label>
                        <input id="tiketNama" type="text" maxlength="100" autocomplete="name" placeholder="Nama lengkap"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none transition">
                    </div>
                    <div>
                        <label for="tiketEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Anda</label>
                        <input id="tiketEmail" type="email" maxlength="150" autocomplete="email" placeholder="nama@email.com"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none transition">
                    </div>
                @endif

                <div>
                    <label for="tiketMasalah" class="block text-xs font-semibold text-slate-700 mb-1.5">Apa masalahnya?</label>
                    <textarea id="tiketMasalah" rows="4" maxlength="2000" placeholder="Contoh: akun saya tidak bisa masuk sejak kemarin."
                              class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0047AB] focus:ring-3 focus:ring-[#0047AB]/15 bg-white text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none transition resize-none"></textarea>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center gap-2.5 pt-6">
                <button type="button" data-tiket-tutup
                        class="sm:w-32 py-3 px-4 rounded-xl bg-[#EDF4FC] hover:bg-blue-100/80 text-[#0047AB] font-semibold text-xs sm:text-sm transition cursor-pointer">Batal</button>
                <button type="button" id="tiketKirim"
                        class="flex-1 py-3 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] disabled:opacity-60 disabled:cursor-wait text-white font-semibold text-xs sm:text-sm shadow-sm shadow-blue-900/15 transition cursor-pointer">Kirim tiket</button>
            </div>
        </div>

        {{-- ====== TERKIRIM ====== --}}
        <div id="tiketSelesai" class="hidden">
            <div class="flex items-start justify-between gap-3">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <button type="button" data-tiket-tutup aria-label="Tutup pop-up"
                        class="p-1.5 -mr-1.5 -mt-1.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>
            <h3 class="font-heading text-xl sm:text-[22px] font-extrabold text-[#0F172A] tracking-tight mt-5">Tiket terkirim</h3>
            <p id="tiketPesan" class="text-xs sm:text-[13px] text-slate-500 mt-2.5 leading-relaxed"></p>
            <button type="button" data-tiket-tutup
                    class="w-full mt-7 py-3.5 px-5 rounded-xl bg-[#0047AB] hover:bg-blue-800 active:scale-[0.99] text-white font-semibold text-xs sm:text-sm shadow-sm transition cursor-pointer">Selesai</button>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modalTiket');
        if (!modal || modal.dataset.siap) return;
        modal.dataset.siap = '1';
        const $ = (id) => document.getElementById(id);
        const csrf = @json(csrf_token());
        const url = @json(route('tiket.store'));
        const login = @json(! $tiketUser);
        let sibuk = false;

        function galat(pesan) {
            const g = $('tiketGalat');
            g.textContent = pesan || '';
            g.classList.toggle('hidden', !pesan);
        }

        function tutup() {
            if (sibuk) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        window.bukaTiket = function (e) {
            if (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                e.preventDefault();
            }
            // Tutup pop-up lain di halaman login bila sedang terbuka.
            if (typeof closeModal === 'function') ['forgotPasswordModal', 'googleInfoModal'].filter((id) => document.getElementById(id)).forEach(closeModal);

            galat(null);
            $('tiketForm').classList.remove('hidden');
            $('tiketSelesai').classList.add('hidden');
            $('tiketMasalah').value = '';
            if (login) {
                // Bawa email yang sudah diketik di form login supaya tidak mengetik ulang.
                const emailLogin = document.getElementById('email');
                if (emailLogin && emailLogin.value && !$('tiketEmail').value) $('tiketEmail').value = emailLogin.value.trim();
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            setTimeout(() => (login && !$('tiketNama').value ? $('tiketNama') : $('tiketMasalah')).focus(), 50);
        };

        async function kirim() {
            if (sibuk) return;
            galat(null);

            const fd = new FormData();
            fd.append('masalah', $('tiketMasalah').value);
            if (login) { fd.append('nama', $('tiketNama').value); fd.append('email', $('tiketEmail').value); }

            sibuk = true;
            const tombol = $('tiketKirim');
            tombol.disabled = true;
            tombol.textContent = 'Mengirim…';

            try {
                let res;
                try {
                    res = await fetch(url, {
                        method: 'POST', body: fd, credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
                    });
                } catch (e) {
                    throw new Error('Tidak dapat terhubung ke server. Periksa koneksi Anda, lalu coba lagi.');
                }

                let d = null;
                try { d = await res.json(); } catch (e) { /* bukan JSON */ }

                if (!res.ok) {
                    let pesan = d && d.errors ? Object.values(d.errors)[0][0] : (d && d.message);
                    if (res.status === 419) pesan = 'Sesi halaman habis. Muat ulang halaman, lalu coba lagi.';
                    if (res.status === 429) pesan = 'Terlalu banyak percobaan. Tunggu sebentar, lalu coba lagi.';
                    throw new Error(pesan || 'Tiket gagal dikirim. Silakan coba lagi.');
                }

                $('tiketPesan').textContent = d.message;
                $('tiketForm').classList.add('hidden');
                $('tiketSelesai').classList.remove('hidden');
            } catch (e) {
                galat(e.message);
            } finally {
                sibuk = false;
                tombol.disabled = false;
                tombol.textContent = 'Kirim tiket';
            }
        }

        $('tiketKirim').addEventListener('click', kirim);
        modal.querySelectorAll('[data-tiket-tutup]').forEach((el) => el.addEventListener('click', tutup));
        modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutup(); });
    })();
</script>
