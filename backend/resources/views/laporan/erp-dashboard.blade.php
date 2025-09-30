@extends('layouts.laporan.minimal')

@section('title', 'DAPEN ERP - Sistem Laporan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/components/laporan-header.css') }}">
<style>
/* Modern Color Palette */
:root {
    --primary-color: #1e88e5;
    --primary-dark: #1565c0;
    --primary-light: #42a5f5;
    --accent-color: #ff6f00;
    --success-color: #43a047;
    --sidebar-bg: #263238;
    --sidebar-hover: #37474f;
    --text-primary: #212121;
    --text-secondary: #757575;
    --bg-light: #fafafa;
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.08);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.15);
    --shadow-lg: 0 8px 24px rgba(0,0,0,0.2);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* Override dashboard.css - Force flex layout without fixed positioning */
.laporan-header {
    position: relative !important;
    top: auto !important;
    left: auto !important;
    right: auto !important;
}

/* Override .header from dashboard.css - Remove fixed positioning */
.laporan-header .header {
    position: relative !important;
    top: auto !important;
    left: auto !important;
    right: auto !important;
    z-index: auto !important;
}

.laporan-container {
    display: flex;
    min-height: 100vh;
    background: transparent;
    gap: 0;
    margin: 0;
    padding: 0;
    margin-top: 0 !important; /* Override dashboard.css margin-top: 60px */
}

/* ==================== ENHANCED SIDEBAR ==================== */
.sidebar-panel {
    width: 300px;
    min-width: 300px;
    max-width: 300px;
    flex-shrink: 0;
    background: var(--sidebar-bg);
    box-shadow: none;
    overflow-y: auto;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-right: 1px solid rgba(0,0,0,0.1);
    align-self: stretch;
    position: relative !important; /* Override dashboard.css fixed positioning */
    top: auto !important;
    left: auto !important;
    bottom: auto !important;
}

.sidebar-panel::-webkit-scrollbar {
    width: 8px;
}

.sidebar-panel::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.1);
}

.sidebar-panel::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 4px;
}

.sidebar-panel::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,0.3);
}

.sidebar {
    min-height: 100%;
    display: flex;
    flex-direction: column;
    background: var(--sidebar-bg);
}

