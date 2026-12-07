<x-guest-layout>
    @if (session('toast_warning'))
        <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-medium text-amber-800 leading-relaxed">
            {{ session('toast_warning') }}
        </div>
    @endif

    <div class="mb-4 text-xs text-slate-600 leading-relaxed">
        {{ __('Terima kasih telah mendaftar! Sebelum melanjutkan, silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan ke email Anda. Jika belum menerima email, kami dapat mengirimkannya kembali.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 font-medium text-xs text-emerald-700 leading-relaxed">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.') }}
        </div>
    @endif

    @if (app()->environment('local') && config('mail.default') === 'log')
        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-[11px] text-slate-500 leading-relaxed">
            Mode lokal aktif (<code class="font-mono text-slate-700">MAIL_MAILER=log</code>): tautan verifikasi dicatat ke <code class="font-mono text-slate-700">storage/logs/laravel.log</code>, bukan dikirim ke inbox email eksternal.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Kirim Ulang Email Verifikasi') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-xs font-medium text-slate-600 hover:text-slate-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#ff6b00]">
                {{ __('Keluar') }}
            </button>
        </form>
    </div>
</x-guest-layout>
