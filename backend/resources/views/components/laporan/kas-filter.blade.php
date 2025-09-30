{{-- Kas Harian Filter Component (sesuai screenshot Delphi) --}}
<div class="kas-filter-panel" id="kasFilterPanel">
    <div class="filter-header">
        <h4>Kas Harian</h4>
        <button class="close-filter" data-action="close-kas-filter">×</button>
    </div>

    <div class="filter-form">
        <div class="form-group">
            <label>Divisi</label>
            <select id="kasFilterDivisi" class="form-control">
                <option value="01">01</option>
                <option value="02">02</option>
                <option value="03">03</option>
            </select>
        </div>

        <div class="form-group">
            <label>Perkiraan</label>
            <input type="text" id="kasFilterPerkiraan" class="form-control" value="1201010" placeholder="Kode Perkiraan">
        </div>

        <div class="form-group">
            <label>Periode</label>
            <div class="periode-group">
                <label class="periode-label">Awal</label>
                <input type="date" id="kasFilterAwal" class="form-control date-input" value="{{ date('Y-m-01') }}">

                <label class="periode-label">Akhir</label>
                <input type="date" id="kasFilterAkhir" class="form-control date-input" value="{{ date('Y-m-t') }}">
            </div>
        </div>

        <div class="form-buttons">
            <button class="btn btn-primary" data-action="generate-kas-report">Generate</button>
            <button class="btn btn-secondary" data-action="customize-kas-report">Customize</button>
            <button class="btn btn-default" data-action="select-all-kas">Semua</button>
        </div>
    </div>
</div>

{{-- External CSS for clean architecture --}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/components/kas-filter.css') }}">
    @endpush
@endonce

{{-- External JavaScript for clean architecture --}}
@once
    @push('scripts')
        <script src="{{ asset('js/components/kas-filter.js') }}"></script>
    @endpush
@endonce