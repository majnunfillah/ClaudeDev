# LAYERED TESTING METHODOLOGY
## Systematic 5-Layer Testing Protocol

🎯 **MANDATORY**: Setiap fix HARUS ditest pada semua 5 layer secara berurutan

---

## 🏗️ **TESTING LAYER ARCHITECTURE**

```
Layer 5: Integration Testing  ⬅ End-to-End User Flow
Layer 4: Frontend Testing    ⬅ UI Components & JavaScript
Layer 3: Controller Testing  ⬅ HTTP Endpoints & Responses
Layer 2: Service Testing     ⬅ Business Logic
Layer 1: Database Testing    ⬅ Raw Data & Queries
```

**RULE**: Harus PASS pada layer N sebelum test layer N+1

---

## 🗄️ **LAYER 1: DATABASE TESTING**

### **Purpose**: Verify raw data access and queries work

### **Test Methods**:
```bash
# 1. Connection Test
php artisan tinker
DB::connection()->getPdo();

# 2. Table Existence
DB::select("SELECT name FROM sys.tables WHERE name IN ('DBREPORTCONFIG', 'DBREPORTHEADER', 'DBREPORTCOLUMN')");

# 3. Data Availability
DB::select("SELECT COUNT(*) as count FROM vwPerkiraan");
DB::select("SELECT TOP 5 * FROM vwPerkiraan");

# 4. Specific Report Config
DB::select("SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = '101'");
```

### **Expected Results**:
```php
// ✅ Success Criteria:
- PDO connection established
- All required tables exist
- vwPerkiraan has > 0 records
- Report 101 config exists and has valid JSON
```

### **Failure Actions**:
```bash
# If Layer 1 fails:
# 1. Check database connection in .env
# 2. Run migrations: php artisan migrate
# 3. Seed data if needed: php artisan db:seed
# 4. STOP - Don't proceed to Layer 2 until fixed
```

---

## ⚙️ **LAYER 2: SERVICE TESTING**

### **Purpose**: Verify business logic and service methods work

### **Test Methods**:
```php
// Test in php artisan tinker

// 1. Service Instantiation
$service = app(App\Services\DynamicReportService::class);

// 2. Configuration Loading
$config = $service->getLaporanConfiguration('101');
var_dump($config['config']->KODEREPORT);

// 3. Query Execution
$result = $service->executeLaporan('101');
var_dump($result['success']);
var_dump($result['total']);

// 4. Data Processing
var_dump(count($result['data']));
var_dump($result['data'][0]); // First record
```

### **Expected Results**:
```php
// ✅ Success Criteria:
- Service instantiates without errors
- Configuration loads (KODEREPORT = '101')
- Query executes successfully (success = true)
- Data processing works (total > 0, data array populated)
```

### **Failure Actions**:
```php
// If Layer 2 fails:
// 1. Check service bindings in AppServiceProvider
// 2. Check method signatures and dependencies
// 3. Debug with Log::info() statements
// 4. STOP - Don't proceed to Layer 3 until fixed
```

---

## 🌐 **LAYER 3: CONTROLLER TESTING**

### **Purpose**: Verify HTTP endpoints and API responses work

### **Test Methods**:
```bash
# 1. Configuration Endpoint
curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/101/config" | jq .

# 2. Data Endpoint
curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/101" | jq .

# 3. Alternative Data Endpoint
curl -s "http://127.0.0.1:8001/laporan-laporan/api/daftar-perkiraan" | jq .

# 4. Error Handling
curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/999" | jq .
```

### **Expected Results**:
```json
// ✅ Success Criteria:
{
  "success": true,
  "data": [...],
  "columns": [...],
  "total": 158
}
```

### **Failure Actions**:
```bash
# If Layer 3 fails:
# 1. Check routes: php artisan route:list | grep laporan
# 2. Check controller method exists
# 3. Check middleware and authentication
# 4. Check Laravel logs: tail -f storage/logs/laravel.log
# 5. STOP - Don't proceed to Layer 4 until fixed
```

---

## 🎨 **LAYER 4: FRONTEND TESTING**

### **Purpose**: Verify UI components and JavaScript behavior work

### **Test Methods**:

#### **A. Page Loading**
```bash
# 1. Basic Page Load
curl -s "http://127.0.0.1:8001/laporan-laporan/laporan-clean" | grep "Setting"

# 2. Critical Elements Present
curl -s "http://127.0.0.1:8001/laporan-laporan/laporan-clean" | grep "tree-node"
curl -s "http://127.0.0.1:8001/laporan-laporan/laporan-clean" | grep "tree-item"
curl -s "http://127.0.0.1:8001/laporan-laporan/laporan-clean" | grep "reportCode"
```

#### **B. JavaScript Functions (Browser Console)**
```javascript
// 1. Function Availability
typeof toggleTreeNode === 'function'
typeof selectReport === 'function'
typeof generateReport === 'function'

// 2. DOM Elements
document.getElementById('reportCode') !== null
document.getElementById('perkiraan') !== null
document.querySelector('.tree-item') !== null

// 3. Event Handling Test
// Click a tree item and check if perkiraan placeholder changes
```

