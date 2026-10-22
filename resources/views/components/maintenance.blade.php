<main class="relative w-full max-w-3xl text-center">

        {{-- Background Glow --}}
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2
                    w-80 h-80 bg-white/4 blur-[100px] rounded-full
                    pointer-events-none">
        </div>

        <div class="relative z-10">

            {{-- Logo / Brand --}}
            {{-- <div class="flex items-center justify-center gap-3 mb-12">
                <span class="w-2 h-2 rounded-full bg-white shadow-[0_0_15px_#ffffff70]"></span>

                <span class="text-xs font-bold tracking-[0.35em] text-neutral-300 uppercase">
                    {{ config('app.name', 'YOUR WEBSITE') }}
                </span>
            </div> --}}

            {{-- Icon --}}
            <div class="animate-float mx-auto mb-8 flex h-24 w-24 items-center justify-center
                        rounded-[28px] border border-neutral-800 bg-neutral-900
                        shadow-2xl shadow-white/2">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="46" height="46" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.4"
                     stroke-linecap="round" stroke-linejoin="round"
                     class="text-white">

                    <circle cx="12" cy="12" r="3"/>

                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06
                             a2 2 0 1 1-2.83 2.83l-.06-.06
                             a1.65 1.65 0 0 0-1.82-.33
                             1.65 1.65 0 0 0-1 1.51V21
                             a2 2 0 1 1-4 0v-.09
                             a1.65 1.65 0 0 0-1.08-1.51
                             1.65 1.65 0 0 0-1.82.33l-.06.06
                             a2 2 0 1 1-2.83-2.83l.06-.06
                             A1.65 1.65 0 0 0 4.68 15
                             a1.65 1.65 0 0 0-1.51-1H3
                             a2 2 0 1 1 0-4h.09
                             a1.65 1.65 0 0 0 1.51-1.08
                             1.65 1.65 0 0 0-.33-1.82l-.06-.06
                             a2 2 0 1 1 2.83-2.83l.06.06
                             A1.65 1.65 0 0 0 9 4.68
                             a1.65 1.65 0 0 0 1-1.51V3
                             a2 2 0 1 1 4 0v.09
                             a1.65 1.65 0 0 0 1.08 1.51
                             1.65 1.65 0 0 0 1.82-.33l.06-.06
                             a2 2 0 1 1 2.83 2.83l-.06.06
                             A1.65 1.65 0 0 0 19.32 9
                             a1.65 1.65 0 0 0 1.51 1H21
                             a2 2 0 1 1 0 4h-.09
                             a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </div>

            {{-- Status Badge --}}
            <div class="inline-flex items-center gap-2 rounded-full border
                        border-neutral-800 bg-neutral-900/80 px-4 py-2 mb-7">

                <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse"></span>

                <span class="text-[10px] font-semibold tracking-[0.2em] text-neutral-300">
                    UNDER MAINTENANCE
                </span>
            </div>

            {{-- Heading --}}
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold
                       tracking-tight leading-[1.12]">
                Kami Sedang
                <span class="block mt-2 text-neutral-500">
                    Melakukan Perbaikan.
                </span>
            </h1>

            {{-- Description --}}
            <p class="mx-auto mt-6 max-w-lg text-sm sm:text-base
                      leading-8 text-neutral-400">
                Mohon maaf atas ketidaknyamanannya. Kami sedang melakukan
                pemeliharaan sistem untuk memberikan pengalaman yang lebih baik.
                Silakan kunjungi kembali beberapa saat lagi.
            </p>

            {{-- Progress --}}
            <div class="mx-auto mt-10 max-w-sm">

                <div class="mb-3 flex items-center justify-between text-[10px]
                            font-medium tracking-[0.18em] text-neutral-500">

                    <span>SYSTEM STATUS</span>
                    <span>IN PROGRESS</span>
                </div>

                <div class="h-1 w-full overflow-hidden rounded-full bg-neutral-800"
                     role="progressbar"
                     aria-label="Ilustrasi status pemeliharaan"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="65">

                    <div class="animate-progress h-full rounded-full bg-white"></div>
                </div>
            </div>

            {{-- Notice --}}
            <div class="mt-10 flex items-center justify-center gap-2 text-sm text-neutral-400">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="17" height="17" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.5"
                     stroke-linecap="round" stroke-linejoin="round">

                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>

                <span>Terima kasih atas kesabaran Anda.</span>
            </div>

            {{-- Footer --}}
            <footer class="mt-14 border-t border-neutral-800/80 pt-6">

                <p class="text-[10px] sm:text-xs tracking-[0.15em] text-neutral-600">
                    &copy; {{ date('Y') }}
                    {{ config('app.name', 'YOUR WEBSITE') }}.
                </p>

            </footer>

        </div>
    </main>