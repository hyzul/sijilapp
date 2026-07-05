<?php

namespace App\Services;

use App\Models\CertificateData;
use App\Models\CertificateTemplate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class CertificateGenerator
{
    /**
     * Jana sijil PDF untuk satu rekod data.
     *
     * Proses:
     *  1. Lukis semua teks (nama, ic, no siri, nama sijil) di atas background
     *     menggunakan Intervention Image → hasilkan imej komposit dalam ingatan.
     *  2. Encode imej komposit sebagai base64 data URI.
     *  3. Render view HTML yang menjadikan imej itu penuh halaman.
     *  4. DomPDF tukar HTML → PDF dan simpan ke storage.
     *
     * @return string  Path relatif fail PDF dalam disk 'public'.
     */
    public function generate(CertificateData $data): string
    {
        /** @var CertificateTemplate $template */
        $template = $data->template;

        // ── 1. Sediakan nilai setiap field ────────────────────────────────
        $dynamicValues = [
            'nama'    => $data->nama,
            'ic'      => $data->ic,
            'no_siri' => $data->no_siri,
        ];

        // ── 2. Lukis teks di atas background (Intervention Image) ─────────
        $bgPath = Storage::disk('public')->path($template->background_path);
        $img    = Image::read($bgPath);

        foreach ($template->fields as $key => $field) {
            // Tentukan teks yang akan dilukis
            if (!empty($field['static'])) {
                $text = $field['value'] ?? '';
            } elseif (isset($dynamicValues[$key])) {
                $text = $dynamicValues[$key];
            } else {
                continue;
            }

            if (trim($text) === '') continue;

            $fontSize = (int)   ($field['font_size'] ?? 24);
            $color    = (string)($field['color']     ?? '#000000');
            $align    = (string)($field['align']     ?? 'center');
            $x        = (int)   ($field['x']         ?? 0);
            $y        = (int)   ($field['y']         ?? 0);

            $img->text($text, $x, $y, function ($font) use ($fontSize, $color, $align) {
                $font->size($fontSize);
                $font->color($color);
                $font->align($align);
                $font->valign('middle');

                // Letak fon TTF custom jika ada (cadangan: Poppins, Roboto, dll.)
                // $font->filename(resource_path('fonts/Poppins-Bold.ttf'));
            });
        }

        // ── 3. Encode imej komposit sebagai base64 data URI ───────────────
        $imageData    = (string) $img->toPng();
        $imageBase64  = base64_encode($imageData);
        $imageDataUri = 'data:image/png;base64,' . $imageBase64;

        // ── 4. Render HTML → PDF melalui DomPDF ──────────────────────────
        //  Saiz halaman PDF = saiz sebenar imej sijil (px → pt: × 0.75 pada 96dpi)
        $widthPt  = round($template->width  * 0.75, 2);
        $heightPt = round($template->height * 0.75, 2);

        $pdf = Pdf::loadView('certificates.pdf', [
            'imageDataUri' => $imageDataUri,
            'widthPt'      => $widthPt,
            'heightPt'     => $heightPt,
        ])->setPaper([0, 0, $widthPt, $heightPt]);

        // ── 5. Simpan PDF ke storage ──────────────────────────────────────
        $safeNoSiri = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $data->no_siri);
        $filename   = 'generated/' . $template->id . '_' . $safeNoSiri . '.pdf';

        Storage::disk('public')->put($filename, $pdf->output());

        $data->update(['generated_path' => $filename]);

        return $filename;
    }

    /**
     * Jana PDF gabungan (semua rekod dalam satu template dalam satu fail PDF).
     * Setiap sijil = satu halaman.
     *
     * @param  \Illuminate\Support\Collection<CertificateData>  $records
     * @return string  Path relatif fail PDF gabungan dalam disk 'public'.
     */
    public function generateMerged(\Illuminate\Support\Collection $records, CertificateTemplate $template): string
    {
        $pages = [];

        $dynamicKeys = ['nama', 'ic', 'no_siri'];

        foreach ($records as $data) {
            $dynamicValues = [
                'nama'    => $data->nama,
                'ic'      => $data->ic,
                'no_siri' => $data->no_siri,
            ];

            $bgPath = Storage::disk('public')->path($template->background_path);
            $img    = Image::read($bgPath);

            foreach ($template->fields as $key => $field) {
                if (!empty($field['static'])) {
                    $text = $field['value'] ?? '';
                } elseif (isset($dynamicValues[$key])) {
                    $text = $dynamicValues[$key];
                } else {
                    continue;
                }

                if (trim($text) === '') continue;

                $img->text((string) $text, (int)($field['x'] ?? 0), (int)($field['y'] ?? 0),
                    function ($font) use ($field) {
                        $font->size((int)   ($field['font_size'] ?? 24));
                        $font->color((string)($field['color']    ?? '#000000'));
                        $font->align((string)($field['align']    ?? 'center'));
                        $font->valign('middle');
                    });
            }

            $pages[] = 'data:image/png;base64,' . base64_encode((string) $img->toPng());

            // Jana juga fail PDF individu dan kemas kini rekod
            $this->generate($data);
        }

        $widthPt  = round($template->width  * 0.75, 2);
        $heightPt = round($template->height * 0.75, 2);

        $pdf = Pdf::loadView('certificates.pdf-merged', [
            'pages'    => $pages,
            'widthPt'  => $widthPt,
            'heightPt' => $heightPt,
        ])->setPaper([0, 0, $widthPt, $heightPt]);

        $filename = 'generated/gabungan_' . $template->id . '_' . time() . '.pdf';
        Storage::disk('public')->put($filename, $pdf->output());

        return $filename;
    }
}
