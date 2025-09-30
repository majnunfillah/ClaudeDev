{{-- Kas Harian Parameter Form Component (sesuai screenshot) --}}
<div class="kas-parameter-form" id="kasParameterForm">
    <div class="parameter-row">
        <div class="parameter-group">
            <label for="divisi">Divisi</label>
            <select id="divisi" name="divisi" class="form-control">
                <option value="01">01 - Kantor Pusat</option>
                <option value="02">02 - Kantor Cabang</option>
                <option value="03">03 - Kantor Wilayah</option>
            </select>
        </div>

        <div class="parameter-group">
            <label for="perkiraan">Perkiraan</label>
            <div class="autocomplete-container">
                <input type="text" id="perkiraan" name="perkiraan" class="form-control autocomplete-input"
                       value="1201010" placeholder="Kode Perkiraan" autocomplete="off">
                <div class="autocomplete-dropdown" id="perkiraanDropdown" style="display: none;"></div>
            </div>
        </div>

        <div class="parameter-group">
            <label for="periodeAwal">Periode Awal</label>
            <input type="date" id="periodeAwal" name="periodeAwal" class="form-control" value="">
        </div>

        <div class="parameter-group">
            <label for="periodeAkhir">Periode Akhir</label>
            <input type="date" id="periodeAkhir" name="periodeAkhir" class="form-control" value="">
        </div>

        <div class="parameter-group">
            <label for="jenisRupiah">Jenis Rupiah</label>
            <select id="jenisRupiah" name="jenisRupiah" class="form-control">
                <option value="Rupiah">Rupiah</option>
                <option value="Dollar">Dollar</option>
                <option value="Euro">Euro</option>
            </select>
        </div>
    </div>

    <div class="parameter-buttons">
        <button type="button" id="previewButton" class="btn btn-primary">Preview</button>
        <button type="button" class="btn btn-secondary" onclick="customizeKasReport()">Customize</button>
        <button type="button" class="btn btn-default" onclick="resetKasFilters()">Semua</button>
    </div>
</div>

<style>
.kas-parameter-form {
    background: white;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    position: relative;
    z-index: 10;
}

.parameter-row {
    display: flex;
    gap: 15px;
    align-items: end;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.parameter-group {
    display: flex;
    flex-direction: column;
    min-width: 150px;
}

.parameter-group label {
    font-size: 12px;
    font-weight: 500;
    color: #2c3e50;
    margin-bottom: 4px;
}

.parameter-group .form-control {
    padding: 6px 8px;
    border: 1px solid #bdc3c7;
    border-radius: 3px;
    font-size: 12px;
    background: white;
}

.parameter-buttons {
    display: flex;
    gap: 8px;
    position: relative;
    z-index: 15;
}

.btn {
    padding: 8px 16px;
    border: 1px solid #bdc3c7;
    border-radius: 3px;
    font-size: 12px;
    cursor: pointer;
    text-align: center;
    min-width: 80px;
    position: relative;
    z-index: 20;
    pointer-events: auto;
}

.btn-primary {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    border-color: #6c757d;
}

/* Autocomplete Styles */
.autocomplete-container {
    position: relative;
}

.autocomplete-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #bdc3c7;
    border-top: none;
    border-radius: 0 0 3px 3px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.autocomplete-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #ecf0f1;
    font-size: 12px;
}

.autocomplete-item:hover, .autocomplete-item.active {
    background: #3498db;
    color: white;
}

.autocomplete-item:last-child {
    border-bottom: none;
}

.btn-default {
    background: #f8f9fa;
    color: #495057;
    border-color: #dee2e6;
}

.btn:hover {
    opacity: 0.9;
}

@media (max-width: 768px) {
    .parameter-row {
        flex-direction: column;
        align-items: stretch;
    }

    .parameter-group {
        min-width: auto;
    }
}
</style>

<script>
function generateKasReport() {
    const params = {
        divisi: document.getElementById('divisi').value,
        perkiraan: document.getElementById('perkiraan').value,
        periodeAwal: document.getElementById('periodeAwal').value,
        periodeAkhir: document.getElementById('periodeAkhir').value,
        jenisRupiah: document.getElementById('jenisRupiah').value
    };

    console.log('Generating Kas Report with params:', params);

    // Show loading state
    if (window.showReportLoading) {
        window.showReportLoading();
    }

    // Load kas report dengan parameter
    loadKasHarianWithParams(params);
}

