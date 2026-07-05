<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateData extends Model
{
    use HasFactory;

    protected $table = 'certificate_data';

    protected $fillable = [
        'certificate_template_id',
        'nama_sijil',
        'nama',
        'ic',
        'no_siri',
        'generated_path',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(CertificateTemplate::class, 'certificate_template_id');
    }
}
