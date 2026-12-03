# Amberandco

File Sharing Clinic is the operating desk Amberandco uses in Shanghai for healthcare work: customers, stock, money, and the people on the clinic.

![Dashboard of Amberandco](docs/screenshots/dashboard.svg)

File Sharing Clinic is the healthcare desk Amberandco runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberandco
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0313`
- Three roles: owner, lead, and floor
- Sample rows that name Amberandco and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 413 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberandco uses File Sharing Clinic to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0313`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberandco only.

## Books

### File Sharing Clinic

Table `b0313_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- File Sharing Clinic record 1 · Hana Park Amberandco · Amberandco · 1187.00
- File Sharing Clinic record 2 · Kenji Kim Amberandco · Amberandco · 1211.00
- File Sharing Clinic record 3 · Mei Park Amberandco · Amberandco · 1235.00
- File Sharing Clinic record 4 · Sora Kim Amberandco · Amberandco · 1259.00

### Accounts · File Sharing Clinic

Table `b0313_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Patient note** (`patient_note`, text)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- File Sharing Clinic party 1 · Minh Park Amberandco · Amberandco · 1198.00
- File Sharing Clinic party 2 · Aya Kim Amberandco · Amberandco · 1222.00
- File Sharing Clinic party 3 · Wei Park Amberandco · Amberandco · 1246.00
- File Sharing Clinic party 4 · Haruto Kim Amberandco · Amberandco · 1270.00

### Money · Amberandco

Table `b0313_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- File Sharing Clinic cash 1 · Linh Park Amberandco · Amberandco · 1209.00
- File Sharing Clinic cash 2 · Jiwoo Kim Amberandco · Amberandco · 1233.00
- File Sharing Clinic cash 3 · An Park Amberandco · Amberandco · 1257.00
- File Sharing Clinic cash 4 · Riku Kim Amberandco · Amberandco · 1281.00

### Crew · Shanghai

Table `b0313_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- File Sharing Clinic crew 1 · Hana Park Amberandco · Amberandco · 1220.00
- File Sharing Clinic crew 2 · Kenji Kim Amberandco · Amberandco · 1244.00
- File Sharing Clinic crew 3 · Mei Park Amberandco · Amberandco · 1268.00
- File Sharing Clinic crew 4 · Sora Kim Amberandco · Amberandco · 1292.00

### Suppliers · File Sharing Clinic

Table `b0313_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- File Sharing Clinic supply 1 · Minh Park Amberandco · Amberandco · 1231.00
- File Sharing Clinic supply 2 · Aya Kim Amberandco · Amberandco · 1255.00
- File Sharing Clinic supply 3 · Wei Park Amberandco · Amberandco · 1279.00
- File Sharing Clinic supply 4 · Haruto Kim Amberandco · Amberandco · 1303.00

### Diary · Amberandco

Table `b0313_diary`.

- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- File Sharing Clinic diary 1 · Linh Park Amberandco · Amberandco · 1242.00
- File Sharing Clinic diary 2 · Jiwoo Kim Amberandco · Amberandco · 1266.00
- File Sharing Clinic diary 3 · An Park Amberandco · Amberandco · 1290.00
- File Sharing Clinic diary 4 · Riku Kim Amberandco · Amberandco · 1314.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberandco Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Amberandco | manager@file-sharing-clinic.test | password | Money, crew, and suppliers |
| Kenji Kim Amberandco | staff@file-sharing-clinic.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **File Sharing Clinic**. The first sample already there is “File Sharing Clinic record 1 · Hana Park Amberandco · Amberandco”.
3. The lead checks **Money · Amberandco** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · File Sharing Clinic**.
5. The day closes with a line on **Diary · Amberandco**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberandco uses it for the desk assistant: draft a reply, summarize **Diary · Amberandco**, or turn a healthcare note into a customer message in the language of China.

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

Amberandco uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `AMBE-0313`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for File Sharing Clinic stay readable in the local script. A post, a knowledge article, or a record title from **File Sharing Clinic** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberandco in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

