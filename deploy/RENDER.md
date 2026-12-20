# View Sales on Render (free test setup)

What the free plan means:
- The site sleeps after 15 minutes without visitors and takes about a minute to wake up.
- The free PostgreSQL database expires 30 days after it is created and has no backups. Use it for testing only.
- The free plan cannot send email over SMTP (ports 25, 465, 587), so alerts are written to the log. Real email comes with the cPanel setup.

## 1. Put the project on GitHub (private repository)
```bash
cd ~/leo-sale
ls composer.lock                       # must exist: it is created by "composer install"
git init && git add . && git commit -m "View Sales"
git branch -M main
git remote add origin https://github.com/john-sejibo/view-sales.git
git push -u origin main
```
`.env` is ignored by git, so passwords stay on your computer.

## 2. Make an app key
```bash
php artisan key:generate --show        # prints base64:....  copy the whole line
```

## 3. Create the services on Render
Dashboard > New > Blueprint > connect the GitHub repo. Render reads `render.yaml`, creates the web service and the database.
Render will ask for the secret values:
- APP_KEY: the line from step 2
- APP_URL: https://view-sales.onrender.com (change it later if Render gives another address)
- ADMIN_EMAIL: where alerts should go
- SEED_ADMIN_EMAIL and SEED_ADMIN_PASSWORD: your first admin login (long password, upper + lower case and a number)

## 4. Wait for the first deploy, then open the address
The start-up script runs the database migrations and creates the admin automatically (only when there are no users yet).
Sign in, then change the business name and alert email in Settings.

## 5. Install on the phone
Open the https address in Chrome, sign in, menu > Install app.
