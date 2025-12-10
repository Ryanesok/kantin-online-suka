# Deployment Guide
## Kantin Online - Environment Switching

---

## 🔧 LARAGON (Development/Debugging)

### Configuration

**Edit `.env` file:**
```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://kantin-online-suka.test

DB_HOST=127.0.0.1
DB_PORT=5433
```

### Start Development

1. **Start Laragon** (Start All button)
2. **Start PostgreSQL Docker Container:**
   ```powershell
   docker compose up -d pgsql
   ```
3. **Access app:**
   - Homepage: `http://kantin-online-suka.test`
   - Admin: `http://kantin-online-suka.test/admin`

### Performance
- ⚡ Fast page loads (<2s)
- ⚡ Multi-threaded Apache/Nginx
- ✅ Perfect for debugging

---

## 🐳 DOCKER (Team Testing/Production-like)

### Configuration

**Edit `.env` file:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost

DB_HOST=pgsql
DB_PORT=5432
```

### Start Team Testing

1. **Start all Docker containers:**
   ```powershell
   docker compose up -d
   ```

2. **Run migrations (first time only):**
   ```powershell
   docker compose exec laravel.test php artisan migrate --seed
   ```

3. **Optimize for production:**
   ```powershell
   docker compose exec laravel.test php artisan optimize
   docker compose exec laravel.test php artisan filament:optimize
   ```

4. **Access app:**
   - Homepage: `http://localhost`
   - Admin: `http://localhost/admin`

### Performance
- ⚡ Good page loads (<3s)
- 🔒 Isolated environment
- ✅ Perfect for team testing

---

## 🔄 Quick Switch Commands

### Switch TO Laragon (Development)
```powershell
# 1. Stop Docker web server, keep database
docker compose stop laravel.test

# 2. Update .env
# Change: DB_HOST=pgsql → DB_HOST=127.0.0.1
# Change: DB_PORT=5432 → DB_PORT=5433

# 3. Clear cache
php artisan config:clear

# 4. Start Laragon
# Use Laragon GUI or access http://kantin-online-suka.test
```

### Switch TO Docker (Team Testing)
```powershell
# 1. Update .env
# Change: DB_HOST=127.0.0.1 → DB_HOST=pgsql
# Change: DB_PORT=5433 → DB_PORT=5432

# 2. Start Docker
docker compose up -d

# 3. Clear cache inside container
docker compose exec laravel.test php artisan config:clear

# 4. Access http://localhost
```

---

## 📝 Common Commands

### Laragon Development
```powershell
# Clear cache
php artisan optimize:clear

# Run migrations
php artisan migrate

# Create user
php artisan tinker
>>> User::create(['name'=>'Admin','email'=>'admin@test.com','password'=>Hash::make('password'),'role'=>'admin'])

# View logs
Get-Content storage\logs\laravel.log -Tail 50
```

### Docker Team Testing
```powershell
# View logs
docker compose logs -f laravel.test

# Run artisan commands
docker compose exec laravel.test php artisan [command]

# Access container shell
docker compose exec laravel.test bash

# Restart containers
docker compose restart

# Stop all
docker compose down

# Rebuild (after dependency changes)
docker compose build --no-cache
docker compose up -d
```

---

## 🗄️ Database Management

### PostgreSQL is SHARED between both setups!

**Connection details:**
- Host: `127.0.0.1` (from host machine)
- Port: `5433` (mapped from Docker)
- Database: `kantin-online-suka`
- Username: `postgres`
- Password: `ryanesok`

**Access database:**
```powershell
# Using Docker
docker compose exec pgsql psql -U postgres -d kantin-online-suka

# Using pgAdmin or DBeaver
# Connect to: 127.0.0.1:5433
```

---

## ⚠️ Important Notes

### When using Laragon:
- ✅ PostgreSQL Docker container MUST be running
- ✅ Faster development experience
- ✅ Better debugging with xdebug
- ⚠️ Don't run `php artisan serve` (too slow!)

### When using Docker:
- ✅ Consistent environment for team
- ✅ No need to install PHP/Composer locally
- ✅ Easy to share with team members
- ⚠️ Remember to optimize after changes

### Performance Tips:
1. **Always use file cache** (already set)
2. **Run `php artisan optimize`** after config changes
3. **Clear browser cache** when CSS/JS not updating
4. **Use production mode** for speed testing (`APP_ENV=production`)

---

## 🚀 Team Sharing

**Share Docker setup with team:**

1. Commit `.env.example` with Docker settings
2. Team members run:
   ```powershell
   cp .env.example .env
   docker compose up -d
   docker compose exec laravel.test php artisan key:generate
   docker compose exec laravel.test php artisan migrate --seed
   ```

**That's it! They're ready to test.**

---

## 🐛 Troubleshooting

### "Connection refused" error
```powershell
# Check PostgreSQL is running
docker compose ps pgsql

# Restart if needed
docker compose restart pgsql
```

### Slow Docker performance
```powershell
# Switch to Laragon for development
# Use Docker only for team testing
```

### "Class not found" errors
```powershell
# Rebuild autoload
composer dump-autoload

# In Docker:
docker compose exec laravel.test composer dump-autoload
```

### Cache issues
```powershell
# Nuclear option - clear everything
php artisan optimize:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear

# In Docker:
docker compose exec laravel.test php artisan optimize:clear
```

---

**Current Setup:**
- ✅ Laragon: Ready for fast development
- ✅ Docker: Ready for team testing
- ✅ PostgreSQL: Running on port 5433
- ✅ RBAC: Fixed and secure
- ✅ Performance: Optimized
