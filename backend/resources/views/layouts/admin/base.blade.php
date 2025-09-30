<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - DAPEN-KA</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- External CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

    {{-- Additional CSS for specific pages --}}
    @stack('styles')
</head>
<body>
    <div class="container">
        {{-- Header Section --}}
        <div class="header">
            <h1>@yield('page-icon', '🔧') @yield('page-title', 'Admin Dashboard')</h1>
            <p>@yield('page-description', 'Kelola sistem laporan DAPEN-KA')</p>
        </div>

        {{-- Navigation Tabs --}}
        @if(isset($tabs) && count($tabs) > 0)
        <div class="tabs">
            @foreach($tabs as $key => $tab)
            <button class="tab @if($loop->first) active @endif" onclick="switchTab('{{ $key }}')">
                {{ $tab['icon'] ?? '' }} {{ $tab['label'] }}
            </button>
            @endforeach
        </div>
        @endif

        {{-- Main Content --}}
        <div class="admin-content">
            @yield('content')
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
    </div>

    {{-- Modals Section --}}
    @stack('modals')

    {{-- External JavaScript --}}
    <script src="{{ asset('js/admin/dashboard.js') }}"></script>

    {{-- Additional JavaScript for specific pages --}}
    @stack('scripts')

    {{-- Page-specific initialization --}}
    @if(isset($initData))
    <script>
        // Initialize page data
        @if(isset($initData['filters']))
        window.filtersData = @json($initData['filters']);
        @endif

        @if(isset($initData['reports']))
        window.reportsData = @json($initData['reports']);
        @endif

        // Override loadOverviewData if data is available
        if (typeof loadOverviewData === 'function' && (window.filtersData || window.reportsData)) {
            loadOverviewData = function() {
                const filters = window.filtersData || [];
                const reports = window.reportsData || [];

                // Group filters by report
                const filtersByReport = {};
                filters.forEach(filter => {
                    if (!filtersByReport[filter.KODEREPORT]) {
                        filtersByReport[filter.KODEREPORT] = [];
                    }
                    filtersByReport[filter.KODEREPORT].push(filter);
                });

                // Generate stats HTML
                let statsHtml = '';
                reports.forEach(report => {
                    const reportFilters = filtersByReport[report.code] || [];
                    const visibleFilters = reportFilters.filter(f => f.IS_VISIBLE == 1).length;

                    statsHtml += `
                        <div style="background: white; padding: 15px; border-radius: 10px; margin-bottom: 10px; border-left: 4px solid #667eea;">
                            <h4>${report.code} - ${report.title}</h4>
                            <p>Total Filter: ${reportFilters.length} | Visible: ${visibleFilters}</p>
                        </div>
                    `;
                });

                const filterStatsElement = document.getElementById('filterStats');
                if (filterStatsElement) {
                    filterStatsElement.innerHTML = statsHtml;
                }
            };
        }
    </script>
    @endif
</body>
</html>