@extends('layouts.app')
@section('title', 'Administrasi Kependudukan')
@section('page-title', 'Administrasi Kependudukan Desa Yeh Kuning')

@section('content')
<div class="space-y-6" x-data="{ importModal: false }">
    {{-- Top Ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Total Penduduk</p>
            <p class="font-heading text-2xl font-extrabold text-slate-900 tabular-nums mt-1">{{ number_format($ringkasan['total']) }}</p>
        </div>
        <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Kepala Keluarga (KK)</p>
            <p class="font-heading text-2xl font-extrabold text-brand-700 tabular-nums mt-1">{{ number_format($ringkasan['kk']) }}</p>
        </div>
        <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Laki-laki</p>
            <p class="font-heading text-2xl font-extrabold text-slate-900 tabular-nums mt-1">{{ number_format($ringkasan['laki']) }}</p>
        </div>
        <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Perempuan</p>
            <p class="font-heading text-2xl font-extrabold text-accent-600 tabular-nums mt-1">{{ number_format($ringkasan['perempuan']) }}</p>
        </div>
    </div>

    {{-- Toolbar Filter & Actions --}}
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari NIK, No. KK, Nama..."
                       class="rounded-xl border-slate-200 text-sm py-2 px-3.5 w-full sm:w-64 focus:border-brand-600">
                <select name="banjar" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-sm py-2">
                    <option value="">Semua Banjar</option>
                    @foreach (config('simanda.banjar_list') as $b)
                        <option value="{{ $b }}" @selected(request('banjar') === $b)>{{ $b }}</option>
                    @endforeach
                </select>
                <select name="status_penduduk" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-sm py-2">
                    <option value="">Semua Status</option>
                    @foreach (['tetap', 'pendatang', 'pindah', 'meninggal'] as $st)
                        <option value="{{ $st }}" @selected(request('status_penduduk') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-xl bg-slate-900 text-white text-xs font-semibold px-4 py-2.5">Filter</button>
            </form>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('penduduk.export', request()->query()) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2.5">
                    <i data-lucide="download" class="w-4 h-4 text-emerald-600"></i> Export Excel
                </a>
                @hasanyrole('admin|perangkat_desa')
                <button x-ref="openImport" @click="importModal = true; $nextTick(() => $refs.importFile.focus())" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2.5">
                    <i data-lucide="upload" class="w-4 h-4 text-accent-600"></i> Import Excel
                </button>
                <a href="{{ route('penduduk.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold px-4 py-2.5 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Penduduk
                </a>
                @endhasanyrole
            </div>
        </div>

        {{-- Modern Sticky Header Table --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200/80">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 sticky top-0 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">NIK / No. KK</th>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Banjar</th>
                        <th class="px-4 py-3">JK / Usia</th>
                        <th class="px-4 py-3">Pekerjaan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($penduduks as $p)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3 tabular-nums">
                                <div class="font-semibold text-slate-900">{{ $p->nik }}</div>
                                <div class="text-xs text-slate-400">KK: {{ $p->no_kk }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $p->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $p->agama }} • {{ $p->pendidikan ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-slate-700">{{ $p->banjar }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600 tabular-nums">{{ $p->jenis_kelamin }} / {{ $p->usia }} th</td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $p->pekerjaan ?? '-' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$p->status_penduduk" /></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('penduduk.show', $p) }}" class="text-xs font-semibold text-brand-700 hover:bg-brand-50 px-2.5 py-1.5 rounded-lg">Detail</a>
                                @hasanyrole('admin|perangkat_desa')
                                <a href="{{ route('penduduk.edit', $p) }}" class="text-xs font-semibold text-amber-700 hover:bg-amber-50 px-2.5 py-1.5 rounded-lg">Edit</a>
                                @endhasanyrole
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Data penduduk tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $penduduks->links() }}</div>
    </div>

    {{-- Modal Import Excel --}}
    <div @keydown.escape="importModal = false; $refs.openImport.focus()" @click.self="importModal = false; $refs.openImport.focus()" x-show="importModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div role="dialog" aria-modal="true" aria-labelledby="import-title" class="desa-modal desa-panel bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
            <h3 id="import-title" class="font-heading font-bold text-lg text-slate-900">Import Data Penduduk (Excel)</h3>
            <p class="text-xs text-slate-500 mt-1">Unggah file <code>.xlsx</code> / <code>.csv</code> dengan format berikut. Gunakan salah satu dusun berikut pada kolom banjar: {{ implode(', ', config('simanda.banjar_list')) }}. Kolom: <code>nik, no_kk, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, banjar, agama, pendidikan, pekerjaan, status_perkawinan, status_penduduk</code>.</p>
            <form method="POST" action="{{ route('penduduk.import') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <input type="file" @keydown.shift.tab.prevent="$refs.importSubmit.focus()" x-ref="importFile" name="file" aria-label="Berkas data penduduk" required accept=".xlsx,.xls,.csv" class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="importModal = false; $refs.openImport.focus()" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600">Batal</button>
                    <button x-ref="importSubmit" @keydown.tab="if (!$event.shiftKey) { $event.preventDefault(); $refs.importFile.focus() }" type="submit" class="rounded-xl bg-brand-700 text-white px-4 py-2 text-xs font-semibold">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
