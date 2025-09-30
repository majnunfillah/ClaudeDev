# Universal Dynamic Browse System

**Laravel implementation of Delphi FrmBrows functionality with dynamic kodebrows support**

## 📋 Overview

This system replaces the Delphi `FrmBrows.pas` functionality with a modern, database-driven Laravel implementation that can handle unlimited kodebrows (browse codes) using a single dynamic form and reusable autocomplete component.

## 🏗️ Architecture

### Database Layer
- **Table**: `browse_configurations`
- **Storage**: JSON-based column configurations
- **Flexibility**: Easy to add new kodebrows without code changes

### API Layer
- **Universal Endpoint**: `/api/browse/{kodebrows}`
- **Configuration Endpoint**: `/api/browse/configs`
- **Parameter Support**: Search queries, limits, extra parameters

### Frontend Layer
- **JavaScript Component**: `UniversalAutocomplete` class
- **HTML Integration**: Data attribute support
- **Event System**: Custom events for integration

## 📊 Database Schema

### browse_configurations Table

```sql
CREATE TABLE browse_configurations (
    id BIGINT IDENTITY PRIMARY KEY,
    kodebrows INT UNIQUE NOT NULL,                -- Browse code from Delphi
    name NVARCHAR(255) NOT NULL,                  -- Human readable name
    sql_query TEXT NOT NULL,                      -- SQL query to execute
    columns_config NVARCHAR(MAX) NOT NULL,        -- JSON: headers, widths, types
    search_fields NVARCHAR(MAX),                  -- JSON: searchable fields
    parameters NVARCHAR(MAX),                     -- JSON: additional config
    is_active BIT DEFAULT 1,                      -- Active status
    category NVARCHAR(255),                       -- Category grouping
    description TEXT,                             -- Description
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Column Configuration Structure

```json
{
    "headers": ["Kode", "Nama", "Keterangan"],
    "widths": [15, 30, 50],
    "types": ["text", "text", "text"]
}
```

### Parameters Configuration Structure

```json
{
    "requires_search": true,
    "min_search_length": 2
}
```

## 🎯 Implemented Browse Types

| Kodebrows | Name | Category | Search Required | Description |
|-----------|------|----------|----------------|-------------|
| 11001 | Valas (Currency) | valas | No | Currency/exchange rates |
| 11002 | Gudang (Warehouse) | gudang | No | Warehouse locations |
| 20841 | Perkiraan (Chart of Accounts) | perkiraan | Yes | Chart of accounts |
| 120302 | Barang (Items) | barang | Yes | Inventory items |
| 100403 | Perkiraan Kas | perkiraan | No | Cash accounts |

## 🔌 API Endpoints

### Get Browse Configurations
```http
GET /laporan-laporan/api/browse/configs
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "kodebrows": "11001",
            "name": "Valas (Currency)",
            "category": "valas",
            "description": "Browse untuk mata uang (Currency/Valas)"
        }
    ],
    "total": 5
}
```

### Universal Browse Data
```http
GET /laporan-laporan/api/browse/{kodebrows}?query={search}&limit={limit}
```

**Example:**
```http
GET /laporan-laporan/api/browse/20841?query=kas&limit=10
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "Perkiraan": "1201010",
            "Keterangan": "Kas"
        }
    ],
    "total": 1,
    "config": {
        "kodebrows": "20841",
        "name": "Perkiraan (Chart of Accounts)",
        "category": "perkiraan",
        "columns": {
            "headers": ["Perkiraan", "Keterangan"],
            "widths": [15, 50],
            "types": ["text", "text"]
        },
        "requires_search": true
    },
    "query_info": {
        "search_term": "kas",
        "limit": 50,
        "sql_params_count": 2
    }
}
```

## 💻 JavaScript Component Usage

### Basic HTML Integration

```html
<!-- Auto-initialization with data attributes -->
<input type="text"
       data-universal-autocomplete
       data-kodebrows="20841"
       data-placeholder="Cari perkiraan..."
       name="perkiraan">

