@extends('app')

@section('judul', 'Jabatan')

@section('isi')

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Jabatan</h1>
        <a href="{{ route('jabatan.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-500">
            + Tambah
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-white/10">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-gray-400">
                <tr>
                    <th class="px-4 py-3">Nama Jabatan</th>
                    <th class="px-4 py-3">Jumlah Pekerja</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($jabatans as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->nama }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $item->pekerjas_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('jabatan.edit', $item) }}"
                                   class="rounded-lg border border-white/10 px-3 py-1.5 text-blue-400 transition-colors hover:bg-white/5">
                                    Edit
                                </a>

                                @if ($item->pekerjas_count > 0)
                                    <span class="cursor-not-allowed rounded-lg border border-white/10 px-3 py-1.5 text-gray-600"
                                          title="Masih dipakai pekerja">
                                        Hapus
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('jabatan.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus jabatan {{ addslashes($item->nama) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-500/30 px-3 py-1.5 text-red-300 transition-colors hover:bg-red-500/10">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500">Belum ada jabatan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection