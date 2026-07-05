<?php

namespace App\Http\Controllers;

use App\Models\CertificateTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = CertificateTemplate::latest()->paginate(10);
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'background' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        [$width, $height] = getimagesize($request->file('background')->getRealPath());

        $path = $request->file('background')->store('templates', 'public');

        $template = CertificateTemplate::create([
            'name'             => $validated['name'],
            'background_path'  => $path,
            'width'            => $width,
            'height'           => $height,
            'fields'           => CertificateTemplate::defaultFields($width, $height),
        ]);

        return redirect()
            ->route('templates.edit', $template)
            ->with('success', 'Template berjaya dicipta. Sila atur kedudukan field di bawah.');
    }

    /**
     * Paparkan editor drag-drop untuk atur kedudukan nama/ic/no_siri di atas background.
     */
    public function edit(CertificateTemplate $template)
    {
        return view('templates.edit', compact('template'));
    }

    /**
     * Simpan kedudukan field (x, y, saiz fon, warna, align) dari editor.
     */
    public function updateLayout(Request $request, CertificateTemplate $template)
    {
        $validated = $request->validate([
            'fields'                    => 'required|array',
            'fields.*.x'                => 'required|numeric',
            'fields.*.y'                => 'required|numeric',
            'fields.*.font_size'        => 'required|numeric|min:6|max:300',
            'fields.*.color'            => 'required|string',
            'fields.*.align'            => 'required|in:left,center,right',
            'fields.*.value'            => 'nullable|string|max:500',   // untuk field statik
        ]);

        $merged = $template->fields;
        foreach ($validated['fields'] as $key => $field) {
            if (!isset($merged[$key])) continue;
            $merged[$key] = array_merge($merged[$key], array_filter($field, fn($v) => $v !== null));
        }

        $template->update(['fields' => $merged]);

        return response()->json(['success' => true, 'message' => 'Layout disimpan.']);
    }

    public function destroy(CertificateTemplate $template)
    {
        Storage::disk('public')->delete($template->background_path);
        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template dipadam.');
    }
}