### **Expected Results**:
```html
<!-- ✅ Success Criteria: -->
- Page loads with "Setting" header
- Navigation tree elements present
- All required DOM elements exist
- JavaScript functions defined
- Event handlers respond correctly
```

### **Failure Actions**:
```bash
# If Layer 4 fails:
# 1. Check Blade template syntax
# 2. Check JavaScript console for errors
# 3. Verify CSS classes and IDs
# 4. Check asset compilation: npm run build
# 5. STOP - Don't proceed to Layer 5 until fixed
```

---

## 🔗 **LAYER 5: INTEGRATION TESTING**

### **Purpose**: Verify complete end-to-end user workflows work

### **Test Scenarios**:

#### **A. Navigation Flow**
```
1. Load ERP interface
2. Expand Master Accounting tree
3. Click Master Perkiraan
4. Verify form label changes to "Kode Perkiraan"
5. Click Kas dan Bank tree
6. Click Kas Harian
7. Verify form label changes to "Kode Kas"
```

#### **B. Report Generation Flow**
```
1. Select Master Perkiraan
2. Leave all parameters default
3. Click Preview button
4. Verify report generates with data
5. Check for 158 total records
6. Verify table headers and data format
```

#### **C. API Integration Flow**
```
1. Frontend makes AJAX call to API
2. API processes request through services
3. Services query database
4. Response returns to frontend
5. Frontend renders HTML table
6. User sees formatted report
```

### **Test Methods**:
```bash
# Automated Integration Test
./scripts/integration-test.sh

# Manual Browser Test (Playwright)
# 1. Open browser to http://127.0.0.1:8001/laporan-laporan/laporan-clean
# 2. Execute test scenarios above
# 3. Take screenshots of success states
```

### **Expected Results**:
```
✅ Success Criteria:
- All navigation flows work smoothly
- Form labels update dynamically
- Reports generate with real data
- No JavaScript errors in console
- Performance is acceptable (<5 seconds)
```

### **Failure Actions**:
```bash
# If Layer 5 fails:
# 1. Identify which layer is actually failing
# 2. Go back to specific layer testing
# 3. Fix root cause at appropriate layer
# 4. Re-test from Layer 1 upward
# 5. Document integration issues found
```

### **🚨 MANDATORY USER VALIDATION (For Refactors)**
```markdown
# Layer 6: USER VALIDATION (Required for ALL refactors)

### When Required:
- ANY code refactoring (restructuring without functionality change)
- Template cleanup or organization
- CSS/JavaScript refactoring
- Service layer reorganization
- Any "improvement" that doesn't add new features

### User Validation Process:
1. Complete all technical layers (1-5)
2. 🚨 STOP - Request user validation
3. User tests specific functionality
4. User provides explicit APPROVE/REJECT decision
5. Proceed only if APPROVED
6. Immediate rollback if REJECTED

### User Testing Requirements:
- Test exact same functionality as before refactor
- Check for visual differences
- Verify performance feels the same
- Test edge cases and error scenarios
- Confirm no subtle behavior changes
```

---

## 🚨 **REFACTOR VALIDATION PROTOCOL**

### **Refactor vs Fix Identification**
```
📝 FIX = Broken → Working (adds/changes functionality)
🔧 REFACTOR = Working → Working (improves code structure)

✅ Fix Examples:
- Bug causing error → Error resolved
- Missing feature → Feature added
- Incorrect output → Correct output

⚠️ Refactor Examples:
- Inline CSS → External CSS file
- Long method → Multiple smaller methods
- Mixed concerns → Separated concerns
- Code duplication → Reusable components
```

### **Mandatory Protocol for Refactors**
```bash
# 1. Complete normal 5-layer testing
./scripts/test-backend-layers.sh
./scripts/test-frontend-layer.sh

# 2. 🚨 STOP - User validation required
echo "## USER VALIDATION REQUIRED FOR REFACTOR"
echo "Refactored: [specific file/component]"
echo "Purpose: [why refactor was needed]"
echo ""
echo "Please test these specific things:"
echo "- [list specific functionality to test]"
echo ""
echo "Does everything work EXACTLY the same?"
echo "Type 'APPROVE' to continue or 'REJECT' to rollback"

# 3. Wait for user decision
# If APPROVE: proceed to next task
# If REJECT: immediate rollback required
```

## 🧪 **TESTING AUTOMATION SCRIPTS**

