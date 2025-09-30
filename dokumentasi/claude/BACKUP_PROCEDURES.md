# BACKUP PROCEDURES DOCUMENTATION

## 📋 Overview

Dokumentasi prosedur backup untuk project DAPEN-KA, mencakup session backup (Claude-related files) dan masterfile backup (essential Laravel files).

## 🔄 Session Backup Procedure

### Purpose
Backup semua file yang berhubungan dengan Claude context, dokumentasi, dan development tools.

### Command Sequence

```bash
# 1. Create timestamped backup folder
mkdir -p "dokumentasi/claude/backup-session-$(date +%Y%m%d_%H%M%S)"

# 2. Set backup folder variable (adjust timestamp as needed)
BACKUP_FOLDER="dokumentasi/claude/backup-session-20250928_014801"

# 3. Copy all .md files from dokumentasi/claude
cp -r dokumentasi/claude/*.md $BACKUP_FOLDER/

# 4. Copy learning-cases folder
cp -r dokumentasi/claude/learning-cases $BACKUP_FOLDER/

# 5. Copy .safety folder (all safety scripts)
cp -r .safety $BACKUP_FOLDER/

# 6. Copy .claude folder (session state and settings)
cp -r .claude $BACKUP_FOLDER/

# 7. Copy main project file
cp CLAUDE.md $BACKUP_FOLDER/

# 8. Copy context scripts
cp quick_context.sh $BACKUP_FOLDER/
cp restore_context.sh $BACKUP_FOLDER/

# 9. Copy MCP setup scripts
cp setup-mcp-servers.sh $BACKUP_FOLDER/
cp use-mcp.sh $BACKUP_FOLDER/

# 10. Copy safety reminder
cp DAPEN_SAFETY_REMINDER.txt $BACKUP_FOLDER/

# 11. Copy temp files if exist
cp temp_files/*.md $BACKUP_FOLDER/ 2>/dev/null || echo "No temp files found"

# 12. Verify backup
ls -la $BACKUP_FOLDER/
```

### Files Included in Session Backup

#### Core Documentation (26 .md files)
- CLAUDE.md
- All documentation files from dokumentasi/claude/
- Learning cases and pattern libraries
- Protocol documentation

#### Configuration & Scripts
- .claude/ folder (session_state.json, settings)
- .safety/ folder (all safety scripts)
- quick_context.sh, restore_context.sh
- setup-mcp-servers.sh, use-mcp.sh
- DAPEN_SAFETY_REMINDER.txt

#### Case Studies
- learning-cases/ folder with detailed development cases
- temp_files/ with session-specific content

**Total Size**: ~369KB (36 items)

## 🗄️ Masterfile Backup Procedure

### Purpose
Backup essential Laravel program files yang deep essential untuk development dan deployment.

### Command Sequence

```bash
# 1. Create timestamped masterfile folder
mkdir -p masterfile/laravel-backend-$(date +%Y%m%d_%H%M%S)

# 2. Set masterfile folder variable (adjust timestamp as needed)
MASTER_FOLDER="masterfile/laravel-backend-20250928_021432"

# 3. Copy core Laravel application files
cp -r backend/app $MASTER_FOLDER/

# 4. Copy configuration files
cp -r backend/config $MASTER_FOLDER/

# 5. Copy database files (migrations, seeders)
cp -r backend/database $MASTER_FOLDER/

# 6. Copy routes files
cp -r backend/routes $MASTER_FOLDER/

# 7. Copy resources files (views, js, css)
cp -r backend/resources $MASTER_FOLDER/

# 8. Copy essential root files
cp backend/composer.json $MASTER_FOLDER/
cp backend/composer.lock $MASTER_FOLDER/
cp backend/artisan $MASTER_FOLDER/
cp backend/.env.example $MASTER_FOLDER/

# 9. Create public folder and copy essential public files
mkdir -p $MASTER_FOLDER/public
cp backend/public/index.php $MASTER_FOLDER/public/
cp backend/public/.htaccess $MASTER_FOLDER/public/

# 10. Copy public assets
cp -r backend/public/css $MASTER_FOLDER/public/
cp -r backend/public/js $MASTER_FOLDER/public/

# 11. Verify backup
ls -la $MASTER_FOLDER/
du -sh $MASTER_FOLDER/
```

