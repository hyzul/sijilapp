@extends('layouts.app')
@section('title', 'Template Baru')

@section('content')
<h1 class="text-2xl font-bold mb-6">Cipta Template Sijil</h1>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Template</label>
            <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: Sijil Penyertaan Kursus">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Background Sijil (JPG/PNG)</label>
            <input type="file" name="background" accept="image/png, image/jpeg" required class="w-full border rounded-lg px-3 py-2">
            <p class="text-xs text-slate-500 mt-1">Cadangan: gunakan saiz tinggi resolusi (cth A4 landscape, 300dpi) supaya hasil cetakan tajam.</p>
        </div>
        <button class="bg-slate-900 text-white px-5 py-2 rounded-lg">Cipta &amp; Teruskan ke Editor Layout</button>
    </form>
</div>
@endsection
