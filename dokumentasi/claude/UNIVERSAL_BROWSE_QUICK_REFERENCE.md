# Universal Browse System - Quick Reference

## 🚀 Quick Start

### 1. Simple HTML Usage
```html
<input type="text"
       data-universal-autocomplete
       data-kodebrows="20841"
       data-placeholder="Cari perkiraan..."
       name="perkiraan">

<script src="{{ asset('js/components/universal-autocomplete.js') }}"></script>
```

### 2. JavaScript Usage
```javascript
const autocomplete = new UniversalAutocomplete({
    inputElement: document.getElementById('myInput'),
    kodebrows: 11001,
    onSelect: (item) => console.log('Selected:', item)
});
```

## 📋 Available Browse Types

| Kodebrows | Name | Search Required | Example Usage |
|-----------|------|----------------|---------------|
| `11001` | Valas (Currency) | ❌ | Currency selection |
| `11002` | Gudang (Warehouse) | ❌ | Warehouse selection |
| `20841` | Perkiraan (Chart of Accounts) | ✅ | Account selection |
| `120302` | Barang (Items) | ✅ | Item selection |
| `100403` | Perkiraan Kas | ❌ | Cash account selection |

## 🔌 API Endpoints

```bash
# Get all configurations
GET /laporan-laporan/api/browse/configs

# Get browse data
GET /laporan-laporan/api/browse/{kodebrows}?query=search&limit=20
```

## 🛠️ Common Patterns

### Form Integration
```html
<div class="form-group">
    <label>Perkiraan</label>
    <input type="text"
           data-universal-autocomplete
           data-kodebrows="20841"
           name="perkiraan_kode"
           class="form-control">
    <input type="hidden" name="perkiraan_nama" id="perkiraanNama">
</div>

<script>
document.querySelector('[data-kodebrows="20841"]')
    .addEventListener('universalAutocompleteSelect', function(e) {
        const item = e.detail.item;
        document.getElementById('perkiraanNama').value = item.Keterangan;
    });
</script>
```

### Dynamic Kodebrows
```javascript
// Change browse type dynamically
autocomplete.setKodebrows(11002); // Switch to Gudang

// Get current value
const currentValue = autocomplete.getValue();

// Clear selection
autocomplete.clear();
```

### Multiple Autocompletes
```html
<!-- Currency -->
<input data-universal-autocomplete data-kodebrows="11001" name="currency">

<!-- Warehouse -->
<input data-universal-autocomplete data-kodebrows="11002" name="warehouse">

<!-- Account -->
<input data-universal-autocomplete data-kodebrows="20841" name="account">
```

## 🎯 Adding New Browse Type

### 1. Add to Seeder
```php
// backend/database/seeders/BrowseConfigurationSeeder.php
[
    'kodebrows' => 12345,
    'name' => 'Customer Browse',
    'category' => 'customer',
    'sql_query' => 'select KodeCust, NamaCust from dbCustomer where NamaCust like ? order by KodeCust',
    'columns_config' => [
        'headers' => ['Kode', 'Nama Customer'],
        'widths' => [15, 40],
        'types' => ['text', 'text']
    ],
    'search_fields' => ['KodeCust', 'NamaCust'],
    'parameters' => ['requires_search' => true],
    'is_active' => true
]
```

### 2. Run Seeder
```bash
cd backend && php artisan db:seed --class=BrowseConfigurationSeeder
```

### 3. Use in Form
```html
<input data-universal-autocomplete data-kodebrows="12345" name="customer">
```

## 🧪 Testing Commands

```bash
# Test all configurations
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/configs"

# Test specific browse types
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/11001"
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/20841?query=kas"
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/100403"
```

## 🔧 Configuration Options

```javascript
new UniversalAutocomplete({
    inputElement: element,        // Required: Target input
    kodebrows: 20841,            // Required: Browse code
    placeholder: 'Search...',     // Input placeholder
    minSearchLength: 2,          // Minimum search length
    debounceDelay: 300,          // Search delay (ms)
    maxResults: 20,              // Max results shown
    onSelect: (item) => {},      // Selection callback
});
```

## 🎨 CSS Classes

```css
.universal-autocomplete-container  /* Main container */
.universal-autocomplete-dropdown   /* Dropdown list */
.universal-autocomplete-item       /* Individual items */
.universal-autocomplete-item.selected /* Selected item */
```

## 🚨 Troubleshooting

| Problem | Solution |
|---------|----------|
| "Browse configuration not found" | Check kodebrows exists in database |
| "Minimum X characters for search" | Provide search query for search-required types |
| Component not initializing | Include script and check data attributes |
| No results | Verify database connection and table data |

## 📱 Integration Examples

### With Existing Perkiraan Input
```javascript
// Replace existing perkiraan autocomplete
document.getElementById('oldPerkiraanInput').style.display = 'none';

const newInput = document.createElement('input');
newInput.name = 'perkiraan';
newInput.setAttribute('data-universal-autocomplete', '');
newInput.setAttribute('data-kodebrows', '20841');

document.getElementById('oldPerkiraanInput').parentNode.appendChild(newInput);
initUniversalAutocompleteFromData(newInput);
```

### With Form Validation
```javascript
const autocomplete = new UniversalAutocomplete({
    inputElement: document.getElementById('perkiraanInput'),
    kodebrows: 20841,
    onSelect: (item) => {
        // Clear validation errors
        document.getElementById('perkiraanInput').classList.remove('is-invalid');

        // Set hidden fields
        document.getElementById('perkiraanKode').value = item.Perkiraan;
        document.getElementById('perkiraanNama').value = item.Keterangan;

        // Trigger validation
        validateForm();
    }
});
```

---

**📅 Quick Reference**: Universal Dynamic Browse System
**🔗 Full Documentation**: [UNIVERSAL_DYNAMIC_BROWSE_SYSTEM.md](UNIVERSAL_DYNAMIC_BROWSE_SYSTEM.md)