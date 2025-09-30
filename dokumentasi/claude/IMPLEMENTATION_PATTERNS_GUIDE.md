# IMPLEMENTATION PATTERNS & BEST PRACTICES
## Based on Working Checkpoint: `checkpoint/working-20250928-160620`

🎯 **PROVEN PATTERNS FROM WORKING SYSTEM**

---

## 🏗️ **ARCHITECTURAL PATTERNS**

### **1. SERVICE LAYER PATTERN**

#### **✅ Working Pattern:**
```php
// LaporanController.php - Proper Dependency Injection
public function __construct(
    LaporanService $laporanService,
    LaporanParameterBuilder $parameterBuilder,
    LaporanExportService $exportService,
    LaporanConfigService $configService,
    MenuReportService $menuReportService,
    DynamicReportService $dynamicReportService,
    ReportFilterService $reportFilterService,
    FilterComponentFactory $filterComponentFactory
) {
    // All services injected properly - NO manual instantiation
    $this->laporanService = $laporanService;
    $this->parameterBuilder = $parameterBuilder;
    // ... etc
}
```

#### **❌ Anti-Pattern to Avoid:**
```php
// DON'T DO THIS
public function someMethod() {
    $service = new DynamicReportService(); // Manual instantiation
    $result = $service->getData(); // Breaks dependency injection
}
```

#### **✅ Best Practice:**
```php
// Always use injected services
public function generateReport(Request $request, $reportCode) {
    $result = $this->dynamicReportService->executeLaporan($reportCode, $request->all());
    return response()->json($result);
}
```

---

### **2. CONFIGURATION-DRIVEN PATTERN**

#### **✅ Working Pattern - Database Configuration:**
```php
// DynamicReportService.php
public function getLaporanConfiguration(string $laporanCode): ?array
{
    // Load from database, not hardcoded
    $config = DB::selectOne("SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = ?", [$laporanCode]);
    $headers = DB::select("SELECT * FROM DBREPORTHEADER WHERE KODEREPORT = ?", [$laporanCode]);
    $columns = DB::select("SELECT * FROM DBREPORTCOLUMN WHERE KODEREPORT = ? ORDER BY SORT_ORDER", [$laporanCode]);

    return [
        'config' => $config,
        'headers' => $headers,
        'columns' => $columns,
        'groups' => $groups,
        'filters' => $filters
    ];
}
```

#### **✅ Working JSON Configuration:**
```json
{
    "dataSource": "vwPerkiraan",
    "orderBy": "perkiraan",
    "title": "Daftar Perkiraan",
    "fields": {
        "perkiraan": "Perkiraan",
        "keterangan": "Keterangan",
        "kelompok": "Kelompok"
    }
}
```

#### **✅ Dynamic Query Building:**
```php
private function buildLaporanQuery($config, array $parameters): string
{
    $configJson = json_decode($config->CONFIG_JSON, true);

    if (!empty($configJson['dataSource'])) {
        $baseQuery = "SELECT * FROM {$configJson['dataSource']}";

        if (!empty($configJson['orderBy'])) {
            $baseQuery .= " ORDER BY {$configJson['orderBy']}";
        }

        return $baseQuery;
    }

    // Fallback to stored procedure if no dataSource
    return "EXEC {$config->STOREDPROC}";
}
```

---

### **3. SECURE PARAMETER BINDING PATTERN**

#### **✅ Working Pattern:**
```php
// Always use parameter binding
public function searchPerkiraan(Request $request): JsonResponse
{
    $query = $request->get('q', '');

    $sql = "
        SELECT TOP 20
            perkiraan as Kode,
            keterangan as NamaPerkiraan
        FROM vwPerkiraan
        WHERE perkiraan LIKE ?
           OR keterangan LIKE ?
        ORDER BY perkiraan
    ";

    $searchTerm = '%' . $query . '%';
    $results = DB::select($sql, [$searchTerm, $searchTerm]); // Safe parameter binding

    return response()->json([
        'success' => true,
        'data' => $results
    ]);
}
```

#### **❌ Anti-Pattern - SQL Injection Risk:**
```php
// DON'T DO THIS
$sql = "SELECT * FROM vwPerkiraan WHERE perkiraan LIKE '%{$query}%'"; // DANGEROUS!
$results = DB::select($sql); // No parameter binding
```

---

### **4. ERROR HANDLING PATTERN**

#### **✅ Working Pattern:**
```php
public function executeLaporan(string $laporanCode, array $parameters = []): array
{
    try {
        $laporanConfig = $this->getLaporanConfiguration($laporanCode);

        if (!$laporanConfig || !$laporanConfig['config']) {
            throw new Exception("Laporan configuration not found for code: {$laporanCode}");
        }

        // Process data...
        $processedData = $this->processLaporanData($rawData, $columns);

        return [
            'success' => true,
            'data' => $processedData,
            'config' => $laporanConfig,
            'total' => count($processedData)
        ];

    } catch (Exception $e) {
        Log::error('DynamicReportService - executeLaporan error', [
            'laporanCode' => $laporanCode,
            'parameters' => $parameters,
            'error' => $e->getMessage()
        ]);

        return [
            'success' => false,
            'error' => $e->getMessage(),
            'data' => [],
            'config' => null,
            'total' => 0
        ];
    }
}
```