<!-- Include the component script -->
<script src="{{ asset('js/components/universal-autocomplete.js') }}"></script>
```

### JavaScript Initialization

```javascript
// Manual initialization
const autocomplete = new UniversalAutocomplete({
    inputElement: document.getElementById('perkiraanInput'),
    kodebrows: 20841,
    placeholder: 'Ketik untuk mencari perkiraan...',
    onSelect: (item) => {
        console.log('Selected account:', item);
        // Handle selection
        document.getElementById('perkiraanKode').value = item.Perkiraan;
        document.getElementById('perkiraanNama').value = item.Keterangan;
    }
});
```

### Advanced Configuration

```javascript
const autocomplete = new UniversalAutocomplete({
    inputElement: document.getElementById('myInput'),
    kodebrows: 11001,
    minSearchLength: 1,
    debounceDelay: 200,
    maxResults: 15,
    onSelect: (item) => {
        // Custom selection handler
        updateForm(item);
    }
});
```

### Event Handling

```javascript
// Listen for selection events
document.addEventListener('universalAutocompleteSelect', function(e) {
    const { item, kodebrows } = e.detail;
    console.log(`Selected from kodebrows ${kodebrows}:`, item);
});
```

## 🛠️ Adding New Browse Types

### 1. Database Configuration

```php
// Add to BrowseConfigurationSeeder.php
[
    'kodebrows' => 12345,
    'name' => 'Customer Browse',
    'category' => 'customer',
    'description' => 'Browse untuk data customer',
    'sql_query' => 'select KodeCust, NamaCust, Alamat from dbCustomer where NamaCust like ? order by KodeCust',
    'columns_config' => [
        'headers' => ['Kode Customer', 'Nama Customer', 'Alamat'],
        'widths' => [15, 40, 45],
        'types' => ['text', 'text', 'text']
    ],
    'search_fields' => ['KodeCust', 'NamaCust'],
    'parameters' => [
        'requires_search' => true,
        'min_search_length' => 2
    ],
    'is_active' => true
]
```

### 2. Run Seeder

```bash
php artisan db:seed --class=BrowseConfigurationSeeder
```

### 3. Use in Forms

```html
<input type="text"
       data-universal-autocomplete
       data-kodebrows="12345"
       data-placeholder="Cari customer..."
       name="customer">
```

## 🔧 Component Methods

### Public Methods

```javascript
// Set kodebrows dynamically
autocomplete.setKodebrows(11002);

// Set/get values
autocomplete.setValue('1201010');
const value = autocomplete.getValue();

// Clear input
autocomplete.clear();

// Destroy component
autocomplete.destroy();
```

### Configuration Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `inputElement` | HTMLElement | null | Target input element |
| `kodebrows` | Number | null | Browse code |
| `onSelect` | Function | () => {} | Selection callback |
| `placeholder` | String | 'Ketik untuk mencari...' | Input placeholder |
| `minSearchLength` | Number | 2 | Minimum search characters |
| `debounceDelay` | Number | 300 | Search delay (ms) |
| `maxResults` | Number | 20 | Maximum results |
| `baseUrl` | String | '/laporan-laporan/api/browse' | API base URL |

## 🎨 Styling

### CSS Classes

```css
.universal-autocomplete-container {
    position: relative;
    display: inline-block;
    width: 100%;
}

.universal-autocomplete-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
}

.universal-autocomplete-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
}

.universal-autocomplete-item.selected {
    background-color: #e3f2fd;
}
```

## 🧪 Testing Examples

### Test All Configurations

```bash
# Get all browse configs
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/configs"

# Test Valas (no search required)
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/11001"

# Test Perkiraan (search required)
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/20841?query=kas"

# Test Gudang
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/11002"

# Test Perkiraan Kas (specific category)
curl -s "http://127.0.0.1:8000/laporan-laporan/api/browse/100403"
```

### JavaScript Testing

```javascript
// Test all browse types
const browseTypes = [11001, 11002, 20841, 120302, 100403];

