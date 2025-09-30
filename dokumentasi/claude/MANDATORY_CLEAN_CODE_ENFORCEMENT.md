# MANDATORY CLEAN CODE ENFORCEMENT
## Zero Tolerance Protocol for Code Quality Violations

🚨 **ABSOLUTE RULE**: Setiap file baru dan perubahan WAJIB mengikuti clean code principles tanpa pengecualian

---

## 🎯 **ENFORCEMENT PHILOSOPHY**

### **Core Principles**
```
1. Separation of Concerns MANDATORY
2. Single Responsibility ENFORCED
3. DRY (Don't Repeat Yourself) REQUIRED
4. Clean Architecture OBLIGATORY
5. Zero Tolerance for Anti-Patterns
```

### **Quality Gates**
```
Level 1: Technical Validation (Automated)
Level 2: Code Review Validation (Human)
Level 3: User Validation (Experience)
```

---

## 🚫 **ABSOLUTE PROHIBITIONS**

### **❌ NEVER ALLOWED - Automatic Rejection**

#### **CSS Violations**
```html
<!-- ❌ FORBIDDEN -->
<div style="background: white; padding: 15px;">

<!-- ❌ FORBIDDEN -->
<style>
.component { background: white; }
</style>

<!-- ❌ FORBIDDEN -->
<div class="inline-styles" style="color: red;">
```

#### **JavaScript Violations**
```html
<!-- ❌ FORBIDDEN -->
<button onclick="doSomething()">Click</button>

<!-- ❌ FORBIDDEN -->
<script>
function inlineFunction() { }
</script>

<!-- ❌ FORBIDDEN -->
<div onmouseover="handleHover()">
```

#### **Mixed Concerns Violations**
```php
// ❌ FORBIDDEN - Service with view logic
class ReportService {
    public function generateReport() {
        $html = '<div style="color: red">'; // VIOLATION
    }
}

// ❌ FORBIDDEN - Controller with styling
class ReportController {
    public function index() {
        $css = '.report { margin: 10px; }'; // VIOLATION
    }
}
```

---

## ✅ **MANDATORY PATTERNS**

### **View Structure (REQUIRED)**
```php
{{-- components/report-form.blade.php --}}
<div class="report-form">
    <div class="report-form__header">
        <h3 class="report-form__title">{{ $title }}</h3>
    </div>

    <div class="report-form__content">
        {{ $slot }}
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/components/report-form.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/components/report-form.js') }}"></script>
@endpush
```

### **CSS Structure (REQUIRED)**
```css
/* public/css/components/report-form.css */
.report-form {
    /* Component base styles */
    background: var(--surface-color);
    border-radius: var(--border-radius);
    padding: var(--spacing-md);
}

.report-form__header {
    /* Element styles */
    border-bottom: 1px solid var(--border-color);
    margin-bottom: var(--spacing-sm);
}

.report-form__title {
    /* Element styles */
    font-size: var(--font-size-lg);
    font-weight: var(--font-weight-bold);
}

.report-form--compact {
    /* Modifier styles */
    padding: var(--spacing-sm);
}
```

### **JavaScript Structure (REQUIRED)**
```javascript
// public/js/components/report-form.js
class ReportForm {
    constructor(element) {
        this.element = element;
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadInitialData();
    }

    bindEvents() {
        const submitBtn = this.element.querySelector('.report-form__submit');
        submitBtn?.addEventListener('click', this.handleSubmit.bind(this));
    }

    handleSubmit(event) {
        event.preventDefault();
        // Handle submission
    }
}

// Auto-initialization
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.report-form').forEach(element => {
        new ReportForm(element);
    });
});
```

---

## 🔍 **PRE-DEVELOPMENT VALIDATION**

### **Mandatory Checklist (BEFORE writing ANY code)**
```markdown
## Clean Code Pre-Development Checklist

### File Structure Planning
- [ ] CSS will be in separate files (public/css/components/)
- [ ] JavaScript will be in separate files (public/js/components/)
- [ ] Views will contain ONLY HTML structure
- [ ] Components follow single responsibility principle

### Asset Management Planning
- [ ] CSS organization planned (BEM methodology)
- [ ] JavaScript organization planned (Class-based modules)
- [ ] Asset loading strategy defined (@push directives)
- [ ] No inline styles or scripts planned

### Architecture Validation
- [ ] Separation of concerns maintained
- [ ] Single responsibility per file
- [ ] DRY principles applied
- [ ] Reusable components identified

**STOP**: If ANY checkbox is unchecked, DO NOT PROCEED with coding
```

---

## 🧪 **DEVELOPMENT-TIME VALIDATION**

### **Real-Time Validation Protocol**
```bash
# 1. MANDATORY before ANY file edit
echo "## Clean Code Validation - File: $FILE_NAME" >> REAL_TIME_FIX_LOG.md

# 2. Check for violations
if grep -q "style=" "$FILE_NAME"; then
    echo "❌ VIOLATION: Inline CSS detected" >> REAL_TIME_FIX_LOG.md
    exit 1
fi

if grep -q "<script>" "$FILE_NAME"; then
    echo "❌ VIOLATION: Inline JavaScript detected" >> REAL_TIME_FIX_LOG.md
    exit 1
fi

if grep -q "onclick=" "$FILE_NAME"; then
    echo "❌ VIOLATION: Inline event handler detected" >> REAL_TIME_FIX_LOG.md
    exit 1
fi

# 3. Validate structure
echo "✅ Clean code validation passed" >> REAL_TIME_FIX_LOG.md
```

