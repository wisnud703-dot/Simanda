@extends('layouts.app')
@section('title', 'Edit Data Penduduk')
@section('page-title', 'Edit Data Penduduk')
@section('content')
<div class="desa-panel max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="{{ route('penduduk.update', $penduduk) }}" class="space-y-6">
        @csrf @method('PUT')
        @include('penduduk._form')
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('penduduk.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 text-sm font-semibold">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection
