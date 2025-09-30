# CLEAN CODE PATTERNS GUIDE
## Mandatory Patterns for Views, Services, Controllers

🎯 **GOAL**: Establish clean, maintainable, and scalable code patterns dengan separation of concerns

---

## 🎨 **VIEW PATTERNS (Blade Templates)**

### **✅ CORRECT: Clean View Structure**

#### **File: resources/views/components/report-form.blade.php**
```php
{{-- Pure HTML structure - NO styling or logic --}}
<div class="report-form" data-component="report-form">
    <div class="report-form__header">
        <h3 class="report-form__title">{{ $title ?? 'Report Form' }}</h3>
        @if($subtitle)
            <p class="report-form__subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="report-form__content">
        <div class="report-form__fields">
            @foreach($fields as $field)
                <div class="report-form__field">
                    <label class="report-form__label" for="{{ $field['name'] }}">
                        {{ $field['label'] }}
                    </label>
                    <input
                        type="{{ $field['type'] }}"
                        id="{{ $field['name'] }}"
                        name="{{ $field['name'] }}"
                        class="report-form__input"
                        value="{{ $field['value'] ?? '' }}"
                        @if($field['required'] ?? false) required @endif
                    >
                </div>
            @endforeach
        </div>

        <div class="report-form__actions">
            <button type="submit" class="report-form__submit btn btn--primary">
                {{ $submitText ?? 'Submit' }}
            </button>
            <button type="reset" class="report-form__reset btn btn--secondary">
                Reset
            </button>
        </div>
    </div>
</div>

{{-- Styles pushed to head section --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('css/components/report-form.css') }}">
@endpush

{{-- Scripts pushed to footer section --}}
@push('scripts')
<script src="{{ asset('js/components/report-form.js') }}"></script>
@endpush
```

#### **File: public/css/components/report-form.css**
```css
/* Component base styles */
.report-form {
    background: var(--surface-color);
    border-radius: var(--border-radius-md);
    padding: var(--spacing-lg);
    box-shadow: var(--shadow-sm);
    max-width: 600px;
    margin: 0 auto;
}

/* Element styles */
.report-form__header {
    border-bottom: 1px solid var(--border-color);
    margin-bottom: var(--spacing-md);
    padding-bottom: var(--spacing-sm);
}

.report-form__title {
    font-size: var(--font-size-xl);
    font-weight: var(--font-weight-bold);
    color: var(--text-color-primary);
    margin: 0 0 var(--spacing-xs) 0;
}

.report-form__subtitle {
    font-size: var(--font-size-sm);
    color: var(--text-color-secondary);
    margin: 0;
}

.report-form__fields {
    display: grid;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-lg);
}

.report-form__field {
    display: flex;
    flex-direction: column;
}

.report-form__label {
    font-size: var(--font-size-sm);
    font-weight: var(--font-weight-medium);
    color: var(--text-color-primary);
    margin-bottom: var(--spacing-xs);
}

.report-form__input {
    padding: var(--spacing-sm);
    border: 1px solid var(--border-color);
    border-radius: var(--border-radius-sm);
    font-size: var(--font-size-base);
    transition: border-color 0.2s ease;
}

.report-form__input:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 2px var(--color-primary-alpha);
}

.report-form__actions {
    display: flex;
    gap: var(--spacing-sm);
    justify-content: flex-end;
}

/* Button styles (or import from separate button component) */
.btn {
    padding: var(--spacing-sm) var(--spacing-md);
    border: 1px solid transparent;
    border-radius: var(--border-radius-sm);
    font-size: var(--font-size-sm);
    font-weight: var(--font-weight-medium);
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn--primary {
    background: var(--color-primary);
    color: var(--color-white);
    border-color: var(--color-primary);
}

.btn--primary:hover {
    background: var(--color-primary-dark);
    border-color: var(--color-primary-dark);
}

.btn--secondary {
    background: var(--color-secondary);
    color: var(--color-white);
    border-color: var(--color-secondary);
}

.btn--secondary:hover {
    background: var(--color-secondary-dark);
    border-color: var(--color-secondary-dark);
}

/* Responsive design */
@media (max-width: 768px) {
    .report-form {
        padding: var(--spacing-md);
        margin: var(--spacing-sm);
    }

    .report-form__actions {
        flex-direction: column;
    }
}
```

#### **File: public/js/components/report-form.js**
```javascript
/**
 * Report Form Component
 * Handles form validation, submission, and user interactions
 */
class ReportForm {
    constructor(element) {
        this.element = element;
        this.form = element.querySelector('form') || element;
        this.submitBtn = element.querySelector('.report-form__submit');
        this.resetBtn = element.querySelector('.report-form__reset');
        this.fields = element.querySelectorAll('.report-form__input');

        this.init();
    }

    init() {
        this.bindEvents();
        this.setupValidation();
        console.log('ReportForm initialized');
    }

    bindEvents() {
        // Submit handling
        if (this.submitBtn) {
            this.submitBtn.addEventListener('click', this.handleSubmit.bind(this));
        }

        // Reset handling
        if (this.resetBtn) {
            this.resetBtn.addEventListener('click', this.handleReset.bind(this));
        }

        // Field validation
        this.fields.forEach(field => {
            field.addEventListener('blur', this.validateField.bind(this, field));
            field.addEventListener('input', this.clearFieldError.bind(this, field));
        });
    }

    setupValidation() {
        this.validation = {
            required: (value) => value.trim() !== '',
            email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
            minLength: (value, length) => value.length >= length
        };
    }

    handleSubmit(event) {
        event.preventDefault();

        if (this.validateAll()) {
            this.submit();
        }
    }

    handleReset(event) {
        event.preventDefault();
        this.clearErrors();
        this.form.reset();
    }

    validateField(field) {
        const value = field.value;
        const rules = this.getFieldRules(field);
        let isValid = true;

        for (const rule of rules) {
            if (!this.validation[rule.type](value, rule.param)) {
                this.showFieldError(field, rule.message);
                isValid = false;
                break;
            }
        }

        if (isValid) {
            this.clearFieldError(field);
        }

        return isValid;
    }

    validateAll() {
        let isValid = true;

        this.fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    getFieldRules(field) {
        const rules = [];

        if (field.hasAttribute('required')) {
            rules.push({
                type: 'required',
                message: 'This field is required'
            });
        }

        if (field.type === 'email') {
            rules.push({
                type: 'email',
                message: 'Please enter a valid email address'
            });
        }

        return rules;
    }

    showFieldError(field, message) {
        this.clearFieldError(field);

        field.classList.add('report-form__input--error');

        const errorElement = document.createElement('span');
        errorElement.className = 'report-form__error';
        errorElement.textContent = message;

        field.parentNode.appendChild(errorElement);
    }

    clearFieldError(field) {
        field.classList.remove('report-form__input--error');

        const existingError = field.parentNode.querySelector('.report-form__error');
        if (existingError) {
            existingError.remove();
        }
    }

    clearErrors() {
        this.fields.forEach(field => this.clearFieldError(field));
    }

    async submit() {
        const formData = new FormData(this.form);
        const data = Object.fromEntries(formData.entries());

        try {
            this.setSubmitState(true);

            const response = await fetch(this.form.action || '/submit', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                this.handleSuccess(await response.json());
            } else {
                this.handleError('Submission failed');
            }
        } catch (error) {
            this.handleError(error.message);
        } finally {
            this.setSubmitState(false);
        }
    }

    setSubmitState(isSubmitting) {
        if (this.submitBtn) {
            this.submitBtn.disabled = isSubmitting;
            this.submitBtn.textContent = isSubmitting ? 'Submitting...' : 'Submit';
        }
    }

    handleSuccess(data) {
        console.log('Form submitted successfully:', data);
        // Dispatch custom event for other components to listen
        this.element.dispatchEvent(new CustomEvent('form:success', {
            detail: data,
            bubbles: true
        }));
    }

    handleError(message) {
        console.error('Form submission error:', message);
        // Show user-friendly error
        this.element.dispatchEvent(new CustomEvent('form:error', {
            detail: { message },
            bubbles: true
        }));
    }
}

// Auto-initialization
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-component="report-form"]').forEach(element => {
        new ReportForm(element);
    });
});

// Export for manual initialization
window.ReportForm = ReportForm;
```