.sidebar-header {
    padding: 20px 20px 18px;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.sidebar-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: white;
    display: flex;
    align-items: center;
    gap: 10px;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

.sidebar-header h3 span:first-child {
    font-size: 24px;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.search-box {
    padding: 15px;
    background: rgba(0,0,0,0.1);
}

.search-box input {
    width: 100%;
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    background: rgba(255,255,255,0.15);
    color: white;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
}

.search-box input::placeholder {
    color: rgba(255,255,255,0.6);
}

.search-box input:focus {
    outline: none;
    background: rgba(255,255,255,0.25);
    box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
}

.menu-sections {
    flex: 1;
    overflow-y: auto;
    padding: 15px 12px;
}

.menu-section {
    margin-bottom: 10px;
}

.menu-category, .menu-parent {
    padding: 12px 15px;
    background: rgba(255,255,255,0.08);
    cursor: pointer;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    font-size: 14px;
    color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255,255,255,0.05);
    position: relative;
}

.menu-category:hover, .menu-parent:hover {
    background: var(--sidebar-hover);
    transform: translateX(4px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.menu-category .icon, .menu-parent .icon {
    font-size: 18px;
    filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
}

/* Chevron indicator for expandable menus */
.menu-category::after, .menu-parent::after {
    content: '›';
    position: absolute;
    right: 15px;
    font-size: 20px;
    font-weight: bold;
    transition: transform 0.3s;
    opacity: 0.7;
}

.menu-category.expanded::after, .menu-parent.expanded::after {
    transform: rotate(90deg);
}

.submenu-category {
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 6px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255,255,255,0.8);
    font-weight: 500;
    font-size: 13px;
    transition: all 0.2s;
    margin-bottom: 4px;
    position: relative;
}

.submenu-category::after {
    content: '›';
    position: absolute;
    right: 10px;
    font-size: 16px;
    font-weight: bold;
    transition: transform 0.3s;
    opacity: 0.6;
}

.submenu-category.expanded::after {
    transform: rotate(90deg);
}

.submenu {
    padding-left: 20px;
    margin-top: 8px;
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: max-height 0.4s ease-out, opacity 0.3s ease-out, margin-top 0.3s ease-out;
}

/* Collapsed state - maintains layout space but hides content */
.submenu:not(.show) {
    max-height: 0;
    opacity: 0;
    margin-top: 0;
}

/* Expanded state - reveals content with smooth animation */
.submenu.show {
    max-height: 2000px; /* Large enough for all submenu content */
    opacity: 1;
    margin-top: 8px;
}

.submenu-category:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(4px);
}

.submenu-item {
    padding: 10px 15px 10px 25px;
    cursor: pointer;
    border-radius: 6px;
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    margin-bottom: 2px;
}

.submenu-item::before {
    content: '▸';
    position: absolute;
    left: 10px;
    opacity: 0;
    transition: all 0.2s;
}

.submenu-item:hover {
    background: linear-gradient(90deg, rgba(66,165,245,0.2) 0%, rgba(30,136,229,0.1) 100%);
    color: #42a5f5;
    transform: translateX(4px);
}

.submenu-item:hover::before {
    opacity: 1;
    left: 8px;
}

.submenu-item.active {
    background: linear-gradient(90deg, var(--primary-light) 0%, var(--primary-color) 100%);
    color: white;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(30,136,229,0.4);
}

.submenu-item.active::before {
    content: '●';
    opacity: 1;
    left: 10px;
}

.submenu.nested {
    padding-left: 15px;
    border-left: 2px solid rgba(255,255,255,0.1);
    margin-left: 10px;
}

/* ==================== ENHANCED MAIN CONTENT ==================== */
.main-content {
    flex: 1;
    min-width: 0;
    padding: 0;
    margin: 0 !important; /* Override dashboard.css margin-left: 260px */
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
    background: white;
    align-self: stretch;
}

.main-content::-webkit-scrollbar {
    width: 10px;
}

.main-content::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}

.main-content::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.2);
    border-radius: 5px;
}

.welcome-section {
    background: white;
    padding: 0 20px; /* Add horizontal padding to prevent edge cutoff */
    border-radius: 0;
    box-shadow: none;
    text-align: center;
    position: relative;
    overflow: auto;
    flex: 1 1 auto;
    margin: 0;
    width: 100%;
}

.welcome-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 0;
    display: none;
}

.welcome-section h2 {
    color: var(--text-primary);
    margin: 0;
    padding: 30px 30px 15px 30px;
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.welcome-section p {
    color: var(--text-secondary);
    font-size: 18px;
    line-height: 1.6;
    margin: 0;
    padding: 0 30px 20px 30px;
}

.instruction-box {
    margin: 40px 0 0 0;
    padding: 30px;
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    border-radius: 0;
    border-left: 6px solid var(--primary-color);
    box-shadow: none;
}

.instruction-box h3 {
    color: var(--primary-dark);
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: 600;
}

.instruction-box ul {
    text-align: left;
    display: inline-block;
    color: var(--text-primary);
}

.instruction-box li {
    margin: 12px 0;
    font-size: 15px;
    line-height: 1.6;
    display: flex;
    align-items: center;
    gap: 12px;
}

.instruction-box li::before {
    content: '✓';
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    font-weight: bold;
    flex-shrink: 0;
}

.stats-info {
    margin: 40px 0 0 0;
    padding: 20px;
    background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    border-radius: 0;
    display: flex;
    justify-content: center;
    gap: 40px;
    box-shadow: none;
}

.stat-item {
    text-align: center;
}

.stat-item strong {
    display: block;
    font-size: 28px;
    color: var(--accent-color);
    font-weight: 700;
    margin-bottom: 5px;
}

.stat-item span {
    color: var(--text-secondary);
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ==================== FILTER PANEL (PARAMETER SECTION) ==================== */
.parameter-section {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    position: relative;
    z-index: 1;
}

.parameter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: flex-end;
}

.form-group {
    display: flex;
    flex-direction: column;
    min-width: 180px;
    flex: 1 1 180px;
}

.form-group label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #424242;
}

