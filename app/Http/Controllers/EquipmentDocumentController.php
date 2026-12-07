<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EquipmentDocumentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Equipment $equipment)
    {
        Gate::authorize('view', $equipment);

        $equipment->load([
            'laboratory',
            'brand',
            'department',
            'responsible',
            'status',
            'condition',
            'creator',
            'modifier',
        ]);

        $pdf = Pdf::loadView('pdf.equipment', [
            'equipment' => $equipment,
            'generatedAt' => now(),
            'generatedBy' => $request->user(),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $filename = $equipment->institutional_code.'.pdf';

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }
}
