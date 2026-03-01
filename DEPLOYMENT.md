# Deploying Task Tracker API to Dockploy

This guide explains how to deploy your Laravel API application to Dockploy.

## Prerequisites

- A Dockploy account and instance
- Git repository (GitHub, GitLab, or Bitbucket)
- Your application code pushed to the repository

## Deployment Steps

### 1. Push Your Code to Git

Make sure all the new Docker files are committed and pushed:

```bash
git add Dockerfile .dockerignore .env.production
git commit -m "Add Docker configuration for Dockploy deployment"
git push
```

### 2. Create Application in Dockploy

1. Log in to your Dockploy dashboard
2. Click **"Create Application"** or **"New Project"**
3. Select **"Deploy from Git"**
4. Connect your Git repository:
   - Choose your Git provider (GitHub/GitLab/Bitbucket)
   - Authorize Dockploy to access your repository
   - Select the `task-tracker-backend` repository
   - Choose the branch to deploy (e.g., `main` or `master`)

### 3. Configure Build Settings

In the application settings:

- **Build Method**: Dockerfile
- **Dockerfile Path**: `./Dockerfile`
- **Port**: `80`
- **Health Check Path**: `/api/health`

### 4. Set Environment Variables

In the Dockploy environment variables section, add the following (you can copy from `.env.dockploy`):

**Required Variables:**

```
APP_NAME=Task Tracker API
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-actual-domain.com
LOG_LEVEL=error
DB_CONNECTION=sqlite
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
```

**Required for Frontend Integration:**

```
FRONTEND_URL=https://your-frontend-domain.com
SANCTUM_STATEFUL_DOMAINS=your-frontend-domain.com,localhost:3000,localhost:5173
SESSION_DOMAIN=.your-domain.com
```

**Important:** 
- Leave `APP_KEY` empty initially. The application will generate it on first startup.
- Replace domains with your actual frontend and API domains
- `SESSION_DOMAIN` should start with a dot (`.`) for subdomain cookies
- See `.env.dockploy` for complete list of all available variables

### 5. Configure Domain (Optional)

1. Go to the **Domains** section in Dockploy
2. Add your custom domain or use the provided subdomain
3. Enable **HTTPS/SSL** (Dockploy usually handles this automatically)

### 6. Deploy

1. Click **"Deploy"** button
2. Watch the build logs to ensure everything builds correctly
3. Wait for the deployment to complete (usually 2-5 minutes)

### 7. Post-Deployment Configuration

After the first deployment:

1. Check the application logs in Dockploy
2. If `APP_KEY` was empty, the application generated one automatically
3. Copy the generated key from logs and add it to environment variables for consistency
4. The migrations run automatically on startup

### 8. Verify Deployment

Test your API endpoints:

```bash
# Health check
curl https://your-domain.com/api/health

# Should return: {"status":"ok","timestamp":"2026-03-01T..."}
```

## Database Options

### Option 1: SQLite (Default)

The Dockerfile is configured to use SQLite by default:
- Database file is created automatically at `/var/www/html/database/database.sqlite`
- No additional configuration needed
- Good for small to medium applications

### Option 2: PostgreSQL/MySQL (Recommended for Production)

If you need a more robust database:

1. In Dockploy, create a **Database Service**:
   - Select PostgreSQL or MySQL
   - Note the connection details provided

2. Update environment variables:
   ```
   DB_CONNECTION=pgsql  # or mysql
   DB_HOST=<provided-by-dockploy>
   DB_PORT=5432  # or 3306 for MySQL
   DB_DATABASE=task_tracker
   DB_USERNAME=<provided-by-dockploy>
   DB_PASSWORD=<provided-by-dockploy>
   ```

3. Redeploy the application

## Environment Variables Reference

### Essential Variables

| Variable | Description | Example |
|----------|-------------|---------|
| `APP_NAME` | Application name | `Task Tracker API` |
| `APP_ENV` | Environment | `production` |
| `APP_KEY` | Encryption key | Auto-generated or `base64:...` |
| `APP_DEBUG` | Debug mode | `false` |
| `APP_URL` | Application URL | `https://api.yourdomain.com` |
| `DB_CONNECTION` | Database type | `sqlite`, `pgsql`, or `mysql` |

### Optional Variables

| Variable | Description | Default |
|----------|-------------|---------|
| `LOG_LEVEL` | Logging level | `error` |
| `SESSION_LIFETIME` | Session duration (minutes) | `120` |
| `QUEUE_CONNECTION` | Queue driver | `database` |
| `CACHE_STORE` | Cache driver | `database` |

## Scaling

### Queue Workers

The Docker container runs 2 queue workers by default (via Supervisor). To adjust:

