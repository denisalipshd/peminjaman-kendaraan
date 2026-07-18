<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjaman;
use Barryvdh\DomPDF\Facade\Pdf;

class PinjamanController extends Controller
{
    public function cetakPDF(Pinjaman $pinjaman)
    {
        $pdf = Pdf::loadView('pdf.pinjaman', compact('pinjaman'));

        return $pdf->stream('pinjaman-'.$pinjaman->id.'.pdf');

        return $pdf->download('pinjaman-'.$pinjaman->id.'.pdf');
    }
}
