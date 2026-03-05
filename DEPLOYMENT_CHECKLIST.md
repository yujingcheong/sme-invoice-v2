# 📋 Render Deployment Checklist

Use this checklist to ensure a smooth deployment to Render.

---

## ⚠️ PRE-DEPLOYMENT REQUIREMENTS

### 1. Complete Laravel Setup
- [ ] Run `composer install` in project directory
- [ ] Verify `bootstrap/`, `config/`, `database/`, `public/`, `routes/`, `storage/`, `tests/` directories exist
- [ ] Run `copy .env.example .env`
- [ ] Run `php artisan key:generate`
- [ ] Run `php artisan storage:link`
- [ ] Test app locally: `php artisan serve`

### 2. Git Repository Setup
- [ ] Create GitHub/GitLab/Bitbucket repository
- [ ] Add remote: `git remote add origin <URL>`
- [ ] Initial commit: `git add . && git commit -m "Initial commit"`
- [ ] Push to main: `git push -u origin main`

### 3. Environment Configuration
- [ ] Generate APP_KEY: `php artisan key:generate --show`
- [ ] Save APP_KEY securely (you'll need it for Render)
- [ ] Review `.env.example` for required variables
- [ ] Note: Never commit `.env` file to Git

---

## 🚀 DEPLOYMENT STEPS

### Phase 1: Prepare Files
- [ ] Verify `render.yaml` exists in project root
- [ ] Verify `Dockerfile` exists in project root
- [ ] Verify `.dockerignore` exists in project root
- [ ] Verify `.env.example` exists in project root
- [ ] Verify `.gitignore` exists and excludes `.env`

### Phase 2: Commit Deployment Configuration
- [ ] Stage files: `git add render.yaml Dockerfile .dockerignore .env.example .gitignore`
- [ ] Commit: `git commit -m "Add Render deployment configuration"`
- [ ] Push: `git push origin main`
- [ ] Verify files appear in GitHub repository

### Phase 3: Deploy to Render
- [ ] Open Blueprint link: `https://dashboard.render.com/blueprint/new?repo=<YOUR-REPO-URL>`
- [ ] Click "Connect GitHub" (if first time)
- [ ] Authorize Render to access repository
- [ ] Review service configuration:
  - [ ] Web service: `sme-invoice-v2`
  - [ ] Database: `sme-invoice-db` (PostgreSQL)
- [ ] Set environment variables:
  - [ ] `APP_KEY` = (paste from step 3 above)
- [ ] Click "Apply" to start deployment

### Phase 4: Monitor Deployment
- [ ] Watch build logs in Render Dashboard
- [ ] Wait for "Build succeeded" message (~5-10 minutes)
- [ ] Wait for "Deploy succeeded" message
- [ ] Note the assigned URL (e.g., `https://sme-invoice-v2.onrender.com`)

---

## ✅ POST-DEPLOYMENT VERIFICATION

### 1. Service Health
- [ ] Visit application URL
- [ ] Verify homepage loads without errors
- [ ] Check for HTTP 200 response (not 500/503)
- [ ] Verify SSL certificate is active (HTTPS)

### 2. Database Connection
- [ ] Check Render logs for "Running database migrations" message
- [ ] Verify no database connection errors in logs
- [ ] Check database dashboard shows connections

### 3. Application Testing
- [ ] Test user registration
- [ ] Test user login
- [ ] Test main features:
  - [ ] Create customer
  - [ ] Create invoice
  - [ ] Create quotation
  - [ ] View dashboard
- [ ] Test logout

### 4. Error Checking
- [ ] Review Render logs for any errors
- [ ] Check for PHP errors
- [ ] Check for database query errors
- [ ] Verify no missing asset errors (CSS/JS 404s)

---

## 🔧 TROUBLESHOOTING CHECKLIST

If deployment fails, check:

### Build Failures
- [ ] Check if `composer.json` is valid
- [ ] Verify PHP version requirement matches (^8.2)
- [ ] Check if `package.json` is valid
- [ ] Review build logs for specific error messages
- [ ] Verify Dockerfile syntax is correct

### Runtime Failures
- [ ] Verify `APP_KEY` is set in environment variables
- [ ] Check database is created and running
- [ ] Verify `DB_*` environment variables are correct
- [ ] Check storage directory permissions
- [ ] Review application logs in Render Dashboard

### Database Issues
- [ ] Verify database service is "Available"
- [ ] Check database connection string is correct
- [ ] Verify migrations ran successfully
- [ ] Check database has free space (1GB limit on free tier)

### Asset Loading Issues
- [ ] Verify `npm run build` completed successfully
- [ ] Check `public/build` directory exists
- [ ] Verify `vite.config.js` is correct
- [ ] Check for CORS errors in browser console

---

## 📊 PERFORMANCE OPTIMIZATION (Optional)

After successful deployment:

- [ ] Enable Laravel caching:
  - [ ] Config cache: `php artisan config:cache`
  - [ ] Route cache: `php artisan route:cache`
  - [ ] View cache: `php artisan view:cache`
  *(These are automatic in Dockerfile)*

- [ ] Monitor resource usage:
  - [ ] Check memory usage (512MB limit)
  - [ ] Check database size (1GB limit)
  - [ ] Monitor response times

- [ ] Consider upgrades:
  - [ ] Upgrade to paid tier if traffic increases
  - [ ] Add Redis for caching (if needed)
  - [ ] Configure CDN for assets (if needed)

---

## 🎯 ADVANCED CONFIGURATION (Optional)

### Custom Domain
- [ ] Go to Render Dashboard → Service → Settings
- [ ] Add custom domain
- [ ] Update DNS records (provided by Render)
- [ ] Wait for SSL certificate provisioning
- [ ] Update `APP_URL` environment variable

### Email Configuration
- [ ] Choose email provider (Mailgun, SendGrid, SES)
- [ ] Update `MAIL_*` environment variables
- [ ] Test email sending
- [ ] Configure SPF/DKIM records

### File Storage (S3)
- [ ] Create AWS S3 bucket
- [ ] Generate AWS credentials
- [ ] Update environment variables:
  - [ ] `FILESYSTEM_DISK=s3`
  - [ ] `AWS_ACCESS_KEY_ID`
  - [ ] `AWS_SECRET_ACCESS_KEY`
  - [ ] `AWS_DEFAULT_REGION`
  - [ ] `AWS_BUCKET`
- [ ] Test file upload

### Queue Workers (Optional)
- [ ] Add worker service to `render.yaml`
- [ ] Redeploy via Blueprint
- [ ] Monitor queue processing

### Scheduled Tasks (Optional)
- [ ] Add cron service to `render.yaml`
- [ ] Configure Laravel scheduler
- [ ] Redeploy via Blueprint
- [ ] Verify tasks run on schedule

---

## 📝 MAINTENANCE CHECKLIST

### Regular Maintenance
- [ ] Monitor logs weekly
- [ ] Check database usage monthly
- [ ] Review error reports
- [ ] Update dependencies quarterly
- [ ] Backup database monthly

### Security
- [ ] Keep Laravel updated
- [ ] Update Composer dependencies
- [ ] Update npm packages
- [ ] Review security advisories
- [ ] Rotate secrets annually

### Monitoring
- [ ] Set up Render alerts
- [ ] Monitor uptime
- [ ] Track response times
- [ ] Monitor database queries
- [ ] Review error rates

---

## 🆘 SUPPORT RESOURCES

### Documentation
- [ ] Read `DEPLOYMENT_SUMMARY.md` (quick reference)
- [ ] Read `DEPLOYMENT.md` (detailed guide)
- [ ] Bookmark Render docs: https://render.com/docs
- [ ] Bookmark Laravel docs: https://laravel.com/docs/11.x

### Community Support
- [ ] Render Community: https://community.render.com
- [ ] Laravel Discord: https://discord.gg/laravel
- [ ] Stack Overflow: Tag questions with `laravel` and `render`

### Emergency Contacts
- [ ] Render Support: support@render.com (paid plans)
- [ ] Check Render status: https://status.render.com

---

## ✨ DEPLOYMENT COMPLETE!

If all items are checked, your Laravel application is successfully deployed to Render.

**Application URL:** https://sme-invoice-v2.onrender.com

**Next Steps:**
1. Share application URL with stakeholders
2. Monitor logs for first 24 hours
3. Set up monitoring and alerts
4. Plan for scaling if needed

🎉 Congratulations on your deployment!
