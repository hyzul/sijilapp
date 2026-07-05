<?php

namespace App\Http\Controllers;

use App\Models\CertificateData;
use App\Models\CertificateTemplate;
use App\Services\CertificateGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CertificateDataController extends Controller
{
    public function index(Request $request)
    {
        $query = CertificateData::with('template')->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama', 'like', "%{$s}%")
                  ->orWhere('ic',   'like', "%{$s}%")
                  ->orWhere('no_siri', 'like', "%{$s}%");
            });
        }

        if ($request->filled('template_id')) {
            $query->where('certificate_template_id', $request->template_id);
        }

        $data      = $query->paginate(15)->withQueryString();
        $templates = CertificateTemplate::all();

        return view('certificates.index', compact('data', 'templates'));
    }

    // ── Tambah satu rekod ──────────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'certificate_template_id' => 'required|exists:certificate_templates,id',
            'nama'     => 'required|string|max:255',
            'ic'       => 'required|string|max:20',
            'no_siri'  => 'required|string|max:255|unique:certificate_data,no_siri',
        ]);

        $data = CertificateData::create($validated);

        return back()->with('success', "Rekod {$data->nama} berjaya ditambah.");
    }

    // ── Tambah pukal: setiap baris → nama,ic,no_siri ───────────────────────
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'certificate_template_id' => 'required|exists:certificate_templates,id',
            'bulk_data' => 'required|string',
        ]);

        $lines   = preg_split('/\r\n|\r|\n/', trim($validated['bulk_data']));
        $created = 0;
        $errors  = [];

        foreach ($lines as $i => $line) {
            if (trim($line) === '') continue;
            $cols = array_map('trim', explode(',', $line));

            if (count($cols) < 3) {
                $errors[] = 'Baris ' . ($i + 1) . ': format tidak lengkap (nama,ic,no_siri)';
                continue;
            }

            [$nama, $ic, $noSiri] = $cols;

            if (CertificateData::where('no_siri', $noSiri)->exists()) {
                $errors[] = 'Baris ' . ($i + 1) . ": '{$noSiri}' sudah wujud";
                continue;
            }

            CertificateData::create([
                'certificate_template_id' => $validated['certificate_template_id'],
                'nama'    => $nama,
                'ic'      => $ic,
                'no_siri' => $noSiri,
            ]);
            $created++;
        }

        return back()
            ->with('success', "{$created} rekod berjaya ditambah.")
            ->with('bulk_errors', $errors);
    }

    public function update(Request $request, CertificateData $datum)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'ic'      => 'required|string|max:20',
            'no_siri' => ['required', 'string', 'max:255',
                          Rule::unique('certificate_data', 'no_siri')->ignore($datum->id)],
        ]);

        $datum->update($validated);

        return back()->with('success', 'Rekod dikemaskini.');
    }

    public function destroy(CertificateData $datum)
    {
        if ($datum->generated_path) {
            Storage::disk('public')->delete($datum->generated_path);
        }
        $datum->delete();

        return back()->with('success', 'Rekod dipadam.');
    }

    // ── Jana PDF satu rekod ────────────────────────────────────────────────
    public function generate(CertificateData $datum, CertificateGenerator $gen)
    {
        try {
            $path = $gen->generate($datum);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal jana sijil: ' . $e->getMessage());
        }

        return back()
            ->with('success', "Sijil PDF untuk {$datum->nama} berjaya dijana.")
            ->with('preview_datum_id', $datum->id);
    }

    // ── Jana PDF pukal — setiap rekod = fail PDF berasingan ───────────────
    public function generateBulk(Request $request, CertificateGenerator $gen)
    {
        $request->validate([
            'certificate_template_id' => 'required|exists:certificate_templates,id',
        ]);

        $records = CertificateData::where('certificate_template_id', $request->certificate_template_id)->get();

        if ($records->isEmpty()) {
            return back()->with('error', 'Tiada rekod dalam template ini.');
        }

        $count = 0;
        $fail  = 0;
        foreach ($records as $record) {
            try {
                $gen->generate($record);
                $count++;
            } catch (\Throwable $e) {
                $fail++;
            }
        }

        $msg = "{$count} sijil PDF berjaya dijana.";
        if ($fail) $msg .= " ({$fail} gagal)";

        return back()->with('success', $msg);
    }

    // ── Jana PDF GABUNGAN — semua rekod dalam satu fail PDF ───────────────
    public function generateMerged(Request $request, CertificateGenerator $gen)
    {
        $request->validate([
            'certificate_template_id' => 'required|exists:certificate_templates,id',
        ]);

        $template = CertificateTemplate::findOrFail($request->certificate_template_id);
        $records  = CertificateData::where('certificate_template_id', $template->id)->get();

        if ($records->isEmpty()) {
            return back()->with('error', 'Tiada rekod dalam template ini.');
        }

        try {
            $mergedPath = $gen->generateMerged($records, $template);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal jana PDF gabungan: ' . $e->getMessage());
        }

        // Terus muat turun fail gabungan
        return Storage::disk('public')->download(
            $mergedPath,
            'Sijil_Gabungan_' . str_replace(' ', '_', $template->name) . '.pdf'
        );
    }

    // ── Muat turun PDF individu ────────────────────────────────────────────
    public function download(CertificateData $datum)
    {
        abort_unless($datum->generated_path, 404, 'Sijil belum dijana.');

        return Storage::disk('public')->download(
            $datum->generated_path,
            'Sijil_' . $datum->no_siri . '.pdf'
        );
    }

    // ── Pratonton PDF dalam browser ────────────────────────────────────────
    public function preview(CertificateData $datum)
    {
        abort_unless($datum->generated_path, 404, 'Sijil belum dijana.');

        $diskPath = Storage::disk('public')->path($datum->generated_path);
        abort_unless(file_exists($diskPath), 404);

        return response()->file($diskPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="Sijil_' . $datum->no_siri . '.pdf"',
        ]);
    }
}
