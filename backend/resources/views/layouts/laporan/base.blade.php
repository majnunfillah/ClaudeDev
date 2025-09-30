<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laporan') - DAPEN-KA</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- External CSS --}}
    <link rel="stylesheet" href="{{ asset('css/laporan/enduser.css') }}">

    {{-- Additional CSS for specific pages --}}
    @stack('styles')
</head>
<body>
    <div class="container @yield('container-class', '')">
        {{-- Header Section --}}
        <div class="header">
            <h1>@yield('page-title', 'Laporan DAPEN-KA')</h1>
            @hasSection('page-subtitle')
            <div class="subtitle">@yield('page-subtitle')</div>
            @endif
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Main Content --}}
        @yield('content')
    </div>

    {{-- External JavaScript --}}
    @stack('scripts')

    {{-- Period Modal JavaScript --}}
    <script>
    // Open period modal function for laporan layout
    function openPeriodModal() {
        // Check if Bootstrap modal is available
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(document.getElementById('periodModal'));
            modal.show();
        } else {
            // Fallback: Simple modal display
            document.getElementById('periodModal').style.display = 'block';
            document.getElementById('periodModal').classList.add('show');
        }
    }

    // Load database periods into modal
    function loadDatabasePeriods() {
        fetch('/laporan-laporan/api/periods')
            .then(response => response.json())
            .then(data => {
                const periodSelect = document.getElementById('periodSelect');
                if (periodSelect && data.success) {
                    // Clear loading option
                    periodSelect.innerHTML = '<option value="">Pilih periode...</option>';

                    // Add database periods
                    data.data.forEach(period => {
                        const option = document.createElement('option');
                        option.value = `${period.bulan},${period.tahun}`;
                        option.textContent = period.period_text;
                        periodSelect.appendChild(option);
                    });

                    // Set active period as default
                    if (data.active_period) {
                        const activeValue = `${data.active_period.bulan},${data.active_period.tahun}`;
                        periodSelect.value = activeValue;

                        // Auto-set global period if available
                        if (window.DapenGlobal) {
                            window.DapenGlobal.setPeriod(data.active_period.bulan, data.active_period.tahun);
                        }
                    }

                    console.log(`✅ Loaded ${data.total} periods from database`);
                } else {
                    console.error('Failed to load periods:', data.error || 'Unknown error');
                }
            })
            .catch(error => {
                console.error('Error loading database periods:', error);
                const periodSelect = document.getElementById('periodSelect');
                if (periodSelect) {
                    periodSelect.innerHTML = '<option value="">Error loading periode</option>';
                }
            });
    }

    // Initialize period functionality when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Load database periods when modal is ready
        setTimeout(loadDatabasePeriods, 500);

        // Setup toggle manual input
        const toggleBtn = document.getElementById('toggleManualInput');
        const manualDiv = document.getElementById('manualPeriodInput');
        if (toggleBtn && manualDiv) {
            toggleBtn.addEventListener('click', function() {
                const isHidden = manualDiv.style.display === 'none';
                manualDiv.style.display = isHidden ? 'block' : 'none';
                toggleBtn.textContent = isHidden ? 'Gunakan periode database' : 'Gunakan input manual';
            });
        }

        // Setup save period button click handler
        const savePeriodBtn = document.getElementById('savePeriod');
        if (savePeriodBtn) {
            savePeriodBtn.addEventListener('click', function() {
                let month, year;

                // Check if using database period or manual input
                const periodSelect = document.getElementById('periodSelect');
                const manualDiv = document.getElementById('manualPeriodInput');

                if (manualDiv && manualDiv.style.display !== 'none') {
                    // Using manual input
                    month = document.getElementById('periodMonth').value;
                    year = document.getElementById('periodYear').value;
                } else if (periodSelect && periodSelect.value) {
                    // Using database period
                    const [bulan, tahun] = periodSelect.value.split(',');
                    month = parseInt(bulan);
                    year = parseInt(tahun);
                }

                if (month && year && window.DapenGlobal) {
                    // Set global period
                    window.DapenGlobal.setPeriod(parseInt(month), parseInt(year));

                    // Close modal
                    if (typeof bootstrap !== 'undefined') {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('periodModal'));
                        if (modal) modal.hide();
                    } else {
                        document.getElementById('periodModal').style.display = 'none';
                        document.getElementById('periodModal').classList.remove('show');
                    }

                    console.log(`✅ Period set via laporan modal: ${month}/${year}`);
                } else {
                    console.error('Missing month, year, or DapenGlobal system');
                    alert('Silakan pilih periode terlebih dahulu');
                }
            });
        }

        // Load saved period into modal when opened
        document.addEventListener('show.bs.modal', function(e) {
            if (e.target && e.target.id === 'periodModal' && window.DapenGlobal) {
                const currentPeriod = window.DapenGlobal.getPeriod();
                if (currentPeriod.month && currentPeriod.year) {
                    document.getElementById('periodMonth').value = String(currentPeriod.month).padStart(2, '0');
                    document.getElementById('periodYear').value = currentPeriod.year;
                }
            }
        });
    });
    </script>

    {{-- Additional Scripts --}}
    @stack('scripts')

    {{-- Bootstrap CSS and JS for modal (if not already included) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>