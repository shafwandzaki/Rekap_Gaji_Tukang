<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Rekap Gaji Tukang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#131315] text-white min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm p-6">
        <h1 class="text-xl font-semibold mb-1">Rekap Gaji Tukang</h1>
        <p class="text-sm mb-6">Silakan masuk untuk melanjutkan</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="flex flex-col gap-2">
                <input id="email" placeholder="Email" type="email" name="email" value="{{ old('email') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none px-3 py-2 mb-1" required autofocus>
                @error('email')
                    <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                @enderror

                <div x-data="{ show: false }" class="relative">
                    <input  :type="show ? 'text' : 'password'" placeholder="Password" name="password"
                        class="w-full bg-white/5 border border-white/10 rounded-lg text-white focus:outline-none px-3 py-2 mb-1" required>

                    <button
                        type="button"
                        @click="show = !show"
                        :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-white">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.6 21.6 0 0 1 5.06-6.06M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a21.7 21.7 0 0 1-3.22 4.44M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                            <path d="M1 1l22 22" />
                        </svg>
                    </button>
                    @error('password')
                        <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm mt-3 mb-5">
                <input type="checkbox" name="ingat"> Ingat saya
            </label>

            <button type="submit"
                    class="w-full bg-blue-700 text-white rounded-lg py-2 font-medium">
                Masuk
            </button>
        </form>
    </div>

</body>
</html>