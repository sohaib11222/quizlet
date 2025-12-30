# OAuth Setup Guide

This guide will help you set up Google and Facebook OAuth login for your application.

## Step 1: Database Setup

Run the OAuth database migration:
- Option 1: Import `backend/database/structure/add_oauth_fields.sql` via phpMyAdmin
- Option 2: Run `backend/database/structure/add_oauth_setup.php` in your browser:
  ```
  http://localhost/quizyall/backend/database/structure/add_oauth_setup.php
  ```

This will add:
- `oauth_provider` field (stores 'google' or 'facebook')
- `oauth_id` field (stores the OAuth provider's user ID)
- Makes `password` field nullable (for OAuth users who don't have passwords)

## Step 2: Google OAuth Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable Google+ API:
   - Go to "APIs & Services" > "Library"
   - Search for "Google+ API" and enable it
4. Create OAuth 2.0 credentials:
   - Go to "APIs & Services" > "Credentials"
   - Click "Create Credentials" > "OAuth client ID"
   - Choose "Web application"
   - Add authorized redirect URI:
     ```
     http://localhost/quizyall/backend/auth/google_callback.php
     ```
   - Copy the **Client ID** and **Client Secret**

5. Update `backend/auth/oauth_config.php`:
   ```php
   define('GOOGLE_CLIENT_ID', 'YOUR_ACTUAL_CLIENT_ID');
   define('GOOGLE_CLIENT_SECRET', 'YOUR_ACTUAL_CLIENT_SECRET');
   ```

## Step 3: Facebook OAuth Setup

1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app:
   - Click "My Apps" > "Create App"
   - Choose "Consumer" or "Other" as app type
   - Fill in app details
3. Add Facebook Login:
   - In your app dashboard, go to "Add Product"
   - Find "Facebook Login" and click "Set Up"
4. Configure OAuth Redirect URIs:
   - Go to "Facebook Login" > "Settings"
   - Add Valid OAuth Redirect URIs:
     ```
     http://localhost/quizyall/backend/auth/facebook_callback.php
     ```
   - Save changes
5. Get App ID and Secret:
   - Go to "Settings" > "Basic"
   - Copy the **App ID** and **App Secret**

6. Update `backend/auth/oauth_config.php`:
   ```php
   define('FACEBOOK_APP_ID', 'YOUR_ACTUAL_APP_ID');
   define('FACEBOOK_APP_SECRET', 'YOUR_ACTUAL_APP_SECRET');
   ```

## Step 4: Update Redirect URIs for Production

When deploying to production, update:
1. `backend/auth/oauth_config.php` - Change all `http://localhost/quizyall` to your production URL
2. Google Cloud Console - Add production redirect URI
3. Facebook App Settings - Add production redirect URI

## How It Works

1. User clicks "Log in with Google" or "Continue with Facebook"
2. User is redirected to Google/Facebook login page
3. After authentication, user is redirected back to callback handler
4. Callback handler:
   - Gets user info from OAuth provider
   - Checks if user exists (by OAuth ID or email)
   - If exists: logs in
   - If email exists but OAuth not linked: links OAuth to existing account
   - If new: creates new account with student role
5. User is redirected to appropriate dashboard

## Security Notes

- OAuth credentials are stored in `oauth_config.php` - keep this file secure
- Never commit OAuth credentials to public repositories
- Use environment variables in production
- All OAuth users are created with 'student' role by default

## Troubleshooting

**Error: "Invalid redirect URI"**
- Make sure redirect URIs in Google/Facebook settings match exactly (including http/https and trailing slashes)

**Error: "Access denied"**
- Check that OAuth credentials are correct in `oauth_config.php`
- Verify redirect URIs are authorized in provider settings

**User not created**
- Check database connection
- Verify OAuth fields were added to users table
- Check PHP error logs

