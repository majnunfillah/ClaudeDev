# QUICK REFERENCE - Smart Accounting DAPEN-KA

📋 **Referensi cepat untuk development di Claude.ai web**

---

## 📊 CURRENT PROJECT STATE

### Git Status
- **Branch**: `checkpoint/working-20250928-160620`
- **Main branch**: Not set (likely `master` or `main`)
- **Recent commits**: Working state checkpoints with enhancements

### Modified Files (Not Committed)
```
Backend:
- backend/app/Http/Controllers/LaporanController.php
- backend/app/Services/DynamicReportService.php
- backend/resources/views/laporan/erp-dashboard.blade.php
- backend/public/js/laporan/dashboard.js

Documentation:
- CLAUDE.md
- dokumentasi/claude/README.md
- dokumentasi/claude/REPORT_SYSTEM_DEVELOPMENT_CONTEXT.md
- dokumentasi/claude/UNIVERSAL_REPORT_SYSTEM.md (NEW)

Config:
- .claude/settings.local.json
```

### Recent Work Focus
- **Universal Report System**: Dynamic report configuration
- **ERP Dashboard**: Enhancements to dashboard functionality
- **Documentation**: System architecture documentation

---

## ⚡ QUICK START GUIDE

### 1. Starting New Claude.ai Session
```
1. Upload CLAUDE_WEB_CONTEXT.md
2. Upload this QUICK_REFERENCE.md
3. Upload relevant files for current task (max 25-50 files)
4. Provide current context:
   - What you're working on
   - What's broken (if fixing bug)
   - What you want to build (if new feature)
```

### 2. Before Making Changes
```
User must execute manually:
1. ./safety/backup-before-work.sh
2. Verify backup completed
3. Check git status
4. Proceed with changes
```

### 3. After Applying Changes
```
1. Test functionality manually
2. Report results to Claude
3. Approve or reject changes
4. Create checkpoint if approved:
   ./safety/checkpoint-working-state.sh "feature description"
```

---

## 🏗️ PROJECT STRUCTURE OVERVIEW

### Backend (Laravel 9.0)
```
backend/
├── app/
│   ├── Http/Controllers/      # API endpoints
│   │   └── LaporanController.php  # Report system
│   ├── Services/              # Business logic
│   │   └── DynamicReportService.php  # Dynamic reports
│   └── Models/                # Eloquent models
├── resources/views/           # Blade templates
│   └── laporan/              # Report views
│       └── erp-dashboard.blade.php
├── public/                    # Assets
│   ├── css/                  # Stylesheets
│   └── js/                   # JavaScript
├── routes/                    # Route definitions
│   ├── web.php
│   └── api.php
├── database/                  # Migrations & seeds
└── composer.json             # PHP dependencies
```

### Frontend (React 18)
```
frontend/
├── src/
│   ├── components/           # React components
│   ├── services/             # API clients
│   └── pages/                # Page components
├── public/                    # Static assets
└── package.json              # Node dependencies
```

### Documentation
```
dokumentasi/
└── claude/                    # Claude-specific docs
    ├── README.md             # Documentation index
    ├── PATTERN_LIBRARY.md    # Quick pattern reference
    ├── TEMPLATE_PATTERNS.md  # Template examples
    ├── COMPONENT_PATTERNS.md # Component library
    └── UNIVERSAL_REPORT_SYSTEM.md  # Report system docs
```

---

## 🔧 KEY SYSTEMS

### 1. Universal Report System
**Location**: `backend/app/Services/DynamicReportService.php`

**Purpose**: Dynamic report generation from JSON configuration

**Key Features**:
- Dynamic SQL query building
- Parameter binding for security
- Filter support
- Multiple report types

**Configuration**: Stored in database table with JSON structure

### 2. ERP Dashboard
**Location**: `backend/resources/views/laporan/erp-dashboard.blade.php`

**Purpose**: Main dashboard for accounting reports

**Key Features**:
- Report navigation
- Quick stats
- User information
- System status

### 3. Authentication System
**Location**: `backend/app/Http/Controllers/AuthController.php`

**Purpose**: User authentication and session management

**Technology**: Laravel Sanctum

---

## 📋 COMMON TASKS

