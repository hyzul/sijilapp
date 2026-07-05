@extends('layouts.app')
@section('title', 'Data Sijil')

@section('content')
<h1 class="text-2xl font-bold mb-6">Data Sijil</h1>

{{-- ── Mesej ralat (jana sijil) ─────────────────────────────────────────── --}}
@if (session('error'))
    <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Tambah satu rekod --}}
    <div class="bg-white rounded-xl shadow p-5">
        <h2 class="font-semibold mb-3 text-sm">+ Tambah Rekod</h2>
        <form action="{{ route('certificates.store') }}" method="POST" class="space-y-2">
            @csrf
            <select name="certificate_template_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="">Pilih Template</option>
                @foreach ($templates as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <input type="text" name="nama"    placeholder="Nama"     required class="w-full border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="ic"      placeholder="No. IC"   required class="w-full border rounded-lg px-3 py-2 text-sm">
            <input type="text" name="no_siri" placeholder="No. Siri" required class="w-full border rounded-lg px-3 py-2 text-sm">
            <button class="w-full bg-slate-900 text-white rounded-lg py-2 text-sm">Tambah</button>
        </form>
    </div>

    {{-- Tambah pukal --}}
    <div class="bg-white rounded-xl shadow p-5 lg:col-span-2">
        <h2 class="font-semibold mb-3 text-sm">+ Tambah Pukal</h2>
        <form action="{{ route('certificates.bulkStore') }}" method="POST" class="space-y-2">
            @csrf
            <select name="certificate_template_id" required class="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="">Pilih Template</option>
                @foreach ($templates as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
            <textarea name="bulk_data" rows="4"
                placeholder="Ahmad bin Ali,901231-10-1234,SJL-001&#10;Siti binti Hassan,920101-14-5678,SJL-002"
                class="w-full border rounded-lg px-3 py-2 text-sm font-mono"></textarea>
            <p class="text-xs text-slate-400">Format: <code>nama,no_ic,no_siri</code> setiap baris</p>
            <button class="w-full bg-slate-700 text-white rounded-lg py-2 text-sm">Tambah Pukal</button>
        </form>

        @if (session('bulk_errors') && count(session('bulk_errors')))
            <div class="mt-3 bg-amber-50 text-amber-700 text-xs rounded-lg p-3">
                <p class="font-semibold mb-1">Baris dilangkau:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach (session('bulk_errors') as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>

{{-- ── Panel Penjanaan PDF ─────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-5 mb-6">
    <h2 class="font-semibold mb-4">Jana PDF</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Jana pukal — satu fail PDF per rekod --}}
        <div class="border rounded-xl p-4">
            <p class="text-sm font-medium mb-1">📄 Jana PDF Individu (Pukal)</p>
            <p class="text-xs text-slate-500 mb-3">Setiap rekod dalam template yang dipilih akan dijana sebagai fail PDF tersendiri.</p>
            <form action="{{ route('certificates.generateBulk') }}" method="POST" class="flex gap-2">
                @csrf
                <select name="certificate_template_id" required class="flex-1 border rounded-lg px-3 py-2 text-sm">
                    <option value="">Pilih Template</option>
                    @foreach ($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <button class="bg-indigo-600 text-white rounded-lg px-4 text-sm whitespace-nowrap">Jana</button>
            </form>
        </div>

        {{-- Jana PDF gabungan — satu fail, berbilang halaman --}}
        <div class="border rounded-xl p-4 border-emerald-200 bg-emerald-50/50">
            <p class="text-sm font-medium mb-1">📦 Jana &amp; Muat Turun PDF Gabungan</p>
            <p class="text-xs text-slate-500 mb-3">Semua sijil dalam satu template digabungkan dalam <strong>satu fail PDF</strong> berbilang halaman. Terus muat turun.</p>
            <form action="{{ route('certificates.generateMerged') }}" method="POST" class="flex gap-2">
                @csrf
                <select name="certificate_template_id" required class="flex-1 border rounded-lg px-3 py-2 text-sm">
                    <option value="">Pilih Template</option>
                    @foreach ($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <button class="bg-emerald-600 text-white rounded-lg px-4 text-sm whitespace-nowrap">Jana &amp; Muat Turun</button>
            </form>
        </div>
    </div>
</div>

{{-- ── Pratonton PDF selepas jana ─────────────────────────────────────── --}}
@if (session('preview_datum_id'))
    @php $previewDatum = \App\Models\CertificateData::find(session('preview_datum_id')); @endphp
    @if ($previewDatum && $previewDatum->generated_path)
    <div class="bg-white rounded-xl shadow p-5 mb-6">
        <div class="flex items-center justify-between mb-3">
            <p class="font-semibold text-sm">Pratonton Sijil — {{ $previewDatum->nama }}</p>
            <a href="{{ route('certificates.download', $previewDatum) }}"
               class="bg-emerald-600 text-white text-xs px-3 py-1.5 rounded-lg">⬇ Muat Turun PDF</a>
        </div>
        <iframe src="{{ route('certificates.preview', $previewDatum) }}"
                class="w-full rounded-lg border" style="height:520px;"
                title="Pratonton Sijil"></iframe>
    </div>
    @endif
@endif

{{-- ── Senarai Rekod ───────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl shadow p-5">
    <div class="flex flex-wrap items-center gap-3 mb-4">
        <h2 class="font-semibold flex-1">Senarai Rekod</h2>
        <form method="GET" class="flex gap-2">
            <select name="template_id" class="border rounded-lg px-2 py-1.5 text-sm" onchange="this.form.submit()">
                <option value="">Semua Template</option>
                @foreach ($templates as $t)
                    <option value="{{ $t->id }}" {{ request('template_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / IC / no siri"
                   class="border rounded-lg px-3 py-1.5 text-sm w-52">
            <button class="bg-slate-800 text-white rounded-lg px-3 text-sm">Cari</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500 border-b">
                    <th class="py-2 pr-4">Nama</th>
                    <th class="pr-4">IC</th>
                    <th class="pr-4">No. Siri</th>
                    <th class="pr-4">Template</th>
                    <th class="pr-4">Status PDF</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $d)
                    <tr class="border-b last:border-0 hover:bg-slate-50">
                        <td class="py-2 pr-4 font-medium">{{ $d->nama }}</td>
                        <td class="pr-4 text-slate-600">{{ $d->ic }}</td>
                        <td class="pr-4 font-mono text-xs text-slate-600">{{ $d->no_siri }}</td>
                        <td class="pr-4 text-slate-500 text-xs">{{ $d->template->name ?? '—' }}</td>
                        <td class="pr-4">
                            @if ($d->generated_path)
                                <span class="inline-flex items-center gap-1 text-xs text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">
                                    ✓ Sedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded-full">
                                    Belum dijana
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap space-x-3">
                            {{-- Jana PDF --}}
                            <form action="{{ route('certificates.generate', $d) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-indigo-600 hover:text-indigo-800 text-xs">Jana PDF</button>
                            </form>
                            {{-- Pratonton + Muat Turun --}}
                            @if ($d->generated_path)
                                <a href="{{ route('certificates.preview', $d) }}" target="_blank"
                                   class="text-slate-600 hover:text-slate-900 text-xs">Pratonton</a>
                                <a href="{{ route('certificates.download', $d) }}"
                                   class="text-emerald-700 hover:text-emerald-900 text-xs">Muat Turun</a>
                            @endif
                            {{-- Padam --}}
                            <form action="{{ route('certificates.destroy', $d) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Padam rekod ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs">Padam</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            Tiada rekod. Tambah data sijil di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $data->links() }}</div>
</div>
@endsection
