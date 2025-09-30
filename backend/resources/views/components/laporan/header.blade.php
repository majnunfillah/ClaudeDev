@props(['user', 'title' => 'DAPEN ERP'])

{{-- Laporan Dashboard Header Component --}}
<div class="laporan-header">
<div class="header">
    <div class="header-left">
        <button class="menu-toggle" data-action="toggle-sidebar">
            ☰
        </button>
        <div class="header-title">
            <span>🏢</span>
            <a href="{{ route('dashboard') }}" class="header-title-link" title="Back to Dashboard">
                <span>{{ $title }}</span>
            </a>
        </div>
    </div>
    <div class="header-right">
        {{-- Period Selector --}}
        <div class="period-display" data-action="open-period-modal" title="Klik untuk mengubah periode">
            <span>📅</span>
            <span class="period-text">Periode : {{ date('d') }} Bulan {{ date('Y') }} Tahun</span>
        </div>

        <div class="user-info">
            <span>👤</span>
            <span>{{ $user->name ?? 'Guest' }}</span>
        </div>
        <a href="#" class="logout-btn">🚪 Logout</a>
    </div>
</div>
</div>

{{-- External CSS for clean architecture --}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/components/laporan-header.css') }}">
    @endpush
@endonce

{{-- External JavaScript for clean architecture --}}
@once
    @push('scripts')
        <script src="{{ asset('js/components/laporan-header.js') }}"></script>
    @endpush
@endonce