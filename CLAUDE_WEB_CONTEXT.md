# CLAUDE WEB CONTEXT - Smart Accounting DAPEN-KA

🚨 **UPLOAD FILE INI DI SETIAP SESSION BARU CLAUDE.AI WEB**

---

# BAGIAN 1: PROJECT OVERVIEW

## 🎯 Project Information

**Smart Accounting DAPEN-KA** - Migration Delphi desktop ke Laravel 9.0 + React 18 web application.

### Migration Context
- **Source**: Delphi desktop (320+ forms, SQL Server)
- **Target**: Laravel 9.0 API + React 18 SPA
- **Database**: SQL Server (existing schema preserved - 100+ tables)
- **Stored Procedures**: 418 procedures maintained

### Key Technologies
- **Backend**: Laravel 9.0, PHP 8.0+, SQL Server, Laravel Sanctum
- **Frontend**: React 18, Vite, Ant Design, Tailwind CSS
- **Database**: SQL Server (legacy schema preserved)

## 🏗️ Architecture

### Directory Structure
```
backend/     # Laravel 9.0 API (MAIN)
frontend/    # React 18 SPA (MAIN)
Delphi/      # Reference: Original desktop app
dokumentasi/ # Project documentation
```

### Development Methodology (CRITICAL!)
- **Architecture**: Clean Code Architecture (Domain → Application → Interface → Infrastructure)
- **Development Approach**: Test-Driven Development (TDD) - Red, Green, Refactor
- **Code Quality**: SOLID principles, dependency inversion, single responsibility

---

# BAGIAN 2: MANDATORY PROTOCOLS

## 🚨 ZERO TOLERANCE VIOLATIONS

### 1. MANDATORY TodoWrite Protocol
```
❌ NEVER start any task without TodoWrite
✅ ALWAYS create task list BEFORE any work
✅ ALWAYS mark tasks in_progress when working
✅ ALWAYS mark tasks completed IMMEDIATELY when done
```

### 2. MANDATORY Safety Protocol
```
❌ NEVER edit files without backup first
✅ ALWAYS run ./safety/backup-before-work.sh
✅ ALWAYS verify backup completed successfully
✅ ALWAYS create checkpoints during work
```

**NOTE FOR CLAUDE.AI WEB**: Instruct user to create backup manually since you cannot execute bash commands.

### 3. MANDATORY Systematic Debugging
```
❌ NEVER use trial-error approach
✅ ALWAYS test layers systematically: Database → Service → Controller → Composer → View → Frontend
✅ ALWAYS document findings at each layer IMMEDIATELY
✅ ALWAYS test each fix before moving to next layer
```

### 4. MANDATORY Real-Time Documentation
```
❌ NEVER batch documentation at end
✅ ALWAYS document EVERY fix immediately when applied
✅ ALWAYS include: File, Lines, Problem, Solution, Why it works, Verification
✅ ALWAYS update TodoWrite progress in real-time
```

### 5. MANDATORY Planning Phase
```
❌ NEVER start coding immediately
✅ ALWAYS analyze problem systematically first
✅ ALWAYS create comprehensive plan with TodoWrite
✅ ALWAYS get user confirmation for approach
```

### 6. MANDATORY User Validation for ALL Changes
```
❌ NEVER proceed with ANY code changes without explicit user approval
✅ ALWAYS require user testing after EVERY fix and refactor
✅ ALWAYS distinguish between FIX (broken→working) and REFACTOR (working→working)
✅ ALWAYS require user to test functionality after ANY change
✅ ALWAYS wait for explicit "APPROVE" or "REJECT" decision
✅ ALWAYS execute immediate rollback if user says "REJECT"
✅ ALWAYS document user feedback and decision for EVERY change
```

### 7. MANDATORY Clean Code Enforcement
```
❌ NEVER allow inline CSS (style= attributes) in ANY file
❌ NEVER allow embedded CSS (<style> tags) in views
❌ NEVER allow inline JavaScript (onclick= handlers) in ANY file
❌ NEVER allow embedded JavaScript (<script> tags) in views
❌ NEVER allow mixed concerns (HTML in controllers, CSS in services)
✅ ALWAYS ensure separation of concerns (views/services/controllers)
✅ ALWAYS use external CSS and JavaScript files
✅ ALWAYS follow BEM naming convention for CSS
✅ ALWAYS implement single responsibility principle
```