### **Component Creation Protocol**
```bash
# 1. Create component structure
mkdir -p public/css/components
mkdir -p public/js/components

# 2. Create files in correct locations
touch resources/views/components/my-component.blade.php
touch public/css/components/my-component.css
touch public/js/components/my-component.js

# 3. Validate no violations before editing
./scripts/validate-clean-code.sh resources/views/components/my-component.blade.php
```

---

## 📊 **POST-DEVELOPMENT VALIDATION**

### **Mandatory Code Review Checklist**
```markdown
## Clean Code Review Checklist

### Structural Validation
- [ ] No inline CSS (style= attributes)
- [ ] No embedded CSS (<style> tags)
- [ ] No inline JavaScript (onclick= handlers)
- [ ] No embedded JavaScript (<script> tags)
- [ ] CSS in dedicated files
- [ ] JavaScript in dedicated files

### Architecture Validation
- [ ] Single responsibility maintained
- [ ] Separation of concerns enforced
- [ ] DRY principles applied
- [ ] Reusable patterns extracted

### Asset Management Validation
- [ ] @push('styles') used correctly
- [ ] @push('scripts') used correctly
- [ ] BEM naming convention followed
- [ ] Modular JavaScript structure

**MANDATORY**: ALL checkboxes MUST be ✅ before merge
```

---

## 🚨 **VIOLATION DETECTION & RESPONSE**

### **Automated Violation Detection**
```bash
#!/bin/bash
# scripts/detect-clean-code-violations.sh

echo "🔍 Scanning for clean code violations..."

# Check for inline CSS
INLINE_CSS=$(find resources/views -name "*.blade.php" -exec grep -l "style=" {} \;)
if [ ! -z "$INLINE_CSS" ]; then
    echo "❌ INLINE CSS VIOLATIONS:"
    echo "$INLINE_CSS"
    exit 1
fi

# Check for embedded CSS
EMBEDDED_CSS=$(find resources/views -name "*.blade.php" -exec grep -l "<style>" {} \;)
if [ ! -z "$EMBEDDED_CSS" ]; then
    echo "❌ EMBEDDED CSS VIOLATIONS:"
    echo "$EMBEDDED_CSS"
    exit 1
fi

# Check for inline JavaScript
INLINE_JS=$(find resources/views -name "*.blade.php" -exec grep -l "onclick=" {} \;)
if [ ! -z "$INLINE_JS" ]; then
    echo "❌ INLINE JAVASCRIPT VIOLATIONS:"
    echo "$INLINE_JS"
    exit 1
fi

# Check for embedded JavaScript
EMBEDDED_JS=$(find resources/views -name "*.blade.php" -exec grep -l "<script>" {} \;)
if [ ! -z "$EMBEDDED_JS" ]; then
    echo "❌ EMBEDDED JAVASCRIPT VIOLATIONS:"
    echo "$EMBEDDED_JS"
    exit 1
fi

echo "✅ No clean code violations detected"
```

### **Violation Response Protocol**
```markdown
## When Violations Detected:

### Level 1: Immediate Stop
1. STOP all development immediately
2. Document violation in REAL_TIME_FIX_LOG.md
3. Create backup before any changes
4. Plan refactoring approach

### Level 2: Mandatory Refactor
1. Extract inline styles to CSS files
2. Extract inline scripts to JS files
3. Implement proper asset management
4. Validate no functionality breaks

### Level 3: User Validation
1. Test refactored component thoroughly
2. Get explicit user approval
3. Only proceed if user approves
4. Rollback if user rejects
```

---

## 🎯 **ENFORCEMENT METRICS**

### **Success Criteria**
- **0 inline CSS** violations
- **0 embedded CSS** violations
- **0 inline JavaScript** violations
- **0 embedded JavaScript** violations
- **100% external asset** organization
- **100% BEM naming** compliance
- **100% modular JavaScript** structure

### **Quality Gates**
- All new files MUST pass clean code validation
- All existing violations MUST be refactored
- All changes MUST maintain separation of concerns
- All components MUST follow single responsibility

---

## 🛡️ **INTEGRATION WITH EXISTING PROTOCOLS**

### **Combined with User Validation**
```markdown
## Enhanced Validation Protocol

### Technical Validation (Level 1)
- Clean code compliance check
- Separation of concerns validation
- Architecture pattern verification

### User Validation (Level 2)
- Functionality verification
- User experience validation
- Performance perception check

### Combined Success Criteria
- Technical: ✅ Clean code compliant
- User: ✅ Explicitly approved
- Only proceed if BOTH are satisfied
```

---

**🎯 CLEAN CODE ENFORCEMENT STATUS: MANDATORY & ENFORCED**

**✅ Zero tolerance for violations**
**✅ Automated detection implemented**
**✅ Mandatory refactoring protocol established**
**✅ Integration with user validation protocol**