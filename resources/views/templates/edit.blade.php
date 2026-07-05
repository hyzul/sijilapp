@extends('layouts.app')
@section('title', 'Editor Layout - ' . $template->name)

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Atur Layout: {{ $template->name }}</h1>
    <a href="{{ route('templates.index') }}" class="text-sm text-slate-500">&larr; Kembali</a>
</div>

<p class="text-sm text-slate-500 mb-4">
    Seret kotak label ke kedudukan yang dikehendaki. Klik kotak untuk laras teks, saiz fon, warna &amp; jajaran.
    <span class="bg-amber-100 text-amber-700 rounded px-1">Warna kuning</span> = teks statik (sama semua penerima).
    <span class="bg-indigo-100 text-indigo-700 rounded px-1">Warna biru</span> = data penerima (nama/ic/no siri).
</p>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <div class="lg:col-span-3">
        <div id="canvas-wrapper" class="relative inline-block border rounded-xl overflow-hidden shadow bg-white" style="max-width:100%;">
            <img id="bg-image"
                 src="{{ Storage::url($template->background_path) }}"
                 data-real-width="{{ $template->width }}"
                 data-real-height="{{ $template->height }}"
                 class="block max-w-full h-auto select-none" draggable="false">

            @foreach ($template->fields as $key => $field)
                @php $isStatic = !empty($field['static']); @endphp
                <div class="field-box absolute cursor-move px-2 py-1 rounded border-2 border-dashed font-semibold whitespace-nowrap select-none
                            {{ $isStatic ? 'border-amber-400 bg-amber-50/90 text-amber-900' : 'border-indigo-500 bg-indigo-50/90 text-indigo-900' }}"
                     data-key="{{ $key }}"
                     data-static="{{ $isStatic ? '1' : '0' }}"
                     style="transform: translate(-50%, -50%);">
                    {{ $isStatic ? ($field['value'] ?? $field['label']) : ($field['label'] ?? $key) }}
                </div>
            @endforeach
        </div>
        <div id="save-status" class="mt-2 text-xs text-slate-400">Belum ada perubahan.</div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow p-4 sticky top-4" id="field-panel">
            <p class="text-sm text-slate-400 italic">Klik salah satu kotak field pada sijil untuk laraskan gayanya.</p>
        </div>

        <div class="mt-4 bg-slate-50 rounded-xl border p-3 text-xs text-slate-500 space-y-1">
            <p class="font-semibold text-slate-700 mb-1">Petunjuk Field</p>
            @foreach ($template->fields as $key => $field)
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full {{ !empty($field['static']) ? 'bg-amber-400' : 'bg-indigo-400' }}"></span>
                    <span>{{ $field['label'] ?? $key }}</span>
                    @if(!empty($field['static']))
                        <span class="text-amber-600">(statik)</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const TEMPLATE_ID = {{ $template->id }};
const SAVE_URL    = "{{ route('templates.updateLayout', $template) }}";
const CSRF        = document.querySelector('meta[name=csrf-token]').content;

let fields = @json($template->fields);

const img     = document.getElementById('bg-image');
const wrapper = document.getElementById('canvas-wrapper');
const panel   = document.getElementById('field-panel');
const status  = document.getElementById('save-status');

function realToDisplay(val, realDim, displayDim) { return (val / realDim) * displayDim; }
function displayToReal(val, realDim, displayDim) { return (val / displayDim) * realDim; }

function positionBoxes() {
    const realW = parseFloat(img.dataset.realWidth);
    const realH = parseFloat(img.dataset.realHeight);
    const dispW = img.clientWidth;
    const dispH = img.clientHeight;

    document.querySelectorAll('.field-box').forEach(box => {
        const key = box.dataset.key;
        const f   = fields[key];
        if (!f) return;

        box.style.left     = realToDisplay(f.x, realW, dispW) + 'px';
        box.style.top      = realToDisplay(f.y, realH, dispH) + 'px';
        box.style.fontSize = Math.max(9, Math.min(32, f.font_size * (dispW / realW))) + 'px';
        box.style.color    = f.color;

        // Kemas kini teks kotak jika field statik
        if (f.static) {
            box.textContent = f.value || f.label || key;
        }
    });
}

img.addEventListener('load', positionBoxes);
if (img.complete) positionBoxes();
window.addEventListener('resize', positionBoxes);

// ── Drag ──────────────────────────────────────────────────────────
let dragging = null;

document.querySelectorAll('.field-box').forEach(box => {
    box.addEventListener('mousedown', e => {
        dragging = box;
        e.preventDefault();
    });
    box.addEventListener('click', () => selectField(box.dataset.key));
});