### **❌ WRONG: Anti-Pattern Example**
```php
{{-- DON'T DO THIS --}}
<div style="background: white; padding: 15px; border-radius: 6px;">
    <h3 onclick="doSomething()" style="color: #333;">Title</h3>

    <style>
    .form-field { margin: 10px; }
    </style>

    <script>
    function doSomething() {
        alert('clicked');
    }
    </script>
</div>
```

---

## ⚙️ **SERVICE PATTERNS**

### **✅ CORRECT: Clean Service Structure**

#### **File: app/Services/ReportGenerationService.php**
```php
<?php

namespace App\Services;

use App\Repositories\ReportRepository;
use App\Data\ReportConfiguration;
use App\Exceptions\ReportGenerationException;
use Illuminate\Support\Collection;

/**
 * Report Generation Service
 *
 * Single responsibility: Generate reports based on configuration
 * NO mixed concerns: pure business logic only
 */
class ReportGenerationService
{
    private ReportRepository $reportRepository;
    private ReportConfigurationService $configService;

    public function __construct(
        ReportRepository $reportRepository,
        ReportConfigurationService $configService
    ) {
        $this->reportRepository = $reportRepository;
        $this->configService = $configService;
    }

    /**
     * Generate report based on code and parameters
     *
     * @param string $reportCode
     * @param array $parameters
     * @return ReportResult
     * @throws ReportGenerationException
     */
    public function generateReport(string $reportCode, array $parameters = []): ReportResult
    {
        // 1. Get and validate configuration
        $config = $this->configService->getConfiguration($reportCode);

        if (!$config) {
            throw new ReportGenerationException("Report configuration not found for code: {$reportCode}");
        }

        // 2. Validate parameters
        $validatedParams = $this->validateParameters($config, $parameters);

        // 3. Execute report query
        $data = $this->executeReportQuery($config, $validatedParams);

        // 4. Process and format data
        $processedData = $this->processReportData($config, $data);

        // 5. Return structured result
        return new ReportResult(
            code: $reportCode,
            data: $processedData,
            columns: $config->getColumns(),
            total: $processedData->count(),
            parameters: $validatedParams,
            generatedAt: now()
        );
    }

    /**
     * Get available reports list
     *
     * @return Collection<ReportConfiguration>
     */
    public function getAvailableReports(): Collection
    {
        return $this->configService->getAllConfigurations();
    }

    /**
     * Validate report parameters against configuration
     *
     * @param ReportConfiguration $config
     * @param array $parameters
     * @return array
     * @throws ReportGenerationException
     */
    private function validateParameters(ReportConfiguration $config, array $parameters): array
    {
        $requiredParams = $config->getRequiredParameters();
        $missingParams = [];

        foreach ($requiredParams as $param) {
            if (!isset($parameters[$param]) || empty($parameters[$param])) {
                $missingParams[] = $param;
            }
        }

        if (!empty($missingParams)) {
            throw new ReportGenerationException(
                'Missing required parameters: ' . implode(', ', $missingParams)
            );
        }

        // Apply default values for optional parameters
        return array_merge($config->getDefaultParameters(), $parameters);
    }

    /**
     * Execute report query with parameters
     *
     * @param ReportConfiguration $config
     * @param array $parameters
     * @return Collection
     */
    private function executeReportQuery(ReportConfiguration $config, array $parameters): Collection
    {
        return $this->reportRepository->executeQuery(
            $config->getQuery(),
            $parameters
        );
    }

    /**
     * Process and format raw report data
     *
     * @param ReportConfiguration $config
     * @param Collection $data
     * @return Collection
     */
    private function processReportData(ReportConfiguration $config, Collection $data): Collection
    {
        return $data->map(function ($row) use ($config) {
            return $this->formatReportRow($config, $row);
        });
    }

    /**
     * Format single report row based on configuration
     *
     * @param ReportConfiguration $config
     * @param array $row
     * @return array
     */
    private function formatReportRow(ReportConfiguration $config, array $row): array
    {
        $formatted = [];

        foreach ($config->getColumns() as $column) {
            $value = $row[$column['field']] ?? null;

            // Apply formatting based on column type
            $formatted[$column['field']] = match($column['type'] ?? 'string') {
                'currency' => number_format($value, 2),
                'percentage' => number_format($value, 2) . '%',
                'date' => $value ? date('Y-m-d', strtotime($value)) : null,
                'datetime' => $value ? date('Y-m-d H:i:s', strtotime($value)) : null,
                default => $value
            };
        }

        return $formatted;
    }
}
```

