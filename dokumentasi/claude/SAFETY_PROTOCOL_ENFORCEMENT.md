# SAFETY PROTOCOL ENFORCEMENT
## Mandatory Pre-Fix and Post-Fix Procedures

🚨 **ZERO TOLERANCE**: Setiap fix HARUS mengikuti protocol ini tanpa pengecualian

---

## 🛡️ **PRE-FIX MANDATORY PROCEDURES**

### **1. BACKUP REQUIREMENT**
```bash
# WAJIB dijalankan sebelum SETIAP fix
./.safety/backup-before-work.sh

# Verify backup created
ls -la .safety/ | grep $(date +%Y%m%d)

# Document backup info
echo "Pre-fix backup: $(ls -t .safety/backup-before-work-* | head -1)" >> REAL_TIME_FIX_LOG.md
```

### **2. CURRENT STATUS CHECK**
```bash
# Check current branch
git status --porcelain
git log --oneline -1

# Check server status
curl -I http://127.0.0.1:8000 || echo "❌ SERVER DOWN"

# Check API status
curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101/config" | jq .success || echo "❌ API FAILED"

# Document current status in REAL_TIME_FIX_LOG.md
```

### **3. PLAN DOCUMENTATION**
```markdown
# Add to REAL_TIME_FIX_LOG.md BEFORE making change:
## Fix #X: [$(date)]
### 🎯 Target
- **Problem**: [MUST be specific]
- **Expected**: [MUST be testable]

### 🔧 Implementation Plan
- **File**: [exact path]
- **Change**: [exact change]
- **Why**: [technical justification]
- **Test Plan**: [how to verify]
- **Rollback Plan**: [exact rollback command]
```

---

## 🔧 **FIX EXECUTION PROTOCOL**

### **1. ONE-CHANGE-RULE**
```bash
# ❌ FORBIDDEN - Multiple changes
git add file1.php file2.js file3.blade.php

# ✅ REQUIRED - Single change only
git add single-file.php
```

### **2. IMMEDIATE TESTING**
```bash
# After EVERY change, run verification:
./scripts/verify-system-health.sh

# Or manual verification:
curl -I http://127.0.0.1:8000
curl -s "/api/reports/101/config" | jq .success
curl -s "/api/reports/101" | jq .total
```

### **3. RESULT DOCUMENTATION**
```markdown
# Add to REAL_TIME_FIX_LOG.md IMMEDIATELY after change:
### ✅ Testing
- **Test Method**: [curl/browser/tinker]
- **Result**: [✅ PASS / ❌ FAIL]
- **Evidence**: [copy exact output]
- **Timestamp**: $(date)
```

---

## 📊 **POST-FIX MANDATORY PROCEDURES**

### **1. SUCCESS PATH**
```bash
# If fix works:
# 1. Create checkpoint
./.safety/checkpoint-working-state.sh "fix-#X-description"

# 2. Document success
echo "✅ Fix #X successful - checkpoint: $(git log --oneline -1)" >> REAL_TIME_FIX_LOG.md

# 3. Update verification status
echo "- [✅] Fix #X verified and checkpointed" >> REAL_TIME_FIX_LOG.md
```

### **2. FAILURE PATH**
```bash
# If fix fails:
# 1. IMMEDIATE rollback
git restore [changed-file]

# 2. Verify rollback worked
curl -I http://127.0.0.1:8000

# 3. Document failure
echo "❌ Fix #X failed - REVERTED" >> REAL_TIME_FIX_LOG.md

# 4. Analyze why it failed
echo "### Root Cause Analysis" >> REAL_TIME_FIX_LOG.md
echo "- **What went wrong**: [analysis]" >> REAL_TIME_FIX_LOG.md
echo "- **Next approach**: [alternative plan]" >> REAL_TIME_FIX_LOG.md
```

### **3. REFACTOR PATH (SPECIAL PROTOCOL)**
```bash
# For refactors (code reorganization without functionality change):
# 1. Complete all technical testing (Layers 1-5)
# 2. 🚨 MANDATORY USER VALIDATION
echo "## 🚨 USER VALIDATION REQUIRED"
echo "Refactored: [specific component]"
echo "Purpose: [why refactor was needed]"
echo ""
echo "Please test these specific things:"
echo "- [exact functionality to verify]"
echo ""
echo "Does everything work EXACTLY the same?"
echo "Type 'APPROVE' to continue or 'REJECT' to rollback"

# 3. Wait for user decision - NO PROCEEDING without approval
# If APPROVE: create checkpoint and continue
# If REJECT: immediate rollback required
```

---

## 🚨 **ENFORCEMENT MECHANISMS**

### **1. AUTOMATED VALIDATION SCRIPT**
```bash
#!/bin/bash
# scripts/verify-system-health.sh

echo "🔍 System Health Check..."

# 1. Server check
if curl -I http://127.0.0.1:8000 >/dev/null 2>&1; then
    echo "✅ Server responsive"
else
    echo "❌ Server down - ROLLBACK REQUIRED"
    exit 1
fi

# 2. API check
if curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101/config" | jq -e .success >/dev/null 2>&1; then
    echo "✅ API working"
else
    echo "❌ API broken - ROLLBACK REQUIRED"
    exit 1
fi

# 3. Data flow check
if curl -s "http://127.0.0.1:8000/laporan-laporan/api/reports/101" | jq -e .total >/dev/null 2>&1; then
    echo "✅ Data flow working"
else
    echo "❌ Data flow broken - ROLLBACK REQUIRED"
    exit 1
fi

# 4. UI check
if curl -s "http://127.0.0.1:8000/laporan-laporan/laporan-clean" | grep -q "Setting"; then
    echo "✅ UI loading"
else
    echo "❌ UI broken - ROLLBACK REQUIRED"
    exit 1
fi

echo "🎯 All checks passed - System healthy"
```

