# Plainlist

Plainlist keeps one unordered inbox of things to do, with no scores and no calendar.

![List of Simple To-Do List records in Plainlist](docs/screenshots/list.svg)

![New Inbox form in Plainlist](docs/screenshots/form.svg)

![Pocket view of Plainlist](docs/screenshots/pocket.svg)

Plainlist is the Simple To-Do List for a person in Chattogram. The only working list in the admin is **Inbox**. Records live in `todo_items`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Plainlist when they need item written down before the day moves on. Plainlist keeps one unordered inbox of things to do, with no scores and no calendar. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Inbox, and add a row. Each row is one simple to-do list entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Plainlist screens, not a shared mock. The list shows saved rows. The form shows a new inbox entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Item, Bucket, Done, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Item | `item` | string | free value |
| Bucket | `bucket` | select | home, errand, work, waiting |
| Done | `done` | bool | free value |
| Note | `note` | text | free value |

- **Item** (`item`) is the string a person fills when they are working in Plainlist. On the Inbox screen it is not optional decoration. Example: Item 1.
- **Bucket** (`bucket`) is the select a person fills when they are working in Plainlist. On the Inbox screen it is not optional decoration. Example: home.
- **Done** (`done`) is the bool a person fills when they are working in Plainlist. On the Inbox screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Plainlist. On the Inbox screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Item | Bucket | Done | Note |
| --- | --- | --- | --- |
| Item 1 | home | yes | Notes for note on record 1. |
| Item 2 | errand | no | Notes for note on record 2. |
| Item 3 | work | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many inbox rows exist.
3. Open **Inbox**.
4. Create a row. Start with **Item**.
5. Fill Bucket, Done, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Plainlist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on simple to-do list.

## Later

- Export the `todo_items` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Bucket** falls due.
- Let two people share one Plainlist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open inbox rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

