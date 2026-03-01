# Dockploy Deployment Checklist

Use this checklist to ensure a smooth deployment to Dockploy.

## Pre-Deployment

- [ ] All code changes committed to Git
- [ ] `.env` file not committed (check `.gitignore`)
- [ ] `composer.json` dependencies are up to date
- [ ] Application works locally
- [ ] Tests pass (if applicable)

## Docker Files Created

- [ ] `Dockerfile` exists
- [ ] `.dockerignore` exists
- [ ] `DEPLOYMENT.md` reviewed

## Git Repository

- [ ] Code pushed to GitHub/GitLab/Bitbucket
- [ ] Repository is accessible
- [ ] Branch selected for deployment (usually `main` or `master`)

## Dockploy Setup

### 1. Create Application
- [ ] Logged into Dockploy dashboard
- [ ] Created new application
- [ ] Connected Git repository
- [ ] Selected correct branch

### 2. Build Configuration
- [ ] Build Method: **Dockerfile**
- [ ] Dockerfile Path: `./Dockerfile`
- [ ] Port: **80**
- [ ] Health Check Path: `/api/health`

### 3. Environment Variables

Copy from `.env.dockploy` and set:

**Required:**
- [ ] `APP_NAME`
- [ ] `APP_ENV=production`
- [ ] `APP_KEY` (leave empty for auto-generation)
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` (your actual domain)
- [ ] `DB_CONNECTION=sqlite`

**Optional (if using external database):**
- [ ] Database service created in Dockploy
- [ ] `DB_CONNECTION` (pgsql or mysql)
- [ ] `DB_HOST`
- [ ] `DB_PORT`
- [ ] `DB_DATABASE`
- [ ] `DB_USERNAME`
- [ ] `DB_PASSWORD`

**Other Settings:**
- [ ] `SESSION_DRIVER=database`
- [ ] `QUEUE_CONNECTION=database`
- [ ] `CACHE_STORE=database`
- [ ] `LOG_LEVEL=error`

### 4. Domain Configuration (Optional)
- [ ] Custom domain added
- [ ] DNS configured (A record or CNAME)
- [ ] HTTPS/SSL enabled
- [ ] Domain verified

### 5. Advanced Settings (Optional)
- [ ] Resource limits set (CPU/Memory)
- [ ] Scaling configuration (replicas)
- [ ] Auto-deploy enabled (for automatic deployments on Git push)
- [ ] Backup strategy configured

## Deployment

- [ ] Clicked "Deploy" button
- [ ] Build started successfully
- [ ] Build completed without errors
- [ ] Container started successfully
- [ ] Health check passing

## Post-Deployment Verification

### API Testing
- [ ] Health endpoint working: `GET /api/health`
  ```bash
  curl https://your-domain.com/api/health
  ```
- [ ] Response: `{"status":"ok","timestamp":"..."}`

### Application Logs
- [ ] Checked logs in Dockploy
- [ ] No error messages
- [ ] Migrations ran successfully
- [ ] Queue workers started

### Database
- [ ] Database connected (check logs)
- [ ] Migrations completed
- [ ] Tables created

### Authentication
- [ ] Can register new user (if auth is implemented)
- [ ] Can login
- [ ] Sanctum tokens work

## Configuration

### APP_KEY (if auto-generated)
- [ ] Found generated `APP_KEY` in logs
- [ ] Copied and saved to environment variables (for consistency)
- [ ] Redeployed to apply permanent key

### CORS (if frontend exists)
- [ ] Added frontend domain to CORS settings
- [ ] `SANCTUM_STATEFUL_DOMAINS` configured
- [ ] `SESSION_DOMAIN` configured

## Monitoring & Maintenance

- [ ] Health checks configured and passing
- [ ] Log monitoring set up
- [ ] Alert notifications configured (optional)
- [ ] Backup schedule created (if using external database)

## Documentation

- [ ] Updated README with deployment URL
- [ ] Documented environment variables
- [ ] Shared API documentation with team
- [ ] Access credentials stored securely

## Testing Endpoints

Test these endpoints to verify deployment:

```bash
# Health Check
curl https://your-domain.com/api/health

# Should return: {"status":"ok","timestamp":"2026-03-01T..."}

# Get User (requires authentication)
curl -H "Authorization: Bearer YOUR_TOKEN" \
     https://your-domain.com/api/user

# List Tags (requires authentication)
curl -H "Authorization: Bearer YOUR_TOKEN" \
     https://your-domain.com/api/v1/tags

# List Projects (requires authentication)
curl -H "Authorization: Bearer YOUR_TOKEN" \
     https://your-domain.com/api/v1/projects
```

## Troubleshooting

If something goes wrong:

- [ ] Check build logs in Dockploy
- [ ] Check application logs
- [ ] Verify environment variables
- [ ] Check database connection
- [ ] Review `DEPLOYMENT.md` troubleshooting section
- [ ] Access container console if needed

## Scaling (Optional)

When traffic increases:

- [ ] Monitor resource usage
- [ ] Increase replica count if needed
- [ ] Consider upgrading plan
- [ ] Add Redis for caching/queues
- [ ] Use external database (PostgreSQL/MySQL)

## Security

- [ ] `APP_DEBUG=false` in production
- [ ] `APP_KEY` is secret and secure
- [ ] Database credentials not exposed
- [ ] HTTPS enabled
- [ ] Security headers configured
- [ ] CORS properly configured

---

## Quick Reference

**Dockploy Dashboard:** https://dockploy.com/dashboard
**Deployment Guide:** [DEPLOYMENT.md](./DEPLOYMENT.md)
**Docker Guide:** [DOCKER-README.md](./DOCKER-README.md)
**Environment Template:** [.env.dockploy](./.env.dockploy)

---

## Success! 🎉

When all items are checked:
- ✅ Application is deployed
- ✅ Health checks passing
- ✅ API endpoints working
- ✅ Monitoring in place

**Your Laravel API is now live on Dockploy!**

---

### Next Steps

1. **Inform your team** about the new API URL
2. **Update frontend** to use production API
3. **Set up monitoring** and alerts
4. **Plan regular backups**
5. **Monitor performance** and scale as needed

### Useful Commands

```bash
# View application status
# (Use Dockploy dashboard)

# Check logs
# (Use Dockploy logs tab)

# Redeploy
# (Click "Redeploy" button in Dockploy)

# Access console
# (Use "Console" tab in Dockploy)

# Run artisan commands in console
php artisan route:list
php artisan queue:work
php artisan migrate:status
```

---

**Need Help?** Check the [DEPLOYMENT.md](./DEPLOYMENT.md) guide or Dockploy's support documentation.

