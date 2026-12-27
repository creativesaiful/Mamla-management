# Mamla Management / Lawyer Case Diary

Mamla Management হলো আইনজীবী ও চেম্বারের মামলা ব্যবস্থাপনা, আদালত, নথি, কর্মী, এসএমএস এবং অ্যাকাউন্ট ব্যবস্থাপনার জন্য তৈরি Laravel অ্যাপ্লিকেশন।

## প্রধান ফিচার

- অ্যাডমিন, আইনজীবী ও স্টাফ ভূমিকা ভিত্তিক অ্যাক্সেস
- চেম্বারভিত্তিক মামলা ও আদালত ব্যবস্থাপনা
- মামলার পরবর্তী তারিখ, স্টেজ ও মন্তব্য সংরক্ষণ
- মামলা অনুসন্ধান, PDF export ও DOCX তৈরি
- কর্মী নিয়ন্ত্রণ ও আইনজীবী অনুমোদন
- প্রোফাইল ও ছবি ব্যবস্থাপনা
- SMS পাঠানো ও SMS লগ
- Render/Docker আকারে cloud deployment

## Live deployment

- Live URL: https://mamla-management.onrender.com
- Login URL: https://mamla-management.onrender.com/login
- Platform: Render free web service এবং PostgreSQL
- Render web service ঘুমিয়ে থাকলে প্রথম request-এ কিছু সময় লাগতে পারে।
- Free PostgreSQL-এর মেয়াদ/ব্যবহারের সীমা থাকতে পারে।

## প্রথমবার লগইন

[database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php)-এর seed-এ প্রাথমিক super-admin তৈরি হয়।

- মোবাইল/লগইন: `01700000099`
- পাসওয়ার্ড: `123456789`

প্রথমবার প্রবেশের পর পাসওয়ার্ড পরিবর্তন করা বাঞ্ছনীয়। পাসওয়ার্ডটি সহজ এবং অনুমানযোগ্য, তাই production-এ নিজস্ব strong password ব্যবহার করুন।

## প্রযুক্তি

- PHP 8.2+
- Laravel 12
- Composer
- Node.js ও npm
- Vite
- Bootstrap
- PostgreSQL বা MySQL

## স্থানীয় setup

### ১. repository clone

```bash
git clone https://github.com/creativesaiful/Mamla-management.git
cd Mamla-management
```

### ২. PHP ও frontend dependencies

```bash
composer install
npm install
```

### ৩. environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Windows/PowerShell-এ `.env.example` থেকে ম্যানুয়ালি `.env` তৈরি করুন অথবা:

```powershell
Copy-Item .env.example .env
```

তারপর `.env`-এ database ও application URL সেট করুন। SQLite দিয়ে quick local setup করতে চাইলে:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

SQLite ফাইল তৈরি করতে:

```bash
touch database/database.sqlite
```

Windows-এ ফাইলটি ম্যানুয়ালি তৈরি করতে পারেন।

### ৪. migration ও seed

```bash
php artisan migrate --seed
```

Migration ছাড়া seed চালাতে:

```bash
php artisan db:seed
```

Database reset করে migration ও seed আবার চালাতে:

```bash
php artisan migrate:fresh --seed
```

সতর্কতা: `migrate:fresh` বিদ্যমান database-এর সব টেবিল ও ডেটা মুছে ফেলবে।

### ৫. frontend assets

```bash
npm run build
```

Development watch mode:

```bash
npm run dev
```

### ৬. application চালু

```bash
php artisan serve
```

তারপর `http://127.0.0.1:8000/login` খুলুন।

## গুরুত্বপূর্ণ environment variables

### Application

```dotenv
APP_NAME="Lawyer Case Diary"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-free-subdomain.example
ASSET_URL=https://your-free-subdomain.example
APP_KEY=base64-generated-key
LOG_CHANNEL=stderr
```

### PostgreSQL

Laravel database config `DB_URL` ব্যবহার করে। Render-এর Internal Database URL সেট করুন:

```dotenv
DB_CONNECTION=pgsql
DB_URL=postgresql://user:password@internal-host/database
DATABASE_URL=postgresql://user:password@internal-host/database
```

### প্রাথমিক super-admin seed

Deployment startup থেকে DatabaseSeeder চালাতে:

```dotenv
RUN_DATABASE_SEEDER=true
SUPER_ADMIN_MOBILE=01700000099
SUPER_ADMIN_PASSWORD=strong-password
SUPER_ADMIN_NAME="Super Admin"
```

Seeder সফলভাবে চলার পর `RUN_DATABASE_SEEDER=false` করা নিরাপদ। [DatabaseSeeder.php](database/seeders/DatabaseSeeder.php) env-এর মান না পেলে `01700000099` এবং `123456789` ব্যবহার করে।

## Docker

Repository-এর [Dockerfile](Dockerfile) এবং [docker/](docker/) ব্যবহার করে Docker build/run করা যায়।

```bash
docker build -t mamla-management .
docker run --rm -p 8080:80 \
  -e APP_KEY="your-app-key" \
  -e APP_URL="http://localhost:8080" \
  -e DB_CONNECTION="pgsql" \
  -e DB_URL="postgresql://..." \
  mamla-management
```

Container startup-এ migrations চালাতে:

```dotenv
RUN_MIGRATIONS=true
```

Container startup-এ DatabaseSeeder চালাতে:

```dotenv
RUN_DATABASE_SEEDER=true
```

`RUN_DATABASE_SEEDER=true` deployment startup-এর প্রতিবার seed চালায়। একবার সঠিক seed হয়ে গেলে false করে redeploy করুন।

## Render deployment

1. Render Dashboard-এ নতুন Docker Web Service তৈরি করুন।
2. `creativesaiful/Mamla-management` repository সংযুক্ত করুন।
3. Branch `main` নির্বাচন করুন।
4. Free compute plan নির্বাচন করুন।
5. Render PostgreSQL database তৈরি/সংযুক্ত করুন।
6. প্রয়োজনীয় environment variables যোগ করুন।
7. Health check path `/login` দিন।
8. Deploy করুন।

Render-এর reverse proxy behind Laravel-কে HTTPS হিসেবে সঠিকভাবে ধরতে project-এর proxy configuration এবং `APP_URL`/`ASSET_URL` সেট রাখতে হবে।

## সাধারণ Artisan commands

```bash
php artisan migrate
php artisan migrate:status
php artisan db:seed
php artisan route:list
php artisan view:cache
php artisan config:cache
php artisan optimize
php artisan storage:link
```

## tests

```bash
php artisan test
```

Frontend production build:

```bash
npm run build
```

## নিশ্চিত করার তালিকা

- `APP_KEY` সেট আছে।
- Database URL ও credentials সঠিক।
- Production-এ `APP_DEBUG=false`।
- HTTPS-এর জন্য `APP_URL` ও `ASSET_URL` সঠিক।
- `RUN_DATABASE_SEEDER` প্রয়োজন শেষ হলে false।
- Storage এবং public uploaded files একটি persistent solution বা object storage-এ রাখা যায় কি না পরীক্ষা করুন।
- SMS credentials production environment-এ সেট করুন।
- bKash configuration বর্তমানে ব্যবহার না করলে payment/bKash UI ও routes disabled রাখা বাঞ্ছনীয়।

## নিরাপত্তা নোট

- Repository বা README-তে database password, SMS keys বা API secrets commit করবেন না।
- `.env` এবং credentials Render environment variables বা secret manager-এ রাখুন।
- আগে কোথাও expose হয়ে থাকলে database password, APP_KEY এবং API/SMS keys rotate করুন।
- প্রাথমিক super-admin account তৈরি হওয়ার পর strong password সেট করুন।

## সমস্যা সমাধান

### Database connection error

- `DB_CONNECTION=pgsql`
- `DB_URL` এবং `DATABASE_URL` সঠিক আছে কিনা দেখুন।
- Web service এবং database একই Render region/network-এ আছে কিনা নিশ্চিত করুন।

### 419/CSRF বা HTTPS URL error

- `APP_URL` ও `ASSET_URL` live HTTPS URL।
- Render-এর trusted forwarded headers এবং HTTPS proxy configuration আছে কিনা নিশ্চিত করুন।

### Assets/CSS load হচ্ছে না

```bash
npm run build
php artisan storage:link
```

Deployment Docker build/assets output সঠিকভাবে তৈরি হয়েছে কিনা build logs দেখুন।

### Migration foreign key error

Migration fresh environment-এ পরীক্ষা করুন:

```bash
php artisan migrate:fresh --seed
```
