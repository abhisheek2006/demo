# Articles and Cloudflare R2 setup

## Database

For this Windows development copy, a fresh isolated MariaDB data directory is prepared at `storage/local-mariadb` on loopback port 3307. Run `start-local-db.cmd` in one CMD window and leave it open. In a second CMD window, run `import-local-db.cmd` to create `swastihomoeo_local` and load every table, including `articles`. The local `.env` already points to this database. The local database files are ignored by Git.

For other MySQL installs or a production database, run `database/migrations/2026_12_03_create_articles.sql` against the database configured in `.env`. The main install schemas (`database/schema.sql` and `database/hostinger-schema.sql`) also include the articles table for new installations.

## Cloudflare R2 images

Create an R2 bucket and an S3 API token with object read/write permissions for that bucket. For public article images, connect a custom domain to the bucket or enable its `r2.dev` public development URL. Set that image base URL and the S3 credentials in `.env`:

```dotenv
R2_ACCOUNT_ID=your_cloudflare_account_id
R2_ACCESS_KEY_ID=your_r2_access_key_id
R2_SECRET_ACCESS_KEY=your_r2_secret_access_key
R2_BUCKET=your_bucket_name
R2_PUBLIC_URL=https://images.example.com
```

The R2 endpoint uses `https://<ACCOUNT_ID>.r2.cloudflarestorage.com` and region `auto`. Uploaded cover and gallery images are limited to JPG, PNG, WebP, and GIF, up to 5 MB each. Gallery images display after the article text. Drafts only appear in the admin area; published articles appear at `/articles` and `/articles/{slug}`.

After the database import, start the PHP server from the project root:

```cmd
php -S 127.0.0.1:8000 -t public_html public_html/index.php
```

Then open `http://127.0.0.1:8000/admin`. Admin access is local-only by default (`ADMIN_LOCAL_ONLY=true`), and local requests on `localhost` and `127.0.0.1` generate local URLs even when `APP_URL` is set to the live domain. Set `ADMIN_LOCAL_ONLY=false` only when you intentionally want to enable remote admin access.