.form-control {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 13px;
    transition: all 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
}

.date-input {
    max-width: 150px;
}

.btn-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn {
    padding: 8px 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background: white;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.btn-primary {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background: var(--primary-dark);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border-color: #6c757d;
}

.btn-secondary:hover {
    background: #5a6268;
}

/* ==================== REPORT PREVIEW SECTION ==================== */
.report-preview {
    flex: 1;
    padding: 30px;
    overflow: auto;
    background: white;
}

.report-header {
    text-align: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e0e0e0;
}

.report-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 5px;
    color: var(--text-primary);
}

.report-subtitle {
    font-size: 14px;
    color: var(--text-secondary);
}

.report-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    font-size: 12px;
    color: var(--text-secondary);
}

/* ==================== PROFESSIONAL TABLE STYLING ==================== */
.report-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
    margin-bottom: 20px;
}

.report-table th,
.report-table td {
    border: 1px solid #ccc;
    padding: 8px 10px;
    text-align: left;
}

.report-table thead {
    background: var(--primary-color);
    color: white;
}

.report-table th {
    font-weight: 600;
    text-align: center;
    position: sticky;
    top: 0;
    z-index: 10;
}

.report-table tbody tr:nth-child(even) {
    background: #fafafa;
}

.report-table tbody tr:hover {
    background: #f0f8ff;
}

.report-table .number {
    text-align: right;
    font-family: 'Courier New', monospace;
}

.report-table .center {
    text-align: center;
}

/* Footer styling */
.report-table tfoot {
    background: #ffffff;
    border-top: 2px solid #333;
}

.report-table tfoot td {
    padding: 6px 10px;
    border: 1px solid #ccc;
}

.report-table tfoot .footer-total td {
    font-weight: bold;
    background: #f8f9fa;
}

.report-table tfoot .footer-summary td {
    background: #ffffff;
    font-weight: normal;
}

.loading {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-secondary);
    font-size: 16px;
}
</style>
@endpush

@section('content')
{{-- Header with sidebar toggle --}}
<x-laporan.header :user="$user" :title="'Sistem Laporan DAPEN-KA'" />

<div class="laporan-container">
    {{-- Dynamic Sidebar from Database --}}
    <div class="sidebar-panel">
        <x-laporan.sidebar :reports="$reports" />
    </div>

    {{-- Main Content Area --}}
    <div class="main-content">
        <div class="welcome-section">
            <h2>📊 Selamat Datang di Sistem Laporan DAPEN-KA</h2>
            <p>Sistem pelaporan terintegrasi untuk pengelolaan data akuntansi dan keuangan</p>

            <div class="instruction-box">
                <h3>🚀 Panduan Penggunaan Sistem</h3>
                <ul>
                    <li>Gunakan menu tree di sidebar untuk menavigasi kategori laporan</li>
                    <li>Klik nama laporan untuk membuka interface dan mengatur parameter</li>
                    <li>Setiap laporan memiliki filter dan konfigurasi yang dapat disesuaikan</li>
                    <li>Hasil laporan dapat di-export ke berbagai format (Excel, PDF, CSV)</li>
                    <li>Gunakan fitur pencarian untuk menemukan laporan dengan cepat</li>
                </ul>
            </div>

            @if(isset($totalCategories) && isset($totalReports))
            <div class="stats-info">
                <div class="stat-item">
                    <strong>{{ $totalCategories }}</strong>
                    <span>Kategori Laporan</span>
                </div>
                <div class="stat-item">
                    <strong>{{ $totalReports }}</strong>
                    <span>Total Laporan</span>
                </div>
                <div class="stat-item">
                    <strong>{{ $user->name ?? 'Guest' }}</strong>
                    <span>User Aktif</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/components/laporan-header.js') }}"></script>
