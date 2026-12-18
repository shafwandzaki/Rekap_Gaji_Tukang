<h2 class="mb-4 font-semibold">Form Jabatan</h2>

<div class="max-w-md">
    <label for="nama" class="mb-1 block text-sm text-gray-300">Nama Jabatan</label>
    <input
        id="nama"
        type="text"
        name="nama"
        value="{{ old('nama', $jabatan->nama ?? '') }}"
        placeholder="Contoh: Mandor"
        class="w-full rounded-lg border bg-[#1c1c1e] px-4 py-2.5 text-base text-white sm:text-sm
               {{ $errors->has('nama') ? 'border-red-500/60' : 'border-white/10' }}"
        autofocus
    >
    @error('nama')
        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
    @enderror
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit"
            class="rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-500">
        Simpan
    </button>
    <a href="{{ route('jabatan.index') }}"
       class="rounded-lg bg-gray-200 px-6 py-2.5 text-sm font-semibold text-black transition-colors hover:bg-gray-300">
        Batal
    </a>
</div>