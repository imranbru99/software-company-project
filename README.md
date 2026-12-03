# Cedarhall

Open Cedarhall when the desk in Dubai needs Software Company Project handled beside payroll, vendors, and the week's cash.

![Dashboard of Cedarhall](docs/screenshots/dashboard.svg)

Software Company Project is the local business desk Cedarhall runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cedarhall
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CEDA-0853`
- Three roles: owner, lead, and floor
- Sample rows that name Cedarhall and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 953 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cedarhall uses Software Company Project to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CEDA-0853`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cedarhall only.

## Books

### Software Company Project

Table `b0853_record`.

- **Job code** (`job_code`, string)
- **Client** (`client_name`, string)
- **Job state** (`job_state`, select)
- **Job title** (`job_title`, string)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Software Company Project record 1 · Omar Nasser Cedarhall · Cedarhall · 1847.00
- Software Company Project record 2 · Layla Khan Cedarhall · Cedarhall · 1871.00
- Software Company Project record 3 · Hassan Nasser Cedarhall · Cedarhall · 1895.00
- Software Company Project record 4 · Yara Khan Cedarhall · Cedarhall · 1919.00

### Accounts · Software Company Project

Table `b0853_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Software Company Project party 1 · Karim Nasser Cedarhall · Cedarhall · 1858.00
- Software Company Project party 2 · Hiba Khan Cedarhall · Cedarhall · 1882.00
- Software Company Project party 3 · Samir Nasser Cedarhall · Cedarhall · 1906.00
- Software Company Project party 4 · Dina Khan Cedarhall · Cedarhall · 1930.00

### Money · Cedarhall

Table `b0853_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Software Company Project cash 1 · Rashid Nasser Cedarhall · Cedarhall · 1869.00
- Software Company Project cash 2 · Salma Khan Cedarhall · Cedarhall · 1893.00
- Software Company Project cash 3 · Farid Nasser Cedarhall · Cedarhall · 1917.00
- Software Company Project cash 4 · Amira Khan Cedarhall · Cedarhall · 1941.00

### Crew · Dubai

Table `b0853_crew`.

- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Software Company Project crew 1 · Omar Nasser Cedarhall · Cedarhall · 1880.00
- Software Company Project crew 2 · Layla Khan Cedarhall · Cedarhall · 1904.00
- Software Company Project crew 3 · Hassan Nasser Cedarhall · Cedarhall · 1928.00
- Software Company Project crew 4 · Yara Khan Cedarhall · Cedarhall · 1952.00

### Suppliers · Software Company Project

Table `b0853_supply`.

- **Tax number** (`tax_number`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Software Company Project supply 1 · Karim Nasser Cedarhall · Cedarhall · 1891.00
- Software Company Project supply 2 · Hiba Khan Cedarhall · Cedarhall · 1915.00
- Software Company Project supply 3 · Samir Nasser Cedarhall · Cedarhall · 1939.00
- Software Company Project supply 4 · Dina Khan Cedarhall · Cedarhall · 1963.00

### Diary · Cedarhall

Table `b0853_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Software Company Project diary 1 · Rashid Nasser Cedarhall · Cedarhall · 1902.00
- Software Company Project diary 2 · Salma Khan Cedarhall · Cedarhall · 1926.00
- Software Company Project diary 3 · Farid Nasser Cedarhall · Cedarhall · 1950.00
- Software Company Project diary 4 · Amira Khan Cedarhall · Cedarhall · 1974.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cedarhall Owner | admin@example.com | password | Every book, settings, and users |
| Omar Nasser Cedarhall | manager@software-company-project.test | password | Money, crew, and suppliers |
| Layla Khan Cedarhall | staff@software-company-project.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Software Company Project**. The first sample already there is “Software Company Project record 1 · Omar Nasser Cedarhall · Cedarhall”.
3. The lead checks **Money · Cedarhall** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Software Company Project**.
5. The day closes with a line on **Diary · Cedarhall**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cedarhall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cedarhall uses it for the desk assistant: draft a reply, summarize **Diary · Cedarhall**, or turn a local business note into a customer message in the language of United Arab Emirates.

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

Cedarhall uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `CEDA-0853`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Software Company Project stay readable in the local script. A post, a knowledge article, or a record title from **Software Company Project** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cedarhall in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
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

