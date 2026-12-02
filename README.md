# Leadline

Leadline is a lead that is not a customer yet: the source, the heat, and the next call.

![List of Lead Tracker records in Leadline](docs/screenshots/list.svg)

![New Leads form in Leadline](docs/screenshots/form.svg)

![Pocket view of Leadline](docs/screenshots/pocket.svg)

Leadline is the Lead Tracker for a person in Valencia. The only working list in the admin is **Leads**. Records live in `open_leads`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Leadline when they need name written down before the day moves on. Leadline is a lead that is not a customer yet: the source, the heat, and the next call. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Leads, and add a row. Each row is one lead tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Leadline screens, not a shared mock. The list shows saved rows. The form shows a new leads entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Source, Heat, Next call.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Source | `source` | select | site, referral, fair, ad |
| Heat | `heat` | select | cold, warm, hot |
| Next call | `next_call` | date | free value |

- **Name** (`name`) is the string a person fills when they are working in Leadline. On the Leads screen it is not optional decoration. Example: Name 1.
- **Source** (`source`) is the select a person fills when they are working in Leadline. On the Leads screen it is not optional decoration. Example: site.
- **Heat** (`heat`) is the select a person fills when they are working in Leadline. On the Leads screen it is not optional decoration. Example: cold.
- **Next call** (`next_call`) is the date a person fills when they are working in Leadline. On the Leads screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Name | Source | Heat | Next call |
| --- | --- | --- | --- |
| Name 1 | site | cold | 2026-12-02 |
| Name 2 | referral | warm | 2026-12-03 |
| Name 3 | fair | hot | 2026-12-04 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many leads rows exist.
3. Open **Leads**.
4. Create a row. Start with **Name**.
5. Fill Source, Heat, Next call.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Leadline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on lead tracker.

## Later

- Export the `open_leads` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Source** falls due.
- Let two people share one Leadline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open leads rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

