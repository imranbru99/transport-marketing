# Nimbusline

In Nairobi, Nimbusline runs Transport Marketing as the daily book of the fleet, from the first quote to the paid invoice.

![Dashboard of Nimbusline](docs/screenshots/dashboard.svg)

Transport Marketing is the transport desk Nimbusline runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusline
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0490`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusline and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 590 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusline uses Transport Marketing to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0490`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusline only.

## Books

### Transport Marketing

Table `b0490_record`.

- **Unit** (`unit_code`, string)
- **Plate** (`plate_no`, string)
- **Delivered** (`delivered`, bool)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Transport Marketing record 1 · Amara Boateng Nimbusline · Nimbusline · 4550.00
- Transport Marketing record 2 · Chika Osei Nimbusline · Nimbusline · 4574.00
- Transport Marketing record 3 · Kwame Boateng Nimbusline · Nimbusline · 4598.00
- Transport Marketing record 4 · Amina Osei Nimbusline · Nimbusline · 4622.00

### Accounts · Transport Marketing

Table `b0490_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Transport Marketing party 1 · Jelani Boateng Nimbusline · Nimbusline · 4561.00
- Transport Marketing party 2 · Zuri Osei Nimbusline · Nimbusline · 4585.00
- Transport Marketing party 3 · Kofi Boateng Nimbusline · Nimbusline · 4609.00
- Transport Marketing party 4 · Ayo Osei Nimbusline · Nimbusline · 4633.00

### Money · Nimbusline

Table `b0490_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Transport Marketing cash 1 · Imani Boateng Nimbusline · Nimbusline · 4572.00
- Transport Marketing cash 2 · Thabo Osei Nimbusline · Nimbusline · 4596.00
- Transport Marketing cash 3 · Nia Boateng Nimbusline · Nimbusline · 4620.00
- Transport Marketing cash 4 · Sefu Osei Nimbusline · Nimbusline · 4644.00

### Crew · Nairobi

Table `b0490_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Transport Marketing crew 1 · Amara Boateng Nimbusline · Nimbusline · 4583.00
- Transport Marketing crew 2 · Chika Osei Nimbusline · Nimbusline · 4607.00
- Transport Marketing crew 3 · Kwame Boateng Nimbusline · Nimbusline · 4631.00
- Transport Marketing crew 4 · Amina Osei Nimbusline · Nimbusline · 4655.00

### Suppliers · Transport Marketing

Table `b0490_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Transport Marketing supply 1 · Jelani Boateng Nimbusline · Nimbusline · 4594.00
- Transport Marketing supply 2 · Zuri Osei Nimbusline · Nimbusline · 4618.00
- Transport Marketing supply 3 · Kofi Boateng Nimbusline · Nimbusline · 4642.00
- Transport Marketing supply 4 · Ayo Osei Nimbusline · Nimbusline · 4666.00

### Diary · Nimbusline

Table `b0490_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Transport Marketing diary 1 · Imani Boateng Nimbusline · Nimbusline · 4605.00
- Transport Marketing diary 2 · Thabo Osei Nimbusline · Nimbusline · 4629.00
- Transport Marketing diary 3 · Nia Boateng Nimbusline · Nimbusline · 4653.00
- Transport Marketing diary 4 · Sefu Osei Nimbusline · Nimbusline · 4677.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusline Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Nimbusline | manager@transport-marketing.test | password | Money, crew, and suppliers |
| Chika Osei Nimbusline | staff@transport-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Marketing**. The first sample already there is “Transport Marketing record 1 · Amara Boateng Nimbusline · Nimbusline”.
3. The lead checks **Money · Nimbusline** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Transport Marketing**.
5. The day closes with a line on **Diary · Nimbusline**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusline uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusline**, or turn a transport note into a customer message in the language of Kenya.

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

Nimbusline uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `NIMB-0490`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Transport Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusline in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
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

