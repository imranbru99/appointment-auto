# Ivoryloft

Ivoryloft's Appointment Auto is the automotive record: a customer, a job, a price, and the person who did the work.

![Dashboard of Ivoryloft](docs/screenshots/dashboard.svg)

Appointment Auto is the automotive desk Ivoryloft runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ivoryloft
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `IVOR-0735`
- Three roles: owner, lead, and floor
- Sample rows that name Ivoryloft and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 835 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ivoryloft uses Appointment Auto to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `IVOR-0735`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ivoryloft only.

## Books

### Appointment Auto

Table `b0735_record`.

- **Visit** (`visit_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Fee** (`visit_fee`, decimal)
- **Odometer** (`odometer_km`, int)
- **Due** (`due_on`, date)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Appointment Auto record 1 · Elena Silva Ivoryloft · Ivoryloft · 4405.00
- Appointment Auto record 2 · Jonas Horvat Ivoryloft · Ivoryloft · 4429.00
- Appointment Auto record 3 · Ines Silva Ivoryloft · Ivoryloft · 4453.00
- Appointment Auto record 4 · Hugo Horvat Ivoryloft · Ivoryloft · 4477.00

### Accounts · Appointment Auto

Table `b0735_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Appointment Auto party 1 · Greta Silva Ivoryloft · Ivoryloft · 4416.00
- Appointment Auto party 2 · Luca Horvat Ivoryloft · Ivoryloft · 4440.00
- Appointment Auto party 3 · Freya Silva Ivoryloft · Ivoryloft · 4464.00
- Appointment Auto party 4 · Mateo Horvat Ivoryloft · Ivoryloft · 4488.00

### Money · Ivoryloft

Table `b0735_cash`.

- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Appointment Auto cash 1 · Clara Silva Ivoryloft · Ivoryloft · 4427.00
- Appointment Auto cash 2 · Soren Horvat Ivoryloft · Ivoryloft · 4451.00
- Appointment Auto cash 3 · Petra Silva Ivoryloft · Ivoryloft · 4475.00
- Appointment Auto cash 4 · Nolan Horvat Ivoryloft · Ivoryloft · 4499.00

### Crew · Sydney

Table `b0735_crew`.

- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Appointment Auto crew 1 · Elena Silva Ivoryloft · Ivoryloft · 4438.00
- Appointment Auto crew 2 · Jonas Horvat Ivoryloft · Ivoryloft · 4462.00
- Appointment Auto crew 3 · Ines Silva Ivoryloft · Ivoryloft · 4486.00
- Appointment Auto crew 4 · Hugo Horvat Ivoryloft · Ivoryloft · 4510.00

### Suppliers · Appointment Auto

Table `b0735_supply`.

- **Item** (`item_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Appointment Auto supply 1 · Greta Silva Ivoryloft · Ivoryloft · 4449.00
- Appointment Auto supply 2 · Luca Horvat Ivoryloft · Ivoryloft · 4473.00
- Appointment Auto supply 3 · Freya Silva Ivoryloft · Ivoryloft · 4497.00
- Appointment Auto supply 4 · Mateo Horvat Ivoryloft · Ivoryloft · 4521.00

### Diary · Ivoryloft

Table `b0735_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Appointment Auto diary 1 · Clara Silva Ivoryloft · Ivoryloft · 4460.00
- Appointment Auto diary 2 · Soren Horvat Ivoryloft · Ivoryloft · 4484.00
- Appointment Auto diary 3 · Petra Silva Ivoryloft · Ivoryloft · 4508.00
- Appointment Auto diary 4 · Nolan Horvat Ivoryloft · Ivoryloft · 4532.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ivoryloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Ivoryloft | manager@appointment-auto.test | password | Money, crew, and suppliers |
| Jonas Horvat Ivoryloft | staff@appointment-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Appointment Auto**. The first sample already there is “Appointment Auto record 1 · Elena Silva Ivoryloft · Ivoryloft”.
3. The lead checks **Money · Ivoryloft** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Appointment Auto**.
5. The day closes with a line on **Diary · Ivoryloft**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ivoryloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ivoryloft uses it for the desk assistant: draft a reply, summarize **Diary · Ivoryloft**, or turn a automotive note into a customer message in the language of Australia.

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

Ivoryloft uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `IVOR-0735`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Appointment Auto stay readable in the local script. A post, a knowledge article, or a record title from **Appointment Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ivoryloft in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