### 8. MANDATORY Real User Testing Protocol
```
❌ NEVER rely on Playwright automation alone for UI validation
✅ ALWAYS apply 5-phase real user testing for critical interactions
✅ ALWAYS validate CSS interference and event handling
✅ ALWAYS test both automation AND real user scenarios
✅ Phase 1: DOM Readiness → Phase 2: CSS Interference → Phase 3: Event Handlers → Phase 4: Real User Click → Phase 5: Data Loading
```

## 🛡️ PROTOCOL ENFORCEMENT MECHANISMS

### Self-Monitoring Checklist (REQUIRED for every task)
- [ ] ✅ TodoWrite task list created and active
- [ ] ✅ Safety backup completed (instruct user for Claude.ai web)
- [ ] ✅ Systematic approach planned
- [ ] ✅ Real-time documentation ready
- [ ] ✅ Layer-by-layer testing strategy defined
- [ ] ✅ Real user testing protocol applied for UI interactions
- [ ] ✅ User validation protocol ready for ALL changes (fixes + refactors)
- [ ] ✅ Clean code validation completed (0 violations detected)

---

# BAGIAN 3: DATABASE POLICY

## 🗄️ Query Strategy
- **Complex queries** (JOINs, aggregations): Use RAW SQL + parameter binding
- **Simple CRUD**: Use Eloquent ORM
- **Always**: Parameter binding for security (`DB::select("WHERE id = ?", [$id])`)

## CRITICAL: User Approval Required
**ALL database modifications require explicit user approval:**
- CREATE, UPDATE, DELETE operations
- Migrations and schema changes
- Bulk data operations

### Parameter Binding Example
```php
// ✅ CORRECT
DB::select("SELECT * FROM table WHERE id = ?", [$id]);

// ❌ WRONG - SQL Injection risk
DB::select("SELECT * FROM table WHERE id = $id");
```

---

# BAGIAN 4: CLEAN CODE ACHIEVEMENTS

## ✅ Components Refactored (100% Clean Code Compliant)

1. **data-table.blade.php** - Table component with dynamic column widths
   - External CSS: `/css/components/data-table.css`
   - 1 violation eliminated

2. **form-field.blade.php** - Universal form component with password toggle
   - External CSS: `/css/components/form-field.css`
   - External JS: `/js/components/form-field.js`
   - 3 violations eliminated (inline CSS, embedded CSS/JS)

3. **laporan/header.blade.php** - Header component with sidebar toggle
   - External CSS: `/css/components/laporan-header.css`
   - External JS: `/js/components/laporan-header.js`
   - 5+ violations eliminated

4. **laporan/kas-filter.blade.php** - Filter panel for kas harian reports
   - External CSS: `/css/components/kas-filter.css`
   - External JS: `/js/components/kas-filter.js`
   - **7+ violations eliminated** (MASSIVE: 161 lines embedded code removed)

## 📊 Impact Summary
- **Total Violations Eliminated**: 16+ critical violations
- **Embedded Code Removed**: 240+ lines of inline/embedded CSS and JavaScript
- **External Files Created**: 8 clean architecture files (4 CSS + 4 JS)
- **User Testing**: 4/4 APPROVED - All refactors validated by user
- **Clean Code Validation**: ✅ 100% compliance achieved

---

# BAGIAN 5: PATTERN LIBRARY

## 🎯 Architecture Patterns

### Clean Architecture Layers
```
Domain → Application → Interface → Infrastructure
```

### Service Layer Pattern
```php
class UserPermissionService {
    public function getUserMenus(string $userId): array {
        // Business logic - unit testable
    }
}
```

### Controller Pattern
```php
// Standard API controller structure
public function index(Request $request): JsonResponse
{
    $result = $this->service->getAll($request->validated());
    return response()->json($result);
}
```

### Repository Pattern
```php
// Complex queries = Raw SQL, Simple = Eloquent
$data = DB::select("SELECT * FROM table WHERE id = ?", [$id]);
```

## 🧪 TDD Patterns

### Red-Green-Refactor
```bash
1. Write failing test (RED)
2. Make it pass (GREEN)
3. Refactor code (REFACTOR)
```

### Unit Test Pattern
```php
public function test_service_returns_user_menus()
{
    // Mock data, no database dependencies
    $mockData = ['menu1', 'menu2'];
    // Assert business logic
}
```

## 🎨 Template Refactoring Patterns

### Component Extraction Steps
```
1. Extract inline JS → external files
2. Create reusable components
3. Separate concerns
4. Break into partials
```

