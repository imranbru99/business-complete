# Juniperwest

In Amsterdam, Juniperwest runs Business Complete as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Juniperwest](docs/screenshots/dashboard.svg)

Business Complete is the local business desk Juniperwest runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Juniperwest
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `JUNI-0986`
- Three roles: owner, lead, and floor
- Sample rows that name Juniperwest and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 1086 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Juniperwest uses Business Complete to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `JUNI-0986`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Juniperwest only.

## Books

### Business Complete

Table `b0986_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Business Complete record 1 · Elena Rossi Juniperwest · Juniperwest · 4374.00
- Business Complete record 2 · Jonas Berg Juniperwest · Juniperwest · 4398.00
- Business Complete record 3 · Ines Rossi Juniperwest · Juniperwest · 4422.00
- Business Complete record 4 · Hugo Berg Juniperwest · Juniperwest · 4446.00

### Accounts · Business Complete

Table `b0986_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Business Complete party 1 · Greta Rossi Juniperwest · Juniperwest · 4385.00
- Business Complete party 2 · Luca Berg Juniperwest · Juniperwest · 4409.00
- Business Complete party 3 · Freya Rossi Juniperwest · Juniperwest · 4433.00
- Business Complete party 4 · Mateo Berg Juniperwest · Juniperwest · 4457.00

### Money · Juniperwest

Table `b0986_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Complete cash 1 · Clara Rossi Juniperwest · Juniperwest · 4396.00
- Business Complete cash 2 · Soren Berg Juniperwest · Juniperwest · 4420.00
- Business Complete cash 3 · Petra Rossi Juniperwest · Juniperwest · 4444.00
- Business Complete cash 4 · Nolan Berg Juniperwest · Juniperwest · 4468.00

### Crew · Amsterdam

Table `b0986_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Business Complete crew 1 · Elena Rossi Juniperwest · Juniperwest · 4407.00
- Business Complete crew 2 · Jonas Berg Juniperwest · Juniperwest · 4431.00
- Business Complete crew 3 · Ines Rossi Juniperwest · Juniperwest · 4455.00
- Business Complete crew 4 · Hugo Berg Juniperwest · Juniperwest · 4479.00

### Suppliers · Business Complete

Table `b0986_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Business Complete supply 1 · Greta Rossi Juniperwest · Juniperwest · 4418.00
- Business Complete supply 2 · Luca Berg Juniperwest · Juniperwest · 4442.00
- Business Complete supply 3 · Freya Rossi Juniperwest · Juniperwest · 4466.00
- Business Complete supply 4 · Mateo Berg Juniperwest · Juniperwest · 4490.00

### Diary · Juniperwest

Table `b0986_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Complete diary 1 · Clara Rossi Juniperwest · Juniperwest · 4429.00
- Business Complete diary 2 · Soren Berg Juniperwest · Juniperwest · 4453.00
- Business Complete diary 3 · Petra Rossi Juniperwest · Juniperwest · 4477.00
- Business Complete diary 4 · Nolan Berg Juniperwest · Juniperwest · 4501.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Juniperwest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Juniperwest | manager@business-complete.test | password | Money, crew, and suppliers |
| Jonas Berg Juniperwest | staff@business-complete.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Complete**. The first sample already there is “Business Complete record 1 · Elena Rossi Juniperwest · Juniperwest”.
3. The lead checks **Money · Juniperwest** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Business Complete**.
5. The day closes with a line on **Diary · Juniperwest**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Juniperwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Juniperwest uses it for the desk assistant: draft a reply, summarize **Diary · Juniperwest**, or turn a local business note into a customer message in the language of Netherlands.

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

Juniperwest uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `JUNI-0986`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Complete stay readable in the local script. A post, a knowledge article, or a record title from **Business Complete** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Juniperwest in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

