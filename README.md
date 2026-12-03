# Mapledock

Wholesale Backup is the operating desk Mapledock uses in Doha for wholesale work: customers, stock, money, and the people on the warehouse.

![Dashboard of Mapledock](docs/screenshots/dashboard.svg)

Wholesale Backup is the wholesale desk Mapledock runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Mapledock
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MAPL-0809`
- Three roles: owner, lead, and floor
- Sample rows that name Mapledock and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 909 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Mapledock uses Wholesale Backup to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MAPL-0809`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Mapledock only.

## Books

### Wholesale Backup

Table `b0809_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Wholesale Backup record 1 · Omar Aziz Mapledock · Mapledock · 1011.00
- Wholesale Backup record 2 · Layla Hassan Mapledock · Mapledock · 1035.00
- Wholesale Backup record 3 · Hassan Aziz Mapledock · Mapledock · 1059.00
- Wholesale Backup record 4 · Yara Hassan Mapledock · Mapledock · 1083.00

### Accounts · Wholesale Backup

Table `b0809_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **Tax** (`tax_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Wholesale Backup party 1 · Karim Aziz Mapledock · Mapledock · 1022.00
- Wholesale Backup party 2 · Hiba Hassan Mapledock · Mapledock · 1046.00
- Wholesale Backup party 3 · Samir Aziz Mapledock · Mapledock · 1070.00
- Wholesale Backup party 4 · Dina Hassan Mapledock · Mapledock · 1094.00

### Money · Mapledock

Table `b0809_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Wholesale Backup cash 1 · Rashid Aziz Mapledock · Mapledock · 1033.00
- Wholesale Backup cash 2 · Salma Hassan Mapledock · Mapledock · 1057.00
- Wholesale Backup cash 3 · Farid Aziz Mapledock · Mapledock · 1081.00
- Wholesale Backup cash 4 · Amira Hassan Mapledock · Mapledock · 1105.00

### Crew · Doha

Table `b0809_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Wholesale Backup crew 1 · Omar Aziz Mapledock · Mapledock · 1044.00
- Wholesale Backup crew 2 · Layla Hassan Mapledock · Mapledock · 1068.00
- Wholesale Backup crew 3 · Hassan Aziz Mapledock · Mapledock · 1092.00
- Wholesale Backup crew 4 · Yara Hassan Mapledock · Mapledock · 1116.00

### Suppliers · Wholesale Backup

Table `b0809_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Wholesale Backup supply 1 · Karim Aziz Mapledock · Mapledock · 1055.00
- Wholesale Backup supply 2 · Hiba Hassan Mapledock · Mapledock · 1079.00
- Wholesale Backup supply 3 · Samir Aziz Mapledock · Mapledock · 1103.00
- Wholesale Backup supply 4 · Dina Hassan Mapledock · Mapledock · 1127.00

### Diary · Mapledock

Table `b0809_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Wholesale Backup diary 1 · Rashid Aziz Mapledock · Mapledock · 1066.00
- Wholesale Backup diary 2 · Salma Hassan Mapledock · Mapledock · 1090.00
- Wholesale Backup diary 3 · Farid Aziz Mapledock · Mapledock · 1114.00
- Wholesale Backup diary 4 · Amira Hassan Mapledock · Mapledock · 1138.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Mapledock Owner | admin@example.com | password | Every book, settings, and users |
| Omar Aziz Mapledock | manager@wholesale-backup.test | password | Money, crew, and suppliers |
| Layla Hassan Mapledock | staff@wholesale-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Backup**. The first sample already there is “Wholesale Backup record 1 · Omar Aziz Mapledock · Mapledock”.
3. The lead checks **Money · Mapledock** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Wholesale Backup**.
5. The day closes with a line on **Diary · Mapledock**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Mapledock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Mapledock uses it for the desk assistant: draft a reply, summarize **Diary · Mapledock**, or turn a wholesale note into a customer message in the language of Qatar.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Mapledock uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `MAPL-0809`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Backup stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Mapledock in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

