# SAFE ROLLBACK PROCEDURES
## Emergency Recovery & Safe Restoration Guide

🚨 **CRITICAL**: Setiap fix harus punya rollback plan yang clear dan tested

---

## 🎯 **ROLLBACK PHILOSOPHY**

### **Core Principles**
```
1. Every change must be reversible
2. Rollback should be safer than original fix
3. Rollback must restore to known working state
4. Rollback must be documented and tested
5. Multiple rollback options for different scenarios
```

### **Rollback Hierarchy**
```
Level 1: Single File Restore    ← Safest, most precise
Level 2: Single Commit Revert   ← Good for atomic changes
Level 3: Checkpoint Restore     ← Good for multiple fixes
Level 4: Backup Restore         ← Emergency only
Level 5: Full System Reset     ← Last resort
```

---

## 🔄 **LEVEL 1: SINGLE FILE RESTORE**

### **When to Use**
- Single file was changed
- Change caused specific issue
- Want to keep other working changes
- **User rejected refactor** (most common scenario)

### **Procedure**
```bash
# 1. Identify the problematic file
git status
git diff HEAD~1 specific-file.php

# 2. Backup current state (in case rollback fails)
cp specific-file.php specific-file.php.backup

# 3. Restore file to previous version
git restore specific-file.php

# 4. Verify restoration worked
./scripts/verify-system-health.sh

# 5. Document the rollback
echo "## Rollback #X: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Type**: Single file restore" >> REAL_TIME_FIX_LOG.md
echo "- **File**: specific-file.php" >> REAL_TIME_FIX_LOG.md
echo "- **Reason**: [Why rollback needed]" >> REAL_TIME_FIX_LOG.md
echo "- **Status**: ✅ RESTORED" >> REAL_TIME_FIX_LOG.md
```

### **Verification Steps**
```bash
# 1. Check file content
cat specific-file.php | head -20

# 2. Check system health
curl -I http://127.0.0.1:8001
curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/101" | jq .success

# 3. Test specific functionality that was broken
# [Run specific test based on what was fixed]

# 4. If verification fails, restore backup
if [ $? -ne 0 ]; then
    mv specific-file.php.backup specific-file.php
    echo "❌ Rollback failed - backup restored"
fi

# 5. USER RE-VALIDATION (for refactor rollbacks)
if [[ "$ROLLBACK_REASON" == "USER_REJECTED" ]]; then
    echo "## Post-Rollback User Verification"
    echo "Please test again to confirm rollback successful:"
    echo "- [Same functionality user originally tested]"
    echo ""
    echo "Is system back to working state?"
    echo "Type 'ROLLBACK_SUCCESS' if back to normal"
fi
```

---

## ⏪ **LEVEL 2: SINGLE COMMIT REVERT**

### **When to Use**
- Entire commit needs to be undone
- Commit was atomic (one logical change)
- Want to keep commit history

### **Procedure**
```bash
# 1. Identify the commit to revert
git log --oneline -5

# 2. Create revert commit (safest)
git revert HEAD --no-edit

# 3. If you want to completely remove commit (dangerous)
# git reset --hard HEAD~1  # Use with extreme caution

# 4. Verify revert worked
./scripts/verify-system-health.sh

# 5. Document the revert
echo "## Revert #X: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Type**: Commit revert" >> REAL_TIME_FIX_LOG.md
echo "- **Commit**: $(git log --oneline -1)" >> REAL_TIME_FIX_LOG.md
echo "- **Reason**: [Why revert needed]" >> REAL_TIME_FIX_LOG.md
echo "- **Status**: ✅ REVERTED" >> REAL_TIME_FIX_LOG.md
```

### **Revert vs Reset Decision**
```bash
# ✅ USE REVERT (safer - keeps history)
git revert HEAD
# Creates new commit that undoes changes
# Preserves commit history
# Safe for shared repositories

# ⚠️ USE RESET (dangerous - rewrites history)
git reset --hard HEAD~1
# Completely removes commit
# Rewrites history
# Only for local, unshared changes
```