<script>
// Toggle submenu function for sidebar with visual indicator
function toggleSubmenu(key) {
    const submenu = document.getElementById('submenu-' + key);
    if (submenu) {
        const isCurrentlyShown = submenu.classList.contains('show');
        submenu.classList.toggle('show');

        // Update arrow indicator on parent element
        const parentElement = event.target.closest('.menu-category, .menu-parent, .submenu-category');
        if (parentElement) {
            if (isCurrentlyShown) {
                parentElement.classList.remove('expanded');
            } else {
                parentElement.classList.add('expanded');
            }
        }
    }
}

// Select report function
async function selectReport(code, title) {
    console.log('Selected report:', code, title);

    // Remove active class from all submenu items
    document.querySelectorAll('.submenu-item').forEach(item => {
        item.classList.remove('active');
    });

    // Add active class to clicked item
    event.target.classList.add('active');

    // Show loading indicator
    const mainContent = document.querySelector('.main-content');
    mainContent.innerHTML = `
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; padding: 40px;">
            <div style="width: 60px; height: 60px; border: 4px solid #e3f2fd; border-top: 4px solid #1e88e5; border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <h3 style="margin-top: 20px; color: #1e88e5;">Loading Report: ${title}</h3>
            <p style="color: #757575;">Code: ${code}</p>
        </div>
        <style>
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
    `;

    try {
        // Debug: Log the report code being requested
        console.log('🔍 DEBUG: Requesting report code:', code);
        console.log('🔍 DEBUG: API URL:', `/laporan-laporan/api/reports/${code}/config`);

        // Fetch report configuration
        const configResponse = await fetch(`/laporan-laporan/api/reports/${code}/config`);
        console.log('🔍 DEBUG: Response status:', configResponse.status);

        const configData = await configResponse.json();
        console.log('🔍 DEBUG: Response data:', configData);

        if (!configData.success) {
            throw new Error(configData.error || 'Failed to load report configuration');
        }

        // Load report interface
        loadReportInterface(code, title, configData);

    } catch (error) {
        console.error('❌ Error loading report:', error);
        mainContent.innerHTML = `
            <div style="padding: 40px; text-align: center;">
                <h3 style="color: #d32f2f;">❌ Error Loading Report</h3>
                <p style="color: #757575; margin: 20px 0;"><strong>Report Code:</strong> ${code}</p>
                <p style="color: #757575; margin: 20px 0;"><strong>Error:</strong> ${error.message}</p>
                <p style="color: #9e9e9e; font-size: 12px; margin: 20px 0;">Check browser console (F12) for detailed debug information</p>
                <button onclick="location.reload()" style="padding: 10px 20px; background: #1e88e5; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    🔄 Reload Page
                </button>
            </div>
        `;
    }
}

