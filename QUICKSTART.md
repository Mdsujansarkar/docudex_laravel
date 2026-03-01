# Docudex Laravel - Quick Start Guide

**New Project Location:** `/home/devnet/Projects/docudex_laravel`
**Legacy Project:** `/home/devnet/Pictures/Dhaka_bank/`

---

## Step 1: Create Laravel Project

```bash
cd /home/devnet/Projects

# Create new Laravel 12 project
composer create-project laravel/laravel docudex_laravel

cd docudex_laravel
```

---

## Step 2: Install PHP 8.3 (if not installed)

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install php8.3 php8.3-fpm php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath

# Verify installation
php -v  # Should show PHP 8.3.x
```

---

## Step 3: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Edit .env with your database credentials
nano .env
```

**Update these values in `.env`:**
```env
APP_NAME="Docudex"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://docudex.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=docudex_laravel
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Legacy database connection (for migration)
LEGACY_DB_CONNECTION=mysql
LEGACY_DB_HOST=127.0.0.1
LEGACY_DB_PORT=3306
LEGACY_DB_DATABASE=docudex_db
LEGACY_DB_USERNAME=root
LEGACY_DB_PASSWORD=
```

---

## Step 4: Create Database

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE docudex_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'docudex'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON docudex_laravel.* TO 'docudex'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## Step 5: Install Core Dependencies

```bash
# Laravel packages
composer require laravel/sanctum
composer require laravel/fortify
composer require spatie/laravel-permission
composer require spatie/laravel-activitylog
composer require laravel/jetstream
composer require livewire/livewire

# Frontend
npm install -D tailwindcss @tailwindcss/forms @tailwindcss/typography
npm install alpinejs @alpinejs/focus

# Additional PHP packages
composer require laravel-legends/ptiterable
composer require intervention/image
composer require maatwebsite/excel
```

---

## Step 6: Install Jetstream (Authentication)

```bash
# Install Jetstream with Livewire
php artisan jetstream:install livewire

# Install and build frontend
npm install
npm run build
```

---

## Step 7: Run Initial Setup

```bash
# Run migrations
php artisan migrate

# Create symlink for storage
php artisan storage:link

# Clear and cache configs
php artisan config:clear
php artisan cache:clear
```

---

## Step 8: Test Installation

```bash
# Start development server
php artisan serve

# Visit: http://localhost:8000
```

You should see the Laravel welcome page.

---

## Step 9: Begin Phase 0 - Pre-Migration Assessment

### 9.1 Analyze Legacy Symfony Codebase

```bash
# Go to legacy project
cd /home/devnet/Pictures/Dhaka_bank

# Export Symfony database schema
php56 app/console doctrine:schema:create --dump-sql > ../schema_export.sql

# Create full database dump
mysqldump -u root -p docudex_db > ../docudex_legacy_dump.sql
```

### 9.2 Document Symfony Structure

```bash
# List all bundles
find src -type d -name "*Bundle" | sort

# Count entities
find src -name "*Entity.php" | wc -l

# Count controllers
find src -name "*Controller.php" | wc -l

# Document third-party dependencies
cat composer.json | grep "require"
```

### 9.3 Create Project Structure in Laravel

```bash
cd /home/devnet/Projects/docudex_laravel

# Create modular structure
mkdir -p app/Modules/{Core,Document,Workflow,User,Form,Branch,Api}
mkdir -p app/Modules/Core/{Providers,Models,Services,Repositories}
mkdir -p app/Modules/Document/{Http/{Controllers,Requests,Resources},Models,Services,Repositories,Views}
mkdir -p app/Modules/Workflow/{Http/{Controllers,Requests,Resources},Models,Services,Repositories,Views}
mkdir -p app/Modules/User/{Http/{Controllers,Requests,Resources},Models,Services,Repositories,Views}
mkdir -p app/Modules/Form/{Http/{Controllers,Requests,Resources},Models,Services,Repositories,Views}
mkdir -p app/Modules/Branch/{Http/{Controllers,Requests,Resources},Models,Services,Repositories,Views}
mkdir -p app/Modules/Api/{Http/{Controllers,Requests,Resources},Middleware}

# Create service layer
mkdir -p app/Services
mkdir -p app/Repositories
mkdir -p app/Events
mkdir -p app/Listeners
mkdir -p app/Exceptions
```

