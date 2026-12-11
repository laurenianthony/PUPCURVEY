# Render Deployment & Email Setup Instructions

This document contains the required steps to update the production deployment and configure the email system for the Forgot Password functionality.

### 1. Install the HTTP Mailer Package

Run the following command in the terminal to install the required package for email delivery on Render:

```bash
composer require lmottasin/laravel-http-mailer
```

### 2. Update Environment Variables on Render

Go to the Render Dashboard → Select the PUPCurvey service → Environment tab.

Update the Mail configuration by adding the following variables:

```env
MAIL_MAILER=brevo
BREVO_API_KEY=(lagay mo ang API key mo dito)
MAIL_FROM_ADDRESS="azialanicole09@gmail.com"
MAIL_FROM_NAME="PUPCurvey"
```

Note: Please remove or comment out the existing SMTP variables (MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD) in the Render Dashboard to prevent conflicts.

### 3. Clear Configuration Cache

Run the following command to apply the new environment variables:

```bash
php artisan config:clear
```

### 4. Deploy and Push Changes

Since we installed a new Composer package, you need to commit the updated composer.json and composer.lock files and push them to GitHub. Render will automatically redeploy once the new commit is detected.

```bash
git add composer.json composer.lock
git commit -m "chore: setup brevo mailer for production"
git push origin main
```

### 5. Final Verification

- Once Render finishes deploying, test the functionality:

- Go to the live site.

- Navigate to the /forgot-password page.

- Submit a valid user email.

- Check the corresponding inbox to confirm the reset link arrives.