// Load report interface function
function loadReportInterface(code, title, configData) {
    const mainContent = document.querySelector('.main-content');
    // Fix nested structure: configData.config.config contains DBREPORTCONFIG row
    const dbConfig = configData.config?.config || configData.config;
    const columns = configData.columns || [];

    console.log('🔍 DEBUG: configData structure:', configData);
    console.log('🔍 DEBUG: dbConfig:', dbConfig);

    // Parse CONFIG_JSON if it's a string
    let configJson = {};
    try {
        const rawConfigJson = dbConfig?.CONFIG_JSON;
        configJson = typeof rawConfigJson === 'string'
            ? JSON.parse(rawConfigJson)
            : rawConfigJson || {};
    } catch (e) {
        console.error('Error parsing CONFIG_JSON:', e);
    }

    // 🔍 DEBUG: Log CONFIG_JSON structure
    console.log('🔍 DEBUG: Raw CONFIG_JSON:', dbConfig?.CONFIG_JSON);
    console.log('🔍 DEBUG: Parsed configJson:', configJson);
    console.log('🔍 DEBUG: configJson type:', typeof configJson);
    console.log('🔍 DEBUG: configJson keys:', Object.keys(configJson));

    // Build filters HTML from parameters (correct structure from database)
    const parameters = configJson.parameters || {};
    const paramKeys = Object.keys(parameters);
    console.log('🔍 DEBUG: Parameters object:', parameters);
    console.log('🔍 DEBUG: Parameter keys:', paramKeys);
    console.log('🔍 DEBUG: Parameters count:', paramKeys.length);
    let filtersHTML = '';

    if (paramKeys.length > 0) {
        console.log('🔍 DEBUG: Building filtersHTML for', paramKeys.length, 'parameters');
        filtersHTML = `
            <div class="parameter-section">
                <form class="parameter-form">
                    ${paramKeys.map(paramName => {
                        const param = parameters[paramName];
                        // Create user-friendly label from parameter name
                        const label = param.label || paramName
                            .replace(/([A-Z])/g, ' $1') // Add space before capitals
                            .replace(/^./, str => str.toUpperCase()) // Capitalize first letter
                            .trim();
                        return `
                            <div class="form-group">
                                <label>${label}${param.required ? ' *' : ''}</label>
                                ${generateParameterInput(paramName, param)}
                            </div>
                        `;
                    }).join('')}
                </form>
                <div class="btn-group" style="margin-top: 15px; justify-content: flex-start;">
                    <button type="button" class="btn btn-primary" onclick="generateReport('${code}')">
                        🔍 Preview
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="customizeReport('${code}')">
                        ⚙️ Customize
                    </button>
                    <button type="button" class="btn" onclick="selectAll('${code}')">
                        📋 Semua
                    </button>
                </div>
            </div>
        `;
        console.log('🔍 DEBUG: filtersHTML length:', filtersHTML.length);
    } else {
        console.log('⚠️ DEBUG: No parameters found, auto-loading report data...');
        // Auto-generate report for reports without parameters
        setTimeout(() => generateReport(code), 500);
    }

    // Build export buttons
    const exportButtons = `
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button onclick="exportReport('${code}', 'excel')"
                    style="padding: 8px 16px; background: #43a047; color: white; border: none; border-radius: 4px; cursor: pointer;">
                📊 Export Excel
            </button>
            <button onclick="exportReport('${code}', 'pdf')"
                    style="padding: 8px 16px; background: #d32f2f; color: white; border: none; border-radius: 4px; cursor: pointer;">
                📄 Export PDF
            </button>
            <button onclick="exportReport('${code}', 'csv')"
                    style="padding: 8px 16px; background: #ff6f00; color: white; border: none; border-radius: 4px; cursor: pointer;">
                📋 Export CSV
            </button>
            <button onclick="window.print()"
                    style="padding: 8px 16px; background: #757575; color: white; border: none; border-radius: 4px; cursor: pointer;">
                🖨️ Print
            </button>
        </div>
    `;

    mainContent.innerHTML = `
        ${filtersHTML}
        <div class="report-preview">
            <div id="report-results">
                <div class="loading">
                    ${paramKeys.length > 0
                        ? '📊 Silakan atur filter dan klik "Preview" untuk menampilkan laporan'
                        : '⏳ Loading report data...'}
                </div>
            </div>
        </div>
    `;
}

// Generate parameter input based on type
function generateParameterInput(paramName, param) {
    const required = param.required ? 'required' : '';
    const defaultValue = param.default || '';

    switch (param.type) {
        case 'date':
            return `<input type="date" name="${paramName}" value="${defaultValue}" ${required} class="form-control date-input" />`;
        case 'select':
            const options = param.options || [];
            return `
                <select name="${paramName}" ${required} class="form-control">
                    <option value="">-- Pilih ${param.label || paramName} --</option>
                    ${options.map(opt => `<option value="${opt.value}" ${opt.value === defaultValue ? 'selected' : ''}>${opt.label}</option>`).join('')}
                </select>
            `;
        case 'number':
            return `<input type="number" name="${paramName}" value="${defaultValue}" ${required} class="form-control" />`;
        default:
            return `<input type="text" name="${paramName}" value="${defaultValue}" ${required} class="form-control" placeholder="${param.placeholder || ''}" />`;
    }
}

