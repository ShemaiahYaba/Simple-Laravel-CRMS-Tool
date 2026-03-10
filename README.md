# Simple Laravel CRMS Tool

A lightweight Customer Relationship Management System (CRMS) built with Laravel 12. Track customers, manage addresses and pain points, and export data to Excel or Word.

## Features

- **Dashboard** — Overview of total customers, clients vs leads, and business vs individual breakdowns with a recent activity list
- **Customer Management** — Full CRUD with search (name, business, email), filtering by category and type, and sorting
- **Address Book** — Multiple addresses per customer with optional labels
- **Pain Points** — Log customer pain points with interaction dates and notes
- **Data Export** — Export customers and pain points to `.xlsx`, and address book to `.docx`
- **Authentication** — Simple login/logout system

## Tech Stack

| Layer | Package |
|---|---|
| Framework | Laravel 12 |
| Language | PHP 8.2+ |
| Database | SQLite (default) |
| Frontend | Blade + Tailwind CSS v4 |
| Spreadsheets | phpoffice/phpspreadsheet |
| Word Docs | phpoffice/phpword |
| Testing | Pest v4 |

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm

## Setup

```bash
# Clone the repository
git clone <repo-url>
cd Simple-Laravel-CRMS-Tool

# Run the automated setup (installs dependencies, generates key, runs migrations, builds assets)
composer run setup
```

That's it. The app is ready to use.

### Manual Setup

If you prefer to run each step individually:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## Running Locally

```bash
# Start the development server (Laravel + Vite)
composer run dev
```

The app will be available at `http://localhost:8000`.

## Default Login

After running migrations, seed a default user:

```bash
php artisan db:seed
```

| Field | Value |
|---|---|
| Email | test@example.com |
| Password | password |

## Data Model

```
Customer
├── name (required)
├── business_name
├── email
├── phone
├── category: business | individual
├── type: client | lead
├── addresses[]
│   ├── address (required)
│   └── label
└── pain_points[]
    ├── pain_point (required)
    ├── interaction_date (required)
    └── notes
```

## Exports

| Export | Format | Route |
|---|---|---|
| All customers | `.xlsx` | `/export/customers` |
| All pain points | `.xlsx` | `/export/pain-points` |
| Address book | `.docx` | `/export/addresses` |

Files are named with a timestamp, e.g. `customers_2026-03-10_143000.xlsx`.

## Testing

```bash
# Run all tests
php artisan test --compact

# Run a specific test file
php artisan test --compact tests/Feature/CustomerTest.php

# Filter by test name
php artisan test --compact --filter=createCustomer
```

Tests are written with [Pest v4](https://pestphp.com) and live in `tests/Feature` and `tests/Unit`.

## License

MIT
