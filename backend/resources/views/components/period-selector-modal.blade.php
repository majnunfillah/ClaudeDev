{{--
    Period Selector Modal Component

    Modal for selecting work period (month/year)
--}}

<!-- Period Selection Modal -->
<div class="modal fade" id="periodModal" tabindex="-1" aria-labelledby="periodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="periodModalLabel">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Pilih Periode Kerja
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="periodForm">
                    <div class="mb-3">
                        <label for="periodSelect" class="form-label">Pilih Periode Database</label>
                        <select class="form-select" id="periodSelect" name="period">
                            <option value="">Loading periode...</option>
                        </select>
                        <small class="form-text text-muted">Periode diambil dari database dbperiode</small>
                    </div>

                    <!-- Fallback manual input (initially hidden) -->
                    <div id="manualPeriodInput" style="display: none;">
                        <div class="mb-3">
                            <label for="periodMonth" class="form-label">Bulan (Manual)</label>
                            <select class="form-select" id="periodMonth" name="month">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ sprintf('%02d', $m) }}" {{ $m == date('n') ? 'selected' : '' }}>
                                        {{ sprintf('%02d', $m) }} - {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="periodYear" class="form-label">Tahun (Manual)</label>
                            <select class="form-select" id="periodYear" name="year">
                                @for($y = date('Y') - 10; $y <= date('Y') + 1; $y++)
                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-link btn-sm" id="toggleManualInput">
                            <small>Gunakan input manual</small>
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="savePeriod">
                    <i class="fas fa-save me-1"></i>
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>