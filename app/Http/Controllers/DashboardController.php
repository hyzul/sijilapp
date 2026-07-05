<?php

namespace App\Http\Controllers;

use App\Models\CertificateData;
use App\Models\CertificateTemplate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'jumlah_template' => CertificateTemplate::count(),
            'jumlah_sijil'    => CertificateData::count(),
            'sijil_terkini'   => CertificateData::with('template')
                ->latest()
                ->take(8)
                ->get(),
        ];

        return view('dashboard.index', $stats);
    }
}
