<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'background_path',
        'width',
        'height',
        'fields',
    ];

    protected $casts = [
        'fields' => 'array',
    ];

    public function data(): HasMany
    {
        return $this->hasMany(CertificateData::class);
    }

    /**
     * Default posisi field jika template baru belum diset.
     */
    public static function defaultFields(int $width, int $height): array
    {
        return [
            'nama_sijil' => [
                'label'     => 'Nama Sijil',
                'value'     => 'SIJIL PENYERTAAN',   // teks statik — sama untuk semua penerima
                'static'    => true,                  // tandakan sebagai field statik (bukan dari rekod)
                'x'         => round($width * 0.5),
                'y'         => round($height * 0.25),
                'font_size' => 48,
                'color'     => '#1a1a1a',
                'font'      => 'arial.ttf',
                'align'     => 'center',
                'bold'      => true,
            ],
            'nama' => [
                'label' => 'Nama',
                'x' => round($width * 0.5),
                'y' => round($height * 0.45),
                'font_size' => 36,
                'color' => '#1a1a1a',
                'font' => 'arial.ttf',
                'align' => 'center', // left | center | right
                'bold' => true,
            ],
            'ic' => [
                'label' => 'No. IC',
                'x' => round($width * 0.5),
                'y' => round($height * 0.55),
                'font_size' => 20,
                'color' => '#333333',
                'font' => 'arial.ttf',
                'align' => 'center',
                'bold' => false,
            ],
            'no_siri' => [
                'label' => 'No. Siri',
                'x' => round($width * 0.85),
                'y' => round($height * 0.92),
                'font_size' => 14,
                'color' => '#555555',
                'font' => 'arial.ttf',
                'align' => 'right',
                'bold' => false,
            ],
        ];
    }
}
