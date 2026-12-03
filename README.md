# Quietpoint

Quietpoint keeps Auto Extra on one screen so a local business team in Jakarta can see jobs, stock, and cash together.

![Dashboard of Quietpoint](docs/screenshots/dashboard.svg)

Auto Extra is the local business desk Quietpoint runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietpoint
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0915`
- Three roles: owner, lead, and floor
- Sample rows that name Quietpoint and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 1015 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietpoint uses Auto Extra to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0915`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietpoint only.

## Books

### Auto Extra

Table `b0915_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Auto Extra record 1 · Hana Tan Quietpoint · Quietpoint · 3025.00
- Auto Extra record 2 · Kenji Pham Quietpoint · Quietpoint · 3049.00
- Auto Extra record 3 · Mei Tan Quietpoint · Quietpoint · 3073.00
- Auto Extra record 4 · Sora Pham Quietpoint · Quietpoint · 3097.00

### Accounts · Auto Extra

Table `b0915_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Owner** (`owner_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Auto Extra party 1 · Minh Tan Quietpoint · Quietpoint · 3036.00
- Auto Extra party 2 · Aya Pham Quietpoint · Quietpoint · 3060.00
- Auto Extra party 3 · Wei Tan Quietpoint · Quietpoint · 3084.00
- Auto Extra party 4 · Haruto Pham Quietpoint · Quietpoint · 3108.00

### Money · Quietpoint

Table `b0915_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Auto Extra cash 1 · Linh Tan Quietpoint · Quietpoint · 3047.00
- Auto Extra cash 2 · Jiwoo Pham Quietpoint · Quietpoint · 3071.00
- Auto Extra cash 3 · An Tan Quietpoint · Quietpoint · 3095.00
- Auto Extra cash 4 · Riku Pham Quietpoint · Quietpoint · 3119.00

### Crew · Jakarta

Table `b0915_crew`.

- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Auto Extra crew 1 · Hana Tan Quietpoint · Quietpoint · 3058.00
- Auto Extra crew 2 · Kenji Pham Quietpoint · Quietpoint · 3082.00
- Auto Extra crew 3 · Mei Tan Quietpoint · Quietpoint · 3106.00
- Auto Extra crew 4 · Sora Pham Quietpoint · Quietpoint · 3130.00

### Suppliers · Auto Extra

Table `b0915_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Auto Extra supply 1 · Minh Tan Quietpoint · Quietpoint · 3069.00
- Auto Extra supply 2 · Aya Pham Quietpoint · Quietpoint · 3093.00
- Auto Extra supply 3 · Wei Tan Quietpoint · Quietpoint · 3117.00
- Auto Extra supply 4 · Haruto Pham Quietpoint · Quietpoint · 3141.00

### Diary · Quietpoint

Table `b0915_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Auto Extra diary 1 · Linh Tan Quietpoint · Quietpoint · 3080.00
- Auto Extra diary 2 · Jiwoo Pham Quietpoint · Quietpoint · 3104.00
- Auto Extra diary 3 · An Tan Quietpoint · Quietpoint · 3128.00
- Auto Extra diary 4 · Riku Pham Quietpoint · Quietpoint · 3152.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietpoint Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tan Quietpoint | manager@auto-extra.test | password | Money, crew, and suppliers |
| Kenji Pham Quietpoint | staff@auto-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Auto Extra**. The first sample already there is “Auto Extra record 1 · Hana Tan Quietpoint · Quietpoint”.
3. The lead checks **Money · Quietpoint** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Auto Extra**.
5. The day closes with a line on **Diary · Quietpoint**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietpoint uses it for the desk assistant: draft a reply, summarize **Diary · Quietpoint**, or turn a local business note into a customer message in the language of Indonesia.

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

Quietpoint uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `QUIE-0915`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Auto Extra stay readable in the local script. A post, a knowledge article, or a record title from **Auto Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietpoint in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