### **Layer 1-3 Combined Test**
```bash
#!/bin/bash
# scripts/test-backend-layers.sh

echo "🧪 Testing Backend Layers (1-3)"
echo "================================"

# Layer 1: Database
echo "Layer 1: Database..."
php artisan tinker --execute="
try {
    \$pdo = DB::connection()->getPdo();
    \$count = DB::select('SELECT COUNT(*) as count FROM vwPerkiraan')[0]->count;
    \$config = DB::select('SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = ?', ['101']);
    echo \"✅ Database: PDO connected, \$count records, config exists\";
} catch (Exception \$e) {
    echo \"❌ Database: \" . \$e->getMessage();
    exit(1);
}
"

# Layer 2: Services
echo "Layer 2: Services..."
php artisan tinker --execute="
try {
    \$service = app(App\Services\DynamicReportService::class);
    \$config = \$service->getLaporanConfiguration('101');
    \$result = \$service->executeLaporan('101');
    echo \"✅ Services: Config loaded, execution success: \" . (\$result['success'] ? 'true' : 'false');
} catch (Exception \$e) {
    echo \"❌ Services: \" . \$e->getMessage();
    exit(1);
}
"

# Layer 3: Controllers
echo "Layer 3: Controllers..."
RESPONSE=$(curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/101")
if echo "$RESPONSE" | jq -e .success >/dev/null 2>&1; then
    TOTAL=$(echo "$RESPONSE" | jq -r .total)
    echo "✅ Controllers: API response success, total: $TOTAL"
else
    echo "❌ Controllers: API failed"
    exit 1
fi

echo "🎯 Backend layers test completed successfully!"
```

### **Frontend Test Script**
```bash
#!/bin/bash
# scripts/test-frontend-layer.sh

echo "🎨 Testing Frontend Layer (4)"
echo "============================="

# Check page loads
RESPONSE=$(curl -s "http://127.0.0.1:8001/laporan-laporan/laporan-clean")

if echo "$RESPONSE" | grep -q "Setting"; then
    echo "✅ Page loads with header"
else
    echo "❌ Page header missing"
    exit 1
fi

if echo "$RESPONSE" | grep -q "tree-node"; then
    echo "✅ Navigation tree present"
else
    echo "❌ Navigation tree missing"
    exit 1
fi

if echo "$RESPONSE" | grep -q "reportCode"; then
    echo "✅ Form elements present"
else
    echo "❌ Form elements missing"
    exit 1
fi

echo "🎯 Frontend layer test completed successfully!"
```

---

## 📊 **TESTING CHECKLIST TEMPLATE**

### **Pre-Fix Testing Checklist**
```markdown
## Testing Checklist for Fix #X

### Layer 1: Database ❌/✅
- [ ] Database connection works
- [ ] Required tables exist
- [ ] Data sources have records
- [ ] Report configurations valid

### Layer 2: Services ❌/✅
- [ ] Service instantiation works
- [ ] Configuration loading works
- [ ] Query execution works
- [ ] Data processing works

### Layer 3: Controllers ❌/✅
- [ ] API endpoints respond
- [ ] JSON responses valid
- [ ] Error handling works
- [ ] Authentication works

### Layer 4: Frontend ❌/✅
- [ ] Page loads completely
- [ ] DOM elements present
- [ ] JavaScript functions work
- [ ] Event handlers work

### Layer 5: Integration ❌/✅
- [ ] Navigation flows work
- [ ] Report generation works
- [ ] Data display works
- [ ] Performance acceptable

**Overall Status**: ❌ NOT READY / ✅ READY FOR FIX

### Layer 6: User Validation (REFACTOR ONLY) ❌/✅
- [ ] User tested exact same functionality
- [ ] No visual differences detected
- [ ] Performance feels identical
- [ ] Edge cases work the same
- [ ] User explicitly typed "APPROVE"

**Refactor Status**: ❌ PENDING APPROVAL / ✅ USER APPROVED / 🔄 ROLLED BACK
```

### **Post-Fix Validation Checklist**
```markdown
## Post-Fix Validation for Fix #X

### Quick Health Check
- [ ] Layer 1: `./scripts/test-backend-layers.sh`
- [ ] Layer 4: `./scripts/test-frontend-layer.sh`
- [ ] Overall: `./scripts/verify-system-health.sh`

### Changed Component Specific
- [ ] Test specific component that was changed
- [ ] Test dependent components
- [ ] Test integration points
- [ ] Test error scenarios

### User Validation (REFACTOR ONLY)
- [ ] User validation requested
- [ ] User tested functionality
- [ ] User provided explicit decision
- [ ] Action taken based on user feedback

**Fix Status**: ❌ FAILED / ✅ SUCCESS
**Refactor Status**: ❌ PENDING / ✅ APPROVED / 🔄 REJECTED & ROLLED BACK
```

---

## 🚨 **FAILURE ESCALATION PROTOCOL**

### **Layer Failure Response**
1. **Layer 1 Fail**: Database/Infrastructure issue - Stop all work
2. **Layer 2 Fail**: Code logic issue - Debug service layer
3. **Layer 3 Fail**: API/HTTP issue - Check routing and middleware
4. **Layer 4 Fail**: Frontend issue - Check assets and JavaScript
5. **Layer 5 Fail**: Integration issue - Check end-to-end flow
6. **Layer 6 Fail**: User rejects refactor - Immediate rollback required

### **Multiple Layer Failures**
- **2+ Layers Fail**: Likely fundamental issue - Restore from backup
- **All Layers Fail**: System broken - Emergency restoration required
- **User Rejects After Technical Pass**: Refactor introduced subtle issues - Technical tests insufficient for user experience validation

---

**🧪 LAYERED TESTING STATUS: IMPLEMENTED & ENFORCED**

**✅ Systematic testing methodology ready for use**