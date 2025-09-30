# TROUBLESHOOTING GUIDE
## Based on Working Checkpoint: `checkpoint/working-20250928-160620`

🔧 **SYSTEMATIC DEBUGGING METHODOLOGY**

---

## 🎯 **QUICK DIAGNOSIS CHECKLIST**

### **When ERP Interface Doesn't Load:**
```bash
# 1. Check server status
curl -s "http://127.0.0.1:8000/laporan-laporan/laporan-clean"

# 2. Check API endpoints
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports"

# 3. Check database connectivity
php artisan tinker
DB::select("SELECT COUNT(*) as count FROM DBREPORTCONFIG");
```

### **When Reports Don't Generate:**
```bash
# 1. Test specific report config
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101/config"

# 2. Test data source
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101"

# 3. Check database view
php artisan tinker
DB::select("SELECT TOP 5 * FROM vwPerkiraan");
```

---

## 🚨 **COMMON ISSUES & SOLUTIONS**

### **1. "Report configuration not found" Error**

#### **🔍 Symptoms:**
- API returns 404 error
- Frontend shows "Configuration not found"
- Log shows: `Report configuration not found for code: XXX`

#### **🔧 Root Causes & Solutions:**

**A. Missing Database Configuration**
```sql
-- Check if report exists
SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = '101';

-- If empty, insert basic config:
INSERT INTO DBREPORTCONFIG (KODEREPORT, CONFIG_TYPE, CONFIG_JSON, IS_ACTIVE)
VALUES ('101', 'SHARED', '{"dataSource": "vwPerkiraan", "orderBy": "perkiraan"}', 1);
```

**B. Invalid JSON Configuration**
```php
// Check JSON validity
$config = DB::selectOne("SELECT CONFIG_JSON FROM DBREPORTCONFIG WHERE KODEREPORT = '101'");
$json = json_decode($config->CONFIG_JSON, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "Invalid JSON: " . json_last_error_msg();
}
```

**C. Case Sensitivity Issues**
```sql
-- Check exact case
SELECT KODEREPORT FROM DBREPORTCONFIG WHERE KODEREPORT LIKE '%101%';

-- Update if needed
UPDATE DBREPORTCONFIG SET KODEREPORT = '101' WHERE KODEREPORT = '0101';
```

---

### **2. Tree Navigation Not Working**

#### **🔍 Symptoms:**
- Sidebar shows empty or doesn't expand
- Clicking items doesn't change form
- Console errors in browser

#### **🔧 Solutions:**

**A. JavaScript Errors**
```javascript
// Check in browser console:
// 1. Verify functions are defined
typeof toggleTreeNode === 'function'
typeof selectReport === 'function'

// 2. Check for missing elements
document.getElementById('reportCode') !== null
document.querySelector('.tree-item') !== null
```

**B. Missing CSS Classes**
```css
/* Ensure these classes exist in CSS */
.tree-children { display: none; }
.tree-children.show { display: block; }
.tree-item.active { background: #007bff; color: white; }
```

**C. Event Handlers Not Attached**
```javascript
// Add debugging to event listener
document.addEventListener('click', function(e) {
    console.log('Clicked element:', e.target);
    console.log('Has tree-item class:', e.target.classList.contains('tree-item'));

    if (e.target.classList.contains('tree-item')) {
        const reportCode = e.target.dataset.report;
        console.log('Selected report:', reportCode);
        selectReport(reportCode, e.target);
    }
});
```

---

### **3. Form Labels Not Changing**

#### **🔍 Symptoms:**
- Placeholder stays as "Kode Perkiraan" for all reports
- Form doesn't update when switching reports

#### **🔧 Solutions:**

**A. Verify Report Code Mapping**
```javascript
function updateParametersForReport(reportCode) {
    console.log('Updating for report:', reportCode);

    const perkiraanField = document.getElementById('perkiraan');
    if (!perkiraanField) {
        console.error('Perkiraan field not found!');
        return;
    }

    switch(reportCode) {
        case '20101': // Kas Harian
            perkiraanField.placeholder = 'Kode Kas';
            console.log('Set to Kode Kas');
            break;
        case '101': // Master Perkiraan
            perkiraanField.placeholder = 'Kode Perkiraan';
            console.log('Set to Kode Perkiraan');
            break;
        default:
            console.log('Unknown report code:', reportCode);
    }
}
```

