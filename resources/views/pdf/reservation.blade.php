<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reserva {{ $reservation->code }}</title>
    <style>
        @page { margin: 18px 24px 22px; }
        body { margin: 0; font-family: DejaVu Sans, Helvetica, sans-serif; color: #1f2937; font-size: 8.5px; line-height: 1.15; }
        .header { border-bottom: 2px solid #123a8a; padding-bottom: 5px; margin-bottom: 7px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .logo { width: 155px; text-align: left; }
        .logo img { max-height: 52px; max-width: 105px; }
        .institution { text-align: right; }
        .institution strong { display: block; color: #123a8a; font-size: 13px; }
        .institution span { display: block; color: #64748b; margin-top: 3px; }
        .document-title { margin: 6px 0 2px; text-align: center; color: #123a8a; font-size: 15px; }
        .code { text-align: center; margin-bottom: 6px; color: #475569; }
        .status { display: inline-block; border: 1px solid #94a3b8; border-radius: 12px; padding: 4px 10px; font-weight: bold; }
        .section { margin-top: 5px; page-break-inside: avoid; }
        .section-title { background: #123a8a; color: #fff; padding: 4px 7px; font-size: 9px; font-weight: bold; }
        table.details { width: 100%; border-collapse: collapse; border: 1px solid #d7dde5; }
        table.details td { width: 50%; border-bottom: 1px solid #e5e7eb; padding: 4px 6px; vertical-align: top; }
        table.details tr:last-child td { border-bottom: 0; }
        .label { display: block; color: #64748b; font-size: 7px; text-transform: uppercase; margin-bottom: 1px; }
        .value { display: block; color: #111827; font-size: 8.5px; }
        table.resources { width: 100%; border-collapse: collapse; border: 1px solid #d7dde5; }
        table.resources th { background: #eef3f9; color: #334155; text-align: left; padding: 4px 6px; border-bottom: 1px solid #d7dde5; }
        table.resources td { padding: 4px 6px; border-bottom: 1px solid #e5e7eb; }
        .text-block { border: 1px solid #d7dde5; min-height: 22px; padding: 4px 6px; }
        .footer { margin-top: 5px; border-top: 1px solid #cbd5e1; padding-top: 4px; color: #64748b; font-size: 7px; }
        .footer-left { float: left; }
        .footer-right { float: right; }
    </style>
</head>
<body>
    @php
        $statusLabel = $reservation->status instanceof \App\Enums\ReservationStatus
            ? $reservation->status->label()
            : (string) $reservation->status;
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logo">
                    @if (file_exists(public_path('images/logo-unicah.png')))
                        <img src="{{ public_path('images/logo-unicah.png') }}" alt="UNICAH">
                    @endif
                </td>
                <td class="institution">
                    <strong>UNIVERSIDAD CATÓLICA DE HONDURAS</strong>
                    <span>Campus Santiago Apóstol - Danlí, El Paraíso</span>
                    <span>Sistema SAP Administrativo</span>
                </td>
            </tr>
        </table>
    </div>

    <h1 class="document-title">SOLICITUD DE RESERVA DE ESPACIO</h1>
    <div class="code">
        <strong>{{ $reservation->code }}</strong>
        &nbsp;&nbsp;<span class="status">{{ $statusLabel }}</span>
    </div>

    <div class="section">
        <div class="section-title">INFORMACIÓN ACADÉMICA Y SOLICITANTE</div>
        <table class="details">
            <tr>
                <td><span class="label">Periodo académico</span><span class="value">{{ $reservation->academicPeriod?->name ?? 'No registrado' }}</span></td>
                <td><span class="label">Año académico</span><span class="value">{{ $reservation->academicYear?->year ?? 'No registrado' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Área que registra</span><span class="value">{{ $reservation->department?->name ?? 'No registrada' }}</span></td>
                <td><span class="label">Usuario creador</span><span class="value">{{ $reservation->creator?->name ?? 'No registrado' }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">ESPACIO Y HORARIO</div>
        <table class="details">
            <tr>
                <td><span class="label">Espacio solicitado</span><span class="value">{{ $reservation->space?->name ?? 'No registrado' }}</span></td>
                <td><span class="label">Ubicación</span><span class="value">{{ $reservation->space?->location ?: 'No especificada' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Fecha</span><span class="value">{{ $reservation->reservation_date?->format('d/m/Y') }}</span></td>
                <td><span class="label">Horario</span><span class="value">{{ mb_substr((string) $reservation->starts_at, 0, 5) }} a {{ mb_substr((string) $reservation->ends_at, 0, 5) }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">INFORMACIÓN DE LA ACTIVIDAD</div>
        <table class="details">
            <tr>
                <td><span class="label">Actividad</span><span class="value">{{ $reservation->activity_name }}</span></td>
                <td><span class="label">Responsable</span><span class="value">{{ $reservation->responsible_name }}</span></td>
            </tr>
        </table>
        <div class="text-block">
            <span class="label">Descripción</span>
            {{ $reservation->description ?: 'Sin descripción.' }}
        </div>
        <div class="text-block" style="margin-top: 3px;">
            <span class="label">Observaciones</span>
            {{ $reservation->observations ?: 'Sin observaciones.' }}
        </div>
    </div>

    <div class="section">
        <div class="section-title">RECURSOS SOLICITADOS</div>
        <table class="resources">
            <thead>
                <tr>
                    <th>Recurso</th>
                    <th>Cantidad</th>
                    <th>Descripción adicional</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservation->resources as $item)
                    <tr>
                        <td>{{ $item->resource?->name ?? 'No especificado' }}</td>
                        <td>{{ $item->quantity ?: '-' }}</td>
                        <td>{{ $item->description ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">No se solicitaron recursos adicionales.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reservation->approved_at || $reservation->rejected_at || $reservation->cancelled_at)
        <div class="section">
            <div class="section-title">CONTROL DE LA RESERVA</div>
            <table class="details">
                @if ($reservation->approved_at)
                    <tr><td colspan="2"><span class="label">Aprobada</span><span class="value">{{ $reservation->approved_at->format('d/m/Y h:i A') }}</span></td></tr>
                @endif
                @if ($reservation->rejected_at)
                    <tr><td colspan="2"><span class="label">Motivo de rechazo</span><span class="value">{{ $reservation->rejection_reason ?: 'Sin motivo registrado.' }}</span></td></tr>
                @endif
                @if ($reservation->cancelled_at)
                    <tr><td colspan="2"><span class="label">Motivo de cancelación</span><span class="value">{{ $reservation->cancellation_reason ?: 'Sin motivo registrado.' }}</span></td></tr>
                @endif
            </table>
        </div>
    @endif

    <div class="footer">
        <span class="footer-left">Documento generado por: {{ $generatedBy?->name ?? 'Usuario no identificado' }}</span>
        <span class="footer-right">{{ $generatedAt->format('d/m/Y h:i A') }}</span>
    </div>
</body>
</html>
