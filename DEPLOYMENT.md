# SME Invoice V2 - Render Deployment Guide

## 🚀 Quick Deployment Checklist

Your Laravel 11 application is now **ready for deployment** on Render! Follow these steps:

### ✅ Pre-Deployment Checklist

1. **Complete Laravel Project Setup** (IMPORTANT!)
   
   Your project is currently **incomplete** and missing critical Laravel directories. Before deploying, you MUST complete the Laravel installation:

   ```bash
   cd C:\Users\abc\sme-invoice-app-v2
   
   # Install Composer dependencies - this will create missing directories
   composer install
   
   # Copy environment file
   copy .env.example .env
   
   # Generate application key
   php artisan key:generate
   
   # Create database directories and files
   php artisan storage:link
   ```

   **Required directories that will be created:**
   - `bootstrap/` - Framework bootstrap files
   - `config/` - All configuration files
   - `database/` - Migrations, seeders, factories
   - `public/` - Web server document root
   - `routes/` - Application routes (web, api, console)
   - `storage/` - Logs, cache, sessions, uploads
   - `tests/` - Application tests

2. **Verify Git Remote** (REQUIRED!)
   
   Your repository currently has NO remote. You must push to GitHub/GitLab/Bitbucket:

   ```bash
   # Create a repository on GitHub, then:
   git remote add origin https://github.com/YOUR-USERNAME/sme-invoice-app-v2.git
   git branch -M main
   git push -u origin main
   ```

3. **Generate APP_KEY**
   
   Laravel requires an encryption key. Generate it locally:

   ```bash
   php artisan key:generate --show
   ```
   
   Save this key - you'll need it in Render Dashboard (format: `base64:xxxxx...`)

---

## 📋 Deployment Methods

### Method 1: Blueprint Deployment (Recommended)

**Advantages:**
- Infrastructure-as-Code (version controlled)
- Automatic database creation
- Environment variables pre-configured
- Easy to replicate

**Steps:**

1. **Ensure all files are committed:**
   ```bash
   git add .env.example render.yaml Dockerfile .dockerignore
   git commit -m "Add Render deployment configuration"
   git push origin main
   ```

