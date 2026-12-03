# Anchorwest

Business Cloud is the operating desk Anchorwest uses in Buenos Aires for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Anchorwest](docs/screenshots/dashboard.svg)

Business Cloud is the local business desk Anchorwest runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Anchorwest
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ANCH-0977`
- Three roles: owner, lead, and floor
- Sample rows that name Anchorwest and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 1077 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Anchorwest uses Business Cloud to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ANCH-0977`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Anchorwest only.

## Books

### Business Cloud

Table `b0977_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Owner** (`owner_name`, string)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Business Cloud record 1 · Mateo Almeida Anchorwest · Anchorwest · 4203.00
- Business Cloud record 2 · Sofia Costa Anchorwest · Anchorwest · 4227.00
- Business Cloud record 3 · Camila Almeida Anchorwest · Anchorwest · 4251.00
- Business Cloud record 4 · Andre Costa Anchorwest · Anchorwest · 4275.00

### Accounts · Business Cloud

Table `b0977_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Cloud party 1 · Lucia Almeida Anchorwest · Anchorwest · 4214.00
- Business Cloud party 2 · Diego Costa Anchorwest · Anchorwest · 4238.00
- Business Cloud party 3 · Valentina Almeida Anchorwest · Anchorwest · 4262.00
- Business Cloud party 4 · Noah Costa Anchorwest · Anchorwest · 4286.00

### Money · Anchorwest

Table `b0977_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Cloud cash 1 · Isabella Almeida Anchorwest · Anchorwest · 4225.00
- Business Cloud cash 2 · Leo Costa Anchorwest · Anchorwest · 4249.00
- Business Cloud cash 3 · Maya Almeida Anchorwest · Anchorwest · 4273.00
- Business Cloud cash 4 · Owen Costa Anchorwest · Anchorwest · 4297.00

### Crew · Buenos Aires

Table `b0977_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Cloud crew 1 · Mateo Almeida Anchorwest · Anchorwest · 4236.00
- Business Cloud crew 2 · Sofia Costa Anchorwest · Anchorwest · 4260.00
- Business Cloud crew 3 · Camila Almeida Anchorwest · Anchorwest · 4284.00
- Business Cloud crew 4 · Andre Costa Anchorwest · Anchorwest · 4308.00

### Suppliers · Business Cloud

Table `b0977_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Cloud supply 1 · Lucia Almeida Anchorwest · Anchorwest · 4247.00
- Business Cloud supply 2 · Diego Costa Anchorwest · Anchorwest · 4271.00
- Business Cloud supply 3 · Valentina Almeida Anchorwest · Anchorwest · 4295.00
- Business Cloud supply 4 · Noah Costa Anchorwest · Anchorwest · 4319.00

### Diary · Anchorwest

Table `b0977_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- Business Cloud diary 1 · Isabella Almeida Anchorwest · Anchorwest · 4258.00
- Business Cloud diary 2 · Leo Costa Anchorwest · Anchorwest · 4282.00
- Business Cloud diary 3 · Maya Almeida Anchorwest · Anchorwest · 4306.00
- Business Cloud diary 4 · Owen Costa Anchorwest · Anchorwest · 4330.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Anchorwest Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Anchorwest | manager@business-cloud.test | password | Money, crew, and suppliers |
| Sofia Costa Anchorwest | staff@business-cloud.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Cloud**. The first sample already there is “Business Cloud record 1 · Mateo Almeida Anchorwest · Anchorwest”.
3. The lead checks **Money · Anchorwest** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Business Cloud**.
5. The day closes with a line on **Diary · Anchorwest**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Anchorwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Anchorwest uses it for the desk assistant: draft a reply, summarize **Diary · Anchorwest**, or turn a local business note into a customer message in the language of Argentina.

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

Anchorwest uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `ANCH-0977`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Cloud stay readable in the local script. A post, a knowledge article, or a record title from **Business Cloud** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Anchorwest in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

