# Laravel URL Shortener

A simple and scalable URL Shortener built with Laravel.  
This project allows users to generate short URLs and redirect them to the original links while tracking click counts.

---

# Features

- Generate short URLs
- Redirect using short code
- URL validation
- Click tracking
- REST API support
- Clean Laravel architecture
- JSON responses
- MySQL database integration

---

# Tech Stack

- PHP 8+
- Laravel 9/10/11/12
- MySQL
- REST API
- Eloquent ORM

---

# Installation

## Clone Repository

```bash
git clone https://github.com/your-username/url-shortener.git
```

---

## Navigate to Project

```bash
cd url-shortener
```

---

## Install Dependencies

```bash
composer install
```

---

## Copy Environment File

```bash
cp .env.example .env
```

---

## Generate Application Key

```bash
php artisan key:generate
```

---

# Database Configuration

Update `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shortener
DB_USERNAME=root
DB_PASSWORD=
```

---

# Run Migrations

```bash
php artisan migrate
```

---

# Start Development Server

```bash
php artisan serve
```

Application runs on:

```text
http://127.0.0.1:8000
```

---

# API Endpoints

## Create Short URL

### Request

```http
POST /api/shorten
```

### Headers

```text
Accept: application/json
Content-Type: application/json
```

### Request Body

```json
{
    "url": "https://www.google.com"
}
```

### Response

```json
{
    "status": 1,
    "message": "stored",
    "short_url": "http://127.0.0.1:8000/abc123"
}
```

---

# Redirect URL

### Request

```http
GET /{short_code}
```

### Example

```text
http://127.0.0.1:8000/abc123
```

This redirects to the original URL.

---

# Database Structure

## urls Table

| Column | Type |
|---|---|
| id | bigint |
| original_url | text/string |
| short_code | string |
| clicks | bigint |
| created_at | timestamp |
| updated_at | timestamp |

---

# Validation

The project validates:
- Required URL field
- Proper URL format

Example validation response:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "url": [
            "URL field is required."
        ]
    }
}
```

---

# Future Improvements

- Custom aliases
- URL expiration
- QR code generation
- Redis caching
- Queue jobs
- User authentication
- Analytics dashboard
- Docker support
- Rate limiting
- API documentation

---

# Author

Developed using Laravel for backend learning and scalable API architecture practice.