function loadKasHarianWithParams(params) {
    // Use proper POST method with CSRF token and JSON body (like kas-harian.blade.php)
    const formData = {
        reportCode: '20101', // Correct report code format
        divisi: params.divisi,
        perkiraan: params.perkiraan,
        periodeAwal: params.periodeAwal,
        periodeAkhir: params.periodeAkhir,
        jenisRupiah: params.jenisRupiah
    };

    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (!csrfToken) {
        console.error('CSRF token not found! Make sure meta tag is present.');
        if (window.showReportError) {
            window.showReportError('CSRF token missing - please refresh the page');
        }
        return;
    }

    fetch('/laporan-laporan/api/reports/20101', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(formData)
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('✅ Kas Harian API response received:', data);

                // Use global updateKasReportDisplay from dashboard.js
                if (window.updateKasReportDisplay) {
                    window.updateKasReportDisplay(data, params);
                } else {
                    console.error('updateKasReportDisplay function not found in window scope');
                }

                if (window.showReportTable) {
                    window.showReportTable();
                } else {
                    console.error('showReportTable function not found in window scope');
                }
            } else {
                console.error('❌ Failed to load kas report:', data.error);
                if (window.showReportError) {
                    window.showReportError(data.error || 'Failed to load kas report');
                }
            }
        })
        .catch(error => {
            console.error('❌ Error loading kas report:', error);
            if (window.showReportError) {
                window.showReportError('Network error: ' + error.message);
            }
        });
}

// Note: updateKasReportDisplay, getKasColumns, and formatDate functions
// are already available in dashboard.js - no need to duplicate here

function customizeKasReport() {
    alert('Customize feature akan dikembangkan');
}

function resetKasFilters() {
    document.getElementById('divisi').value = '01';
    document.getElementById('perkiraan').value = '1201010';

    // Reset dates using current month with locale awareness
    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth() + 1;
    const lastDay = new Date(year, month, 0).getDate();

    document.getElementById('periodeAwal').value = formatDateForInput(year, month, 1);
    document.getElementById('periodeAkhir').value = formatDateForInput(year, month, lastDay);
    document.getElementById('jenisRupiah').value = 'Rupiah';

    console.log('✅ Kas filters reset with locale-aware dates');
}