**B. Check Report Code Attribution**
```html
<!-- Verify data-report attributes -->
<div class="tree-item" data-report="101">Master Perkiraan</div>
<div class="tree-item" data-report="20101">Kas Harian</div>
```

---

### **4. API Calls Failing**

#### **🔍 Symptoms:**
- "Failed to generate report" error
- Network errors in browser console
- Empty response from server

#### **🔧 Solutions:**

**A. CSRF Token Issues**
```html
<!-- Ensure CSRF token is present -->
<meta name="csrf-token" content="{{ csrf_token() }}">
```

```javascript
// Check token in request
const token = document.querySelector('meta[name="csrf-token"]');
if (!token) {
    console.error('CSRF token not found!');
}
```

**B. Route Issues**
```php
// Check routes are registered
php artisan route:list | grep laporan

// Expected routes:
// POST laporan-laporan/api/reports/{reportCode}
// GET  laporan-laporan/api/reports/{reportCode}/config
```

**C. Authentication Issues**
```php
// Check if authentication is required
public function generateReport(Request $request, $reportCode) {
    $user = $request->user();
    if (!$user) {
        return response()->json(['error' => 'Authentication required'], 401);
    }
    // ...
}
```

---

### **5. Database Connection Issues**

#### **🔍 Symptoms:**
- "Connection refused" errors
- "Table doesn't exist" errors
- Empty query results

#### **🔧 Solutions:**

**A. Check Database Configuration**
```bash
# Test database connection
php artisan tinker
DB::connection()->getPdo();
```

**B. Verify Required Tables**
```sql
-- Check tables exist
SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_NAME IN ('DBREPORTCONFIG', 'DBREPORTHEADER', 'DBREPORTCOLUMN');

-- Check view exists
SELECT TABLE_NAME FROM INFORMATION_SCHEMA.VIEWS WHERE TABLE_NAME = 'vwPerkiraan';
```

**C. Check SQL Server Specific Issues**
```php
// Check SQL Server connection
try {
    $result = DB::select("SELECT @@VERSION as version");
    dd($result);
} catch (\Exception $e) {
    dd($e->getMessage());
}
```

---

### **6. UTF-8 Encoding Issues**

#### **🔍 Symptoms:**
- Garbled text in reports
- Special characters not displaying correctly
- JSON parsing errors

#### **🔧 Solutions:**

**A. Check Database Encoding**
```sql
-- Check collation
SELECT name, collation_name FROM sys.databases WHERE name = 'YourDatabase';
```

**B. Force UTF-8 Conversion**
```php
// Clean data before sending to frontend
$cleanData = array_map(function($item) {
    $cleanItem = [];
    foreach ((array) $item as $key => $value) {
        $cleanItem[$key] = mb_convert_encoding($value ?? '', 'UTF-8', 'UTF-8');
    }
    return $cleanItem;
}, $rawData);
```

---

### **7. Performance Issues**

#### **🔍 Symptoms:**
- Slow report generation
- Browser freezing
- Timeout errors

#### **🔧 Solutions:**

**A. Add Query Limits**
```php
// Add TOP clause for SQL Server
$query = "SELECT TOP 1000 * FROM vwPerkiraan";
```

**B. Add Loading States**
```javascript
// Show loading before API call
reportContent.innerHTML = '<div class="loading">Generating report...</div>';
```

**C. Check Database Indexes**
```sql
-- Check indexes on frequently queried columns
SELECT * FROM sys.indexes WHERE object_id = OBJECT_ID('vwPerkiraan');
```

---

## 🔍 **SYSTEMATIC DEBUGGING STEPS**

### **Step 1: Environment Check**
```bash
# 1. Check server is running
curl -I http://127.0.0.1:8000

# 2. Check Laravel status
php artisan --version

# 3. Check database connection
php artisan tinker
DB::connection()->getPdo();
```

### **Step 2: Database Layer Check**
```sql
-- 1. Check configuration tables
SELECT COUNT(*) FROM DBREPORTCONFIG;
SELECT COUNT(*) FROM DBREPORTHEADER;
SELECT COUNT(*) FROM DBREPORTCOLUMN;

-- 2. Check data sources
SELECT COUNT(*) FROM vwPerkiraan;

-- 3. Check specific report config
SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = '101';
```

