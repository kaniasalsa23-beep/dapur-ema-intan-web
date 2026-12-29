<div class="space-y-2">
    <div class="flex items-center justify-between gap-2">
        <label for="captcha-input-{{ $context }}" class="text-xs font-bold text-padi uppercase tracking-wider">Verifikasi Keamanan (CAPTCHA)</label>
        <button type="button" data-refresh-captcha="{{ $context }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-sawah hover:text-padi transition-colors">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            Refresh CAPTCHA
        </button>
    </div>
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
        <div id="captcha-box-{{ $context }}" class="rounded-xl overflow-hidden shrink-0 flex items-center justify-center bg-beras-kartu border border-padi/15 h-[54px] min-w-[190px]">
            {!! $captchaSvg !!}
        </div>
        <input id="captcha-input-{{ $context }}"
               name="captcha"
               type="text"
               required
               autocomplete="off"
               maxlength="8"
               class="flex-1 px-4 py-3.5 rounded-xl bg-white border border-padi/20 text-sm font-bold tracking-[0.22em] uppercase text-padi focus:outline-none focus:ring-2 focus:ring-emas/55"
               placeholder="Ketik kode">
    </div>
    @error('captcha')
        <p class="text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
    @enderror
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener("click", async (e) => {
                const btn = e.target.closest("[data-refresh-captcha]");
                if (!btn) return;
                const ctx = btn.dataset.refreshCaptcha;
                const box = document.getElementById(`captcha-box-${ctx}`);
                const inp = document.getElementById(`captcha-input-${ctx}`);
                btn.disabled = true;
                try {
                    const res = await fetch(`/captcha/${encodeURIComponent(ctx)}`, {
                        headers: { "Accept": "application/json" }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        box.innerHTML = data.svg;
                        if (inp) { inp.value = ""; inp.focus(); }
                    }
                } finally {
                    btn.disabled = false;
                }
            });
        </script>
    @endpush
@endonce
