@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-sm text-slate-500">Jumlah Template</p>
        <p class="text-3xl font-bold">{{ $jumlah_template }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5">
        <p class="text-sm text-slate-500">Jumlah Rekod Sijil</p>
        <p class="text-3xl font-bold">{{ $jumlah_sijil }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 flex flex-col justify-center gap-2">
        <a href="{{ route('templates.create') }}" class="text-center bg-slate-900 text-white rounded-lg py-2 text-sm">+ Template Baru</a>
        <a href="{{ route('certificates.index') }}" class="text-center bg-slate-200 rounded-lg py-2 text-sm">+ Tambah Data Sijil</a>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-5">
    <h2 class="font-semibold mb-4">Rekod Terkini</h2>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 border-b">
                <th class="py-2">Nama</th>
                <th>IC</th>
                <th>No. Siri</th>
                <th>Template</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sijil_terkini as $s)
                <tr class="border-b last:border-0">
                    <td class="py-2">{{ $s->nama }}</td>
                    <td>{{ $s->ic }}</td>
                    <td>{{ $s->no_siri }}</td>
                    <td>{{ $s->template->name ?? '-' }}</td>
                    <td>
                        @if ($s->generated_path)
                            <span class="text-green-600">Sudah dijana</span>
                        @else
                            <span class="text-slate-400">Belum dijana</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-4 text-center text-slate-400">Tiada rekod lagi.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