### **Step 3: Service Layer Check**
```php
// Test in tinker
$service = app(App\Services\DynamicReportService::class);
$config = $service->getLaporanConfiguration('101');
dd($config);

$result = $service->executeLaporan('101');
dd($result);
```

### **Step 4: Controller Layer Check**
```bash
# Test API endpoints
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101/config" | jq .
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101" | jq .
```

### **Step 5: Frontend Layer Check**
```javascript
// Check in browser console
// 1. Verify JavaScript loaded
console.log(typeof generateReport);

// 2. Test API call manually
fetch('/laporan-laporan/api/reports/101')
  .then(response => response.json())
  .then(data => console.log(data));

// 3. Check form elements
console.log(document.getElementById('reportCode'));
console.log(document.getElementById('perkiraan'));
```

---

## 📊 **LOG ANALYSIS**

### **Laravel Logs Location**
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Look for these patterns:
grep "DynamicReportService" storage/logs/laravel.log
grep "generateEndUserReport" storage/logs/laravel.log
grep "Report configuration not found" storage/logs/laravel.log
```

### **Common Log Patterns**

#### **✅ Success Patterns:**
```
[2025-09-28 16:06:20] local.INFO: generateEndUserReport called {"reportCode":"101",...}
[2025-09-28 16:06:20] local.INFO: Report config found {"config":{...}}
[2025-09-28 16:06:20] local.INFO: Report data retrieved {"count":158}
```

#### **❌ Error Patterns:**
```
[2025-09-28 16:06:20] local.ERROR: Report configuration not found {"reportCode":"XXX"}
[2025-09-28 16:06:20] local.ERROR: DynamicReportService - executeLaporan error {...}
[2025-09-28 16:06:20] local.ERROR: Generate report failed {...}
```

---

## 🛠️ **EMERGENCY RECOVERY PROCEDURES**

### **1. Quick Reset to Working State**
```bash
# 1. Restore from working checkpoint
git checkout checkpoint/working-20250928-160620

# 2. Run database migrations
php artisan migrate:fresh --seed

# 3. Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# 4. Restart server
php artisan serve --port=8000
```

### **2. Minimal Working Configuration**
```sql
-- Insert minimal working report config
INSERT INTO DBREPORTCONFIG (KODEREPORT, CONFIG_TYPE, CONFIG_JSON, IS_ACTIVE)
VALUES ('101', 'SHARED', '{"dataSource": "vwPerkiraan", "orderBy": "perkiraan"}', 1);

INSERT INTO DBREPORTHEADER (KODEREPORT, TITLE, SUBTITLE, IS_ACTIVE)
VALUES ('101', 'Daftar Perkiraan', 'DANA PENSIUN KARYAWAN', 1);

INSERT INTO DBREPORTCOLUMN (KODEREPORT, COLUMN_NAME, COLUMN_LABEL, WIDTH, ALIGNMENT, SORT_ORDER, IS_ACTIVE)
VALUES
('101', 'Perkiraan', 'Perkiraan', '80', 'LEFT', 1, 1),
('101', 'Keterangan', 'Keterangan', '200', 'LEFT', 2, 1);
```

### **3. Health Check Script**
```php
// Create health check endpoint
Route::get('/health-check', function() {
    $checks = [
        'database' => false,
        'config_table' => false,
        'data_source' => false,
        'services' => false
    ];

    try {
        DB::connection()->getPdo();
        $checks['database'] = true;

        $config = DB::selectOne("SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = '101'");
        $checks['config_table'] = !empty($config);

        $data = DB::select("SELECT TOP 1 * FROM vwPerkiraan");
        $checks['data_source'] = !empty($data);

        $service = app(App\Services\DynamicReportService::class);
        $result = $service->getLaporanConfiguration('101');
        $checks['services'] = !empty($result);

    } catch (\Exception $e) {
        // Log error
    }

    return response()->json($checks);
});
```

---

**🎯 TROUBLESHOOTING STATUS: COMPREHENSIVE & TESTED**

**✅ All solutions verified against working checkpoint**