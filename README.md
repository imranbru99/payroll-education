# Harborroom

For education in Nairobi, Harborroom uses Payroll Education instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Harborroom](docs/screenshots/dashboard.svg)

Payroll Education is the education desk Harborroom runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborroom
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0352`
- Three roles: owner, lead, and floor
- Sample rows that name Harborroom and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 452 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborroom uses Payroll Education to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0352`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborroom only.

## Books

### Payroll Education

Table `b0352_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Gross** (`gross_pay`, decimal)
- **Paid on** (`paid_on`, date)
- **Pay note** (`pay_note`, text)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Payroll Education record 1 · Amara Mensah Harborroom · Harborroom · 1928.00
- Payroll Education record 2 · Chika Nkrumah Harborroom · Harborroom · 1952.00
- Payroll Education record 3 · Kwame Mensah Harborroom · Harborroom · 1976.00
- Payroll Education record 4 · Amina Nkrumah Harborroom · Harborroom · 2000.00

### Accounts · Payroll Education

Table `b0352_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Open balance** (`open_balance`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Payroll Education party 1 · Jelani Mensah Harborroom · Harborroom · 1939.00
- Payroll Education party 2 · Zuri Nkrumah Harborroom · Harborroom · 1963.00
- Payroll Education party 3 · Kofi Mensah Harborroom · Harborroom · 1987.00
- Payroll Education party 4 · Ayo Nkrumah Harborroom · Harborroom · 2011.00

### Money · Harborroom

Table `b0352_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Payroll Education cash 1 · Imani Mensah Harborroom · Harborroom · 1950.00
- Payroll Education cash 2 · Thabo Nkrumah Harborroom · Harborroom · 1974.00
- Payroll Education cash 3 · Nia Mensah Harborroom · Harborroom · 1998.00
- Payroll Education cash 4 · Sefu Nkrumah Harborroom · Harborroom · 2022.00

### Crew · Nairobi

Table `b0352_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Payroll Education crew 1 · Amara Mensah Harborroom · Harborroom · 1961.00
- Payroll Education crew 2 · Chika Nkrumah Harborroom · Harborroom · 1985.00
- Payroll Education crew 3 · Kwame Mensah Harborroom · Harborroom · 2009.00
- Payroll Education crew 4 · Amina Nkrumah Harborroom · Harborroom · 2033.00

### Suppliers · Payroll Education

Table `b0352_supply`.

- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Payroll Education supply 1 · Jelani Mensah Harborroom · Harborroom · 1972.00
- Payroll Education supply 2 · Zuri Nkrumah Harborroom · Harborroom · 1996.00
- Payroll Education supply 3 · Kofi Mensah Harborroom · Harborroom · 2020.00
- Payroll Education supply 4 · Ayo Nkrumah Harborroom · Harborroom · 2044.00

### Diary · Harborroom

Table `b0352_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- Payroll Education diary 1 · Imani Mensah Harborroom · Harborroom · 1983.00
- Payroll Education diary 2 · Thabo Nkrumah Harborroom · Harborroom · 2007.00
- Payroll Education diary 3 · Nia Mensah Harborroom · Harborroom · 2031.00
- Payroll Education diary 4 · Sefu Nkrumah Harborroom · Harborroom · 2055.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborroom Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Harborroom | manager@payroll-education.test | password | Money, crew, and suppliers |
| Chika Nkrumah Harborroom | staff@payroll-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payroll Education**. The first sample already there is “Payroll Education record 1 · Amara Mensah Harborroom · Harborroom”.
3. The lead checks **Money · Harborroom** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Payroll Education**.
5. The day closes with a line on **Diary · Harborroom**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborroom uses it for the desk assistant: draft a reply, summarize **Diary · Harborroom**, or turn a education note into a customer message in the language of Kenya.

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

Harborroom uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `HARB-0352`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payroll Education stay readable in the local script. A post, a knowledge article, or a record title from **Payroll Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborroom in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

