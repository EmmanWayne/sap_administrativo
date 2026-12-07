<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ficha {{ $equipment->institutional_code }}</title>
    <style>
        @page { margin: 18px 24px 22px; }
        body { margin: 0; font-family: DejaVu Sans, Helvetica, sans-serif; color: #1f2937; font-size: 8.5px; line-height: 1.15; }
        .header { border-bottom: 2px solid #123a8a; padding-bottom: 5px; margin-bottom: 7px; }
        .header-table, .details, .footer-table { width: 100%; border-collapse: collapse; }
        .logo { width: 155px; }
        .logo img { max-height: 52px; max-width: 105px; }
        .institution { text-align: right; }
        .institution strong { color: #123a8a; font-size: 13px; }
        .institution span { display: block; color: #64748b; }
        h1 { margin: 6px 0 2px; text-align: center; color: #123a8a; font-size: 15px; }
        .code { text-align: center; margin-bottom: 6px; color: #475569; }
        .status { display: inline-block; border: 1px solid #94a3b8; border-radius: 10px; padding: 3px 8px; }
        .section { margin-top: 5px; page-break-inside: avoid; }
        .section-title { background: #123a8a; color: #fff; padding: 4px 7px; font-size: 9px; font-weight: bold; }
        .details { border: 1px solid #d7dde5; }
        .details td { width: 50%; border-bottom: 1px solid #e5e7eb; padding: 4px 6px; vertical-align: top; }
        .details tr:last-child td { border-bottom: 0; }
        .label { display: block; color: #64748b; font-size: 7px; text-transform: uppercase; margin-bottom: 1px; }
        .value { display: block; color: #111827; font-size: 8.5px; }
        .text-block { border: 1px solid #d7dde5; min-height: 22px; padding: 4px 6px; }
        .footer { margin-top: 6px; border-top: 1px solid #cbd5e1; padding-top: 4px; color: #64748b; font-size: 7px; }
    </style>
</head>
<body>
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
                    <span>Sistema SAP Administrativo - Inventarios</span>
                </td>
            </tr>
        </table>
    </div>

    <h1>FICHA INDIVIDUAL DEL EQUIPO</h1>
    <div class="code">
        <strong>{{ $equipment->institutional_code }}</strong>
        &nbsp;&nbsp;<span class="status">{{ $equipment->status?->name ?: 'Sin estado' }}</span>
    </div>

    <div class="section">
        <div class="section-title">IDENTIFICACIÓN</div>
        <table class="details">
            <tr>
                <td><span class="label">Nombre del equipo</span><span class="value">{{ $equipment->name }}</span></td>
                <td><span class="label">Laboratorio</span><span class="value">{{ $equipment->laboratory?->name ?: 'Sin laboratorio' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Número de serie</span><span class="value">{{ $equipment->serial_number ?: 'Sin registro' }}</span></td>
                <td><span class="label">Número de inventario</span><span class="value">{{ $equipment->inventory_number ?: 'Sin registro' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Service Tag</span><span class="value">{{ $equipment->service_tag ?: 'Sin registro' }}</span></td>
                <td><span class="label">Estado original</span><span class="value">{{ $equipment->original_status ?: 'Sin clasificar' }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">CARACTERÍSTICAS TÉCNICAS</div>
        <table class="details">
            <tr>
                <td><span class="label">Marca</span><span class="value">{{ $equipment->brand?->name ?: 'Sin marca' }}</span></td>
                <td><span class="label">Modelo</span><span class="value">{{ $equipment->model ?: 'Sin modelo' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Procesador</span><span class="value">{{ $equipment->processor ?: 'Sin registro' }}</span></td>
                <td><span class="label">Memoria RAM</span><span class="value">{{ $equipment->ram ?: 'Sin registro' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Almacenamiento</span><span class="value">{{ $equipment->storage ?: 'Sin registro' }}</span></td>
                <td><span class="label">Tipo</span><span class="value">{{ $equipment->storage_type ?: 'Sin especificar' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Sistema operativo</span><span class="value">{{ $equipment->operating_system ?: 'Sin registro' }}</span></td>
                <td><span class="label">Condición tecnológica</span><span class="value">{{ $equipment->condition?->name ?: 'Sin clasificar' }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">UBICACIÓN Y RESPONSABILIDAD</div>
        <table class="details">
            <tr>
                <td><span class="label">Área</span><span class="value">{{ $equipment->department?->name ?: 'Sin área' }}</span></td>
                <td><span class="label">Responsable</span><span class="value">{{ $equipment->responsible?->name ?: 'Sin responsable' }}</span></td>
            </tr>
            <tr>
                <td><span class="label">Edificio</span><span class="value">{{ $equipment->building ?: 'Sin registro' }}</span></td>
                <td><span class="label">Piso</span><span class="value">{{ $equipment->floor ?: 'Sin registro' }}</span></td>
            </tr>
            <tr>
                <td colspan="2"><span class="label">Ubicación específica</span><span class="value">{{ $equipment->physical_location ?: 'Sin ubicación específica' }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">OBSERVACIONES</div>
        <div class="text-block">{{ $equipment->observations ?: 'Sin observaciones registradas.' }}</div>
    </div>

    <table class="footer footer-table">
        <tr>
            <td>Documento generado por: {{ $generatedBy?->name ?: 'Usuario no identificado' }}</td>
            <td style="text-align: right;">{{ $generatedAt->format('d/m/Y h:i A') }}</td>
        </tr>
    </table>
</body>
</html>