// Autocomplete functionality for Perkiraan field
function initPerkiraanAutocomplete() {
    const perkiraanInput = document.getElementById('perkiraan');
    const dropdown = document.getElementById('perkiraanDropdown');
    let currentSuggestions = [];
    let currentIndex = -1;

    if (!perkiraanInput || !dropdown) return;

    // Debounce function for search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Search perkiraan from API
    const searchPerkiraan = debounce(async (query) => {
        if (query.length < 2) {
            dropdown.style.display = 'none';
            return;
        }

        try {
            const response = await fetch(`/laporan-laporan/api/perkiraan/search?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data.success && data.data.length > 0) {
                showSuggestions(data.data);
            } else {
                dropdown.style.display = 'none';
            }
        } catch (error) {
            console.error('Error searching perkiraan:', error);
            dropdown.style.display = 'none';
        }
    }, 300);

    // Show suggestions dropdown
    function showSuggestions(suggestions) {
        currentSuggestions = suggestions;
        currentIndex = -1;

        dropdown.innerHTML = '';
        suggestions.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'autocomplete-item';
            div.textContent = `${item.Kode} - ${item.NamaPerkiraan}`;
            div.dataset.kode = item.Kode;
            div.dataset.index = index;

            div.addEventListener('click', () => {
                selectSuggestion(item.Kode);
            });

            dropdown.appendChild(div);
        });

        dropdown.style.display = 'block';
    }

    // Select suggestion
    function selectSuggestion(kode) {
        perkiraanInput.value = kode;
        dropdown.style.display = 'none';
        currentIndex = -1;
    }

    // Handle keyboard navigation
    function handleKeydown(e) {
        const items = dropdown.querySelectorAll('.autocomplete-item');

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                currentIndex = Math.min(currentIndex + 1, items.length - 1);
                updateActiveItem(items);
                break;

            case 'ArrowUp':
                e.preventDefault();
                currentIndex = Math.max(currentIndex - 1, -1);
                updateActiveItem(items);
                break;

            case 'Enter':
                e.preventDefault();
                if (currentIndex >= 0 && items[currentIndex]) {
                    const kode = items[currentIndex].dataset.kode;
                    selectSuggestion(kode);
                }
                break;

            case 'Escape':
                dropdown.style.display = 'none';
                currentIndex = -1;
                break;
        }
    }

    // Update active item visual feedback
    function updateActiveItem(items) {
        items.forEach((item, index) => {
            item.classList.toggle('active', index === currentIndex);
        });
    }

    // Event listeners
    perkiraanInput.addEventListener('input', (e) => {
        searchPerkiraan(e.target.value);
    });

    perkiraanInput.addEventListener('keydown', handleKeydown);

    // Hide dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!perkiraanInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    console.log('Perkiraan autocomplete initialized');
}

// Detect system locale date format
function detectSystemLocale() {
    // Detect browser/system locale
    const locale = navigator.language || navigator.userLanguage || 'en-US';

    // Test date formatting to understand system format
    const testDate = new Date(2025, 0, 15); // January 15, 2025
    const localeDateString = testDate.toLocaleDateString(locale);

    // Common locale patterns
    const localeFormats = {
        'id-ID': { format: 'DD/MM/YYYY', separator: '/' },
        'en-US': { format: 'MM/DD/YYYY', separator: '/' },
        'en-GB': { format: 'DD/MM/YYYY', separator: '/' },
        'de-DE': { format: 'DD.MM.YYYY', separator: '.' },
        'fr-FR': { format: 'DD/MM/YYYY', separator: '/' }
    };

    console.log(`🌐 Detected locale: ${locale}, sample format: ${localeDateString}`);

    return {
        locale: locale,
        sample: localeDateString,
        config: localeFormats[locale] || localeFormats['id-ID'] // Default to Indonesian format
    };
}

// Format date according to system locale
function formatDateForLocale(year, month, day) {
    const localeInfo = detectSystemLocale();
    const date = new Date(year, month - 1, day); // month is 0-indexed in Date

    // Use browser's native locale formatting
    return date.toLocaleDateString(localeInfo.locale);
}

// Convert date to HTML input format (always YYYY-MM-DD for input[type="date"])
function formatDateForInput(year, month, day) {
    const monthStr = String(month).padStart(2, '0');
    const dayStr = String(day).padStart(2, '0');
    return `${year}-${monthStr}-${dayStr}`;
}

// Sync periode fields with global period
function syncPeriodeWithGlobal() {
    // Wait for DapenGlobal to be available
    if (typeof window.DapenGlobal === 'undefined') {
        console.log('DapenGlobal not yet available, retrying...');
        setTimeout(syncPeriodeWithGlobal, 100);
        return;
    }

    const currentPeriod = window.DapenGlobal.getPeriod();
    const periodeAwalInput = document.getElementById('periodeAwal');
    const periodeAkhirInput = document.getElementById('periodeAkhir');

    if (!periodeAwalInput || !periodeAkhirInput) {
        console.log('Periode inputs not found, retrying...');
        setTimeout(syncPeriodeWithGlobal, 100);
        return;
    }

    // Detect system locale for formatting
    const localeInfo = detectSystemLocale();

    // If global period is set, use it
    if (currentPeriod.month && currentPeriod.year) {
        const month = currentPeriod.month;
        const year = currentPeriod.year;

        // Calculate first and last day of the month
        const firstDay = 1;
        const lastDay = new Date(year, month, 0).getDate();

        // Set values in HTML input format (YYYY-MM-DD required for input[type="date"])
        const periodeAwalValue = formatDateForInput(year, month, firstDay);
        const periodeAkhirValue = formatDateForInput(year, month, lastDay);

        periodeAwalInput.value = periodeAwalValue;
        periodeAkhirInput.value = periodeAkhirValue;

        // Show user-friendly format in console
        const displayAwal = formatDateForLocale(year, month, firstDay);
        const displayAkhir = formatDateForLocale(year, month, lastDay);

        console.log(`✅ Synced periode with global (${localeInfo.locale}): ${displayAwal} to ${displayAkhir}`);
        console.log(`   Input values: ${periodeAwalValue} to ${periodeAkhirValue}`);
    } else {
        // Fallback to current month if no global period set
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth() + 1; // getMonth() is 0-indexed
        const lastDay = new Date(year, month, 0).getDate();

        const periodeAwalValue = formatDateForInput(year, month, 1);
        const periodeAkhirValue = formatDateForInput(year, month, lastDay);

        periodeAwalInput.value = periodeAwalValue;
        periodeAkhirInput.value = periodeAkhirValue;

        const displayAwal = formatDateForLocale(year, month, 1);
        const displayAkhir = formatDateForLocale(year, month, lastDay);

        console.log(`⚠️ No global period, using current month (${localeInfo.locale}): ${displayAwal} to ${displayAkhir}`);
    }
}

// Listen for global period changes
function setupGlobalPeriodListener() {
    // Listen for custom globalPeriodChanged event
    window.addEventListener('globalPeriodChanged', function(e) {
        console.log('✅ Global period changed event received:', e.detail);
        setTimeout(syncPeriodeWithGlobal, 50);
    });

    // Monitor for period changes via storage events (for cross-tab sync)
    window.addEventListener('storage', function(e) {
        if (e.key === 'dapen_global_period') {
            console.log('Global period changed via storage, syncing...');
            setTimeout(syncPeriodeWithGlobal, 100);
        }
    });

    // Fallback: periodic check for changes (reduced frequency)
    setInterval(function() {
        const inputs = document.querySelectorAll('#periodeAwal, #periodeAkhir');
        if (inputs.length === 2 && window.DapenGlobal) {
            const currentPeriod = window.DapenGlobal.getPeriod();
            const periodeAwal = document.getElementById('periodeAwal').value;

            // Check if form period doesn't match global period
            if (currentPeriod.month && currentPeriod.year && periodeAwal) {
                const expectedMonth = String(currentPeriod.month).padStart(2, '0');
                const expectedYear = currentPeriod.year;
                const expectedStart = `${expectedYear}-${expectedMonth}-01`;

                if (periodeAwal !== expectedStart) {
                    console.log('Period mismatch detected, auto-syncing...');
                    syncPeriodeWithGlobal();
                }
            }
        }
    }, 5000); // Check every 5 seconds (reduced frequency)
}

// Add locale-aware date display helper
function addLocaleDisplayHelper() {
    const periodeAwalInput = document.getElementById('periodeAwal');
    const periodeAkhirInput = document.getElementById('periodeAkhir');

    if (!periodeAwalInput || !periodeAkhirInput) return;

    // Add event listeners to show locale format in placeholder or title
    [periodeAwalInput, periodeAkhirInput].forEach(input => {
        input.addEventListener('change', function() {
            if (this.value) {
                const dateParts = this.value.split('-');
                if (dateParts.length === 3) {
                    const year = parseInt(dateParts[0]);
                    const month = parseInt(dateParts[1]);
                    const day = parseInt(dateParts[2]);

                    const localeDate = formatDateForLocale(year, month, day);
                    this.title = `Format lokal: ${localeDate}`;

                    console.log(`📅 Date input changed: ${this.value} (locale: ${localeDate})`);
                }
            }
        });

        // Trigger initial format display
        if (input.value) {
            input.dispatchEvent(new Event('change'));
        }
    });
}

// Initialize autocomplete when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(initPerkiraanAutocomplete, 500);

    // Setup period synchronization
    setTimeout(syncPeriodeWithGlobal, 700); // After DapenGlobal init
    setTimeout(setupGlobalPeriodListener, 800);

    // Add locale display helper
    setTimeout(addLocaleDisplayHelper, 900);

    // Test locale detection on page load
    setTimeout(function() {
        const localeInfo = detectSystemLocale();
        console.log(`🌍 Locale System Info:`, localeInfo);
    }, 1000);
});

// Robust event listener for real user clicks
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for all components to load
    setTimeout(function() {
        const previewButton = document.getElementById('previewButton');
        if (previewButton) {
            // Force button to be clickable
            previewButton.style.position = 'relative';
            previewButton.style.zIndex = '9999';
            previewButton.style.pointerEvents = 'auto';
            previewButton.style.display = 'inline-block';

            // Remove any existing listeners
            previewButton.removeEventListener('click', generateKasReport);

            // Add robust event listener
            previewButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                console.log('✅ Preview button REAL CLICK detected');
                console.log('Button element:', previewButton);
                console.log('Event:', e);

                // Call the function
                if (typeof generateKasReport === 'function') {
                    generateKasReport();
                } else {
                    console.error('generateKasReport function not found!');
                }
            }, true); // Use capture phase

            console.log('✅ Preview button event listener attached for REAL USER');
            console.log('Button element:', previewButton);
        } else {
            console.error('❌ Preview button not found!');
        }
    }, 500); // Wait 500ms for DOM to be fully ready
});
</script>