---

## Step 10: Update MIGRATION_PROGRESS.md

After completing each task:
1. Open `MIGRATION_PROGRESS.md`
2. Check off completed tasks with `[x]`
3. Update status from ⏳ to ✅
4. Add notes to the change log
5. Update progress bars

---

## Daily Workflow

### Start of Day
```bash
cd /home/devnet/Projects/docudex_laravel

# Check current branch
git status

# Pull latest changes
git pull origin main

# Check for issues
php artisan test
```

### During Development
```bash
# Run tests
php artisan test --parallel

# Check code style
./vendor/bin/pint

# Clear cache if needed
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### End of Day
```bash
# Stage changes
git add .

# Commit changes
git commit -m "Progress: Phase X - Task completed"

# Push to remote
git push origin main

# Update MIGRATION_PROGRESS.md
```

---

## Useful Commands Reference

```bash
# Create new model with migration and resource controller
php artisan make:model Document -m -r

# Create migration
php artisan make:migration create_documents_table

# Run migrations
php artisan migrate
php artisan migrate:fresh  # Drop all tables and re-run
php artisan migrate:rollback
php artisan migrate:refresh  # Rollback and re-run

# Create controller
php artisan make:controller DocumentController --model=Document --requests

# Create request validation
php artisan make:request StoreDocumentRequest

# Create resource
php artisan make:resource DocumentResource

# Create seeder
php artisan make:seeder DocumentSeeder

# Run seeders
php artisan db:seed
php artisan db:seed --class=DocumentSeeder

# Cache operations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan cache:clear

# Queue operations
php artisan queue:work
php artisan queue:listen

# Test commands
php artisan test
php artisan test --filter DocumentTest
php artisan test --testsuite=Feature

# Route viewing
php artisan route:list
php artisan route:list --path=documents
```

---

## Git Workflow

### Initialize Repository
```bash
cd /home/devnet/Projects/docudex_laravel

# Initialize git
git init

# Add .gitignore (Laravel provides one)
# Add these exclusions:
# /node_modules
# /public/hot
# /public/storage
# /storage/*.key
# .env
# .env.backup
# .phpunit.result.cache
# Homestead.json
# Homestead.yaml
# npm-debug.log
# yarn-error.log

# Initial commit
git add .
git commit -m "Initial commit: Laravel 12 project setup"
```

### Branching Strategy
```bash
# Main branch (production)
git branch -M main

# Create feature branch
git checkout -b feature/phase-1-environment-setup

# Work on feature
git add .
git commit -m "Setup environment"

# Merge to main
git checkout main
git merge feature/phase-1-environment-setup
```

---

## Phase Completion Checklist

Before marking a phase as complete:

- [ ] All tasks in phase are completed
- [ ] All tests passing
- [ ] Code reviewed
- [ ] Documentation updated
- [ ] MIGRATION_PROGRESS.md updated
- [ ] Changes committed to Git
- [ ] No critical bugs
- [ ] Performance acceptable

---

## Getting Help

### Resources
- **Laravel Documentation:** https://laravel.com/docs/12.x
- **Tailwind CSS:** https://tailwindcss.com/docs
- **Livewire:** https://livewire.laravel.com
- **Spatie Packages:** https://spatie.be/docs

### Legacy Reference
- **Database Schema:** `/home/devnet/Pictures/Dhaka_bank/DATABASE_DIAGRAM.md`
- **Features:** `/home/devnet/Pictures/Dhaka_bank/FEATURES.md`
- **Migration Plan:** `/home/devnet/Pictures/Dhaka_bank/MIGRATION_PLAN.md`

### Troubleshooting
1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Enable debug mode in `.env`: `APP_DEBUG=true`
3. Clear all caches: `php artisan optimize:clear`
4. Check PHP version: `php -v` (should be 8.3)
5. Check composer: `composer -V`
6. Check npm: `npm -v`

---

## Next Steps

1. ✅ Complete Laravel installation
2. ✅ Configure environment and database
3. ✅ Create project structure
4. ⏳ **Start Phase 0: Pre-Migration Assessment**
   - Analyze Symfony codebase
   - Document all bundles and features
   - Create entity mapping spreadsheet
5. ⏳ Move to Phase 1 when Phase 0 is complete

---

*Created: 2026-03-01*
*Last Updated: 2026-03-01*
