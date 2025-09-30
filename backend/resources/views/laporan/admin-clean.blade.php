@extends('layouts.admin.base')

@section('title', 'Admin Filter Settings')
@section('page-icon', '🔧')
@section('page-title', 'Admin Filter Settings')
@section('page-description', 'Kelola filter untuk semua laporan dalam sistem DAPEN-KA')

@section('content')
    {{-- Tab Contents --}}
    <x-admin.overview-tab :filters="$filters" :reports="$reports" />

    <x-admin.filters-tab :filters="$filters" :reports="$reports" />

    {{-- Config Tab --}}
    <div id="configs" class="tab-content">
        <div class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>⚙️ Konfigurasi Laporan</h3>
                <button class="btn btn-primary" onclick="openConfigModal()">
                    ➕ Tambah Config Baru
                </button>
            </div>

            <div class="search-box">
                <input type="text" id="configSearch" class="form-control" placeholder="Cari berdasarkan kode laporan atau tipe config..." onkeyup="filterConfigs()">
            </div>

            <table class="table" id="configsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Laporan</th>
                        <th>Tipe Config</th>
                        <th>Stored Procedure</th>
                        <th>Config JSON</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportConfigs as $config)
                    <tr>
                        <td>{{ $config->ID }}</td>
                        <td><span class="report-code">{{ $config->KODEREPORT }}</span></td>
                        <td><span class="badge badge-success">{{ $config->CONFIG_TYPE }}</span></td>
                        <td>{{ $config->STOREDPROC ?? '-' }}</td>
                        <td>
                            <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                {{ Str::limit($config->CONFIG_JSON, 50) }}
                            </div>
                        </td>
                        <td>
                            @if($config->IS_ACTIVE)
                                <span class="badge badge-success">✓ Aktif</span>
                            @else
                                <span class="badge badge-danger">✗ Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-secondary btn-sm" onclick="editConfig({{ $config->ID }})" style="margin-right: 5px;">
                                ✏️ Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteConfig({{ $config->ID }})">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Headers Tab --}}
    <div id="headers" class="tab-content">
        <div class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>📄 Header Laporan</h3>
                <button class="btn btn-primary" onclick="openHeaderModal()">
                    ➕ Tambah Header Baru
                </button>
            </div>

            <div class="search-box">
                <input type="text" id="headerSearch" class="form-control" placeholder="Cari berdasarkan kode laporan atau judul..." onkeyup="filterHeaders()">
            </div>

            <table class="table" id="headersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Laporan</th>
                        <th>Judul</th>
                        <th>Subjudul</th>
                        <th>Orientasi</th>
                        <th>Ukuran</th>
                        <th>Opsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportHeaders as $header)
                    <tr>
                        <td>{{ $header->ID }}</td>
                        <td><span class="report-code">{{ $header->KODEREPORT }}</span></td>
                        <td><strong>{{ $header->TITLE }}</strong></td>
                        <td>{{ $header->SUBTITLE }}</td>
                        <td><span class="badge badge-success">{{ $header->ORIENTATION }}</span></td>
                        <td><span class="badge badge-success">{{ $header->PAGE_SIZE }}</span></td>
                        <td>
                            @if($header->SHOW_DATE)<span class="badge badge-success">📅</span>@endif
                            @if($header->SHOW_PARAMS)<span class="badge badge-success">⚙️</span>@endif
                            @if($header->SHOW_LOGO)<span class="badge badge-success">🏢</span>@endif
                        </td>
                        <td>
                            <button class="btn btn-secondary btn-sm" onclick="editHeader({{ $header->ID }})" style="margin-right: 5px;">
                                ✏️ Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteHeader({{ $header->ID }})">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Columns Tab --}}
    <div id="columns" class="tab-content">
        <div class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>📊 Kolom Laporan</h3>
                <button class="btn btn-primary" onclick="openColumnModal()">
                    ➕ Tambah Kolom Baru
                </button>
            </div>

            <div style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
                <div class="search-box" style="flex: 1;">
                    <input type="text" id="columnSearch" class="form-control" placeholder="Cari berdasarkan kode laporan, nama kolom..." onkeyup="filterColumnGroups()">
                </div>
                <div style="display: flex; gap: 10px;">
                    <button class="btn btn-secondary" onclick="expandAllColumnGroups()" title="Buka Semua Group">
                        📖 Buka Semua
                    </button>
                    <button class="btn btn-secondary" onclick="collapseAllColumnGroups()" title="Tutup Semua Group">
                        📕 Tutup Semua
                    </button>
                </div>
            </div>

            <div id="columnGroups">
                @php
                    $groupedColumns = collect($reportColumns)->groupBy('KODEREPORT');
                @endphp

                @foreach($groupedColumns as $reportCode => $reportColumns)
                <div class="filter-group" data-report-code="{{ $reportCode }}">
                    <div class="group-header" onclick="toggleColumnGroup('{{ $reportCode }}')">
                        <div class="group-header-content">
                            <h4>
                                <span class="toggle-icon" id="column-icon-{{ $reportCode }}">▼</span>
                                📊 {{ $reportCode }}
                                @php
                                    $reportTitle = collect($reports)->firstWhere('code', $reportCode)['title'] ?? 'Unknown Report';
                                @endphp
                                <span class="report-title">- {{ $reportTitle }}</span>
                            </h4>
                            <div class="group-stats">
                                <span class="badge badge-success">{{ $reportColumns->count() }} Kolom</span>
                                <span class="badge badge-{{ $reportColumns->where('IS_VISIBLE', 1)->count() > 0 ? 'success' : 'danger' }}">
                                    {{ $reportColumns->where('IS_VISIBLE', 1)->count() }} Visible
                                </span>
                                <button class="btn btn-primary btn-sm" onclick="event.stopPropagation(); addColumnForReport('{{ $reportCode }}')" style="margin-left: 10px;">
                                    ➕ Tambah
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="group-content" id="column-group-{{ $reportCode }}">
                        <table class="table group-table">
                            <thead>
                                <tr>
                                    <th width="8%">ID</th>
                                    <th width="20%">Nama Kolom</th>
                                    <th width="20%">Label</th>
                                    <th width="10%">Width</th>
                                    <th width="10%">Align</th>
                                    <th width="12%">Tipe Data</th>
                                    <th width="8%">Visible</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reportColumns->sortBy('SORT_ORDER') as $column)
                                <tr class="column-row" data-column-name="{{ strtolower($column->COLUMN_NAME) }}">
                                    <td><strong>{{ $column->ID }}</strong></td>
                                    <td><span class="filter-name">{{ $column->COLUMN_NAME }}</span></td>
                                    <td>{{ $column->COLUMN_LABEL }}</td>
                                    <td>{{ $column->WIDTH }}</td>
                                    <td><span class="badge badge-success">{{ $column->ALIGNMENT }}</span></td>
                                    <td><span class="filter-type-badge type-{{ strtolower($column->DATA_TYPE) }}">{{ $column->DATA_TYPE }}</span></td>
                                    <td>
                                        @if($column->IS_VISIBLE)
                                            <span class="badge badge-success">✓ Ya</span>
                                        @else
                                            <span class="badge badge-danger">✗ Tidak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-secondary btn-sm" onclick="editColumn({{ $column->ID }})" style="margin-right: 5px;">
                                            ✏️
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteColumn({{ $column->ID }})">
                                            🗑️
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Groups Tab --}}
    <div id="groups" class="tab-content">
        <div class="section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3>📁 Group Laporan</h3>
                <button class="btn btn-primary" onclick="openGroupModal()">
                    ➕ Tambah Group Baru
                </button>
            </div>

            <div class="search-box">
                <input type="text" id="groupSearch" class="form-control" placeholder="Cari berdasarkan kode laporan atau field group..." onkeyup="filterGroups()">
            </div>

            <table class="table" id="groupsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Laporan</th>
                        <th>Group Field</th>
                        <th>Group Label</th>
                        <th>Opsi</th>
                        <th>Sort Order</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportGroups as $group)
                    <tr>
                        <td>{{ $group->ID }}</td>
                        <td><span class="report-code">{{ $group->KODEREPORT }}</span></td>
                        <td><strong>{{ $group->GROUP_FIELD }}</strong></td>
                        <td>{{ $group->GROUP_LABEL }}</td>
                        <td>
                            @if($group->SHOW_HEADER)<span class="badge badge-success">📄</span>@endif
                            @if($group->SHOW_FOOTER)<span class="badge badge-success">📋</span>@endif
                            @if($group->SHOW_SUM)<span class="badge badge-success">Σ</span>@endif
                            @if($group->PAGE_BREAK)<span class="badge badge-warning">📄</span>@endif
                        </td>
                        <td class="text-center">{{ $group->SORT_ORDER }}</td>
                        <td>
                            <button class="btn btn-secondary btn-sm" onclick="editGroup({{ $group->ID }})" style="margin-right: 5px;">
                                ✏️ Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteGroup({{ $group->ID }})">
                                🗑️ Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Reports Tab --}}
    <div id="reports" class="tab-content">
        <div class="section">
            <h3>📋 Daftar Laporan</h3>
            <div class="reports-grid">
                @foreach($reports as $report)
                <div class="report-card">
                    <div class="report-code">{{ $report['code'] }}</div>
                    <h4>{{ $report['title'] }}</h4>
                    @if($report['subtitle'])
                        <p style="color: #666; font-size: 14px;">{{ $report['subtitle'] }}</p>
                    @endif
                    <div style="margin-top: 15px;">
                        <span class="badge badge-success">
                            {{ count(array_filter($filters, function($f) use ($report) { return $f->KODEREPORT == $report['code']; })) }} Filter
                        </span>
                    </div>
                    <button class="btn btn-primary" style="margin-top: 15px; width: 100%;" onclick="addFilterForReport('{{ $report['code'] }}')">
                        ➕ Tambah Filter
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <x-admin.filter-modal :reports="$reports" />
    {{-- Other modals can be added here as components --}}
