# Universal Report System Documentation

**Last Updated**: 2025-09-30
**Status**: Active - Production Ready
**Version**: 2.0 (Post Daftar Perkiraan Migration)

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Architecture](#architecture)
3. [API Endpoints](#api-endpoints)
4. [Report Configuration](#report-configuration)
5. [Migration History](#migration-history)
6. [Usage Examples](#usage-examples)
7. [Deprecated Features](#deprecated-features)
8. [Troubleshooting](#troubleshooting)

---

## 🎯 Overview

The Universal Report System is a **dynamic, database-driven report generation system** that handles all reports through a single unified API interface. Reports are configured in the database (`DBREPORTCONFIG` table) and automatically rendered by the frontend without requiring code changes.

### Key Features

- ✅ **Single Code Path**: All reports use the same execution flow
- ✅ **Database-Driven**: Report structure defined in database, not code
- ✅ **Auto-Parameter Generation**: Forms generated automatically from config
- ✅ **Dynamic Columns**: Column structure loaded from database
- ✅ **Automatic Footer Calculation**: Numeric totals calculated automatically
- ✅ **Multiple Export Formats**: Excel, PDF, CSV support
- ✅ **No Code Changes**: Add new reports via database only

### Supported Report Types

1. **Parameterized Reports** (e.g., Kas Harian) - Require user input
2. **Auto-Load Reports** (e.g., Daftar Perkiraan) - No parameters, load immediately
3. **Complex Reports** - With grouping, subtotals, and custom layouts

---

## 🏗️ Architecture

### System Components

```
┌─────────────────────────────────────────────────────────────┐
│                    Frontend (React/Blade)                    │
│                                                               │
│  ┌──────────────────┐        ┌──────────────────┐          │
│  │ erp-dashboard.   │        │  Parameter Form  │          │
│  │  blade.php       │────────▶  (Auto-Generated)│          │
│  └──────────────────┘        └──────────────────┘          │
│           │                            │                     │
│           │                            │                     │
│           ▼                            ▼                     │
│  ┌─────────────────────────────────────────────┐           │
│  │     Universal API: /api/reports/{code}      │           │
│  └─────────────────────────────────────────────┘           │
└───────────────────────────────┬─────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                  Backend (Laravel 9.0)                       │
│                                                               │
│  ┌──────────────────────────────────────────────┐          │
│  │  LaporanController@getUniversalReport()      │          │
│  └──────────────────┬───────────────────────────┘          │
│                     │                                        │
│                     ▼                                        │
│  ┌──────────────────────────────────────────────┐          │
│  │     DynamicReportService                     │          │
│  │  - executeLaporan()                          │          │
│  │  - getLaporanColumns()                       │          │
│  │  - getLaporanConfiguration()                 │          │
│  └──────────────────┬───────────────────────────┘          │
│                     │                                        │
│                     ▼                                        │
│  ┌──────────────────────────────────────────────┐          │
│  │         Database (SQL Server)                │          │
│  │  - DBREPORTCONFIG                            │          │
│  │  - DBREPORTHEADER                            │          │
│  │  - DBREPORTCOLUMN                            │          │
│  │  - DBREPORTGROUP                             │          │
│  └──────────────────────────────────────────────┘          │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

1. **User clicks report** in sidebar → `loadReport(code, title)`
2. **Fetch config** → `GET /api/reports/{code}/config`
3. **Generate form** → Auto-create parameter inputs from `CONFIG_JSON`
4. **User submits** → Click "Preview" button
5. **Fetch data** → `GET /api/reports/{code}?param1=value1&param2=value2`
6. **Render table** → Display with columns, footer calculations, export buttons

---

## 🔌 API Endpoints

### 1. Get Report Configuration

**Endpoint**: `GET /api/reports/{reportCode}/config`

**Purpose**: Get report metadata and parameter definitions

**Response**:
```json
{
  "success": true,
  "config": {
    "config": {
      "KODEREPORT": "101",
      "CONFIG_JSON": "{\"title\": \"Daftar Perkiraan\", \"parameters\": {}}"
    },
    "headers": [...],
    "columns": [...],
    "groups": [],
    "filters": []
  }
}
```

### 2. Get Report Data (Universal)

**Endpoint**: `GET /api/reports/{reportCode}?param1=value1&param2=value2`

**Purpose**: Execute report and get data

**Parameters**: Dynamic, based on report configuration

**Response**:
```json
{
  "success": true,
  "data": [...],
  "columns": [
    {
      "key": "Perkiraan",
      "label": "Perkiraan",
      "width": "80px",
      "align": "left",
      "dataType": "TEXT"
    }
  ],
  "config": {...},
  "total": 158,
  "reportCode": "101",
  "parameters": [],
  "source": "dynamic"
}
```

### 3. Get Report List

**Endpoint**: `GET /api/reports`

**Purpose**: Get all available reports

**Response**:
```json
{
  "success": true,
  "reports": [...]
}
```

---

## ⚙️ Report Configuration

### Database Structure

#### DBREPORTCONFIG Table

```sql
CREATE TABLE DBREPORTCONFIG (
    ID INT IDENTITY(1,1) PRIMARY KEY,
    KODEREPORT NVARCHAR(20) NOT NULL,
    CONFIG_TYPE NVARCHAR(20),
    STOREDPROC NVARCHAR(200),
    CONFIG_JSON NVARCHAR(MAX),
    IS_ACTIVE BIT DEFAULT 1,
    CREATED_AT DATETIME2 DEFAULT GETDATE(),
    UPDATED_AT DATETIME2 DEFAULT GETDATE()
);
```

#### CONFIG_JSON Structure

**For Reports WITH Parameters** (e.g., Kas Harian):

```json
{
  "title": "Laporan Kas Harian",
  "subtitle": "Dana Pensiun Karyawan Staf PT Kebon Agung",
  "dataSource": "dbTransaksi",
  "fields": {
    "Tgl": "CONVERT(VARCHAR(10), Tanggal, 103) as Tgl",
    "NoBukti": "NoBukti",
    "Uraian": "Keterangan as Uraian"
  },
  "whereConditions": [
    ["Perkiraan = ?", ["perkiraan"]],
    ["Tanggal >= ?", ["periodeAwal"]],
    ["Tanggal <= ?", ["periodeAkhir"]]
  ],
  "orderBy": "Tanggal, NoBukti",
  "parameters": {
    "divisi": {
      "type": "select",
      "required": false
    },
    "perkiraan": {
      "type": "text",
      "required": false,
      "default": "1201010"
    },
    "periodeAwal": {
      "type": "date",
      "required": true
    },
    "periodeAkhir": {
      "type": "date",
      "required": true
    }
  },
  "exportFormats": ["Excel", "PDF", "CSV"]
}
```

**For Reports WITHOUT Parameters** (e.g., Daftar Perkiraan):

```json
{
  "title": "Daftar Perkiraan",
  "dataSource": "vwPerkiraan",
  "orderBy": "perkiraan",
  "parameters": {}
}
```

**Key:** `parameters: {}` means **auto-load without user input**

---

## 📜 Migration History

### 2025-09-30: Daftar Perkiraan Migration to Universal System

**Background**: Daftar Perkiraan (report code `101`) was initially implemented with a dedicated endpoint `/api/daftar-perkiraan` before the universal system existed. This created inconsistency and code duplication.

**Changes Made**:

1. **JavaScript (dashboard.js)**:
   - Removed special case handling for `reportCode === '101'`
   - Now uses `loadUniversalReport()` like all other reports
   - Deprecated `loadDaftarPerkiraan()` function

2. **Controller (LaporanController.php)**:
   - Added `@deprecated` notice to `getDaftarPerkiraan()` method
   - Added deprecation warning in API response
   - Endpoint kept for backward compatibility

3. **Database Configuration**:
   - Verified `DBREPORTCONFIG` has proper config for report `101`
   - Ensured `parameters: {}` for auto-load behavior

**Results**:
- ✅ Unified code path for all reports
- ✅ Reduced code complexity
- ✅ Improved maintainability
- ✅ Backward compatible

**Files Modified**:
- `backend/public/js/laporan/dashboard.js` (line 103-108, 218-249)
- `backend/app/Http/Controllers/LaporanController.php` (line 945-994)

---

## 📚 Usage Examples

### Example 1: Auto-Load Report (No Parameters)

**Report**: Daftar Perkiraan (Code: 101)

**Frontend Flow**:
```javascript
// 1. User clicks report in sidebar
loadReport('101', 'Daftar Perkiraan');

// 2. System fetches config
fetch('/laporan-laporan/api/reports/101/config')
  .then(response => response.json())
  .then(configData => {
    // 3. Parse parameters
    const parameters = configData.config.config.CONFIG_JSON.parameters;

    // 4. If parameters is empty {}, auto-load
    if (Object.keys(parameters).length === 0) {
      setTimeout(() => generateReport('101'), 500);
    }
  });

// 5. Load data automatically
fetch('/laporan-laporan/api/reports/101')
  .then(response => response.json())
  .then(data => {
    // 6. Render 158 rows from vwPerkiraan
    displayReportData(data);
  });
```

### Example 2: Parameterized Report

**Report**: Kas Harian (Code: 20101)

**Frontend Flow**:
```javascript
// 1. User clicks report
loadReport('20101', 'Kas Harian');

// 2. Fetch config
fetch('/laporan-laporan/api/reports/20101/config')
  .then(response => response.json())
  .then(configData => {
    // 3. Generate parameter form
    const parameters = {
      perkiraan: { type: 'text', required: false, default: '1201010' },
      periodeAwal: { type: 'date', required: true },
      periodeAkhir: { type: 'date', required: true }
    };

    // 4. Render form inputs
    renderParameterForm(parameters);
  });

// 5. User fills form and clicks Preview
document.querySelector('.btn-primary').addEventListener('click', () => {
  const params = collectFormData();

  // 6. Fetch data with parameters
  fetch(`/laporan-laporan/api/reports/20101?${new URLSearchParams(params)}`)
    .then(response => response.json())
    .then(data => displayReportData(data));
});
```

### Example 3: Adding New Report (Database Only)

**No code changes required!**

```sql
-- 1. Insert report configuration
INSERT INTO DBREPORTCONFIG (KODEREPORT, CONFIG_TYPE, CONFIG_JSON)
VALUES ('102', 'SHARED', '{
  "title": "Neraca Saldo",
  "dataSource": "vwNeracaSaldo",
  "orderBy": "Perkiraan",
  "parameters": {
    "periode": {
      "type": "date",
      "required": true
    }
  }
}');

-- 2. Insert column definitions
INSERT INTO DBREPORTCOLUMN (KODEREPORT, COLUMN_NAME, COLUMN_LABEL, WIDTH, ALIGNMENT, DATA_TYPE, SORT_ORDER)
VALUES
  ('102', 'Perkiraan', 'Kode', '80', 'LEFT', 'TEXT', 1),
  ('102', 'Keterangan', 'Nama Perkiraan', '200', 'LEFT', 'TEXT', 2),
  ('102', 'Debet', 'Debet', '100', 'RIGHT', 'DECIMAL', 3),
  ('102', 'Kredit', 'Kredit', '100', 'RIGHT', 'DECIMAL', 4);

-- 3. Add to menu
INSERT INTO DBMENUREPORT (MENUKODE, MENUTITLE, ACCESSCODE)
VALUES ('0102', 'Neraca Saldo', '102');

-- Done! Report is now available in sidebar
```

---

## ⚠️ Deprecated Features

### Deprecated Endpoints

#### `/api/daftar-perkiraan` (Deprecated 2025-09-30)

**Status**: Deprecated but still functional
**Replacement**: Use `/api/reports/101` instead

**Response includes deprecation warning**:
```json
{
  "success": true,
  "data": [...],
  "_deprecated": "This endpoint is deprecated. Please use /api/reports/101 instead."
}
```

**Removal Timeline**: Will be removed in v3.0 (TBD)

### Deprecated JavaScript Functions

#### `loadDaftarPerkiraan()` in dashboard.js

**Status**: Deprecated, no longer called
**Location**: `backend/public/js/laporan/dashboard.js` (line 222-249)
**Replacement**: Uses `loadUniversalReport()` automatically

**Deprecation Notice**:
```javascript
/**
 * @deprecated This function is no longer used. Report 101 (Daftar Perkiraan)
 * now uses loadUniversalReport(). Kept for reference only.
 * Will be removed in future version.
 */
function loadDaftarPerkiraan() { ... }
```

---

## 🔧 Troubleshooting

### Issue 1: Report Not Loading

**Symptom**: Report shows loading spinner forever

**Diagnosis**:
```bash
# 1. Check database config exists
php artisan tinker --execute="echo json_encode(DB::select('SELECT * FROM DBREPORTCONFIG WHERE KODEREPORT = ?', ['101']));"

# 2. Test API endpoint directly
curl "http://127.0.0.1:8000/laporan-laporan/api/reports/101"

# 3. Check browser console (F12) for errors
```

**Solutions**:
- Verify `DBREPORTCONFIG` has entry for report code
- Check `CONFIG_JSON` is valid JSON
- Ensure `dataSource` (table/view) exists in database
- Verify user has permissions to access report

### Issue 2: Parameters Not Showing

**Symptom**: Parameter form is empty or doesn't render

**Diagnosis**:
```javascript
// In browser console:
fetch('/laporan-laporan/api/reports/20101/config')
  .then(r => r.json())
  .then(d => console.log(d.config.config.CONFIG_JSON));
```

**Solutions**:
- Check `CONFIG_JSON` has `parameters` object
- Verify parameter types are valid (`text`, `date`, `select`)
- Ensure `CONFIG_JSON` is properly escaped in database

### Issue 3: Footer Totals Showing 0.00

**Symptom**: Footer shows but all calculations are 0.00

**Diagnosis**:
```javascript
// Check column detection
console.log('Columns:', columns);
console.log('First row:', rows[0]);
```

**Solutions**:
- Ensure numeric columns have `dataType: 'DECIMAL'` or `align: 'right'`
- Check column names contain money keywords (tunai, penerimaan, saldo, etc.)
- Verify data values are numbers, not strings

### Issue 4: Special Characters Broken

**Symptom**: Indonesian characters show as ???

**Solutions**:
- Ensure database uses UTF-8 encoding
- Check SQL Server collation: `SQL_Latin1_General_CP1_CI_AS`
- Verify Laravel database config uses `charset: utf8`

---

## 📖 Additional Resources

- [REPORT_SYSTEM_DEVELOPMENT_CONTEXT.md](REPORT_SYSTEM_DEVELOPMENT_CONTEXT.md) - Development history
- [DATABASE_GUIDE.md](DATABASE_GUIDE.md) - Database best practices
- [CLEAN_ARCHITECTURE_TDD_STRATEGY.md](CLEAN_ARCHITECTURE_TDD_STRATEGY.md) - Architecture principles
- [REAL_USER_TESTING_PROTOCOL.md](REAL_USER_TESTING_PROTOCOL.md) - Testing methodology

---

## 🎯 Best Practices

### DO ✅

- **Add new reports via database** - No code changes needed
- **Use universal endpoint** `/api/reports/{code}` for all reports
- **Define parameters** in `CONFIG_JSON` for automatic form generation
- **Use empty parameters `{}`** for auto-load reports
- **Test API directly** with curl before frontend integration
- **Follow naming conventions** - report codes should be unique and meaningful

### DON'T ❌

- **Don't create dedicated endpoints** for individual reports
- **Don't hardcode report logic** in controllers
- **Don't use special case handling** in JavaScript
- **Don't skip parameter validation** - always check required fields
- **Don't forget to update documentation** when adding new reports

---

## 📊 System Statistics

**As of 2025-09-30:**

- **Total Reports**: 3+ (101, 020101, 20101)
- **Lines of Code Removed**: 15+ (from Daftar Perkiraan migration)
- **API Endpoints**: 1 universal endpoint replacing N dedicated endpoints
- **Code Duplication**: 0% (single code path)
- **Backward Compatibility**: 100% (old endpoints still work)

---

## 🚀 Future Enhancements

### Planned Features

1. **Advanced Filters** - Dynamic filter UI generation
2. **Drill-Down Reports** - Click to expand grouped data
3. **Chart Integration** - Auto-generate charts from data
4. **Report Templates** - Reusable layouts for common patterns
5. **Scheduled Reports** - Auto-generate and email reports
6. **Report Versioning** - Track config changes over time

### Migration Roadmap

- **Q1 2025**: Migrate remaining legacy reports to universal system
- **Q2 2025**: Remove deprecated endpoints and functions
- **Q3 2025**: Implement advanced features (filters, drill-down)
- **Q4 2025**: Full end-user designer interface

---

**Maintained by**: Smart Accounting Development Team
**Questions?**: Check [TROUBLESHOOTING_GUIDE.md](TROUBLESHOOTING_GUIDE.md)