### Files Included in Masterfile Backup

#### Core Program Files
- **app/** - Models, Controllers, Services, Middleware, Providers
- **resources/** - Blade views, JavaScript, CSS, language files
- **routes/** - Web routes, API routes, console routes
- **public/** - Entry point (index.php), assets (CSS/JS), .htaccess

#### Configuration & Database
- **config/** - All Laravel configuration files
- **database/** - Migrations, seeders, factories

#### Essential Root Files
- **composer.json** - Dependencies definition
- **composer.lock** - Locked dependencies versions
- **artisan** - Laravel command line tool
- **.env.example** - Environment configuration template

**Total Size**: ~6.7MB

## 🎯 Usage Examples

### Quick Session Backup
```bash
# One-liner session backup
mkdir -p "dokumentasi/claude/backup-session-$(date +%Y%m%d_%H%M%S)" && \
BACKUP_DIR="dokumentasi/claude/backup-session-$(date +%Y%m%d_%H%M%S)" && \
cp -r dokumentasi/claude/*.md dokumentasi/claude/learning-cases .safety .claude CLAUDE.md quick_context.sh restore_context.sh setup-mcp-servers.sh use-mcp.sh DAPEN_SAFETY_REMINDER.txt $BACKUP_DIR/
```

### Quick Masterfile Backup
```bash
# One-liner masterfile backup
mkdir -p "masterfile/laravel-backend-$(date +%Y%m%d_%H%M%S)" && \
MASTER_DIR="masterfile/laravel-backend-$(date +%Y%m%d_%H%M%S)" && \
cp -r backend/app backend/config backend/database backend/routes backend/resources $MASTER_DIR/ && \
cp backend/composer.json backend/composer.lock backend/artisan backend/.env.example $MASTER_DIR/ && \
mkdir -p $MASTER_DIR/public && \
cp backend/public/index.php backend/public/.htaccess $MASTER_DIR/public/ && \
cp -r backend/public/css backend/public/js $MASTER_DIR/public/
```

## 📝 Best Practices

### Before Major Changes
1. **Always backup session first**: Preserve Claude context and documentation
2. **Then backup masterfile**: Secure essential Laravel code
3. **Verify backup completion**: Check file counts and sizes
4. **Test restoration process**: Ensure backups are functional

### Backup Naming Convention
- Session backups: `backup-session-YYYYMMDD_HHMMSS`
- Masterfile backups: `laravel-backend-YYYYMMDD_HHMMSS`
- Use consistent timestamp format for easy sorting

### Verification Commands
```bash
# Count files in session backup
ls -la dokumentasi/claude/backup-session-*/  | wc -l

# Check masterfile backup size
du -sh masterfile/laravel-backend-*/

# Verify essential files exist
ls masterfile/laravel-backend-*/app/Http/Controllers/
ls masterfile/laravel-backend-*/resources/views/
```

## 🔄 Restoration Guidance

### Session Restoration
```bash
# To restore session context
cp -r dokumentasi/claude/backup-session-YYYYMMDD_HHMMSS/* ./
```

### Masterfile Restoration
```bash
# To restore Laravel files
cp -r masterfile/laravel-backend-YYYYMMDD_HHMMSS/* backend/
cd backend && composer install
```

## ⚠️ Important Notes

### What NOT to Backup
- **vendor/** folder (can be regenerated with composer install)
- **node_modules/** folder (can be regenerated with npm install)
- **.env** file (contains secrets, use .env.example instead)
- **storage/logs/** (temporary log files)
- **bootstrap/cache/** (cache files)

### Security Considerations
- Never backup .env files with real credentials
- Exclude any files containing passwords or API keys
- Use .env.example as template for environment configuration

### Storage Management
- Session backups are small (~369KB) - keep multiple versions
- Masterfile backups are larger (~6.7MB) - manage storage accordingly
- Clean up old backups periodically to save disk space

---

**🎯 Purpose**: Comprehensive backup strategy for DAPEN-KA project development and Claude session management.