#### **File: app/Data/ReportResult.php**
```php
<?php

namespace App\Data;

use Illuminate\Support\Collection;
use Carbon\Carbon;

/**
 * Report Result Data Transfer Object
 *
 * Immutable data structure for report results
 */
readonly class ReportResult
{
    public function __construct(
        public string $code,
        public Collection $data,
        public array $columns,
        public int $total,
        public array $parameters,
        public Carbon $generatedAt
    ) {}

    /**
     * Convert to array for API response
     */
    public function toArray(): array
    {
        return [
            'success' => true,
            'code' => $this->code,
            'data' => $this->data->toArray(),
            'columns' => $this->columns,
            'total' => $this->total,
            'parameters' => $this->parameters,
            'generated_at' => $this->generatedAt->toISOString(),
            'pagination' => [
                'current_page' => 1,
                'per_page' => $this->total,
                'total' => $this->total
            ]
        ];
    }

    /**
     * Check if report has data
     */
    public function hasData(): bool
    {
        return $this->total > 0;
    }

    /**
     * Get data for specific column
     */
    public function getColumnData(string $columnField): Collection
    {
        return $this->data->pluck($columnField);
    }
}
```

### **❌ WRONG: Service Anti-Pattern**
```php
// DON'T DO THIS
class BadReportService
{
    public function generateReport($code, $params) {
        // Mixed concerns: HTML generation in service
        $html = '<div style="padding: 10px;">';

        // Mixed concerns: direct echo/output
        echo "Generating report...";

        // Mixed concerns: styling logic
        $css = '.report { background: white; }';

        // No error handling, no validation, no structure
        return DB::select("SELECT * FROM reports WHERE code = '{$code}'");
    }
}
```

---

## 🎮 **CONTROLLER PATTERNS**

### **✅ CORRECT: Clean Controller Structure**