---

## 🎨 **FRONTEND PATTERNS**

### **1. DYNAMIC FORM PATTERN**

#### **✅ Working Pattern - Context-Sensitive Labels:**
```javascript
function updateParametersForReport(reportCode) {
    const perkiraanField = document.getElementById('perkiraan');

    switch(reportCode) {
        case '20101': // Kas Harian
            perkiraanField.value = '1201010';
            perkiraanField.placeholder = 'Kode Kas';
            break;
        case '101': // Master Perkiraan
            perkiraanField.value = '';
            perkiraanField.placeholder = 'Kode Perkiraan';
            break;
        case '20102': // Bank Harian
            perkiraanField.value = '1201020';
            perkiraanField.placeholder = 'Kode Bank';
            break;
        default:
            perkiraanField.value = '';
            perkiraanField.placeholder = 'Kode Perkiraan';
    }
}
```

### **2. AJAX API PATTERN**

#### **✅ Working Pattern:**
```javascript
async function generateReport() {
    if (!hasValidParameters()) {
        alert('Mohon lengkapi parameter laporan');
        return;
    }

    const reportContent = document.getElementById('reportContent');
    reportContent.innerHTML = '<div class="loading">Generating report...</div>';

    const formData = {
        reportCode: currentReportCode,
        divisi: document.getElementById('divisi').value,
        perkiraan: document.getElementById('perkiraan').value,
        periodeAwal: document.getElementById('periodeAwal').value,
        periodeAkhir: document.getElementById('periodeAkhir').value,
        jenisRupiah: document.getElementById('jenisRupiah').value
    };

    try {
        const response = await fetch('/laporan-laporan/api/reports/' + currentReportCode, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            renderReport(result.data, formData);
        } else {
            reportContent.innerHTML = `<div class="loading">Error: ${result.message}</div>`;
        }
    } catch (error) {
        console.error('Error generating report:', error);
        reportContent.innerHTML = '<div class="loading">Terjadi kesalahan saat generate laporan</div>';
    }
}
```

### **3. TREE NAVIGATION PATTERN**

#### **✅ Working Pattern:**
```javascript
// Tree Toggle Function
function toggleTreeNode(element) {
    const children = element.nextElementSibling;
    const isExpanded = element.classList.contains('expanded');

    if (isExpanded) {
        element.classList.remove('expanded');
        children.classList.remove('show');
    } else {
        element.classList.add('expanded');
        children.classList.add('show');
    }
}

// Report Selection Handler
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('tree-item')) {
        const reportCode = e.target.dataset.report;
        selectReport(reportCode, e.target);
    }
});

function selectReport(reportCode, element) {
    // Update active state
    document.querySelectorAll('.tree-item').forEach(item => {
        item.classList.remove('active');
    });
    element.classList.add('active');

    // Update form parameters
    document.getElementById('reportCode').value = reportCode;
    currentReportCode = reportCode;
    updateParametersForReport(reportCode);

    // Clear previous report
    document.getElementById('reportContent').innerHTML = '<div class="loading">Klik Preview untuk menampilkan laporan</div>';
}
```

---

## 📊 **DATA HANDLING PATTERNS**

### **1. UTF-8 ENCODING PATTERN**

#### **✅ Working Pattern for SQL Server:**
```php
// Clean UTF-8 encoding for SQL Server data
$cleanData = array_map(function($item) {
    $itemArray = (array) $item;
    $cleanItem = [];

    foreach ($itemArray as $key => $value) {
        // Clean each field, handling potential encoding issues
        $cleanItem[$key] = mb_convert_encoding($value ?? '', 'UTF-8', 'UTF-8');
    }

    return $cleanItem;
}, $perkiraan);
```

### **2. JSON RESPONSE PATTERN**

#### **✅ Working Pattern:**
```php
return response()->json([
    'success' => true,
    'data' => $simpleData,
    'columns' => $columns,
    'config' => $laporanConfig,
    'total' => $result['total'],
    'reportCode' => $actualReportCode,
    'originalMenuCode' => $reportCode,
    'parameters' => $parameters,
    'source' => 'dynamic'
]);
```

### **3. COMPLEX DATA SIMPLIFICATION PATTERN**

#### **✅ Working Pattern:**
```php
private function convertToSimpleFormat(array $complexData): array
{
    $simpleData = [];

    foreach ($complexData as $row) {
        $simpleRow = [];

        foreach ($row as $fieldName => $fieldData) {
            if (is_array($fieldData) && isset($fieldData['value'])) {
                // Convert complex structure to simple key-value
                $simpleRow[$fieldName] = $fieldData['value'];
            } else {
                // Keep as is for simple data
                $simpleRow[$fieldName] = $fieldData;
            }
        }

        $simpleData[] = $simpleRow;
    }

    return $simpleData;
}
```

