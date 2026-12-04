@props(['values'])
<details class="chart-values">
    <summary>Lihat angka grafik</summary>
    <dl>
        @forelse ($values as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ number_format($value, 0, ',', '.') }}</dd></div>
        @empty
            <div><dt>Belum ada data.</dt></div>
        @endforelse
    </dl>
</details>