@endpush

@push('scripts')
    <script>
        // Define tabs configuration
        const tabs = {
            'overview': { label: 'Overview', icon: '📊' },
            'filters': { label: 'Filter', icon: '🔧' },
            'configs': { label: 'Config', icon: '⚙️' },
            'headers': { label: 'Header', icon: '📄' },
            'columns': { label: 'Kolom', icon: '📊' },
            'groups': { label: 'Group', icon: '📁' },
            'reports': { label: 'Laporan', icon: '📋' }
        };

        // Initialize tabs
        document.addEventListener('DOMContentLoaded', function() {
            // Create tab navigation
            const tabsContainer = document.querySelector('.tabs');
            if (!tabsContainer) {
                const adminContent = document.querySelector('.admin-content');
                const tabsHtml = `
                    <div class="tabs">
                        ${Object.entries(tabs).map(([key, tab], index) =>
                            `<button class="tab ${index === 0 ? 'active' : ''}" onclick="switchTab('${key}')">
                                ${tab.icon} ${tab.label}
                            </button>`
                        ).join('')}
                    </div>
                `;
                adminContent.insertAdjacentHTML('beforebegin', tabsHtml);
            }
        });
    </script>
@endpush

@php
    // Prepare initialization data for JavaScript
    $initData = [
        'filters' => $filters,
        'reports' => $reports
    ];
@endphp

@section('content')
    @parent

    @push('scripts')
    <script>
        // Initialize with data
        window.initData = @json($initData);
    </script>
    @endpush
@endsection