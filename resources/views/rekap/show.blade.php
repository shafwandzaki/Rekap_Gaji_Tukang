@extends('app')

@section('isi')

    <a href="{{ route('rekap.index') }}" class="mb-4 inline-block text-2xl font-semibold text-gray-300 hover:text-white">
        &larr; Detail Rekap
    </a>

    <div class="mb-4">
        <h1 class="text-xl font-bold">{{ $rekap->proyek->nama }}</h1>
        <p class="text-sm text-gray-400">
            {{ $rekap->tanggal_mulai->format('d/m/Y') }}
            @if (! $rekap->tanggal_mulai->isSameDay($rekap->tanggal_selesai))
                s/d {{ $rekap->tanggal_selesai->format('d/m/Y') }}
            @endif
        </p>
    </div>

    <div class="overflow-x-auto rounded-xl border border-white/10">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-gray-300">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">Hari</th>
                    <th class="px-4 py-3 text-right">Gaji Harian</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach ($rekap->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->nama }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $item->jabatan }}</td>
                        <td class="px-4 py-3">{{ rtrim(rtrim(number_format($item->hari, 1, ',', '.'), '0'), ',') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($item->gaji_harian, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach

                @foreach ($rekap->tambahans as $t)
                    <tr class="bg-white/5">
                        <td colspan="4" class="px-4 py-3 text-center">{{ $t->keterangan }}</td>
                        <td class="px-4 py-3 text-right {{ $t->tipe === 'potong' ? 'text-red-300' : '' }}">
                            {{ $t->tipe === 'potong' ? '-' : '' }}{{ number_format($t->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t border-white/20 font-semibold">
                    <td colspan="4" class="px-4 py-3 text-center">Total</td>
                    <td class="px-4 py-3 text-right">{{ number_format($rekap->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    @php
    // Nama file gambar: karakter terlarang (mis. "/" pada F1/22) diganti "-"
    $namaBersih = preg_replace('/[\\\\\/:*?"<>|]+/', '-', $rekap->proyek->nama);
    $namaGambar = "Rekap {$namaBersih} {$rekap->tanggal_mulai->format('Y-m-d')}.png";

    // Teks periode, sama seperti di Excel
    $periode = $rekap->tanggal_mulai->isSameDay($rekap->tanggal_selesai)
        ? $rekap->tanggal_selesai->format('d/m/Y')
        : $rekap->tanggal_mulai->format('d/m') . ' s/d ' . $rekap->tanggal_selesai->format('d/m/Y');

    // Gaya sel tabel gambar
    $sel = 'border:1px solid #000;padding:6px 8px;';
@endphp

<script>
    function tombolGambar(namaFile) {
        return {
            proses: false,
            async unduh() {
                this.proses = true;
                try {
                    await window.eksporGambar(this.$refs.area, namaFile);
                } catch (e) {
                    console.error(e);
                    alert('Gagal membuat gambar. Coba lagi.');
                }
                this.proses = false;
            },
        };
    }
</script>

<div x-data="tombolGambar(@js($namaGambar))">

    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('rekap.export', $rekap) }}"
           class="rounded-lg border border-white/20 px-5 py-2 text-sm hover:bg-white/5">
            Export XLS
        </a>

        <button type="button" @click="unduh()" :disabled="proses"
                class="rounded-lg border border-white/20 px-5 py-2 text-sm hover:bg-white/5 disabled:opacity-50">
            <span x-show="!proses">Export Gambar</span>
            <span x-show="proses" x-cloak>Memproses...</span>
        </button>

        <a href="{{ route('rekap.edit', $rekap) }}"
           class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-500">
            Edit
        </a>

        <form method="POST" action="{{ route('rekap.destroy', $rekap) }}"
              onsubmit="return confirm('Hapus rekap ini? Tindakan tidak bisa dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-500">
                Hapus
            </button>
        </form>
    </div>

    {{-- Tabel versi gambar (tersembunyi di luar layar, hanya untuk difoto) --}}
    <div style="position:absolute;left:-9999px;top:0;" aria-hidden="true">
        <div x-ref="area"
             style="background:#fff;color:#000;padding:16px;width:620px;font-family:Calibri,Arial,sans-serif;">
            <table style="width:100%;border-collapse:collapse;font-size:15px;">
                <tr>
                    <td colspan="5" style="{{ $sel }}text-align:center;font-weight:bold;font-size:18px;">
                        Proyek {{ $rekap->proyek->nama }}
                    </td>
                </tr>
                <tr>
                    <td colspan="5" style="{{ $sel }}text-align:center;">{{ $periode }}</td>
                </tr>
                <tr style="background:#e7e6e6;font-weight:bold;">
                    <td style="{{ $sel }}text-align:center;">Nama</td>
                    <td style="{{ $sel }}text-align:center;">Jabatan</td>
                    <td style="{{ $sel }}text-align:center;">Hari</td>
                    <td style="{{ $sel }}text-align:center;">Gaji</td>
                    <td style="{{ $sel }}text-align:center;">Total Gaji</td>
                </tr>

                @foreach ($rekap->items as $item)
                    <tr>
                        <td style="{{ $sel }}text-align:center;">{{ $item->nama }}</td>
                        <td style="{{ $sel }}text-align:center;">{{ $item->jabatan }}</td>
                        <td style="{{ $sel }}text-align:center;">{{ rtrim(rtrim(number_format($item->hari, 1, ',', '.'), '0'), ',') }}</td>
                        <td style="{{ $sel }}text-align:right;white-space:nowrap;">Rp {{ number_format($item->gaji_harian, 0, ',', '.') }}</td>
                        <td style="{{ $sel }}text-align:right;white-space:nowrap;">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach

                @foreach ($rekap->tambahans as $t)
                    <tr>
                        <td colspan="4" style="{{ $sel }}text-align:center;">{{ $t->keterangan }}</td>
                        <td style="{{ $sel }}text-align:right;white-space:nowrap;{{ $t->tipe === 'potong' ? 'color:#c00;' : '' }}">
                            {{ $t->tipe === 'potong' ? '-' : '' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

                <tr style="font-weight:bold;">
                    <td colspan="4" style="{{ $sel }}text-align:center;">Total</td>
                    <td style="{{ $sel }}text-align:right;white-space:nowrap;">Rp {{ number_format($rekap->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
    </div>

</div>

@endsection