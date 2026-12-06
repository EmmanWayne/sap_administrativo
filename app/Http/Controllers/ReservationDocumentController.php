<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservationDocumentController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, Reservation $reservation)
    {
        Gate::authorize('view', $reservation);

        $reservation->load([
            'academicPeriod',
            'academicYear',
            'department.responsible',
            'space.responsible',
            'creator',
            'resources.resource',
            'approvals.user',
        ]);

        $pdf = Pdf::loadView('pdf.reservation', [
            'reservation' => $reservation,
            'generatedAt' => now(),
            'generatedBy' => $request->user(),
        ]);

        $pdf->setPaper('A4', 'portrait');

        $filename = $reservation->code.'.pdf';

        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }
}
