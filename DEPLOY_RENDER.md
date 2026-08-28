# Deployment Guide for Render.com

This guide explains how to deploy the Adept Elite Consulting website to Render.com.

## Prerequisites

1. A GitHub account with the repository pushed
2. A Render.com account (free tier available)
3. A MySQL database (local development or managed service)

## Deployment Steps

### 1. Prepare Your GitHub Repository

Ensure all changes are committed and pushed:
```bash
git add .
git commit -m "Prepare for Render.com deployment"
git push origin main
```

### 2. Deploy on Render.com

**Option A: Using render.yaml (Recommended)**

1. Go to [render.com](https://render.com)
2. Click "New +" → "Blueprint"
3. Connect your GitHub repository
4. Select the repo: `Gabumugi/edpelite`
5. Render will auto-detect `render.yaml`
6. Click "Create New Services"

**Option B: Manual Web Service Setup**

1. Go to [render.com](https://render.com)
2. Click "New +" → "Web Service"
3. Connect your GitHub repository
4. Fill in the details:
   - **Name**: `adept-elite-consulting`
   - **Runtime**: Docker
   - **Branch**: `main`
   - **Dockerfile Path**: `./Dockerfile`

### 3. Configure Environment Variables

In the Render.com dashboard for your service, add these environment variables:

#### Option A: If using an external MySQL database
```
DB_HOST=your-database-host.com
DB_USER=your_database_user
DB_PASS=your_database_password
DB_NAME=adept_programs
```

#### Option B: If using Render.com's MySQL database
1. Create a MySQL database service in Render.com
2. Connect it to your web service
3. Add the `DATABASE_URL` environment variable (Render.com provides this automatically)

#### Option C: Using DATABASE_URL directly
```
DATABASE_URL=mysql://user:password@host:3306/adept_programs
```

### 4. Deploy Your Database

If using Render.com's MySQL:

1. Create a new MySQL database service:
   - Name: `adept-programs-db`
   - MySQL version: 8.0
   - Plan: Free tier (adequate for testing)

2. Connect it to your web service (Render.com handles this automatically)

3. Import the database schema:
   - Download from your local environment or use the provided `adept_programs.sql`
   - Use Render's database connection to import

Or if using an external database:

1. Ensure your database credentials are accessible from Render.com
2. Add the credentials as environment variables (see step 3)

### 5. Monitor Deployment

1. Go to your service dashboard in Render.com
2. Check the "Logs" tab for any deployment errors
3. Wait for the service to finish deploying (typically 2-5 minutes)
4. Access your site at: `https://adept-elite-consulting.onrender.com`

## Troubleshooting

### Service won't start
- Check logs in Render.com dashboard
- Ensure `PORT` environment variable isn't hardcoded (we've fixed this)
- Verify Dockerfile is correctly configured

### Database connection fails
- Verify `DATABASE_URL` or individual DB_ variables are set correctly
- Ensure database is accessible from Render.com (not behind a firewall)
- Check database credentials and name

### 404 errors on pages
- Verify your `.htaccess` file has proper rewrite rules
- Check that all PHP files are included in the Docker build
- Verify file paths don't have hardcoded localhost references

### Large file upload issues
- Render.com has file size limits
- PHP `upload_max_filesize` and `post_max_size` may need adjustment
- Consider using `.gitignore` to exclude large files

## Performance Tuning

For the free tier on Render.com:

1. **Start command** is optimized to use PHP's built-in server
2. **Database queries** have fallback logic for missing tables
3. **Asset caching** can be improved by adding cache headers in PHP

## Next Steps

After successful deployment:

1. Set up a custom domain in Render.com settings
2. Configure email notifications for build failures
3. Monitor application logs regularly
4. Set up database backups if using Render's MySQL service

## Support

For deployment issues:
- Check Render.com documentation: https://render.com/docs
- Review application logs in Render dashboard
- Verify environment variables are correctly set
