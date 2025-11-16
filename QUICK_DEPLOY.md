# 🚀 Quick Deploy Guide - Railway (Recommended)

## Why Railway?
- ✅ Free tier available
- ✅ Native PHP support
- ✅ Built-in MongoDB
- ✅ Automatic deployments from GitHub
- ✅ Easy setup (5 minutes)

## Step-by-Step Deployment

### 1. Push to GitHub (if not already done)
```bash
git add .
git commit -m "Ready for deployment"
git push origin main
```

### 2. Deploy on Railway

1. **Go to**: https://railway.app
2. **Sign up** with GitHub
3. **Click "New Project"**
4. **Select "Deploy from GitHub repo"**
5. **Choose your repository**

### 3. Add MongoDB Database

1. In your Railway project, click **"+ New"**
2. Select **"Database"** → **"MongoDB"**
3. Railway will create a MongoDB instance
4. **Copy the connection details** (you'll need them)

### 4. Configure Environment Variables

1. Click on your **PHP service**
2. Go to **"Variables"** tab
3. Click **"+ New Variable"**
4. Add these variables (get values from MongoDB service):

```
MONGODB_HOST=your-mongodb-host.railway.app
MONGODB_PORT=27017
MONGODB_DB=eprocure
MONGODB_USER=your-username
MONGODB_PASS=your-password
```

5. Also add:
```
BASE_URL=https://your-app.railway.app/public
```

### 5. Get Your App URL

1. Railway will automatically deploy
2. Click on your **PHP service**
3. Go to **"Settings"** → **"Generate Domain"**
4. Copy your app URL (e.g., `your-app.railway.app`)

### 6. Initialize Database

1. Visit: `https://your-app.railway.app/config/init_db.php?key=init_2024_secure`
2. You should see "Database Initialization" success message
3. Default admin credentials will be shown

### 7. Login

1. Go to: `https://your-app.railway.app/public/login.php`
2. Login with:
   - **Email**: admin@example.com
   - **Password**: Admin@123
3. **⚠️ IMPORTANT**: Change password immediately!

## Your App is Live! 🎉

Your deployment URL will be something like:
**https://your-app.railway.app/public**

---

## Alternative: Deploy to Heroku

If you prefer Heroku:

1. Install Heroku CLI
2. Run:
```bash
heroku login
heroku create your-app-name
heroku addons:create mongolab:sandbox
git push heroku main
heroku run php config/init_db.php
```

---

## Troubleshooting

**Database connection error?**
- Check MongoDB service is running in Railway
- Verify environment variables are set correctly
- Check MongoDB connection string format

**404 errors?**
- Make sure BASE_URL is set correctly
- Check that `public/` is the document root

**Need help?**
- Railway Docs: https://docs.railway.app
- Check Railway logs in the dashboard

