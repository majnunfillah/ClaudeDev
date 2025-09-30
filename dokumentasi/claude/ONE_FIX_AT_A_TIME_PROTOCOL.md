# ONE-FIX-AT-A-TIME PROTOCOL
## Mandatory Single-Change Enforcement

🚨 **ABSOLUTE RULE**: Hanya SATU perubahan per commit, SATU file per fix

---

## 🎯 **CORE PRINCIPLE**

### **The Rule**
```
1 Problem = 1 Solution = 1 File = 1 Change = 1 Test = 1 Commit
```

### **Why This Matters**
- ✅ **Traceability**: Setiap change bisa di-track dengan jelas
- ✅ **Rollback Safety**: Bisa rollback specific change tanpa affect others
- ✅ **Debugging**: Mudah identify mana yang menyebabkan issue
- ✅ **Testing**: Bisa test individual change secara isolated
- ✅ **Documentation**: Setiap fix punya context yang jelas

---

## 📋 **ENFORCEMENT RULES**

### **🔒 MANDATORY BEFORE EVERY CHANGE**

#### **1. Pre-Change Checklist**
```markdown
- [ ] Only ONE problem identified
- [ ] Only ONE file will be modified
- [ ] Only ONE logical change will be made
- [ ] Change is documented in REAL_TIME_FIX_LOG.md
- [ ] Test plan defined for this specific change
- [ ] Rollback plan prepared
```

#### **2. Problem Definition**
```markdown
## Fix #X: [Problem Statement]
- **Problem**: [Exactly what is broken - be specific]
- **Root Cause**: [Why it's broken]
- **Target File**: [Exact file path]
- **Target Change**: [Exact change to be made]
- **Success Criteria**: [How to know it's fixed]
```

### **🔧 DURING CHANGE**

#### **1. Single File Rule**
```bash
# ✅ ALLOWED - Single file change
git add specific-file.php

# ❌ FORBIDDEN - Multiple files
git add file1.php file2.js file3.blade.php

# ❌ FORBIDDEN - Wildcard adds
git add .
git add *.php
```

#### **2. Atomic Change Rule**
```php
// ✅ ALLOWED - Single logical change
function updateParametersForReport($reportCode) {
    // Change ONLY the placeholder logic
    $perkiraanField = document.getElementById('perkiraan');
    if ($reportCode === '101') {
        $perkiraanField->placeholder = 'Kode Perkiraan';  // ONLY this line changed
    }
}

// ❌ FORBIDDEN - Multiple logical changes
function updateParametersForReport($reportCode) {
    // DON'T change multiple things at once:
    $perkiraanField = document.getElementById('perkiraan');           // Change 1
    $divisiField = document.getElementById('divisi');                 // Change 2
    $perkiraanField->placeholder = 'Kode Perkiraan';                 // Change 3
    $divisiField->value = 'default';                                 // Change 4
}
```

### **🧪 AFTER CHANGE**

#### **1. Immediate Testing Rule**
```bash
# MANDATORY after every change:
./scripts/verify-system-health.sh

# If specific layer affected, test that layer:
# Database change: php artisan tinker -> test query
# Service change: php artisan tinker -> test service
# Controller change: curl API endpoint
# Frontend change: check browser console
```

#### **2. Documentation Update Rule**
```markdown
# MANDATORY update to REAL_TIME_FIX_LOG.md:
### ✅ Testing Results
- **Test Method**: [How tested]
- **Result**: ✅ PASS / ❌ FAIL
- **Evidence**: [Exact output/screenshot]
- **Timestamp**: $(date)
- **Status**: WORKING / FAILED / REVERTED
```

---

## 🚫 **FORBIDDEN PRACTICES**

### **❌ Multi-File Changes**
```bash
# DON'T DO THIS:
git add backend/app/Http/Controllers/LaporanController.php
git add backend/resources/views/laporan/kas-harian.blade.php
git add backend/app/Services/DynamicReportService.php
git commit -m "Fixed multiple issues"
```

### **❌ Multi-Problem Fixes**
```markdown
# DON'T DO THIS:
## Fix #X: Multiple fixes
- Fixed tree navigation
- Updated API endpoint
- Changed CSS styling
- Added new validation
```

### **❌ Batch Testing**
```bash
# DON'T DO THIS:
# Make change 1
# Make change 2
# Make change 3
# Test all changes together
```

### **❌ Batch Documentation**
```markdown
# DON'T DO THIS:
# [Make multiple changes]
# [Test everything at end]
# [Document everything at end]
```

---

## ✅ **CORRECT WORKFLOW EXAMPLE**

### **Fix #1: Tree Navigation Expansion**
```markdown
## Fix #1: [2025-01-21 10:30]
### 🎯 Target
- **Problem**: Tree nodes don't expand when clicked
- **Expected**: Clicking tree parent should show/hide children

### 🔧 Implementation
- **File**: resources/views/laporan/kas-harian.blade.php:387
- **Change**: Added onclick="toggleTreeNode(this)" to tree-parent div
- **Why**: Missing click handler causing no response

### ✅ Testing
- **Test Method**: Browser click test
- **Result**: ✅ PASS
- **Evidence**: Tree expands/collapses correctly
- **Status**: WORKING
- **Checkpoint**: checkpoint-fix-1-tree-navigation
```

