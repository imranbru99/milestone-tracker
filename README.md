# Milemark

Milemark records a personal milestone, the date you hit it, and who saw it.

![List of Milestone Tracker records in Milemark](docs/screenshots/list.svg)

![New Milestones form in Milemark](docs/screenshots/form.svg)

![Pocket view of Milemark](docs/screenshots/pocket.svg)

Milemark is the Milestone Tracker for a person in Kampala. The only working list in the admin is **Milestones**. Records live in `life_milestones`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Milemark when they need milestone written down before the day moves on. Milemark records a personal milestone, the date you hit it, and who saw it. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Milestones, and add a row. Each row is one milestone tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Milemark screens, not a shared mock. The list shows saved rows. The form shows a new milestones entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Milestone, Hit, Who saw it, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Milestone | `milestone` | string | free value |
| Hit | `hit_on` | date | free value |
| Who saw it | `witness` | string | free value |
| Note | `note` | text | free value |

- **Milestone** (`milestone`) is the string a person fills when they are working in Milemark. On the Milestones screen it is not optional decoration. Example: Milestone 1.
- **Hit** (`hit_on`) is the date a person fills when they are working in Milemark. On the Milestones screen it is not optional decoration. Example: 2026-12-02.
- **Who saw it** (`witness`) is the string a person fills when they are working in Milemark. On the Milestones screen it is not optional decoration. Example: Who saw it 1.
- **Note** (`note`) is the text a person fills when they are working in Milemark. On the Milestones screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Milestone | Hit | Who saw it | Note |
| --- | --- | --- | --- |
| Milestone 1 | 2026-12-02 | Who saw it 1 | Notes for note on record 1. |
| Milestone 2 | 2026-12-03 | Who saw it 2 | Notes for note on record 2. |
| Milestone 3 | 2026-12-04 | Who saw it 3 | Notes for note on record 3. |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many milestones rows exist.
3. Open **Milestones**.
4. Create a row. Start with **Milestone**.
5. Fill Hit, Who saw it, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Milemark does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on milestone tracker.

## Later

- Export the `life_milestones` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Hit** falls due.
- Let two people share one Milemark login without overwriting each other's last edit.
- Add a quiet weekly email that lists open milestones rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

