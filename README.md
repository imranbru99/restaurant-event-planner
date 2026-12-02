# Amberdesk

Restaurant Event Planner is the operating desk Amberdesk uses in Stockholm for restaurant work: customers, stock, money, and the people on the kitchen.

![Dashboard of Amberdesk](docs/screenshots/dashboard.svg)

Restaurant Event Planner is the restaurant desk Amberdesk runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Amberdesk
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `AMBE-0113`
- Three roles: owner, lead, and floor
- Sample rows that name Amberdesk and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 213 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Amberdesk uses Restaurant Event Planner to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `AMBE-0113`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Amberdesk only.

## Books

### Restaurant Event Planner

Table `b0113_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Channel** (`channel_name`, string)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Restaurant Event Planner record 1 · Elena Keller Amberdesk · Amberdesk · 2187.00
- Restaurant Event Planner record 2 · Jonas Lind Amberdesk · Amberdesk · 2211.00
- Restaurant Event Planner record 3 · Ines Keller Amberdesk · Amberdesk · 2235.00
- Restaurant Event Planner record 4 · Hugo Lind Amberdesk · Amberdesk · 2259.00

### Accounts · Restaurant Event Planner

Table `b0113_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Restaurant Event Planner party 1 · Greta Keller Amberdesk · Amberdesk · 2198.00
- Restaurant Event Planner party 2 · Luca Lind Amberdesk · Amberdesk · 2222.00
- Restaurant Event Planner party 3 · Freya Keller Amberdesk · Amberdesk · 2246.00
- Restaurant Event Planner party 4 · Mateo Lind Amberdesk · Amberdesk · 2270.00

### Money · Amberdesk

Table `b0113_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Restaurant Event Planner cash 1 · Clara Keller Amberdesk · Amberdesk · 2209.00
- Restaurant Event Planner cash 2 · Soren Lind Amberdesk · Amberdesk · 2233.00
- Restaurant Event Planner cash 3 · Petra Keller Amberdesk · Amberdesk · 2257.00
- Restaurant Event Planner cash 4 · Nolan Lind Amberdesk · Amberdesk · 2281.00

### Crew · Stockholm

Table `b0113_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Restaurant Event Planner crew 1 · Elena Keller Amberdesk · Amberdesk · 2220.00
- Restaurant Event Planner crew 2 · Jonas Lind Amberdesk · Amberdesk · 2244.00
- Restaurant Event Planner crew 3 · Ines Keller Amberdesk · Amberdesk · 2268.00
- Restaurant Event Planner crew 4 · Hugo Lind Amberdesk · Amberdesk · 2292.00

### Suppliers · Restaurant Event Planner

Table `b0113_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Restaurant Event Planner supply 1 · Greta Keller Amberdesk · Amberdesk · 2231.00
- Restaurant Event Planner supply 2 · Luca Lind Amberdesk · Amberdesk · 2255.00
- Restaurant Event Planner supply 3 · Freya Keller Amberdesk · Amberdesk · 2279.00
- Restaurant Event Planner supply 4 · Mateo Lind Amberdesk · Amberdesk · 2303.00

### Diary · Amberdesk

Table `b0113_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Restaurant Event Planner diary 1 · Clara Keller Amberdesk · Amberdesk · 2242.00
- Restaurant Event Planner diary 2 · Soren Lind Amberdesk · Amberdesk · 2266.00
- Restaurant Event Planner diary 3 · Petra Keller Amberdesk · Amberdesk · 2290.00
- Restaurant Event Planner diary 4 · Nolan Lind Amberdesk · Amberdesk · 2314.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Amberdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Keller Amberdesk | manager@restaurant-event-planner.test | password | Money, crew, and suppliers |
| Jonas Lind Amberdesk | staff@restaurant-event-planner.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Event Planner**. The first sample already there is “Restaurant Event Planner record 1 · Elena Keller Amberdesk · Amberdesk”.
3. The lead checks **Money · Amberdesk** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Restaurant Event Planner**.
5. The day closes with a line on **Diary · Amberdesk**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Amberdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Amberdesk uses it for the desk assistant: draft a reply, summarize **Diary · Amberdesk**, or turn a restaurant note into a customer message in the language of Sweden.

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

Amberdesk uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `AMBE-0113`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Event Planner stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Event Planner** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Amberdesk in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