### **2. GIT PRE-COMMIT HOOK**
```bash
#!/bin/bash
# .git/hooks/pre-commit

# Check if multiple files being committed
FILE_COUNT=$(git diff --cached --name-only | wc -l)
if [ $FILE_COUNT -gt 1 ]; then
    echo "❌ BLOCKED: Only one file per commit allowed"
    echo "Files being committed: $(git diff --cached --name-only | tr '\n' ' ')"
    exit 1
fi

# Check if REAL_TIME_FIX_LOG.md was updated
if ! git diff --cached --quiet dokumentasi/claude/REAL_TIME_FIX_LOG.md; then
    echo "✅ Fix tracking updated"
else
    echo "❌ BLOCKED: REAL_TIME_FIX_LOG.md must be updated with every fix"
    exit 1
fi

echo "✅ Pre-commit checks passed"
```

### **3. SESSION ACCOUNTABILITY**
```bash
# At start of every session:
echo "## Session Start: $(date)" >> REAL_TIME_FIX_LOG.md
echo "- **Starting Checkpoint**: $(git log --oneline -1)" >> REAL_TIME_FIX_LOG.md
echo "- **System Status**: $(./scripts/verify-system-health.sh > /dev/null && echo 'HEALTHY' || echo 'BROKEN')" >> REAL_TIME_FIX_LOG.md

# At end of every session:
echo "## Session End: $(date)" >> REAL_TIME_FIX_LOG.md
echo "- **Final Checkpoint**: $(git log --oneline -1)" >> REAL_TIME_FIX_LOG.md
echo "- **Fixes Applied**: $FIX_COUNT" >> REAL_TIME_FIX_LOG.md
echo "- **Success Rate**: $SUCCESS_RATE%" >> REAL_TIME_FIX_LOG.md
```

---

## 📋 **MANDATORY CHECKLISTS**

### **Pre-Fix Checklist (MUST ALL BE ✅)**
- [ ] Backup created (`./.safety/backup-before-work.sh`)
- [ ] Current status documented in REAL_TIME_FIX_LOG.md
- [ ] System health verified (all 4 checks pass)
- [ ] Fix plan documented with rollback strategy
- [ ] Only ONE file will be changed
- [ ] Test method defined and ready

### **Post-Fix Checklist (MUST ALL BE ✅)**
- [ ] Change implemented (only one file)
- [ ] System health verified (all 4 checks pass)
- [ ] Result documented in REAL_TIME_FIX_LOG.md
- [ ] If refactor: user validation completed
- [ ] If success: checkpoint created
- [ ] If failure: immediate rollback executed
- [ ] Next action documented

### **Post-Refactor Checklist (ADDITIONAL REQUIREMENTS)**
- [ ] User validation requested
- [ ] User tested functionality thoroughly
- [ ] User provided explicit APPROVE/REJECT decision
- [ ] If APPROVED: checkpoint created with user confirmation
- [ ] If REJECTED: immediate rollback executed
- [ ] User feedback documented for future improvements

### **Session End Checklist (MUST ALL BE ✅)**
- [ ] All fixes documented with timestamps
- [ ] Success/failure rate calculated
- [ ] Outstanding issues listed
- [ ] Clean working state (no uncommitted changes)
- [ ] Session summary completed in REAL_TIME_FIX_LOG.md

---

## 🚫 **ABSOLUTE PROHIBITIONS**

### **Never Allowed**
- ❌ Multiple file changes in one commit
- ❌ Changes without backup
- ❌ Changes without documentation
- ❌ Skipping verification checks
- ❌ Trial-error approaches
- ❌ "Let's see what happens" mindset
- ❌ Batch documentation (must be real-time)
- ❌ Continuing after failed verification
- ❌ **Refactors without user validation**
- ❌ **Proceeding after user REJECTS refactor**
- ❌ **Assuming user won't notice refactor changes**

### **Emergency Only**
- ⚠️ Skipping documentation (only if system is completely broken)
- ⚠️ Multiple file restore (only for emergency rollback)

---

## 🎯 **SUCCESS METRICS**

### **Daily Targets**
- **Fix Success Rate**: >90%
- **Rollback Rate**: <10%
- **Documentation Compliance**: 100%
- **Safety Protocol Compliance**: 100%
- **User Validation Compliance (Refactors)**: 100%
- **User Approval Rate (Refactors)**: >80%

### **Quality Indicators**
- All fixes have clear before/after states
- All fixes have working rollback procedures
- No "mystery" changes that can't be explained
- Clean git history with meaningful commits
- All refactors validated by real users
- User experience preserved across refactors
- Zero "hallucination" fixes that make things worse

---

**🛡️ SAFETY PROTOCOL STATUS: ENFORCED & ACTIVE**

**✅ Zero tolerance for protocol violations**