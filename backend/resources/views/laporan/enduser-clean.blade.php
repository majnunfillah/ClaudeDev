@extends('layouts.laporan.base')

@section('title', $title ?? 'Filter Laporan')
@section('page-title', $title ?? 'Filter Laporan')
@if(isset($subtitle))
@section('page-subtitle', $subtitle)
@endif

@section('content')
    <div class="form-section">
        <form action="{{ route('laporan.enduser.show-results', $reportCode) }}" method="POST" id="laporanForm">
            @csrf

            {{-- Dynamic Filters --}}
            @if(!empty($filters))
                @foreach($filters as $filter)
                    @if($filter['is_visible'])
                    <div class="form-group">
                        <label for="{{ $filter['field_name'] }}">{{ $filter['label'] }}</label>

                        @if($filter['filter_type'] === 'text')
                            <input type="text"
                                   id="{{ $filter['field_name'] }}"
                                   name="{{ $filter['field_name'] }}"
                                   class="form-control"
                                   value="{{ old($filter['field_name'], $filter['default_value'] ?? '') }}"
                                   @if($filter['is_required']) required @endif>

                        @elseif($filter['filter_type'] === 'select')
                            <select id="{{ $filter['field_name'] }}"
                                    name="{{ $filter['field_name'] }}"
                                    class="form-control"
                                    @if($filter['is_required']) required @endif>
                                <option value="">Pilih {{ $filter['label'] }}</option>
                                @if(!empty($filter['options']))
                                    @foreach($filter['options'] as $value => $text)
                                        <option value="{{ $value }}"
                                                @if(old($filter['field_name'], $filter['default_value'] ?? '') == $value) selected @endif>
                                            {{ $text }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>

                        @elseif($filter['filter_type'] === 'date')
                            <input type="date"
                                   id="{{ $filter['field_name'] }}"
                                   name="{{ $filter['field_name'] }}"
                                   class="form-control"
                                   value="{{ old($filter['field_name'], $filter['default_value'] ?? '') }}"
                                   @if($filter['is_required']) required @endif>

                        @elseif($filter['filter_type'] === 'number')
                            <input type="number"
                                   id="{{ $filter['field_name'] }}"
                                   name="{{ $filter['field_name'] }}"
                                   class="form-control"
                                   value="{{ old($filter['field_name'], $filter['default_value'] ?? '') }}"
                                   @if($filter['is_required']) required @endif>
                        @endif
                    </div>
                    @endif
                @endforeach
            @endif

            {{-- Default Period Filter --}}
            <div class="form-row">
                <div class="form-group">
                    <label for="periode_awal">Periode Awal</label>
                    <input type="month" id="periode_awal" name="periode_awal" class="form-control"
                           value="{{ old('periode_awal', date('Y-m')) }}" required>
                </div>
                <div class="form-group">
                    <label for="periode_akhir">Periode Akhir</label>
                    <input type="month" id="periode_akhir" name="periode_akhir" class="form-control"
                           value="{{ old('periode_akhir', date('Y-m')) }}" required>
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                <button type="submit" class="btn btn-primary">📊 Tampilkan Laporan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function resetForm() {
    document.getElementById('laporanForm').reset();
}

// Form validation
document.getElementById('laporanForm').addEventListener('submit', function(e) {
    const periodeAwal = document.getElementById('periode_awal').value;
    const periodeAkhir = document.getElementById('periode_akhir').value;

    if (periodeAwal && periodeAkhir && periodeAwal > periodeAkhir) {
        e.preventDefault();
        alert('Periode awal tidak boleh lebih besar dari periode akhir');
        return false;
    }
});
</script>
@endpush