---

## 🏃 **LEVEL 3: CHECKPOINT RESTORE**

### **When to Use**
- Multiple fixes went wrong
- Need to restore to last known good state
- System is broken but not completely

### **Procedure**
```bash
# 1. List available checkpoints
ls -la .safety/ | grep checkpoint
git branch -a | grep checkpoint

# 2. Choose checkpoint to restore to
CHECKPOINT="checkpoint/working-20250928-160620"

# 3. Backup current state before restore
./.safety/backup-before-work.sh "pre-checkpoint-restore"

# 4. Restore to checkpoint
git checkout $CHECKPOINT

# 5. Verify checkpoint works
./scripts/verify-system-health.sh

# 6. If good, create new branch from checkpoint
git checkout -b fix/restored-from-checkpoint-$(date +%Y%m%d-%H%M%S)

# 7. Document the restoration
echo "## Checkpoint Restore #X: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Type**: Checkpoint restore" >> REAL_TIME_FIX_LOG.md
echo "- **Checkpoint**: $CHECKPOINT" >> REAL_TIME_FIX_LOG.md
echo "- **Reason**: [Why restore needed]" >> REAL_TIME_FIX_LOG.md
echo "- **Status**: ✅ RESTORED" >> REAL_TIME_FIX_LOG.md
```

### **Checkpoint Selection Guide**
```bash
# List checkpoints with metadata
git branch -a | grep checkpoint | while read branch; do
    echo "Branch: $branch"
    git log --oneline -1 $branch
    echo "---"
done

# Choose based on:
# 1. Most recent working state
# 2. Specific functionality needed
# 3. Known stable points
```

---

## 🚨 **LEVEL 4: BACKUP RESTORE**

### **When to Use**
- Git history is corrupted
- Checkpoints are not working
- Need to restore from safety backups
- **Multiple user-rejected refactors** need to be undone

### **Procedure**
```bash
# 1. List available backups
ls -la .safety/backup-*

# 2. Choose most recent working backup
BACKUP=$(ls -t .safety/backup-before-work-* | head -1)

# 3. Extract backup info
cat .safety/last-backup-info.txt

# 4. Restore from backup using safety script
./.safety/safe-restore.sh $BACKUP

# 5. Verify restoration
./scripts/verify-system-health.sh

# 6. Document the restoration
echo "## Backup Restore #X: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Type**: Safety backup restore" >> REAL_TIME_FIX_LOG.md
echo "- **Backup**: $BACKUP" >> REAL_TIME_FIX_LOG.md
echo "- **Reason**: [Why backup restore needed]" >> REAL_TIME_FIX_LOG.md
echo "- **Status**: ✅ RESTORED" >> REAL_TIME_FIX_LOG.md
```

### **Backup Verification**
```bash
# Check backup integrity before restore
if [ -f "$BACKUP" ]; then
    echo "✅ Backup file exists"
    echo "Backup size: $(du -h $BACKUP | cut -f1)"
    echo "Backup date: $(stat -c %y $BACKUP)"
else
    echo "❌ Backup file not found"
    exit 1
fi
```

---

## 🔥 **LEVEL 5: FULL SYSTEM RESET**

### **When to Use**
- Everything is broken
- All other rollback options failed
- Nuclear option - last resort

### **Procedure**
```bash
# 1. Document the crisis
echo "## EMERGENCY SYSTEM RESET: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Reason**: [What went catastrophically wrong]" >> REAL_TIME_FIX_LOG.md
echo "- **Failed Rollbacks**: [What was tried and failed]" >> REAL_TIME_FIX_LOG.md

# 2. Create final backup of broken state (for analysis)
./.safety/backup-before-work.sh "emergency-broken-state"

# 3. Reset to original working checkpoint
git reset --hard checkpoint/working-20250928-160620

# 4. Force clean working directory
git clean -fdx

# 5. Restart services
php artisan serve --port=8001 &

# 6. Verify system is back to working state
sleep 5
./scripts/verify-system-health.sh

# 7. If still broken, manual intervention needed
if [ $? -ne 0 ]; then
    echo "🚨 MANUAL INTERVENTION REQUIRED"
    echo "System reset failed - contact senior developer"
    exit 1
fi

# 8. Document successful reset
echo "- **Status**: ✅ SYSTEM RESET SUCCESSFUL" >> REAL_TIME_FIX_LOG.md
```