1. Modify the `Dockerfile` supervisor configuration
2. Change `numprocs=2` to your desired number
3. Redeploy

### Horizontal Scaling

In Dockploy, you can scale horizontally:
1. Go to application settings
2. Increase the number of replicas/instances
3. Dockploy will automatically load balance

## Monitoring & Logs

### View Logs

In Dockploy:
1. Go to your application
2. Click **"Logs"** tab
3. View real-time logs from:
   - Nginx (web server)
   - PHP-FPM (application)
   - Queue workers

### Application Logs

Laravel logs are stored in `/var/www/html/storage/logs/` inside the container.

### Health Check

The application includes a health check endpoint:
- **URL**: `/api/health`
- **Response**: `{"status":"ok","timestamp":"..."}`
- Checked every 30 seconds by Docker

## Troubleshooting

### Build Fails

**Issue**: Composer install fails
- Check PHP version compatibility in `composer.json`
- Ensure all required extensions are installed in Dockerfile

**Issue**: Permission errors
- The Dockerfile sets correct permissions automatically
- If issues persist, check storage and cache directories

### Runtime Issues

**Issue**: 500 Internal Server Error
1. Check Dockploy logs for details
2. Verify `APP_KEY` is set
3. Ensure database connection is correct
4. Check file permissions

**Issue**: Database connection failed
1. Verify database service is running
2. Check environment variables
3. Ensure network connectivity between services

**Issue**: Routes not found
1. Check if route caching is causing issues
2. Clear cache: Add a one-time command to clear routes
   ```bash
   php artisan route:clear
   ```

### Getting Shell Access

To run commands inside the container:
1. In Dockploy, go to application
2. Click **"Console"** or **"Terminal"**
3. Run Laravel commands:
   ```bash
   php artisan route:list
   php artisan queue:work
   php artisan tinker
   ```

## Performance Optimization

The Dockerfile includes several optimizations:

1. **OPcache**: PHP opcode caching enabled
2. **Config/Route Caching**: Cached on startup
3. **Composer**: Optimized autoloader
4. **Nginx**: Gzip compression enabled
5. **PHP-FPM**: Dynamic process management

## Security Considerations

1. **APP_DEBUG**: Always set to `false` in production
2. **APP_KEY**: Keep secret, never commit to Git
3. **Database Credentials**: Use Dockploy's secret management
4. **HTTPS**: Enable SSL in Dockploy domain settings
5. **CORS**: Configure properly for your frontend domain

## Updating the Application

### Zero-Downtime Deployments

Dockploy supports rolling updates:

1. Push changes to your Git repository
2. In Dockploy, click **"Redeploy"** or enable **Auto Deploy**
3. Dockploy will:
   - Build new image
   - Start new containers
   - Health check new containers
   - Switch traffic to new containers
   - Stop old containers

### Manual Deployment

```bash
# Make changes locally
git add .
git commit -m "Your changes"
git push

# Dockploy will auto-deploy if enabled, or click "Deploy" in dashboard
```

## Backup & Restore

### Database Backup (SQLite)

The SQLite database is in the container. To persist data:

1. Use Dockploy **Volumes** feature
2. Mount `/var/www/html/database` to a persistent volume
3. Or use external database (PostgreSQL/MySQL)

### Database Backup (PostgreSQL/MySQL)

Use Dockploy's database backup features or run manual backups:

```bash
# PostgreSQL
pg_dump -h host -U user database > backup.sql

# MySQL
mysqldump -h host -u user -p database > backup.sql
```

## Support & Resources

- **Dockploy Documentation**: https://docs.dockploy.com
- **Laravel Documentation**: https://laravel.com/docs
- **Docker Best Practices**: https://docs.docker.com/develop/dev-best-practices/

## Quick Start Checklist

- [ ] Push code with Dockerfile to Git
- [ ] Create application in Dockploy
- [ ] Connect Git repository
- [ ] Set environment variables
- [ ] Deploy application
- [ ] Verify health check endpoint
- [ ] Test API endpoints
- [ ] Configure custom domain (optional)
- [ ] Enable HTTPS
- [ ] Set up monitoring/alerts

## API Endpoints

Your deployed API will be available at:

```
GET  /api/health                         # Health check
GET  /api/user                          # Authenticated user
GET  /api/v1/tags                       # List tags
POST /api/v1/projects                   # Create project
GET  /api/v1/projects                   # List projects
GET  /api/v1/tasks                      # List tasks
POST /api/v1/tasks/{id}/complete        # Complete task
...and more (see routes/api.php)
```

All `/api/v1/*` endpoints require authentication via Laravel Sanctum.

---

**Need help?** Check Dockploy's support channels or your hosting provider's documentation.

