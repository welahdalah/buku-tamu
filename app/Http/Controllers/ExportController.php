<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportTamu(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $query = Tamu::query()->orderBy('tgl_berkunjung', 'desc');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tgl_berkunjung', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('tamu.export_pdf', [
            'data' => $data,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);

        // Set landscape orientation
        $pdf->setPaper('a4', 'landscape');

        $filename = 'laporan-tamu_'.now()->format('Ymd_His');
        if ($request->start_date && $request->end_date) {
            $filename .= '_'.$request->start_date.'-'.$request->end_date;
        }

        return $pdf->download($filename.'.pdf');
    }
}