# Oldtasks

Oldtasks keeps finished or abandoned tasks with the reason they left the live list.

![List of Task Archive records in Oldtasks](docs/screenshots/list.svg)

![New Archive form in Oldtasks](docs/screenshots/form.svg)

![Pocket view of Oldtasks](docs/screenshots/pocket.svg)

Oldtasks is the Task Archive for a person in Helsinki. The only working list in the admin is **Archive**. Records live in `archived_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Oldtasks when they need task written down before the day moves on. Oldtasks keeps finished or abandoned tasks with the reason they left the live list. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Archive, and add a row. Each row is one task archive entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Oldtasks screens, not a shared mock. The list shows saved rows. The form shows a new archive entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Left the list, Reason, Keep searchable.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Left the list | `left_on` | date | free value |
| Reason | `reason` | select | done, dropped, moved |
| Keep searchable | `searchable` | bool | free value |
| Note | `note` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Oldtasks. On the Archive screen it is not optional decoration. Example: Task 1.
- **Left the list** (`left_on`) is the date a person fills when they are working in Oldtasks. On the Archive screen it is not optional decoration. Example: 2026-12-02.
- **Reason** (`reason`) is the select a person fills when they are working in Oldtasks. On the Archive screen it is not optional decoration. Example: done.
- **Keep searchable** (`searchable`) is the bool a person fills when they are working in Oldtasks. On the Archive screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Oldtasks. On the Archive screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Task | Left the list | Reason | Keep searchable | Note |
| --- | --- | --- | --- | --- |
| Task 1 | 2026-12-02 | done | yes | Notes for note on record 1. |
| Task 2 | 2026-12-03 | dropped | no | Notes for note on record 2. |
| Task 3 | 2026-12-04 | moved | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many archive rows exist.
3. Open **Archive**.
4. Create a row. Start with **Task**.
5. Fill Left the list, Reason, Keep searchable, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Oldtasks does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on task archive.

## What ships next

- Export the `archived_tasks` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Left the list** falls due.
- Let two people share one Oldtasks login without overwriting each other's last edit.
- Add a quiet weekly email that lists open archive rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

