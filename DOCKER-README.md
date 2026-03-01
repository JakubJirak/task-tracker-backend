# Quick Start Guide - Docker & Dockploy Deployment

## 🚀 Quick Deploy to Dockploy

1. **Push your code to Git** (if not already done):
   ```bash
   git add .
   git commit -m "Add Docker configuration"
   git push
   ```

2. **Create Application in Dockploy**:
   - Log in to your Dockploy dashboard
   - Click "Create Application"
   - Connect your Git repository
   - Select this repository and branch

3. **Configure Settings**:
   - Build Method: **Dockerfile**
   - Port: **80**
   - Health Check: `/api/health`

4. **Set Environment Variables**:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://your-domain.com
   DB_CONNECTION=sqlite
   ```

5. **Deploy** and wait for the build to complete!

📖 **Full deployment guide**: See [DEPLOYMENT.md](./DEPLOYMENT.md)

---

## 🐳 Local Testing with Docker

### Option 1: Quick Test Script

Run the test script to build and test locally:

```bash
./docker-test.sh
```

This will:
- Build the Docker image
- Start the container on port 8080
- Run health checks
- Show you useful commands

### Option 2: Manual Docker Commands

```bash
# Build the image
docker build -t task-tracker-api .

# Run the container
docker run -d -p 8080:80 --name task-tracker task-tracker-api

# View logs
docker logs -f task-tracker

# Test the API
curl http://localhost:8080/api/health
```

### Option 3: Docker Compose (with PostgreSQL)

For local development with a real database:

```bash
# Start all services (app + database)
docker-compose up -d

# View logs
docker-compose logs -f

# Stop services
docker-compose down
```

---

## 📋 What's Included

The Docker setup includes:

- ✅ **PHP 8.4** with all required extensions
- ✅ **Nginx** web server (optimized for Laravel)
- ✅ **PHP-FPM** for processing PHP requests
- ✅ **Supervisor** to manage processes
- ✅ **Queue Workers** (2 workers by default)
- ✅ **Auto migrations** on startup
- ✅ **Health checks** for monitoring
- ✅ **Production optimizations** (OPcache, route caching, etc.)

---

## 🔧 Environment Variables

Required for production:

| Variable | Description | Example |
|----------|-------------|---------|
| `APP_KEY` | Encryption key | Auto-generated |
| `APP_ENV` | Environment | `production` |
| `APP_URL` | Your domain | `https://api.example.com` |
| `DB_CONNECTION` | Database type | `sqlite`, `pgsql`, `mysql` |

See `.env.production` for all available options.

---

## 📡 API Endpoints

Once deployed, your API will be available at:

- `GET /api/health` - Health check
- `GET /api/user` - Get authenticated user
- `GET /api/v1/tags` - List tags
- `GET /api/v1/projects` - List projects
- `GET /api/v1/tasks` - List tasks
- And more... (see `routes/api.php`)

---

## 🆘 Troubleshooting

### Build Fails
- Check Docker logs for errors
- Ensure all dependencies are in `composer.json`
- Verify PHP version compatibility

### Application Not Starting
- Check if `APP_KEY` is set
- Verify database connection
- Check container logs: `docker logs <container-name>`

### Need Shell Access?
```bash
# Docker
docker exec -it task-tracker sh

# Dockploy
Use the "Console" tab in the dashboard
```

---

## 📚 Resources

- [Full Deployment Guide](./DEPLOYMENT.md)
- [Dockploy Documentation](https://docs.dockploy.com)
- [Laravel Deployment](https://laravel.com/docs/deployment)

---

## ✨ Features

- 🔒 **Secure**: HTTPS/SSL support via Dockploy
- 🚀 **Fast**: Optimized with OPcache and caching
- 📊 **Monitored**: Health checks and logging
- 🔄 **Scalable**: Easy horizontal scaling in Dockploy
- 🛠 **Maintainable**: Zero-downtime deployments

---

**Ready to deploy?** Follow the steps above or check [DEPLOYMENT.md](./DEPLOYMENT.md) for detailed instructions.