### Task 1: Fix Report Not Loading
```
Claude.ai workflow:
1. Upload CLAUDE_WEB_CONTEXT.md
2. Upload relevant files:
   - backend/app/Http/Controllers/LaporanController.php
   - backend/app/Services/DynamicReportService.php
   - Report view file
3. Describe issue: "Report X not loading, getting error Y"
4. Claude analyzes systematically (Database → Service → Controller → View)
5. Claude provides fix with explanation
6. User applies fix manually
7. User tests and reports result
```

### Task 2: Add New Report
```
Claude.ai workflow:
1. Upload CLAUDE_WEB_CONTEXT.md
2. Upload report system files
3. Request: "Add new report for X with columns Y, Z"
4. Claude plans TDD approach
5. Claude provides:
   - Database configuration JSON
   - Service method (if needed)
   - Controller endpoint (if needed)
   - View template
6. User applies changes step-by-step
7. User tests and confirms
```

### Task 3: Refactor Template (Clean Code)
```
Claude.ai workflow:
1. Upload CLAUDE_WEB_CONTEXT.md
2. Upload template file to refactor
3. Request: "Refactor X template following clean code"
4. Claude analyzes violations
5. Claude provides refactored version:
   - External CSS file
   - External JS file
   - Clean template
6. User creates files manually
7. User tests functionality
8. User approves or rejects
```

---

## 🗄️ DATABASE QUICK REFERENCE

### Connection
- **Type**: SQL Server
- **Schema**: Legacy from Delphi (100+ tables)
- **Stored Procedures**: 418 procedures maintained

### Important Tables
```
Users & Permissions:
- USER_ACCOUNT
- USER_PERMISSION
- MENU_MASTER

Reports:
- REPORT_CONFIG (or similar - check actual table)
- Transaction tables (various)

Accounting:
- GL_ACCOUNT
- TRANSACTION_HEADER
- TRANSACTION_DETAIL
```

### Query Strategy
```php
// Complex queries (JOINs, aggregations)
DB::select("SELECT ... FROM ... WHERE id = ?", [$id]);

// Simple CRUD
Model::where('column', $value)->get();
```

---

## 🎯 PATTERNS CHEAT SHEET

### Controller Pattern
```php
public function index(Request $request): JsonResponse
{
    $result = $this->service->getAll($request->validated());
    return response()->json($result);
}
```

### Service Pattern
```php
class ReportService {
    public function generateReport(array $params): array {
        // Business logic here
    }
}
```

### Blade Component
```blade
<x-component-name :prop="$value" />
```

### Clean Code CSS
```blade
{{-- Push styles to head --}}
@push('styles')
<link href="{{ asset('css/module.css') }}" rel="stylesheet">
@endpush
```

### Clean Code JS
```blade
{{-- Push scripts to footer --}}
@push('scripts')
<script src="{{ asset('js/module.js') }}"></script>
@endpush
```

---

## 🚨 COMMON ERRORS & SOLUTIONS

### Error: "Call to undefined method"
**Cause**: Service not bound in AppServiceProvider
**Solution**: Check `backend/app/Providers/AppServiceProvider.php`

### Error: "Route not defined"
**Cause**: Route not registered
**Solution**: Check `backend/routes/web.php` or `api.php`

### Error: "Class not found"
**Cause**: Missing use statement or autoload issue
**Solution**: Run `composer dump-autoload` (user executes manually)

### Error: "SQLSTATE connection refused"
**Cause**: Database not running or wrong config
**Solution**:
1. Check database service is running
2. Verify `.env` configuration
3. Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

### Error: "npm ERR! missing script"
**Cause**: Wrong directory or package.json issue
**Solution**:
1. Ensure in `frontend/` directory
2. Check package.json scripts section
3. Run `npm install` first

---

## 📝 COMMUNICATION TEMPLATES

### Starting New Task
```
Hi Claude, I'm working on [TASK DESCRIPTION].

Current context:
- Branch: checkpoint/working-20250928-160620
- Working on: [specific feature/fix]
- Files involved: [list files]
- Issue: [describe problem if fixing bug]

I've uploaded:
- CLAUDE_WEB_CONTEXT.md
- QUICK_REFERENCE.md
- [list other uploaded files]

Please help me [what you want to achieve].
```