browseTypes.forEach(kodebrows => {
    const input = document.createElement('input');
    document.body.appendChild(input);

    const autocomplete = new UniversalAutocomplete({
        inputElement: input,
        kodebrows: kodebrows,
        onSelect: (item) => {
            console.log(`Selected from ${kodebrows}:`, item);
        }
    });
});
```

## 🔍 Troubleshooting

### Common Issues

1. **"Browse configuration not found"**
   - Check if kodebrows exists in database
   - Verify is_active = 1
   - Run seeder if configurations missing

2. **"Minimum X characters for search"**
   - Browse type requires search input
   - Check parameters.requires_search configuration
   - Provide query parameter in API call

3. **No results returned**
   - Verify SQL query syntax
   - Check database table exists and has data
   - Test SQL query manually with parameters

4. **JavaScript component not working**
   - Include universal-autocomplete.js script
   - Check browser console for errors
   - Verify data-kodebrows attribute value

### Debug Mode

```javascript
// Enable debug logging
window.UniversalAutocompleteDebug = true;

// Check component state
console.log(autocomplete.isInitialized);
console.log(autocomplete.config);
console.log(autocomplete.currentResults);
```

## 📋 Migration from Delphi

### Mapping Delphi Case Statements

Original Delphi code:
```pascal
case KodeBrows of
    11001: begin
        ViewItem('select a.KodeVls, a.NamaVls, a.Kurs from dbValas a order by a.KodeVls',
                ['Kode', 'Nama Valas', 'Kurs'],
                [10, 30, 10], QuBrows, EditBrows);
    end;
end;
```

Laravel equivalent:
```php
// Stored in database as configuration
[
    'kodebrows' => 11001,
    'sql_query' => 'select a.KodeVls, a.NamaVls, a.Kurs from dbValas a order by a.KodeVls',
    'columns_config' => [
        'headers' => ['Kode', 'Nama Valas', 'Kurs'],
        'widths' => [10, 30, 10],
        'types' => ['text', 'text', 'number']
    ]
]
```

### Migration Checklist

- [ ] Identify all kodebrows used in Delphi application
- [ ] Extract SQL queries from ViewItem/ViewItems calls
- [ ] Map column headers and widths
- [ ] Identify search requirements
- [ ] Create database configurations
- [ ] Test API endpoints
- [ ] Update frontend forms to use new component
- [ ] Remove old Delphi browse form calls

## 🚀 Performance Optimization

### Database Optimization

```sql
-- Add indexes for better performance
CREATE INDEX idx_browse_configurations_kodebrows ON browse_configurations(kodebrows);
CREATE INDEX idx_browse_configurations_category ON browse_configurations(category);
CREATE INDEX idx_browse_configurations_active ON browse_configurations(is_active);
```

### Caching Strategy

```php
// Cache frequently used configurations
$config = Cache::remember("browse_config_{$kodebrows}", 3600, function() use ($kodebrows) {
    return DB::table('browse_configurations')
        ->where('kodebrows', $kodebrows)
        ->where('is_active', true)
        ->first();
});
```

### Frontend Optimization

```javascript
// Implement result caching
const resultCache = new Map();

// Cache configuration per kodebrows
const configCache = new Map();

// Debounce search requests
const debouncedSearch = debounce(searchFunction, 300);
```

## 📈 Future Enhancements

### Planned Features

1. **Multi-select Support**: Allow selecting multiple items
2. **Virtual Scrolling**: Handle large result sets efficiently
3. **Custom Templates**: Configurable item display templates
4. **Offline Support**: Cache results for offline browsing
5. **Export Functions**: Export browse results to Excel/CSV
6. **Admin Interface**: Web UI for managing browse configurations
7. **Permission System**: User-based access control per kodebrows
8. **Audit Trail**: Track browse usage and selections

### Extension Points

```javascript
// Custom formatter
autocomplete.setItemFormatter((item, config) => {
    return `<div class="custom-item">${item.name}</div>`;
});

// Custom filter
autocomplete.setResultFilter((results, query) => {
    return results.filter(item => customLogic(item, query));
});

// Custom validator
autocomplete.setValidator((item) => {
    return item.isValid === true;
});
```

---

**📅 Created**: September 28, 2025
**📝 Version**: 1.0
**👥 Team**: DAPEN ERP Development
**🔄 Status**: Complete Implementation