### **Fix #2: Label Switching Logic**
```markdown
## Fix #2: [2025-01-21 10:45]
### 🎯 Target
- **Problem**: Perkiraan label doesn't change when switching reports
- **Expected**: Label should change from "Kode Kas" to "Kode Perkiraan"

### 🔧 Implementation
- **File**: resources/views/laporan/kas-harian.blade.php:426
- **Change**: Updated updateParametersForReport() case for '101'
- **Why**: Missing case for Master Perkiraan report code

### ✅ Testing
- **Test Method**: Browser navigation test
- **Result**: ✅ PASS
- **Evidence**: Label changes correctly when switching reports
- **Status**: WORKING
- **Checkpoint**: checkpoint-fix-2-label-switching
```

---

## 🔄 **WORKFLOW AUTOMATION**

### **Pre-Commit Git Hook**
```bash
#!/bin/bash
# .git/hooks/pre-commit

# Check only one file being committed
FILE_COUNT=$(git diff --cached --name-only | wc -l)
if [ $FILE_COUNT -gt 1 ]; then
    echo "❌ BLOCKED: Only one file per commit allowed"
    echo "Files being committed:"
    git diff --cached --name-only | sed 's/^/  - /'
    echo ""
    echo "Split into separate commits:"
    echo "  git reset HEAD"
    echo "  git add specific-file.php"
    echo "  git commit -m 'Fix specific issue'"
    exit 1
fi

# Check if fix log was updated
if ! git diff --cached --quiet dokumentasi/claude/REAL_TIME_FIX_LOG.md; then
    echo "✅ Fix tracking updated"
else
    echo "❌ BLOCKED: Must update REAL_TIME_FIX_LOG.md"
    echo "Add fix documentation before committing"
    exit 1
fi

echo "✅ One-fix-at-a-time compliance verified"
```

### **Fix Counter Script**
```bash
#!/bin/bash
# scripts/count-fixes.sh

echo "📊 Fix Session Statistics"
echo "========================"

# Count fix entries in log
FIX_COUNT=$(grep -c "## Fix #" dokumentasi/claude/REAL_TIME_FIX_LOG.md)
SUCCESS_COUNT=$(grep -c "Status.*WORKING" dokumentasi/claude/REAL_TIME_FIX_LOG.md)
FAIL_COUNT=$(grep -c "Status.*FAILED" dokumentasi/claude/REAL_TIME_FIX_LOG.md)
REVERT_COUNT=$(grep -c "Status.*REVERTED" dokumentasi/claude/REAL_TIME_FIX_LOG.md)

echo "Total Fixes Attempted: $FIX_COUNT"
echo "Successful Fixes: $SUCCESS_COUNT"
echo "Failed Fixes: $FAIL_COUNT"
echo "Reverted Fixes: $REVERT_COUNT"

if [ $FIX_COUNT -gt 0 ]; then
    SUCCESS_RATE=$((SUCCESS_COUNT * 100 / FIX_COUNT))
    echo "Success Rate: $SUCCESS_RATE%"

    if [ $SUCCESS_RATE -ge 90 ]; then
        echo "🎯 EXCELLENT - High success rate"
    elif [ $SUCCESS_RATE -ge 70 ]; then
        echo "✅ GOOD - Acceptable success rate"
    else
        echo "⚠️ POOR - Need to improve methodology"
    fi
fi
```

---

## 📊 **VIOLATION TRACKING**

### **Common Violations**
```markdown
### Violation Type: Multiple Files
- **Date**: 2025-01-21 11:00
- **Files**: controller.php, view.blade.php, service.php
- **Action**: Commit blocked by pre-commit hook
- **Resolution**: Split into 3 separate commits

### Violation Type: Missing Documentation
- **Date**: 2025-01-21 11:15
- **Issue**: Changed file without updating REAL_TIME_FIX_LOG.md
- **Action**: Commit blocked
- **Resolution**: Added fix documentation
```

### **Violation Consequences**
```bash
# Automatic blocks:
- Pre-commit hook prevents multi-file commits
- Missing documentation blocks commits
- Failed tests prevent checkpoints

# Manual reviews:
- Weekly violation review
- Methodology improvement based on patterns
- Additional training if violation rate high
```

---

## 🎯 **SUCCESS METRICS**

### **Daily Targets**
- **Fixes Per Session**: 3-5 (quality over quantity)
- **Success Rate**: >90%
- **Rollback Rate**: <10%
- **Documentation Compliance**: 100%
- **Single-File Compliance**: 100%

### **Quality Indicators**
- Each fix has clear before/after state
- Each fix addresses exactly one problem
- Each fix is independently testable
- Each fix has working rollback procedure
- Git history tells clear story

---

## 🚨 **EMERGENCY EXCEPTIONS**

### **When Multiple Files Allowed**
```
1. Emergency rollback (restore from backup)
2. Initial project setup (not fixes)
3. Configuration updates affecting multiple files
4. Security patches requiring coordinated changes
```

### **Exception Documentation Required**
```markdown
## EXCEPTION: Emergency Rollback
- **Date**: 2025-01-21 12:00
- **Reason**: System completely broken, emergency restore
- **Files Affected**: [list all files]
- **Justification**: Single fix caused cascade failure
- **Resolution**: Restore from checkpoint/working-20250928-160620
```

---

**🎯 ONE-FIX-AT-A-TIME STATUS: ENFORCED & MONITORED**

**✅ Zero tolerance for multi-change commits**