document.addEventListener('mousemove', e => {
    if (!dragging) return;
    const rect = wrapper.getBoundingClientRect();
    let left = Math.max(0, Math.min(e.clientX - rect.left, rect.width));
    let top  = Math.max(0, Math.min(e.clientY - rect.top,  rect.height));
    dragging.style.left = left + 'px';
    dragging.style.top  = top  + 'px';

    const key  = dragging.dataset.key;
    const realW = parseFloat(img.dataset.realWidth);
    const realH = parseFloat(img.dataset.realHeight);
    fields[key].x = Math.round(displayToReal(left,  realW, img.clientWidth));
    fields[key].y = Math.round(displayToReal(top,   realH, img.clientHeight));
});

document.addEventListener('mouseup', () => {
    if (dragging) {
        dragging = null;
        scheduleSave();
        if (panel.dataset.activeKey) renderPanel(panel.dataset.activeKey);
    }
});

// ── Panel sisi ────────────────────────────────────────────────────
function selectField(key) {
    panel.dataset.activeKey = key;
    // Highlight kotak yang dipilih
    document.querySelectorAll('.field-box').forEach(b => b.style.outline = '');
    const box = document.querySelector(`.field-box[data-key="${key}"]`);
    if (box) box.style.outline = '3px solid #f59e0b';
    renderPanel(key);
}

function renderPanel(key) {
    const f        = fields[key];
    const isStatic = !!f.static;

    const valueRow = isStatic ? `
        <label class="block text-xs text-slate-500 mb-1">Teks Nama Sijil</label>
        <input type="text" id="opt-value" value="${escHtml(f.value || '')}" maxlength="200"
               class="w-full border rounded-lg px-2 py-1 mb-3 text-sm font-semibold">
    ` : `<p class="text-xs text-amber-600 bg-amber-50 rounded p-2 mb-3">
            Nilai diisi automatik dari data penerima semasa penjanaan sijil.
         </p>`;

    panel.innerHTML = `
        <p class="font-semibold mb-3 flex items-center gap-1">
            <span class="w-2 h-2 rounded-full ${isStatic ? 'bg-amber-400' : 'bg-indigo-400'}"></span>
            ${escHtml(f.label || key)}
        </p>
        ${valueRow}
        <label class="block text-xs text-slate-500 mb-1">Saiz Fon (px sebenar)</label>
        <input type="number" id="opt-size" value="${f.font_size}" min="6" max="400"
               class="w-full border rounded-lg px-2 py-1 mb-3 text-sm">
        <label class="block text-xs text-slate-500 mb-1">Warna</label>
        <input type="color" id="opt-color" value="${f.color}" class="w-full h-9 border rounded-lg mb-3">
        <label class="block text-xs text-slate-500 mb-1">Jajaran</label>
        <select id="opt-align" class="w-full border rounded-lg px-2 py-1 mb-3 text-sm">
            <option value="left"   ${f.align==='left'   ? 'selected':''}>Kiri</option>
            <option value="center" ${f.align==='center' ? 'selected':''}>Tengah</option>
            <option value="right"  ${f.align==='right'  ? 'selected':''}>Kanan</option>
        </select>
        <p class="text-xs text-slate-400">Posisi: x=${f.x}px, y=${f.y}px</p>
    `;

    if (isStatic) {
        document.getElementById('opt-value').addEventListener('input', e => {
            fields[key].value = e.target.value;
            const box = document.querySelector(`.field-box[data-key="${key}"]`);
            if (box) box.textContent = e.target.value || f.label;
            scheduleSave();
        });
    }

    document.getElementById('opt-size').addEventListener('input', e => {
        fields[key].font_size = parseInt(e.target.value || 0);
        positionBoxes();
        scheduleSave();
    });
    document.getElementById('opt-color').addEventListener('input', e => {
        fields[key].color = e.target.value;
        positionBoxes();
        scheduleSave();
    });
    document.getElementById('opt-align').addEventListener('change', e => {
        fields[key].align = e.target.value;
        scheduleSave();
    });
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Auto-save ─────────────────────────────────────────────────────
let saveTimer = null;
function scheduleSave() {
    status.textContent = 'Menyimpan...';
    clearTimeout(saveTimer);
    saveTimer = setTimeout(save, 600);
}

function save() {
    fetch(SAVE_URL, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({ fields })
    })
    .then(r => r.json())
    .then(() => status.textContent = 'Tersimpan ✓ ' + new Date().toLocaleTimeString('ms-MY'))
    .catch(() => status.textContent = '❌ Gagal simpan, cuba lagi.');
}
</script>
@endpush