#### **File: app/Http/Controllers/ReportController.php**
```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateReportRequest;
use App\Services\ReportGenerationService;
use App\Http\Resources\ReportResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Report Controller
 *
 * Single responsibility: Handle HTTP requests for reports
 * NO business logic: delegates to services
 * NO view logic: returns data only
 */
class ReportController extends Controller
{
    private ReportGenerationService $reportService;

    public function __construct(ReportGenerationService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Get list of available reports
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $reports = $this->reportService->getAvailableReports();

            return response()->json([
                'success' => true,
                'data' => $reports->toArray(),
                'total' => $reports->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to fetch reports list', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch reports list'
            ], 500);
        }
    }

    /**
     * Generate specific report
     *
     * @param GenerateReportRequest $request
     * @param string $reportCode
     * @return JsonResponse
     */
    public function generate(GenerateReportRequest $request, string $reportCode): JsonResponse
    {
        try {
            $parameters = $request->validated();

            $result = $this->reportService->generateReport($reportCode, $parameters);

            return response()->json($result->toArray());

        } catch (\Exception $e) {
            Log::error('Report generation failed', [
                'report_code' => $reportCode,
                'parameters' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Report generation failed: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get report configuration
     *
     * @param string $reportCode
     * @return JsonResponse
     */
    public function getConfiguration(string $reportCode): JsonResponse
    {
        try {
            $config = $this->reportService->getReportConfiguration($reportCode);

            if (!$config) {
                return response()->json([
                    'success' => false,
                    'message' => 'Report configuration not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $config->toArray()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get report configuration', [
                'report_code' => $reportCode,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get report configuration'
            ], 500);
        }
    }

    /**
     * Show report view (for web interface)
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request)
    {
        // Controller returns view with minimal data
        // ALL business logic is in services
        // NO styling or JavaScript in controller

        return view('reports.show', [
            'pageTitle' => 'Report Generation',
            'apiEndpoint' => route('api.reports.index'),
            'csrfToken' => csrf_token()
        ]);
    }
}
```

#### **File: app/Http/Requests/GenerateReportRequest.php**
```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Generate Report Request
 *
 * Handles validation for report generation parameters
 */
class GenerateReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Add authorization logic here
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'divisi' => 'sometimes|string|max:10',
            'perkiraan' => 'sometimes|string|max:20',
            'periode_awal' => 'sometimes|date',
            'periode_akhir' => 'sometimes|date|after_or_equal:periode_awal',
            'jenis_rupiah' => 'sometimes|string|in:Rupiah,Dollar,Euro',
            'format' => 'sometimes|string|in:json,excel,pdf'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'periode_akhir.after_or_equal' => 'Periode akhir harus setelah atau sama dengan periode awal',
            'jenis_rupiah.in' => 'Jenis rupiah harus salah satu dari: Rupiah, Dollar, Euro'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean and normalize input data
        if ($this->has('periode_awal')) {
            $this->merge([
                'periode_awal' => date('Y-m-d', strtotime($this->periode_awal))
            ]);
        }

        if ($this->has('periode_akhir')) {
            $this->merge([
                'periode_akhir' => date('Y-m-d', strtotime($this->periode_akhir))
            ]);
        }
    }
}
```

### **❌ WRONG: Controller Anti-Pattern**
```php
// DON'T DO THIS
class BadController extends Controller
{
    public function generate($code) {
        // Mixed concerns: HTML in controller
        $html = '<div style="padding: 10px;">Report</div>';

        // Mixed concerns: direct database access
        $data = DB::select("SELECT * FROM reports");

        // Mixed concerns: styling logic
        $css = '.report { background: white; }';

        // Mixed concerns: business logic in controller
        foreach ($data as $row) {
            $row->formatted_amount = number_format($row->amount, 2);
        }

        // Return mixed response
        return view('report', compact('data', 'html', 'css'));
    }
}
```

---

## 🎯 **SUCCESS PATTERNS SUMMARY**

### **Views: Pure Structure**
- ✅ HTML structure only
- ✅ CSS in separate files
- ✅ JavaScript in separate files
- ✅ @push directives for assets
- ✅ BEM naming convention
- ✅ Component-based organization

### **Services: Pure Business Logic**
- ✅ Single responsibility
- ✅ Dependency injection
- ✅ Error handling
- ✅ Input validation
- ✅ Return structured data
- ✅ No mixed concerns

### **Controllers: Pure HTTP Handling**
- ✅ Request/response handling only
- ✅ Delegate to services
- ✅ Validation through form requests
- ✅ Error logging
- ✅ No business logic
- ✅ No view logic

---

**🎯 CLEAN CODE PATTERNS STATUS: DOCUMENTED & READY**

**✅ Comprehensive patterns for all layers**
**✅ Clear examples and anti-patterns**
**✅ Separation of concerns enforced**
**✅ Single responsibility principle applied**