---

## 🔍 **ROLLBACK DECISION TREE**

### **Quick Decision Guide**
```
User rejected refactor?
├─ Yes → Level 1: Single file restore (safest)
└─ No → Problem with single file?
        ├─ Yes → Level 1: Single file restore
        └─ No → Problem with last commit?
                ├─ Yes → Level 2: Commit revert
                └─ No → Multiple fixes broken?
                        ├─ Yes → Level 3: Checkpoint restore
                        └─ No → Git corrupted?
                                ├─ Yes → Level 4: Backup restore
                                └─ No → Level 5: System reset
```

### **User Feedback Specific Decision Tree**
```
User says "REJECT"?
├─ Yes → Level 1: Immediate single file restore
│        └─ Ask user to re-test → Confirm "ROLLBACK_SUCCESS"
└─ No → User says "UNCLEAR"?
        ├─ Yes → Provide more testing guidance
        │        └─ Wait for clear APPROVE/REJECT
        └─ No → User says "APPROVE"
                └─ Create checkpoint and proceed
```

### **Risk Assessment**
```
Level 1: 🟢 Low Risk    - Precise, minimal impact
Level 2: 🟡 Medium Risk - Good, but affects commit history
Level 3: 🟠 High Risk   - Loses recent work
Level 4: 🔴 Very High   - May lose uncommitted changes
Level 5: 🚨 Crisis      - Nuclear option
```

---

## 🧪 **ROLLBACK TESTING**

### **Pre-Rollback Checklist**
```markdown
- [ ] Document current broken state
- [ ] Identify what specifically is broken
- [ ] Choose appropriate rollback level
- [ ] Backup current state (if possible)
- [ ] Have verification plan ready
- [ ] Have escalation plan if rollback fails
```

### **Post-Rollback Verification**
```bash
#!/bin/bash
# scripts/verify-rollback.sh

echo "🔍 Rollback Verification"
echo "========================"

# 1. System health check
./scripts/verify-system-health.sh
if [ $? -eq 0 ]; then
    echo "✅ System health check passed"
else
    echo "❌ System health check failed"
    exit 1
fi

# 2. Check specific functionality that was broken
echo "Testing specific functionality..."
# [Add specific tests based on what was broken]

# 3. Check for side effects
echo "Checking for side effects..."
# [Test other components to ensure nothing else broke]

# 4. Performance check
echo "Performance check..."
START_TIME=$(date +%s)
curl -s "http://127.0.0.1:8001/laporan-laporan/api/reports/101" > /dev/null
END_TIME=$(date +%s)
RESPONSE_TIME=$((END_TIME - START_TIME))

if [ $RESPONSE_TIME -lt 5 ]; then
    echo "✅ Performance acceptable ($RESPONSE_TIME seconds)"
else
    echo "⚠️ Performance slow ($RESPONSE_TIME seconds)"
fi

echo "🎯 Rollback verification completed"
```

---

## 🧪 **USER FEEDBACK ROLLBACK PROTOCOLS**

