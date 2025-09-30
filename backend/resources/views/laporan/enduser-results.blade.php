@extends('layouts.laporan.base')

@section('title', $title ?? 'Hasil Laporan')
@section('page-title', $title ?? 'Hasil Laporan')
@if(isset($subtitle))
@section('page-subtitle', $subtitle)
@endif
@section('container-class', 'wide')

@section('content')
    {{-- Report Meta Information --}}
    <div class="report-meta">
        <div class="info">
            <strong>Kode Laporan:</strong> {{ $reportCode ?? 'N/A' }} |
            <strong>Dijalankan:</strong> {{ now()->format('d/m/Y H:i') }}
        </div>
        <div class="stats">
            <strong>Total Baris:</strong> {{ count($data ?? []) }}
        </div>
    </div>

    {{-- Report Data Table --}}
    @if(!empty($data))
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    @if(!empty($columns))
                        @foreach($columns as $column)
                            @if($column['is_visible'])
                            <th style="width: {{ $column['width'] ?? 'auto' }}; text-align: {{ strtolower($column['alignment'] ?? 'left') }};">
                                {{ $column['label'] }}
                            </th>
                            @endif
                        @endforeach
                    @else
                        {{-- Auto-generate columns from data --}}
                        @foreach(array_keys($data[0] ?? []) as $key)
                        <th>{{ ucwords(str_replace('_', ' ', $key)) }}</th>
                        @endforeach
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                <tr>
                    @if(!empty($columns))
                        @foreach($columns as $column)
                            @if($column['is_visible'])
                            <td style="text-align: {{ strtolower($column['alignment'] ?? 'left') }};">
                                @php
                                    $value = $row[$column['field_name']] ?? '';
                                    $dataType = $column['data_type'] ?? 'TEXT';
                                    $formatMask = $column['format_mask'] ?? null;

                                    // Format value based on data type
                                    if ($dataType === 'NUMBER' && is_numeric($value)) {
                                        $value = number_format((float)$value, 0, ',', '.');
                                    } elseif ($dataType === 'CURRENCY' && is_numeric($value)) {
                                        $value = 'Rp ' . number_format((float)$value, 0, ',', '.');
                                    } elseif ($dataType === 'DATE' && $value) {
                                        try {
                                            $date = \Carbon\Carbon::parse($value);
                                            $value = $date->format($formatMask ?? 'd/m/Y');
                                        } catch (Exception $e) {
                                            // Keep original value if parsing fails
                                        }
                                    } elseif ($dataType === 'DATETIME' && $value) {
                                        try {
                                            $date = \Carbon\Carbon::parse($value);
                                            $value = $date->format($formatMask ?? 'd/m/Y H:i');
                                        } catch (Exception $e) {
                                            // Keep original value if parsing fails
                                        }
                                    }
                                @endphp
                                {{ $value }}
                            </td>
                            @endif
                        @endforeach
                    @else
                        {{-- Auto-display all data --}}
                        @foreach($row as $value)
                        <td>{{ $value }}</td>
                        @endforeach
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="loading">
        <h4>📄 Tidak Ada Data</h4>
        <p>Tidak ada data yang ditemukan untuk kriteria yang dipilih.</p>
    </div>
    @endif

    {{-- Export Options --}}
    <x-laporan.export-options />

    {{-- Back to Filter Button --}}
    <div style="margin-top: 30px; text-align: center;">
        <a href="{{ route('laporan.enduser.show', $reportCode ?? '') }}" class="btn btn-secondary">
            ← Kembali ke Filter
        </a>
    </div>
@endsection

@push('scripts')
<script>
// Export functions
function exportReport(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('export', format);

    const exportUrl = `{{ route('laporan.enduser.export', $reportCode ?? '') }}?${params.toString()}`;

    // Open in new window for download
    window.open(exportUrl, '_blank');
}

function printReport() {
    // Create print-friendly version
    const printWindow = window.open('', '_blank');
    const printContent = document.querySelector('.container').innerHTML;

    printWindow.document.write(`
        <html>
        <head>
            <title>{{ $title ?? 'Laporan' }}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .table { width: 100%; border-collapse: collapse; }
                .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .table th { background-color: #f2f2f2; font-weight: bold; }
                .export-section, .btn { display: none; }
                @media print {
                    .table { font-size: 12px; }
                    .table th, .table td { padding: 4px; }
                }
            </style>
        </head>
        <body>
            ${printContent}
        </body>
        </html>
    `);

    printWindow.document.close();
    printWindow.focus();

    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Auto-scroll to results on page load
document.addEventListener('DOMContentLoaded', function() {
    const table = document.querySelector('.table-container');
    if (table) {
        table.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
});
</script>
@endpush