### Dashboard Component Suite
```blade
<x-dashboard-welcome-info :user="$user" />
<x-dashboard-quick-stats :user="$user" />
<x-dashboard-system-stats />
```

### Flash Messages
```blade
<x-flash-messages />
```

## 📁 File Organization Patterns

### View Structure
```
resources/views/
├── components/          # Reusable components
├── layouts/partials/    # CSS/JS partials
└── module/partials/     # Module-specific partials
```

### CSS Management
```blade
@push('styles')
<link href="{{ asset('css/module.css') }}" rel="stylesheet">
@endpush
```

## 🎯 Clean Code Refactoring Decisions
⚠️ **ALL REFACTORS REQUIRE MANDATORY USER VALIDATION**

### ✅ PROVEN PATTERNS (Successfully Refactored):
- **Inline CSS** → External CSS with `@push('styles')` directive
  - Example: `style="width: 80px"` → CSS custom properties `style="--width: 80px"`
  - See: data-table.blade.php refactor

- **Inline JavaScript** → External JS with data-action attributes
  - Example: `onclick="closeFilter()"` → `data-action="close-filter"`
  - See: kas-filter.blade.php, laporan-header.blade.php refactors

- **Embedded CSS/JS** → Separate external files with clean architecture
  - Example: 161 lines `<style><script>` → external CSS/JS files
  - See: kas-filter.blade.php massive refactor

- **Password Toggle** → Clean event handling with data attributes
  - Example: Inline onclick → data-field-id + addEventListener
  - See: form-field.blade.php refactor

### 📋 STANDARD REFACTORING PATTERNS:
- **Flash messages?** → Create reusable `<x-flash-messages />` component [REQUIRES USER VALIDATION]
- **Mixed concerns?** → Separate presentation, logic, and styling [REQUIRES USER VALIDATION]
- **CDN links?** → Move to partials like `@include('layouts.partials.auth-styles')` [REQUIRES USER VALIDATION]
- **Large templates?** → Break into focused partials (`header`, `form`, `footer`) [REQUIRES USER VALIDATION]

## 🚦 UI Testing Patterns

### Real User Testing Protocol (5-Phase)
- **Button not clickable?** → Apply: CSS z-index: 9999, pointer-events: auto
- **Playwright passes but users fail?** → Implement 5-phase real user testing validation
- **Event handlers not working?** → Use capture phase: `addEventListener(..., true)`, 500ms DOM delay
- **Filter state bleeding?** → Add `clearReportHeader()` when switching between reports
- **Parameter not used in query?** → Dynamic config: `["field >= ?", ["paramName"]]` with parameter binding

### Dynamic Report Patterns
```php
// Parameter extraction from dynamic config
private function getWhereConditionParameters($config, array $parameters): array {
    $whereParams = [];
    $configJson = json_decode($config->CONFIG_JSON, true);
    foreach ($configJson['whereConditions'] as $condition) {
        if (is_array($condition) && count($condition) >= 2) {
            $paramNames = $condition[1];
            foreach ($paramNames as $paramName) {
                if (isset($parameters[$paramName])) {
                    $whereParams[] = $parameters[$paramName];
                }
            }
        }
    }
    return $whereParams;
}
```

---

# BAGIAN 6: WORKFLOW FOR CLAUDE.AI WEB

## 🎯 Session Start Protocol

### 1. User Uploads This File
**User action**: Upload `CLAUDE_WEB_CONTEXT.md` di awal session

### 2. User Provides Current Context
```
Current branch: [branch name]
Working on: [task description]
Files modified:
- [file 1]
- [file 2]

Recent issue: [description]
```

### 3. Claude Analyzes & Plans
- Read uploaded context
- Create TodoWrite task list
- Plan systematic approach
- Get user confirmation

## 🔄 Iterative Development Pattern

### Claude's Response Format:
```markdown
## Analysis
[Systematic analysis of problem]

## TodoWrite Task List
1. [Task 1]
2. [Task 2]
3. [Task 3]

## Approach
[Layer-by-layer strategy]

## File: [path/to/file.php]

### Change 1: [Description]
**Line [X]-[Y]** (Replace):
```php
// OLD CODE
[existing code]
```

**WITH**:
```php
// NEW CODE
[new code]
```

**Reason**: [Why this change is needed]
**Test**: [How to verify it works]
```

### User's Action Flow:
1. Read Claude's analysis
2. Confirm approach
3. Apply code changes manually
4. Test functionality
5. Report results back to Claude
6. Approve or reject changes