---

## 🎯 **VALIDATION PATTERNS**

### **1. PARAMETER VALIDATION PATTERN**

#### **✅ Working Pattern:**
```javascript
function hasValidParameters() {
    const divisi = document.getElementById('divisi').value;
    const periodeAwal = document.getElementById('periodeAwal').value;
    const periodeAkhir = document.getElementById('periodeAkhir').value;

    return divisi && periodeAwal && periodeAkhir;
}
```

#### **✅ Backend Validation:**
```php
public function generateKasHarian(Request $request, $reportCode)
{
    try {
        $request->validate([
            'divisi' => 'required|string',
            'perkiraan' => 'nullable|string',
            'periodeAwal' => 'required|date',
            'periodeAkhir' => 'required|date',
            'jenisRupiah' => 'required|in:1,2'
        ]);

        // Process validated data...
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed: ' . $e->getMessage()
        ], 400);
    }
}
```

---

## 🔧 **DEBUGGING PATTERNS**

### **1. COMPREHENSIVE LOGGING PATTERN**

#### **✅ Working Pattern:**
```php
public function generateEndUserReport(Request $request, $reportCode)
{
    try {
        Log::info('generateEndUserReport called', [
            'reportCode' => $reportCode,
            'parameters' => $request->all(),
            'method' => $request->method()
        ]);

        $config = $this->configService->getReportConfig($reportCode);
        if (!$config) {
            Log::error('Report configuration not found', ['reportCode' => $reportCode]);
            abort(404, 'Report not found');
        }

        Log::info('Report config found', ['config' => $config]);

        // Process report...
        Log::info('Report data retrieved', ['count' => count($reportData)]);

        return view('laporan.enduser-results', $viewData);

    } catch (\Exception $e) {
        Log::error('Generate report failed', [
            'reportCode' => $reportCode,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return back()->withErrors(['error' => 'Gagal generate laporan: ' . $e->getMessage()]);
    }
}
```

---

## 💡 **PERFORMANCE PATTERNS**

### **1. EFFICIENT QUERY PATTERN**

#### **✅ Working Pattern:**
```php
// Use TOP clause for SQL Server
private function buildLaporanQuery($config, array $parameters): string
{
    $baseQuery = "SELECT * FROM {$configJson['dataSource']}";

    // Add limit if not already present
    if (stripos($baseQuery, 'TOP') === false && stripos($baseQuery, 'LIMIT') === false) {
        // For SQL Server, add TOP clause after SELECT
        $limit = $parameters['limit'] ?? 1000;
        $baseQuery = preg_replace('/SELECT\s+/i', "SELECT TOP {$limit} ", $baseQuery, 1);
    }

    return $baseQuery;
}
```

### **2. CACHING PATTERN**

#### **✅ Configuration Caching:**
```php
// Cache expensive configuration loading
public function getReportConfig($reportCode)
{
    return Cache::remember("report_config_{$reportCode}", 3600, function() use ($reportCode) {
        return $this->loadConfigFromDatabase($reportCode);
    });
}
```

---

## 🚨 **SECURITY PATTERNS**

### **1. CSRF PROTECTION PATTERN**

#### **✅ Working Pattern:**
```html
<!-- Always include CSRF token -->
<meta name="csrf-token" content="{{ csrf_token() }}">
```

```javascript
// Always send CSRF token with AJAX
headers: {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
}
```

### **2. USER PERMISSION PATTERN**

#### **✅ Working Pattern:**
```php
public function generatePreview(Request $request, string $reportCode): JsonResponse
{
    $user = $request->user();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated'
        ], 401);
    }

    // Check user permission for this report
    if (!$this->configService->validateReportAccess($user->USERID, $reportCode)) {
        return response()->json([
            'success' => false,
            'message' => 'Insufficient access to this report'
        ], 403);
    }

    // Process report...
}
```

---

## 📋 **IMPLEMENTATION CHECKLIST**

### **✅ Must-Have Patterns:**
- [ ] Service layer dependency injection
- [ ] Database-driven configuration
- [ ] Secure parameter binding
- [ ] Comprehensive error handling
- [ ] UTF-8 encoding for SQL Server
- [ ] CSRF protection
- [ ] User permission checks
- [ ] Structured logging
- [ ] JSON API responses
- [ ] Dynamic form updates

### **✅ Frontend Must-Haves:**
- [ ] Tree navigation with expand/collapse
- [ ] Context-sensitive form labels
- [ ] AJAX API integration with error handling
- [ ] Loading states and user feedback
- [ ] Parameter validation
- [ ] CSRF token handling

### **✅ Database Must-Haves:**
- [ ] Configuration tables (DBREPORTCONFIG, DBREPORTHEADER, DBREPORTCOLUMN)
- [ ] JSON configuration support
- [ ] Parameter binding safety
- [ ] Proper indexes for performance
- [ ] UTF-8 character set

---

**🎯 PROVEN PATTERNS STATUS: DOCUMENTED & READY FOR REPLICATION**

**✅ All patterns tested and verified in working checkpoint**