# Deployment Guide

## ⚠️ Important Note

**Vercel does not natively support PHP applications.** This project requires PHP runtime and MongoDB, which are not available on Vercel's platform.

## Recommended Hosting Options

### Option 1: Railway (Recommended - Easiest)

Railway supports PHP and MongoDB natively.

1. **Sign up at**: https://railway.app
2. **Create a new project**
3. **Add MongoDB service**:
   - Click "New" → "Database" → "MongoDB"
   - Note the connection string
4. **Add PHP service**:
   - Click "New" → "GitHub Repo"
   - Connect your repository
   - Railway will auto-detect PHP
5. **Set environment variables**:
   ```
   MONGODB_HOST=your-mongodb-host
   MONGODB_PORT=27017
   MONGODB_DB=eprocure
   MONGODB_USER=your-user
   MONGODB_PASS=your-password
   ```
6. **Deploy**: Railway will automatically deploy

**Cost**: Free tier available, then pay-as-you-go

---

### Option 2: Heroku

1. **Install Heroku CLI**: https://devcenter.heroku.com/articles/heroku-cli
2. **Login**:
   ```bash
   heroku login
   ```
3. **Create app**:
   ```bash
   heroku create your-app-name
   ```
4. **Add MongoDB addon**:
   ```bash
   heroku addons:create mongolab:sandbox
   ```
5. **Set config vars**:
   ```bash
   heroku config:set MONGODB_HOST=your-host
   heroku config:set MONGODB_DB=eprocure
   ```
6. **Deploy**:
   ```bash
   git push heroku master
   ```
7. **Initialize database**:
   ```bash
   heroku run php config/init_db.php
   ```

**Cost**: Free tier discontinued, starts at $7/month

---

### Option 3: DigitalOcean App Platform

1. **Sign up at**: https://www.digitalocean.com
2. **Create App** → Connect GitHub repository
3. **Configure**:
   - Runtime: PHP
   - Build command: `composer install`
   - Run command: `php -S 0.0.0.0:8080 -t public`
4. **Add MongoDB Database** (Managed Database)
5. **Set environment variables**
6. **Deploy**

**Cost**: Starts at $5/month

---

### Option 4: Traditional Shared Hosting

For shared hosting providers like:
- cPanel hosting
- Bluehost
- HostGator
- SiteGround

1. Upload files via FTP/SFTP
2. Set `public/` as document root
3. Configure MongoDB connection
4. Run `config/init_db.php` via browser

**Cost**: $3-10/month

---

### Option 5: VPS (Virtual Private Server)

Providers: DigitalOcean, Linode, Vultr, AWS EC2

1. **Set up server** (Ubuntu recommended)
2. **Install LAMP/LEMP stack**:
   ```bash
   sudo apt update
   sudo apt install apache2 php php-mongodb composer
   ```
3. **Install MongoDB**:
   ```bash
   # Follow MongoDB installation guide
   ```
4. **Clone repository**:
   ```bash
   git clone your-repo
   cd eprocurement_system
   ```
5. **Configure Apache**:
   - Point DocumentRoot to `public/`
   - Enable mod_rewrite
6. **Set permissions**:
   ```bash
   chmod 755 uploads/
   ```
7. **Initialize database**:
   ```bash
   php config/init_db.php
   ```

**Cost**: $5-20/month

---

## Quick Deploy to Railway (Step-by-Step)

1. **Push code to GitHub** (if not already):
   ```bash
   git add .
   git commit -m "Ready for deployment"
   git push origin main
   ```

2. **Go to Railway**: https://railway.app

3. **Click "New Project"** → "Deploy from GitHub repo"

4. **Select your repository**

5. **Add MongoDB**:
   - Click "+ New" → "Database" → "MongoDB"
   - Copy the connection details

6. **Configure PHP service**:
   - Click on the PHP service
   - Go to "Variables" tab
   - Add:
     ```
     MONGODB_HOST=your-mongodb-host.railway.app
     MONGODB_PORT=27017
     MONGODB_DB=eprocure
     MONGODB_USER=your-user
     MONGODB_PASS=your-password
     ```

7. **Set Root Directory** (if needed):
   - Settings → Root Directory: `/`

8. **Deploy**: Railway will automatically build and deploy

9. **Get your URL**: Railway provides a URL like `your-app.railway.app`

10. **Initialize database**:
    - Visit: `https://your-app.railway.app/config/init_db.php?key=init_2024_secure`

---

## Environment Variables

Set these in your hosting platform:

```
MONGODB_HOST=localhost (or your MongoDB host)
MONGODB_PORT=27017
MONGODB_DB=eprocure
MONGODB_USER= (optional)
MONGODB_PASS= (optional)
BASE_URL=https://your-domain.com/public
```

---

## Post-Deployment Checklist

- [ ] Database initialized
- [ ] Default admin password changed
- [ ] Environment variables set
- [ ] File permissions correct
- [ ] SSL certificate installed (HTTPS)
- [ ] Error reporting disabled in production
- [ ] Base URL updated in config

---

## Need Help?

- Railway Docs: https://docs.railway.app
- Heroku PHP Guide: https://devcenter.heroku.com/articles/getting-started-with-php
- DigitalOcean Guide: https://www.digitalocean.com/community/tags/php

