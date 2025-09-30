# MANDATORY CLEAN CODE CHECKLIST
## Required Validation Before ANY Development

🚨 **ABSOLUTE REQUIREMENT**: Checklist ini WAJIB digunakan sebelum, selama, dan setelah development

---

## 📋 **PRE-DEVELOPMENT CHECKLIST**

### **🔍 Planning Phase (MANDATORY)**
```markdown
## Clean Code Planning Checklist

### Architecture Planning
- [ ] Components akan terpisah dari styling (NO inline CSS)
- [ ] Logic akan terpisah dari presentation (NO inline JS)
- [ ] Single responsibility per file planned
- [ ] Asset organization strategy defined

### File Structure Planning
- [ ] CSS files location planned: public/css/components/
- [ ] JavaScript files location planned: public/js/components/
- [ ] View files akan contain ONLY HTML structure
- [ ] @push directives strategy planned

### Naming Convention Planning
- [ ] BEM naming convention akan digunakan (.component__element--modifier)
- [ ] JavaScript class naming planned (ComponentName)
- [ ] File naming convention planned (component-name.css)

**STOP**: Jika ada checkbox yang belum ✅, JANGAN MULAI coding
```

---

## 🔧 **DEVELOPMENT-TIME CHECKLIST**

### **🚨 Before Creating ANY New File**
```bash
# 1. Run clean code validation on project
./scripts/validate-clean-code.sh

# 2. If violations found, STOP and fix first
# 3. Only proceed if validation passes
```

### **📝 While Writing Code (REAL-TIME)**
```markdown
## Real-Time Development Checklist

### For Every Line of Code
- [ ] NO inline styles (style= attributes)
- [ ] NO inline JavaScript (onclick= handlers)
- [ ] NO embedded CSS (<style> tags)
- [ ] NO embedded JavaScript (<script> tags)
- [ ] Single responsibility maintained

### For Every Component
- [ ] HTML structure ONLY in .blade.php
- [ ] CSS in separate .css file
- [ ] JavaScript in separate .js file
- [ ] @push('styles') for CSS inclusion
- [ ] @push('scripts') for JS inclusion

### For Every Function/Method
- [ ] Single responsibility principle
- [ ] No mixed concerns (logic + presentation)
- [ ] Clear naming conventions
- [ ] Proper separation of concerns
```

---

## ✅ **POST-DEVELOPMENT CHECKLIST**

### **🧪 Technical Validation (MANDATORY)**
```bash
# 1. MANDATORY clean code validation
./scripts/validate-clean-code.sh

# Expected output: "✅ CLEAN CODE COMPLIANT"
# If violations found: IMMEDIATE refactoring required
```

### **🔍 Code Review Validation**
```markdown
## Code Review Checklist

### File Structure Review
- [ ] All CSS in public/css/components/ directory
- [ ] All JavaScript in public/js/components/ directory
- [ ] Views contain ONLY HTML structure
- [ ] No mixing of concerns in any file

### Quality Review
- [ ] BEM naming convention followed
- [ ] Modular JavaScript structure
- [ ] Reusable components created
- [ ] DRY principles applied

### Architecture Review
- [ ] Single responsibility per file
- [ ] Separation of concerns maintained
- [ ] Clean architecture principles followed
- [ ] No anti-patterns introduced
```

### **👤 User Validation (MANDATORY)**
```markdown
## User Validation for Clean Code Changes

### User Testing Protocol
- [ ] User tests functionality after refactoring
- [ ] Performance feels the same or better
- [ ] Visual appearance identical
- [ ] No functional regression

### User Approval Required
- [ ] User explicitly approves: "APPROVE"
- [ ] If user rejects: immediate rollback
- [ ] Document user feedback
- [ ] Only proceed if approved
```

---

## 🚫 **VIOLATION RESPONSE PROTOCOL**

### **If Clean Code Violations Detected**
```markdown
## Violation Response Checklist

### Immediate Actions (REQUIRED)
- [ ] STOP all development immediately
- [ ] Document violation in REAL_TIME_FIX_LOG.md
- [ ] Create backup before any changes
- [ ] Plan refactoring approach

### Refactoring Actions (MANDATORY)
- [ ] Extract inline styles to CSS files
- [ ] Extract inline scripts to JS files
- [ ] Implement proper @push directives
- [ ] Validate separation of concerns

### Validation Actions (REQUIRED)
- [ ] Re-run ./scripts/validate-clean-code.sh
- [ ] Ensure 0 violations before proceeding
- [ ] Get user validation for changes
- [ ] Document refactoring in real-time
```

---

## 📊 **QUALITY GATES**

### **Gate 1: Technical Compliance**
```bash
# MUST PASS: Clean code validation
./scripts/validate-clean-code.sh
# Expected: "✅ CLEAN CODE COMPLIANT"
```

### **Gate 2: Architecture Compliance**
```markdown
- [ ] Single responsibility principle
- [ ] Separation of concerns
- [ ] DRY principles
- [ ] Clean architecture patterns
```

### **Gate 3: User Validation**
```markdown
- [ ] User has tested functionality
- [ ] User explicitly approved changes
- [ ] No functionality regression
- [ ] Performance maintained
```

### **Gate 4: Documentation Compliance**
```markdown
- [ ] All changes documented in real-time
- [ ] Clean code decisions documented
- [ ] User feedback recorded
- [ ] Refactoring rationale documented
```

---

## 🎯 **SUCCESS METRICS**

### **Required Metrics (100% Compliance)**
- **0 inline CSS** violations
- **0 embedded CSS** violations
- **0 inline JavaScript** violations
- **0 embedded JavaScript** violations
- **100% external asset** organization
- **100% BEM naming** compliance
- **100% separation** of concerns
- **100% user approval** for changes

### **Quality Indicators**
- Clean code validation passes: ✅
- User validation passes: ✅
- Documentation complete: ✅
- Architecture compliance: ✅

---

## 🔄 **INTEGRATION WITH EXISTING PROTOCOLS**

### **Combined Protocol Workflow**
```markdown
## Complete Development Protocol

### Phase 1: Planning
- [ ] Clean code planning checklist
- [ ] TodoWrite task breakdown
- [ ] Safety backup preparation

### Phase 2: Development
- [ ] Real-time clean code validation
- [ ] Single change at a time
- [ ] Immediate documentation

### Phase 3: Validation
- [ ] Technical clean code validation
- [ ] User experience validation
- [ ] Documentation completion

### Phase 4: Approval
- [ ] Clean code compliance: ✅
- [ ] User approval: "APPROVE"
- [ ] Ready for next change
```

---

## 📚 **REFERENCE MATERIALS**

### **Required Reading**
- [MANDATORY_CLEAN_CODE_ENFORCEMENT.md](MANDATORY_CLEAN_CODE_ENFORCEMENT.md)
- [CLEAN_CODE_VIOLATIONS_AUDIT.md](CLEAN_CODE_VIOLATIONS_AUDIT.md)
- [MANDATORY_USER_VALIDATION_PROTOCOL.md](MANDATORY_USER_VALIDATION_PROTOCOL.md)

### **Validation Tools**
- `./scripts/validate-clean-code.sh` - Automated violation detection
- `./scripts/verify-system-health.sh` - System health check
- User validation templates

---

**🎯 CLEAN CODE CHECKLIST STATUS: MANDATORY & ENFORCED**

**✅ Zero tolerance for violations**
**✅ Integrated with user validation**
**✅ Real-time enforcement protocol**
**✅ Comprehensive quality gates**