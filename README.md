# Docshelf

Docshelf files a document by type, year, and whether the paper original still exists.

![List of Document Manager records in Docshelf](docs/screenshots/list.svg)

![New Documents form in Docshelf](docs/screenshots/form.svg)

![Pocket view of Docshelf](docs/screenshots/pocket.svg)

Docshelf is the Document Manager for a person in Montreal. The only working list in the admin is **Documents**. Records live in `doc_files`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Docshelf when they need title written down before the day moves on. Docshelf files a document by type, year, and whether the paper original still exists. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Documents, and add a row. Each row is one document manager entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Docshelf screens, not a shared mock. The list shows saved rows. The form shows a new documents entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Type, Year, Paper original exists.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Type | `doc_type` | select | id, tax, home, medical, other |
| Year | `year` | int | free value |
| Paper original exists | `paper` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Docshelf. On the Documents screen it is not optional decoration. Example: Title 1.
- **Type** (`doc_type`) is the select a person fills when they are working in Docshelf. On the Documents screen it is not optional decoration. Example: id.
- **Year** (`year`) is the int a person fills when they are working in Docshelf. On the Documents screen it is not optional decoration. Example: 3.
- **Paper original exists** (`paper`) is the bool a person fills when they are working in Docshelf. On the Documents screen it is not optional decoration. Example: yes.

## A worked week

| Title | Type | Year | Paper original exists |
| --- | --- | --- | --- |
| Title 1 | id | 3 | yes |
| Title 2 | tax | 7 | no |
| Title 3 | home | 11 | yes |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many documents rows exist.
3. Open **Documents**.
4. Create a row. Start with **Title**.
5. Fill Type, Year, Paper original exists.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Docshelf does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on document manager.

## Road ahead

- Export the `doc_files` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Type** falls due.
- Let two people share one Docshelf login without overwriting each other's last edit.
- Add a quiet weekly email that lists open documents rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

