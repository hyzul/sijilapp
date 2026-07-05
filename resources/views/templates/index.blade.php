@extends('layouts.app')
@section('title', 'Template Sijil')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Template &amp; Layout Sijil</h1>
    <a href="{{ route('templates.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded-lg text-sm">+ Template Baru</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @forelse ($templates as $t)
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <img src="{{ Storage::url($t->background_path) }}" class="w-full h-40 object-cover">
            <div class="p-4">
                <p class="font-semibold">{{ $t->name }}</p>
                <p class="text-xs text-slate-500 mb-3">{{ $t->width }}x{{ $t->height }}px</p>
                <div class="flex gap-2">
                    <a href="{{ route('templates.edit', $t) }}" class="flex-1 text-center bg-slate-800 text-white rounded-lg py-1.5 text-xs">Atur Layout</a>
                    <form action="{{ route('templates.destroy', $t) }}" method="POST" onsubmit="return confirm('Padam template ini?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-100 text-red-700 rounded-lg py-1.5 px-3 text-xs">Padam</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-slate-400 col-span-3">Tiada template lagi. Cipta satu untuk mula.</p>
    @endforelse
</div>

<div class="mt-6">{{ $templates->links() }}</div>
@endsection