2. **Generate APP_KEY** (if you haven't already):
   ```bash
   php artisan key:generate --show
   ```
   Copy the output (e.g., `base64:xxxxx...`)

3. **Open Render Dashboard:**
   
   Click this link (replace YOUR-USERNAME with your GitHub username):
   ```
   https://dashboard.render.com/blueprint/new?repo=https://github.com/YOUR-USERNAME/sme-invoice-app-v2
   ```

4. **Configure the Blueprint:**
   - Connect your GitHub account (if first time)
   - Authorize Render to access the repository
   - Review the services:
     - `sme-invoice-v2` (Web Service)
     - `sme-invoice-db` (PostgreSQL Database)

5. **Set Secret Environment Variables:**
   
   In the Dashboard, set these secrets (marked `sync: false` in render.yaml):
   - **APP_KEY**: Paste the key from step 2
   
6. **Review and Deploy:**
   - Click **"Apply"**
   - Render will:
     - Create PostgreSQL database
     - Build Docker image
     - Deploy web service
     - Run migrations automatically

7. **Monitor Deployment:**
   - Watch the build logs
   - Wait for "Deploy succeeded" message
   - Visit your app at: `https://sme-invoice-v2.onrender.com`

---

### Method 2: Manual Service Creation

If you prefer to create services manually:

1. **Create PostgreSQL Database:**
   - Go to Render Dashboard → New → PostgreSQL
   - Name: `sme-invoice-db`
   - Database: `sme_invoice_v2`
   - Plan: Free
   - Click Create

2. **Create Web Service:**
   - Go to Render Dashboard → New → Web Service
   - Connect your GitHub repository
   - Runtime: Docker
   - Name: `sme-invoice-v2`
   - Region: Oregon (or nearest)
   - Plan: Free
   - Environment Variables (add manually):
     - `APP_NAME`: SME Invoice V2
     - `APP_ENV`: production
     - `APP_KEY`: (your generated key)
     - `APP_DEBUG`: false
     - `APP_URL`: https://sme-invoice-v2.onrender.com
     - `DB_CONNECTION`: pgsql
     - `DB_HOST`: (copy from database "Internal Database URL")
     - `DB_PORT`: 5432
     - `DB_DATABASE`: sme_invoice_v2
     - `DB_USERNAME`: (from database credentials)
     - `DB_PASSWORD`: (from database credentials)
     - `LOG_CHANNEL`: errorlog
     - `SESSION_DRIVER`: database
     - `CACHE_STORE`: database
     - `QUEUE_CONNECTION`: database

3. **Deploy:**
   - Click Create Web Service
   - Wait for build to complete

---

## 🔐 Security Considerations

### Production Environment Variables

**CRITICAL - MUST SET:**
- `APP_KEY`: Generated Laravel encryption key (never commit to git!)
- `APP_ENV`: Must be `production`
- `APP_DEBUG`: Must be `false` in production
- `DB_PASSWORD`: Strong password for database

**Recommended:**
- Update `MAIL_*` variables if using email features
- Set `APP_URL` to your actual Render URL
- Configure `FILESYSTEM_DISK` to `s3` if using file uploads (free tier has ephemeral storage)

### Database Security

The Blueprint configures:
- PostgreSQL with password authentication
- `ipAllowList: []` allows connections from your web service only
- Credentials automatically injected as environment variables

---

## 🗄️ Database Management

### Running Migrations

Migrations run **automatically** on each deploy via the Dockerfile entrypoint.

Manual migration (if needed):
```bash
# In Render Shell (Dashboard → Shell)
php artisan migrate --force
```

### Database Seeding

To seed initial data:

1. Create seeder locally:
   ```bash
   php artisan make:seeder InitialDataSeeder
   ```

2. Update Dockerfile entrypoint (add before `exec apache2-foreground`):
   ```bash
   php artisan db:seed --force
   ```

3. Commit and redeploy

### Accessing Database

**Via Render Dashboard:**
- Go to your database → Connect → External Connection
- Use provided credentials with TablePlus, pgAdmin, or psql

**Via psql:**
```bash
psql -h <hostname> -U <username> -d sme_invoice_v2
```

---

## 📦 Asset Compilation

### How It Works

The Dockerfile handles asset compilation automatically:

1. Installs Node.js 20.x
2. Runs `npm ci` (clean install)
3. Runs `npm run build` (Vite production build)
4. Removes `node_modules` to reduce image size

### Vite Configuration

Your `vite.config.js` is already configured for production builds.

**Build outputs to:**
- `public/build/assets/app-*.css`
- `public/build/assets/app-*.js`

**Manifest:** `public/build/manifest.json`

Laravel's `@vite` directive automatically loads these assets in production.

---

## 🔧 Troubleshooting

### Build Failures

**Missing Composer dependencies:**
```bash
# Locally run:
composer install
git add composer.lock
git commit -m "Add composer.lock"
git push
```

**Node build errors:**
- Check `package.json` for version conflicts
- Ensure `vite.config.js` has correct input paths
- Clear npm cache: `npm cache clean --force`

### Application Errors

**500 Server Error:**
1. Check Render logs (Dashboard → Logs)
2. Common causes:
   - Missing `APP_KEY`
   - Database connection failed
   - Permission issues (storage/bootstrap)

**Database Connection Refused:**
- Verify `DB_*` environment variables match database credentials
- Check database is running (Dashboard → Database → Status)

**White Screen (Blank Page):**
- `APP_DEBUG=true` temporarily to see error
- Check storage directory permissions
- Clear caches: `php artisan cache:clear`

### Performance Issues (Free Tier)

Render Free Tier limitations:
- **0.1 CPU, 512MB RAM** - sufficient for small apps
- **Spins down after 15 min inactivity** - first request is slow
- **750 hours/month** - enough for single service

**Optimizations:**
- Enable Laravel caching (config, routes, views)
- Use database session driver (already configured)
- Minimize asset size with Vite build optimizations

---

## 🚨 Important Notes

### Ephemeral Storage

Render Free Tier has **ephemeral disk storage**:
- Uploaded files are lost on redeploy
- Use external storage (AWS S3, Cloudinary) for persistent files

**Configure S3 (optional):**
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your-key
AWS_SECRET_ACCESS_KEY=your-secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket
```

### Logs

**View logs:**
- Dashboard → Your Service → Logs tab
- Real-time streaming available

**Laravel logs:**
- `LOG_CHANNEL=errorlog` outputs to Docker STDOUT
- Viewable in Render Dashboard

### Scheduled Tasks (Cron Jobs)

Laravel scheduler requires a separate service:

**Option 1: Add Cron Service to render.yaml**
```yaml
- type: cron
  name: sme-invoice-scheduler
  runtime: docker
  schedule: "* * * * *"  # Every minute
  dockerCommand: php artisan schedule:run
  envVars:
    # Same as web service
```

**Option 2: Use free cron monitoring (cron-job.org)**

### Queue Workers

For background jobs (emails, etc.):

**Add Worker to render.yaml:**
```yaml
- type: worker
  name: sme-invoice-worker
  runtime: docker
  dockerCommand: php artisan queue:work --tries=3 --timeout=90
  envVars:
    # Same as web service
```

---

## 📞 Support Resources

- **Render Docs:** https://render.com/docs
- **Laravel Deployment:** https://laravel.com/docs/11.x/deployment
- **Render Community:** https://community.render.com
- **Laravel Discord:** https://discord.gg/laravel

---

## ✨ Post-Deployment

### Verify Deployment

1. Visit your app: `https://sme-invoice-v2.onrender.com`
2. Test authentication (register/login)
3. Create a test invoice
4. Check database has data

### Custom Domain (Optional)

1. Dashboard → Your Service → Settings → Custom Domains
2. Add your domain
3. Update DNS records (provided by Render)
4. Update `APP_URL` environment variable

### SSL Certificate

- Automatically provisioned by Render
- HTTPS enabled by default
- Auto-renewal

---

## 🎯 Next Steps

1. ✅ Complete Laravel setup (`composer install`)
2. ✅ Create GitHub repository and push code
3. ✅ Generate `APP_KEY`
4. ✅ Click Blueprint deployment link
5. ✅ Set secret environment variables
6. ✅ Deploy and monitor logs
7. ✅ Test your application
8. ✅ Configure custom domain (optional)

---

**You're ready to deploy! 🚀**

If you encounter any issues, check the Troubleshooting section or Render logs for detailed error messages.