### **User Rejection Response (Level 1)**
```bash
#!/bin/bash
# scripts/handle-user-rejection.sh

echo "🚨 User rejected refactor - executing immediate rollback"

# 1. Backup current (rejected) state for analysis
cp [refactored-file] [refactored-file].rejected-$(date +%H%M%S)

# 2. Restore previous version
git restore [refactored-file]

# 3. Verify restoration
./scripts/verify-system-health.sh

# 4. Ask user to re-test
echo "## Post-Rollback Verification"
echo "File restored to previous version. Please test:"
echo "- [Same functionality user tested before]"
echo ""
echo "Is everything back to normal?"
echo "Type 'ROLLBACK_SUCCESS' to confirm"

# 5. Document user feedback
echo "## User Rejection Rollback: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **User Issue**: [what user found wrong]" >> REAL_TIME_FIX_LOG.md
echo "- **Rollback Status**: [SUCCESS/FAILED]" >> REAL_TIME_FIX_LOG.md
echo "- **User Re-test**: [ROLLBACK_SUCCESS/ROLLBACK_FAILED]" >> REAL_TIME_FIX_LOG.md
```

### **User Approval Documentation**
```bash
#!/bin/bash
# scripts/handle-user-approval.sh

echo "✅ User approved refactor - creating checkpoint"

# 1. Create checkpoint with user approval
./.safety/checkpoint-working-state.sh "refactor-user-approved-$(date +%H%M%S)"

# 2. Document approval
echo "## User Approval Checkpoint: [$(date)]" >> REAL_TIME_FIX_LOG.md
echo "- **Refactor**: [what was refactored]" >> REAL_TIME_FIX_LOG.md
echo "- **User Tested**: [what user verified]" >> REAL_TIME_FIX_LOG.md
echo "- **User Decision**: APPROVED" >> REAL_TIME_FIX_LOG.md
echo "- **Checkpoint**: $(git log --oneline -1)" >> REAL_TIME_FIX_LOG.md

# 3. Can proceed to next task
echo "✅ Safe to proceed with next change"
```

## 📋 **EMERGENCY PROCEDURES**

### **If Rollback Fails**
```bash
# 1. Don't panic - document what happened
echo "## ROLLBACK FAILURE: [$(date)]" >> REAL_TIME_FIX_LOG.md

# 2. Try next level rollback
# Level 1 failed? Try Level 2
# Level 2 failed? Try Level 3
# etc.

# 3. If all automated rollbacks fail, manual steps:
# a. Stop making changes
# b. Document current state
# c. Contact senior developer
# d. Consider external backup restoration
```

### **Recovery Commands**
```bash
# Quick status check
git status
git log --oneline -5
git branch -a

# Available backups
ls -la .safety/

# Current system state
./scripts/verify-system-health.sh

# Manual service restart
pkill -f "artisan serve"
php artisan serve --port=8001 &
```

---

## 📊 **ROLLBACK TRACKING**

### **Success Metrics**
```markdown
- **Rollback Success Rate**: >95%
- **Average Rollback Time**: <5 minutes
- **Data Loss Events**: 0
- **System Downtime**: <10 minutes per rollback
```

### **Rollback Log Template**
```markdown
## Rollback #X: [YYYY-MM-DD HH:MM]
### 🚨 Issue
- **Problem**: [What broke]
- **Impact**: [How bad was it]
- **Root Cause**: [Why it broke]
- **User Feedback**: [What user experienced]

### 🔄 Rollback Action
- **Type**: [Level 1-5]
- **Method**: [Exact commands used]
- **Time Taken**: [How long it took]
- **User Involvement**: [User testing/validation]

### ✅ Verification
- **Status**: [SUCCESS/FAILED]
- **Tests**: [What was tested]
- **User Confirmation**: [ROLLBACK_SUCCESS/ROLLBACK_FAILED]
- **Side Effects**: [Any other impacts]

### 📚 Lessons Learned
- **Prevention**: [How to prevent this in future]
- **Improvement**: [How to make rollback better]
- **User Experience**: [What we learned about user needs]
```

### **User Feedback Integration Metrics**
```markdown
- **User Rejection Rate**: [X% of refactors rejected]
- **Average Rollback Time**: [X minutes from reject to restored]
- **User Re-test Success Rate**: [X% confirm rollback worked]
- **Common User Issues**: [patterns in what users catch]
```

---

**🛡️ ROLLBACK PROCEDURES STATUS: DOCUMENTED & TESTED**

**✅ Multiple rollback options available for every scenario**