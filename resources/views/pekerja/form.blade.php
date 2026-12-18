<h2 class="mb-4 font-semibold">Form Pekerja</h2>

<div class="grid gap-6 md:grid-cols-2">

    {{-- Nama Pekerja --}}
    <div>
        <label for="nama" class="mb-1 block text-sm text-gray-300">Nama Pekerja</label>
        <input
            id="nama"
            type="text"
            name="nama"
            value="{{ old('nama', $pekerja->nama ?? '') }}"
            class="w-full rounded-lg border bg-[#1c1c1e] px-4 py-2.5 text-sm text-white
                   {{ $errors->has('nama') ? 'border-red-500/60' : 'border-white/10' }}"
            autofocus
        >
        @error('nama')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>

    {{-- Jabatan --}}
        {{-- Jabatan (dari menu Jabatan) --}}
    <div>
        <label for="jabatan_id" class="mb-1 block text-sm text-gray-300">Jabatan</label>
        <select
            id="jabatan_id"
            name="jabatan_id"
            class="w-full rounded-lg border bg-[#1c1c1e] px-4 py-2.5 text-sm text-white
                   {{ $errors->has('jabatan_id') ? 'border-red-500/60' : 'border-white/10' }}">
            <option value="">Pilih Jabatan</option>
            @foreach ($jabatans as $j)
                <option value="{{ $j->id }}"
                    @selected((string) old('jabatan_id', $pekerja->jabatan_id ?? '') === (string) $j->id)>
                    {{ $j->nama }}
                </option>
            @endforeach
        </select>
        @error('jabatan_id')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
        @if ($jabatans->isEmpty())
            <p class="mt-1 text-xs text-yellow-300">
                Belum ada jabatan. <a href="{{ route('jabatan.create') }}" class="underline">Tambah jabatan</a> dulu.
            </p>
        @endif
    </div>

    {{-- Gaji harian --}}
    <div>
        <label for="gaji_harian" class="mb-1 block text-sm text-gray-300">Gaji Harian (Rp)</label>
        <input
            id="gaji_harian"
            type="number"
            min="0"
            inputmode="numeric"
            name="gaji_harian"
            placeholder="0"
            value="{{ old('gaji_harian', $pekerja->gaji_harian ?? '') }}"
            class="w-full rounded-lg border bg-[#1c1c1e] px-4 py-2.5 text-sm text-white
                   {{ $errors->has('gaji_harian') ? 'border-red-500/60' : 'border-white/10' }}"
        >
        @error('gaji_harian')
            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit"
            class="rounded-lg bg-green-600 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-green-500">
        Simpan
    </button>
    <a href="{{ route('pekerja.index') }}"
       class="rounded-lg bg-gray-200 px-6 py-2.5 text-sm font-semibold text-black transition-colors hover:bg-gray-300">
        Batal
    </a>
</div>