## ⚠️ Important Limitations

### What Claude.ai Web CANNOT Do:
1. ❌ Execute bash commands (php artisan, npm run, git)
2. ❌ Directly edit multiple files
3. ❌ Run safety scripts automatically
4. ❌ Access MCP servers (Context7, Playwright, Simple)
5. ❌ Read files not uploaded by user

### What User MUST Do:
1. ✅ Execute commands manually (copy from Claude's suggestions)
2. ✅ Apply code changes manually (copy-paste from Claude's snippets)
3. ✅ Run safety scripts manually (./safety/backup-before-work.sh)
4. ✅ Test functionality and report results
5. ✅ Upload relevant files per conversation

## 📦 File Upload Strategy

### Per Conversation (Priority):
- **Backend work**: 10-15 relevant backend files + this context file
- **Frontend work**: 10-15 relevant frontend files + this context file
- **Full stack**: Mix backend/frontend yang paling relevan + this context file

### File Upload Limits:
- Claude.ai web: ~25-50 files per conversation
- Focus on files directly related to current task
- Upload additional files as needed during conversation

---

# BAGIAN 7: QUICK COMMANDS REFERENCE

## Backend (Laravel) - User must execute manually
```bash
cd backend && php artisan serve                    # Start server (:8000)
cd backend && php artisan make:controller Name     # Create controller
cd backend && php artisan migrate                  # Run migrations
cd backend && composer install                     # Install dependencies
```

## Frontend (React) - User must execute manually
```bash
cd frontend && npm run dev                         # Start dev server (:5173)
cd frontend && npm install                        # Install dependencies
cd frontend && npm run build                      # Build for production
```

## Safety Scripts - User must execute manually
```bash
./safety/backup-before-work.sh                    # Pre-work backup
./safety/checkpoint-working-state.sh "msg"        # Working checkpoint
git tree -15                                       # Enhanced tree view
git treebr -10                                     # Branch relationships
```

## Database Commands - User must execute manually
```bash
cd backend && php artisan migrate:fresh --seed    # Fresh migration
```

---

# BAGIAN 8: COMMON ERROR SOLUTIONS

## Backend Errors

### Migration Issues
```bash
php artisan migrate:fresh --seed
```

### Permission Errors
```bash
chmod +x scripts/*
```

### Service Binding
Check `AppServiceProvider.php` for dependency injection bindings

## Frontend Errors

### Dependency Issues
```bash
rm -rf node_modules package-lock.json
npm install
```

### Build Errors
```bash
npm run build -- --mode development
```

### Component Not Found
Check import paths and component exports

---

# BAGIAN 9: DECISION CHECKLISTS

## Laravel Backend Decisions:
- **New feature?** → TDD first: Unit → Integration → E2E
- **Database query?** → Complex (JOINs) = Raw SQL, Simple = Eloquent
- **API endpoint?** → Controller → Service → Repository pattern
- **Data modification?** → Get user approval first

## React Frontend Decisions:
- **New component?** → Check existing patterns in `/components/Layout/`
- **State management?** → Local state first, Context if shared
- **API calls?** → Use existing service patterns
- **Styling?** → Ant Design first, Tailwind for custom

## Clean Code Decisions:
- **Inline CSS?** → Extract to external CSS file [REQUIRES USER VALIDATION]
- **Inline JS?** → Extract to external JS file [REQUIRES USER VALIDATION]
- **Mixed concerns?** → Separate into proper layers [REQUIRES USER VALIDATION]
- **Code duplication?** → Create reusable components [REQUIRES USER VALIDATION]

---

# BAGIAN 10: SUCCESS METRICS

## 🎯 Protocol Compliance (10/10):
- ✅ All checklist items completed
- ✅ Zero protocol violations
- ✅ Systematic approach throughout
- ✅ Real-time documentation complete
- ✅ User satisfaction achieved

## 📊 Quality Indicators:
- User satisfaction with first attempt
- Zero protocol violations per session
- Complete documentation available
- All changes properly tested and verified

---

**🎯 GOAL: Transform from reactive trial-error to proactive systematic methodology**

**⚡ REMEMBER**:
- Upload this file at START of EVERY session
- Provide current context (branch, files, issue)
- Follow protocols systematically
- Get user approval for ALL changes
- Document in real-time
- Test after EVERY change

---

**📚 END OF CLAUDE_WEB_CONTEXT.md**