// Generate report with parameters
async function generateReport(code) {
    const resultsDiv = document.getElementById('report-results');
    resultsDiv.innerHTML = '<p style="text-align: center; padding: 20px;">🔄 Generating report...</p>';

    try {
        // Collect parameter values from inputs
        const formData = {};
        const inputs = document.querySelectorAll('input[name], select[name]');
        console.log('🔍 DEBUG: Found inputs:', inputs.length);
        inputs.forEach(input => {
            console.log('🔍 DEBUG: Input:', input.name, '=', input.value, 'required:', input.required);
            if (input.value) {
                formData[input.name] = input.value;
            } else if (input.required) {
                console.warn('⚠️ Required field empty:', input.name);
            }
        });

        console.log('🔍 DEBUG: Collected formData:', formData);
        console.log('🔍 DEBUG: FormData keys:', Object.keys(formData));

        // Check for required fields
        const requiredInputs = document.querySelectorAll('input[required], select[required]');
        const missingFields = [];
        requiredInputs.forEach(input => {
            if (!input.value) {
                missingFields.push(input.name);
            }
        });

        if (missingFields.length > 0) {
            throw new Error(`Required fields missing: ${missingFields.join(', ')}`);
        }

        // Build query string for GET request
        const queryParams = new URLSearchParams(formData).toString();
        const url = `/laporan-laporan/api/reports/${code}${queryParams ? '?' + queryParams : ''}`;

        console.log('🔍 DEBUG: Fetching URL:', url);

        // Fetch report data using GET (universal report endpoint)
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const data = await response.json();
        console.log('🔍 DEBUG: Report data received:', data);
        console.log('🔍 DEBUG: Response status:', response.status);

        if (!response.ok || !data.success) {
            const errorMsg = data.error || data.message || 'Failed to generate report';
            console.error('❌ API Error:', errorMsg);
            throw new Error(errorMsg);
        }

        // Display report data
        displayReportData(data);

    } catch (error) {
        console.error('❌ Error generating report:', error);
        resultsDiv.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <h4 style="color: #d32f2f;">❌ Error Generating Report</h4>
                <p style="color: #757575; margin: 20px 0;">${error.message}</p>
                <button onclick="generateReport('${code}')" style="padding: 10px 20px; background: #1e88e5; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    🔄 Retry
                </button>
            </div>
        `;
    }
}

// Display report data in table
function displayReportData(data) {
    const resultsDiv = document.getElementById('report-results');
    const rows = data.data || [];
    const columns = data.columns || [];

    // Try to get CONFIG_JSON from various possible structures
    let configJson = {};
    if (data.config) {
        if (data.config.CONFIG_JSON) {
            // Direct CONFIG_JSON in data.config
            configJson = typeof data.config.CONFIG_JSON === 'string'
                ? JSON.parse(data.config.CONFIG_JSON)
                : data.config.CONFIG_JSON;
        } else if (data.config.config && data.config.config.CONFIG_JSON) {
            // Nested config.config.CONFIG_JSON
            configJson = typeof data.config.config.CONFIG_JSON === 'string'
                ? JSON.parse(data.config.config.CONFIG_JSON)
                : data.config.config.CONFIG_JSON;
        }
    }

    if (rows.length === 0) {
        resultsDiv.innerHTML = '<div class="loading">📊 Tidak ada data yang ditemukan</div>';
        return;
    }

    // Build report header
    const reportHeader = `
        <div class="report-header">
            <div class="report-title">DANA PENSIUN KARYAWAN</div>
            <div class="report-title">${configJson.title || 'LAPORAN'}</div>
            <div class="report-subtitle">${configJson.subtitle || ''}</div>
        </div>
    `;

    // Build table HTML with professional styling
    const tableHTML = `
        ${reportHeader}
        <table class="report-table">
            <thead>
                <tr>
                    ${columns.map(col => `
                        <th class="${col.align === 'right' ? 'number' : col.align === 'center' ? 'center' : ''}">
                            ${col.label || col.key || col.name}
                        </th>
                    `).join('')}
                </tr>
            </thead>
            <tbody>
                ${rows.map(row => `
                    <tr>
                        ${columns.map(col => {
                            const fieldName = col.key || col.name;
                            const value = row[fieldName];
                            const cssClass = col.align === 'right' ? 'number' : col.align === 'center' ? 'center' : '';
                            return `<td class="${cssClass}">${value !== null && value !== undefined ? value : '-'}</td>`;
                        }).join('')}
                    </tr>
                `).join('')}
            </tbody>
            <tfoot>
                ${generateFooterSummary(rows, columns, configJson)}
            </tfoot>
        </table>
    `;

    resultsDiv.innerHTML = tableHTML;
}

// Generate footer summary rows with calculations
function generateFooterSummary(rows, columns, configJson) {
    // Calculate totals for numeric columns
    const totals = {};
    columns.forEach(col => {
        const fieldName = col.key || col.name;

        // Check if column is numeric by:
        // 1. dataType or align
        // 2. Field name contains money/number related keywords
        // 3. First row value is a number
        const fieldNameLower = fieldName.toLowerCase();
        const isMoneyField = fieldNameLower.includes('tunai') ||
                            fieldNameLower.includes('ch') ||
                            fieldNameLower.includes('penerimaan') ||
                            fieldNameLower.includes('pengeluaran') ||
                            fieldNameLower.includes('saldo') ||
                            fieldNameLower.includes('jumlah');

        const isNumericByType = col.dataType === 'DECIMAL' || col.dataType === 'NUMERIC' || col.align === 'right';
        const firstValue = rows.length > 0 ? rows[0][fieldName] : null;
        const isNumericByValue = firstValue !== null && !isNaN(parseFloat(firstValue));

        if (isNumericByType || isMoneyField || isNumericByValue) {
            totals[fieldName] = rows.reduce((sum, row) => {
                const value = parseFloat(row[fieldName]) || 0;
                return sum + value;
            }, 0);
        }
    });

    // Build footer rows based on report configuration
    let footerHTML = '';

    // Main total row
    footerHTML += '<tr class="footer-total">';
    columns.forEach((col, index) => {
        const fieldName = col.key || col.name;
        if (index === 0) {
            // First column shows "Jumlah" or record count
            footerHTML += `<td colspan="3" style="text-align: left; font-weight: bold;">Total: ${rows.length} record(s)</td>`;
        } else if (index < 3) {
            // Skip next 2 columns (covered by colspan)
        } else if (totals[fieldName] !== undefined) {
            const formattedTotal = new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(totals[fieldName]);
            footerHTML += `<td style="text-align: right; font-weight: bold;">${formattedTotal}</td>`;
        } else {
            footerHTML += `<td></td>`;
        }
    });
    footerHTML += '</tr>';

    // Additional summary rows for Kas reports (if applicable)
    if (configJson.title && configJson.title.includes('Kas')) {
        // Uang Tunai row
        const uangTunaiCols = columns.filter(col =>
            (col.key || col.name).toLowerCase().includes('tunai')
        );

        if (uangTunaiCols.length > 0) {
            const fieldKey = uangTunaiCols[0].key || uangTunaiCols[0].name;
            const uangTunai = totals[fieldKey] || 0;
            footerHTML += '<tr class="footer-summary">';
            footerHTML += '<td colspan="3" style="text-align: left;">Uang Tunai</td>';
            footerHTML += '<td style="text-align: right;">Rp.</td>';
            footerHTML += `<td style="text-align: right;">${new Intl.NumberFormat('id-ID', {minimumFractionDigits: 2}).format(uangTunai)}</td>`;
            footerHTML += '<td colspan="' + (columns.length - 5) + '"></td>';
            footerHTML += '</tr>';
        }

        // CH/GB row
        footerHTML += '<tr class="footer-summary">';
        footerHTML += '<td colspan="3" style="text-align: left;">CH/GB</td>';
        footerHTML += '<td style="text-align: right;">Rp.</td>';
        footerHTML += '<td style="text-align: right;">0,00</td>';
        footerHTML += '<td colspan="' + (columns.length - 5) + '"></td>';
        footerHTML += '</tr>';

        // CH/GB Tolakan row
        footerHTML += '<tr class="footer-summary">';
        footerHTML += '<td colspan="3" style="text-align: left;">CH/GB Tolakan</td>';
        footerHTML += '<td style="text-align: right;">Rp.</td>';
        footerHTML += '<td style="text-align: right;">0,00</td>';
        footerHTML += '<td colspan="' + (columns.length - 5) + '"></td>';
        footerHTML += '</tr>';

        // Bon Sementara row
        footerHTML += '<tr class="footer-summary">';
        footerHTML += '<td colspan="3" style="text-align: left;">Bon Sementara</td>';
        footerHTML += '<td style="text-align: right;">Rp.</td>';
        footerHTML += '<td style="text-align: right;">0,00</td>';
        footerHTML += '<td colspan="' + (columns.length - 5) + '"></td>';
        footerHTML += '</tr>';

        // Sisa Keuangan row
        if (uangTunaiCols.length > 0) {
            const sisaKeuangan = totals[uangTunaiCols[0].key] || 0;
            footerHTML += '<tr class="footer-summary">';
            footerHTML += '<td colspan="3" style="text-align: left;">Sisa Keuangan</td>';
            footerHTML += '<td style="text-align: right;">Rp.</td>';
            footerHTML += `<td style="text-align: right;">${new Intl.NumberFormat('id-ID', {minimumFractionDigits: 2}).format(sisaKeuangan)}</td>`;
            footerHTML += '<td colspan="' + (columns.length - 5) + '"></td>';
            footerHTML += '</tr>';
        }
    }

    return footerHTML;
}

// Export report function
async function exportReport(code, format) {
    alert(`Export ${format.toUpperCase()} will be implemented\nReport Code: ${code}`);
    // TODO: Implement export functionality
}

// Customize report function
function customizeReport(code) {
    alert('Customize feature: Column visibility, sorting, and formatting options\nReport Code: ' + code);
    // TODO: Implement customization dialog
}

// Select all function (clear filters to show all data)
function selectAll(code) {
    // Clear all filter inputs
    document.querySelectorAll('.parameter-form input[type="text"], .parameter-form input[type="number"]').forEach(input => {
        if (!input.required) {
            input.value = '';
        }
    });
    document.querySelectorAll('.parameter-form select').forEach(select => {
        if (!select.required) {
            select.selectedIndex = 0;
        }
    });
    alert('Filter telah di-reset. Klik Preview untuk menampilkan semua data.');
}

// Search reports function
function searchReports(query) {
    const menuSections = document.querySelectorAll('.menu-section');
    const searchLower = query.toLowerCase();

    menuSections.forEach(section => {
        let hasMatch = false;
        const submenuItems = section.querySelectorAll('.submenu-item');

        submenuItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchLower)) {
                item.style.display = 'block';
                hasMatch = true;
            } else {
                item.style.display = 'none';
            }
        });

        // Show/hide entire section based on matches
        if (query === '' || hasMatch) {
            section.style.display = 'block';
            // Auto-expand submenus when searching
            if (query !== '') {
                section.querySelectorAll('.submenu').forEach(sub => {
                    sub.classList.add('show');
                });
            } else {
                // Collapse all when search is cleared
                section.querySelectorAll('.submenu').forEach(sub => {
                    sub.classList.remove('show');
                });
                section.querySelectorAll('.menu-category, .menu-parent, .submenu-category').forEach(cat => {
                    cat.classList.remove('expanded');
                });
            }
        } else {
            section.style.display = 'none';
        }
    });
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ ERP Dashboard initialized with dynamic sidebar from database');

    // FORCE COLLAPSE ALL MENUS on page load
    document.querySelectorAll('.submenu').forEach(submenu => {
        submenu.classList.remove('show');
    });

    // Remove expanded class from all categories
    document.querySelectorAll('.menu-category, .menu-parent, .submenu-category').forEach(category => {
        category.classList.remove('expanded');
    });

    console.log('🔒 All sidebar menus collapsed by default');

    // Log reports data for debugging
    @if(isset($reports))
    console.log('📊 Total report categories:', {{ count($reports) }});
    @endif
});
</script>
@endpush