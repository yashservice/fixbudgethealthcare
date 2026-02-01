# Fix Budget Health Care Project

---

## Server Requirements

Ensure your server meets the following minimum requirements:

### Laravel Version

- laravel/framework: ^12.0

### PHP Version

- **PHP >= 8.2**

### Required PHP Extensions

- Ctype
- cURL
- DOM
- Fileinfo
- Filter
- Hash
- Mbstring
- OpenSSL
- PCRE
- PDO
- Session
- Tokenizer
- XML

---

## Installation

Run command in terminal/command prompt

- composer install

### Configure Environment Variables

Edit the `.env` file and update the following values:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## Common Artisan Commands

### Clear Caches

```bash
php artisan optimize:clear
```

### Clear Configuration Cache

```bash
php artisan config:clear
```

### Clear Route Cache

```bash
php artisan route:clear
```

### Clear View Cache

```bash
php artisan view:clear
```

## File & Folder Permissions

Make sure the following directories are writable:

```bash
storage/
bootstrap/cache/
```

---

## Production Deployment Notes

- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Run the following commands:

```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