### Reporting Test Results
```
I've applied your changes. Test results:

✅ WORKING:
- [what works]
- [what works]

❌ NOT WORKING:
- [what doesn't work]
- Error message: [exact error]

Additional observations:
- [any other findings]

Status: [APPROVE / REJECT / NEEDS MORE WORK]
```

### Requesting Explanation
```
I need help understanding [CONCEPT/CODE].

Specifically:
1. [question 1]
2. [question 2]

Context: [provide relevant context]

Please explain in a way suitable for [beginner/intermediate/advanced] level.
```

---

## ⚙️ ENVIRONMENT SETUP

### Backend Requirements
- PHP 8.0+
- Composer
- SQL Server
- Laravel 9.0

### Frontend Requirements
- Node.js 16+
- npm or yarn
- React 18

### Development URLs
- **Backend**: http://localhost:8000
- **Frontend**: http://localhost:5173 (Vite dev server)

### Start Servers (User executes manually)
```bash
# Terminal 1: Backend
cd backend
php artisan serve

# Terminal 2: Frontend
cd frontend
npm run dev
```

---

## 📚 DOCUMENTATION INDEX

### Essential Reading (Priority Order)
1. **CLAUDE_WEB_CONTEXT.md** - Main context (THIS IS MOST IMPORTANT)
2. **QUICK_REFERENCE.md** - This file
3. **dokumentasi/claude/PATTERN_LIBRARY.md** - Pattern quick reference
4. **dokumentasi/claude/UNIVERSAL_REPORT_SYSTEM.md** - Report system docs

### Full Documentation
Located in `dokumentasi/claude/`:
- `README.md` - Documentation index
- `TEMPLATE_PATTERNS.md` - Template refactoring examples
- `COMPONENT_PATTERNS.md` - Reusable components
- `CODING_STANDARDS.md` - Code quality guidelines
- `DATABASE_GUIDE.md` - Database best practices
- `CLEAN_ARCHITECTURE_TDD_STRATEGY.md` - TDD methodology
- `REAL_USER_TESTING_PROTOCOL.md` - Testing approach
- `MANDATORY_PROTOCOL_CHECKLIST.md` - Compliance checklist

---

## 🎯 SUCCESS CHECKLIST

### Every Session Should Have:
- [ ] ✅ CLAUDE_WEB_CONTEXT.md uploaded
- [ ] ✅ Current context provided
- [ ] ✅ Relevant files uploaded
- [ ] ✅ TodoWrite task list created by Claude
- [ ] ✅ Systematic approach planned
- [ ] ✅ User confirmed approach before implementation
- [ ] ✅ Changes tested after implementation
- [ ] ✅ User approved or rejected changes explicitly
- [ ] ✅ Real-time documentation maintained

### Quality Indicators:
- ✅ First attempt works
- ✅ No trial-error needed
- ✅ Complete documentation
- ✅ User satisfaction

---

## 🔗 QUICK LINKS

### If You Need:
- **Fix report bug** → Upload LaporanController.php + DynamicReportService.php
- **Refactor template** → Upload template file + TEMPLATE_PATTERNS.md
- **Add new feature** → Upload CLEAN_ARCHITECTURE_TDD_STRATEGY.md + relevant files
- **Database query** → Upload DATABASE_GUIDE.md + relevant model/service
- **UI component** → Upload COMPONENT_PATTERNS.md + relevant view files

### Emergency Procedures:
- **Program broke** → Don't panic! Describe symptoms, upload relevant files
- **Can't find file** → Ask Claude for help navigating structure
- **Stuck on concept** → Request explanation with context
- **Need rollback** → Git restore from backup (check git log first)

---

**📌 REMEMBER**:
- Claude.ai web needs YOU to execute commands
- Upload this file + CLAUDE_WEB_CONTEXT.md at START of every session
- Provide clear context for better results
- Test and approve/reject EVERY change
- Document as you go

**🎯 GOAL**: Efficient, systematic development even with Claude.ai web limitations

---

**Last Updated**: 2025-09-30
**Project**: Smart Accounting DAPEN-KA
**Version**: Migration to Laravel 9.0 + React 18

---

**📝 END OF QUICK_REFERENCE.md**