# Mapleforge

Manufacturing Event Planner is the operating desk Mapleforge uses in Dubai for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Mapleforge](docs/screenshots/dashboard.svg)

Manufacturing Event Planner is the manufacturing desk Mapleforge runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Mapleforge
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MAPL-0209`
- Three roles: owner, lead, and floor
- Sample rows that name Mapleforge and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 309 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Mapleforge uses Manufacturing Event Planner to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MAPL-0209`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Mapleforge only.

## Books

### Manufacturing Event Planner

Table `b0209_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Manufacturing Event Planner record 1 · Omar Aziz Mapleforge · Mapleforge · 4011.00
- Manufacturing Event Planner record 2 · Layla Hassan Mapleforge · Mapleforge · 4035.00
- Manufacturing Event Planner record 3 · Hassan Aziz Mapleforge · Mapleforge · 4059.00
- Manufacturing Event Planner record 4 · Yara Hassan Mapleforge · Mapleforge · 4083.00

### Accounts · Manufacturing Event Planner

Table `b0209_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manufacturing Event Planner party 1 · Karim Aziz Mapleforge · Mapleforge · 4022.00
- Manufacturing Event Planner party 2 · Hiba Hassan Mapleforge · Mapleforge · 4046.00
- Manufacturing Event Planner party 3 · Samir Aziz Mapleforge · Mapleforge · 4070.00
- Manufacturing Event Planner party 4 · Dina Hassan Mapleforge · Mapleforge · 4094.00

### Money · Mapleforge

Table `b0209_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Manufacturing Event Planner cash 1 · Rashid Aziz Mapleforge · Mapleforge · 4033.00
- Manufacturing Event Planner cash 2 · Salma Hassan Mapleforge · Mapleforge · 4057.00
- Manufacturing Event Planner cash 3 · Farid Aziz Mapleforge · Mapleforge · 4081.00
- Manufacturing Event Planner cash 4 · Amira Hassan Mapleforge · Mapleforge · 4105.00

### Crew · Dubai

Table `b0209_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Manufacturing Event Planner crew 1 · Omar Aziz Mapleforge · Mapleforge · 4044.00
- Manufacturing Event Planner crew 2 · Layla Hassan Mapleforge · Mapleforge · 4068.00
- Manufacturing Event Planner crew 3 · Hassan Aziz Mapleforge · Mapleforge · 4092.00
- Manufacturing Event Planner crew 4 · Yara Hassan Mapleforge · Mapleforge · 4116.00

### Suppliers · Manufacturing Event Planner

Table `b0209_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Manufacturing Event Planner supply 1 · Karim Aziz Mapleforge · Mapleforge · 4055.00
- Manufacturing Event Planner supply 2 · Hiba Hassan Mapleforge · Mapleforge · 4079.00
- Manufacturing Event Planner supply 3 · Samir Aziz Mapleforge · Mapleforge · 4103.00
- Manufacturing Event Planner supply 4 · Dina Hassan Mapleforge · Mapleforge · 4127.00

### Diary · Mapleforge

Table `b0209_diary`.

- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Event Planner diary 1 · Rashid Aziz Mapleforge · Mapleforge · 4066.00
- Manufacturing Event Planner diary 2 · Salma Hassan Mapleforge · Mapleforge · 4090.00
- Manufacturing Event Planner diary 3 · Farid Aziz Mapleforge · Mapleforge · 4114.00
- Manufacturing Event Planner diary 4 · Amira Hassan Mapleforge · Mapleforge · 4138.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Mapleforge Owner | admin@example.com | password | Every book, settings, and users |
| Omar Aziz Mapleforge | manager@manufacturing-event-planner.test | password | Money, crew, and suppliers |
| Layla Hassan Mapleforge | staff@manufacturing-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Event Planner**. The first sample already there is “Manufacturing Event Planner record 1 · Omar Aziz Mapleforge · Mapleforge”.
3. The lead checks **Money · Mapleforge** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Manufacturing Event Planner**.
5. The day closes with a line on **Diary · Mapleforge**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Mapleforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Mapleforge uses it for the desk assistant: draft a reply, summarize **Diary · Mapleforge**, or turn a manufacturing note into a customer message in the language of United Arab Emirates.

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

Mapleforge uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `MAPL-0209`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Mapleforge in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

